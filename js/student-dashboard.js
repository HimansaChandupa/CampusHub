document.addEventListener('DOMContentLoaded', () => {
  const panels = document.querySelectorAll('.student-panel');
  const links = document.querySelectorAll('.sidebar-link[data-target]');
  
  function showPanel(target) {
    if (target === 'events') { window.location.href = 'events.php'; return; }
    const selected = document.getElementById('panel-' + target);
    if (!selected) return;
    panels.forEach(p => p.hidden = p !== selected);
    links.forEach(l => l.classList.toggle('active', l.dataset.target === target));
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  links.forEach(link => link.addEventListener('click', () => showPanel(link.dataset.target)));
  document.querySelectorAll('[data-open-panel]').forEach(button => button.addEventListener('click', () => {
    showPanel(button.dataset.openPanel);
    if (button.dataset.focusProfile) document.getElementById('p-name')?.focus();
  }));
  document.getElementById('quick-action-btn')?.addEventListener('click', () => { window.location.href = 'events.php'; });
  const form = document.getElementById('student-profile-form');
  form?.addEventListener('submit', async (event) => {
    event.preventDefault();
    const button = document.getElementById('save-profile');
    const message = document.getElementById('profile-message');
    button.disabled = true;
    message.textContent = 'Saving...';
    try {
      const response = await fetch('studentProfileProcess.php', { method: 'POST', body: new FormData(form), credentials: 'same-origin' });
      const result = await response.json();
      message.textContent = result.message || 'Request completed.';
      if (response.ok && result.success) window.setTimeout(() => window.location.reload(), 900);
    } catch (_) { message.textContent = 'Unable to save. Please try again.'; }
    finally { button.disabled = false; }
  });
});
