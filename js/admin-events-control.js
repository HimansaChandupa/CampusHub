document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('admin-event-form');
  const button = document.getElementById('save-event-btn');
  const msgDiv = document.getElementById('msgdiv');
  const msg = document.getElementById('msg');
  const field = id => document.getElementById(id).value.trim();
  document.getElementById('quick-action-btn').addEventListener('click', () => {
    document.querySelector('.admin-action[data-panel="add-event"]').click();
    document.getElementById('eventTitle').focus({ preventScroll: true });
  });
  form.addEventListener('submit', async e => {
    e.preventDefault();
    const start = field('eventTime'), end = field('eventEndTime');
    if (end && end <= start) { show('End time must be after start time.'); return; }
    const image = document.getElementById('img').files[0];
    if (image && image.size > 5 * 1024 * 1024) { show('Image must be 5 MB or smaller.'); return; }
    const data = new FormData();
    data.append('et', field('eventTitle'));
    data.append('ed', field('eventDate'));
    data.append('time', start);
    data.append('end_time', end);
    data.append('category', field('eventCategory'));
    data.append('location', field('eventLocation'));
    data.append('d', field('eventDescription'));
    data.append('csrf', document.body.dataset.adminCsrf || '');
    if (image) data.append('im', image);
    button.disabled = true;
    try {
      const response = await fetch('eventProcess.php', { method: 'POST', body: data, credentials: 'same-origin' });
      const text = (await response.text()).trim();
      if (!response.ok || text !== 'success') throw Error(text || 'Unable to save event.');
      show('Event added successfully!', true);
      form.reset();
      // Refresh counts and event listing on next visit, without changing the workspace.
    } catch (err) { show(err.message); }
    finally { button.disabled = false; }
  });
  function show(text, ok = false) {
    msgDiv.classList.remove('d-none');
    msg.classList.toggle('alert-success', ok);
    msg.classList.toggle('alert-danger', !ok);
    msg.textContent = text;
  }
});
