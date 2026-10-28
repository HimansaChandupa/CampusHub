document.addEventListener('DOMContentLoaded', () => {
  'use strict';
  const $ = id => document.getElementById(id);
  const panel = $('panel-registrations');
  if (!panel) return;
  const token = document.body.dataset.adminCsrf || '';
  const rowsBody = $('registration-rows');
  const search = $('registration-search');
  const filter = $('registration-event-filter');
  const status = $('registration-message');
  const count = $('registration-total');
  const studentsCount = $('registration-students');
  const eventsCount = $('registration-events');
  let rows = [];
  let busy = false;
  const say = (text, error = false) => {
    status.textContent = text;
    status.style.color = error ? '#b91c1c' : '#15803d';
  };
  async function request(url, options = {}) {
    const response = await fetch(url, { credentials: 'same-origin', ...options });
    let payload;
    try { payload = await response.json(); }
    catch { throw Error('Unexpected server response. Check PHP errors.'); }
    if (!response.ok || payload.ok !== true) throw Error(payload.message || 'Request failed.');
    return payload.data;
  }
  function cell(tr, text) {
    const td = document.createElement('td');
    td.textContent = text ?? '';
    tr.appendChild(td);
    return td;
  }
  function render() {
    rowsBody.replaceChildren();
    const term = search.value.trim().toLowerCase();
    const eventId = filter.value;
    const visible = rows.filter(r => (!eventId || String(r.events_id) === eventId) &&
      [r.fullname, r.studentId, r.email, r.institute, r.event_title].some(x => String(x ?? '').toLowerCase().includes(term)));
    count.textContent = rows.length;
    studentsCount.textContent = new Set(rows.map(r => String(r.student_id))).size;
    eventsCount.textContent = new Set(rows.map(r => String(r.events_id))).size;
    if (!visible.length) {
      const tr = document.createElement('tr');
      cell(tr, 'No registrations found.').colSpan = 6;
      rowsBody.appendChild(tr);
      return;
    }
    for (const r of visible) {
      const tr = document.createElement('tr');
      cell(tr, r.fullname);
      cell(tr, r.studentId);
      cell(tr, r.email);
      cell(tr, r.event_title);
      const dt = new Date(String(r.event_date).replace(' ', 'T'));
      cell(tr, Number.isNaN(dt.getTime()) ? r.event_date : dt.toLocaleString());
      const action = cell(tr, '');
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'btn btn-sm registration-cancel-btn';
      button.textContent = 'Cancel';
      button.addEventListener('click', () => cancel(r, button));
      action.appendChild(button);
      rowsBody.appendChild(tr);
    }
  }
  async function load() {
    try {
      say('Loading registrations...');
      rows = await request('adminRegistrationsProcess.php?action=list');
      if (!Array.isArray(rows)) throw Error('Invalid registrations response.');
      const selected = filter.value;
      const events = new Map();
      rows.forEach(r => events.set(String(r.events_id), r.event_title));
      filter.replaceChildren();
      const all = new Option('All events', '');
      filter.add(all);
      for (const [id, title] of events) filter.add(new Option(title, id));
      filter.value = events.has(selected) ? selected : '';
      render();
      say('');
    } catch (e) { say(e.message, true); }
  }
  async function cancel(r, button) {
    if (busy || !confirm(`Cancel ${r.fullname}'s registration for ${r.event_title}?`)) return;
    busy = true;
    button.disabled = true;
    try {
      const form = new FormData();
      form.append('action', 'cancel');
      form.append('student_id', r.student_id);
      form.append('events_id', r.events_id);
      form.append('csrf', token);
      await request('adminRegistrationsProcess.php', { method: 'POST', body: form });
      await load();
      say('Registration cancelled successfully.');
    } catch (e) { say(e.message, true); button.disabled = false; }
    finally { busy = false; }
  }
  search.addEventListener('input', render);
  filter.addEventListener('change', render);
  $('registration-refresh').addEventListener('click', load);
  document.addEventListener('click', event => {
    if (event.target.closest('.admin-action[data-panel="registrations"]')) load();
  });
  if (!panel.classList.contains('d-none') && !panel.hidden) load();
});
