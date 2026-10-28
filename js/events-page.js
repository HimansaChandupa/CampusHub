document.addEventListener('DOMContentLoaded', () => {
  const cards = [...document.querySelectorAll('.event-entry')];
  const filters = [...document.querySelectorAll('[data-event-filter]')];
  const tabs = [...document.querySelectorAll('[data-event-view]')];
  const showMore = document.getElementById('showMoreEvents');
  const message = document.getElementById('events-message');
  let category = 'All Events', view = 'upcoming', limit = 6;


  const render = () => {
    const matching = cards.filter(card => {
      const catMatch = category === 'All Events' || card.dataset.category === category;
      const viewMatch = view === 'calendar' ? card.dataset.registered === '1' : card.dataset.period === view;
      return catMatch && viewMatch;
    });


    cards.forEach(c => {
    c.hidden = true;
    c.style.display = "none";
});
    matching.slice(0, limit).forEach(c => {
    c.hidden = false;
    c.style.display = "";
});
    document.getElementById('emptyEvents').hidden = matching.length !== 0;
    showMore.hidden = matching.length <= limit;
  };


  filters.forEach(btn => btn.addEventListener('click', () => {
    filters.forEach(b => b.classList.remove('active')); btn.classList.add('active');
    category = btn.dataset.eventFilter; limit = 6; render();
  }));


  tabs.forEach(btn => btn.addEventListener('click', () => {
    tabs.forEach(b => b.classList.remove('active')); btn.classList.add('active');
    view = btn.dataset.eventView; limit = 6; render();
  }));


  showMore.addEventListener('click', () => { limit += 6; render(); });
  document.querySelectorAll('.event-register-btn').forEach(btn => btn.addEventListener('click', async () => {
    btn.disabled = true;

    message.textContent = '';
    const data = new FormData();
    data.append('event_id', btn.dataset.eventId);
    data.append('csrf', document.getElementById('events-csrf').value);

    try {
      const response = await fetch('eventRegistrationProcess.php', { method: 'POST', body: data, credentials: 'same-origin' });
      const result = await response.json();
      if (!response.ok || !result.success) throw new Error(result.message || 'Registration failed');
      const card = btn.closest('.event-entry');
      card.dataset.registered = '1';
      const badge = document.createElement('span');
      badge.className = 'badge status-registered px-3 py-2';
      badge.textContent = 'Registered';
      btn.replaceWith(badge);
      const count = document.getElementById('calendar-count');
      if (count) count.textContent = String(Number(count.textContent) + 1);
      message.textContent = result.message;
    } catch (err) { message.textContent = err.message; btn.disabled = false; }
    render();
  }));

  render();
});

async function registerForEvent(eventId, button) {
    button.disabled = true;

    try {
        const formData = new FormData();
        formData.append("event_id", eventId);

        const response = await fetch(
            "eventRegistrationProcess.php",
            {
                method: "POST",
                body: formData,
                credentials: "same-origin"
            }
        );

        const result = await response.json();

        if (result.success) {
            button.textContent = "Registered";
            button.classList.add("status-registered");
            button.onclick = null;
        } else {
            alert(result.message || "Registration failed.");
        }
    } catch (error) {
        alert("Unable to connect to the server.");
    } finally {
        button.disabled = false;
    }
}