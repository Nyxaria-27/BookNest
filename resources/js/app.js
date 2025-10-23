import './bootstrap';

import Alpine from 'alpinejs';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
  broadcaster: 'pusher',
  key: import.meta.env.VITE_PUSHER_APP_KEY || import.meta.env.MIX_PUSHER_APP_KEY,
  cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER || import.meta.env.MIX_PUSHER_APP_CLUSTER,
  forceTLS: true,
  encrypted: true,
});

// helper: update notif count UI
function updateCount(delta = 0, absolute = null) {
  const node = document.getElementById('notif-count');
  if (!node) return;
  if (absolute !== null) {
    node.textContent = absolute;
  } else {
    const current = parseInt(node.textContent) || 0;
    node.textContent = Math.max(0, current + delta);
  }
}

// append single notification to list (basic)
function prependNotif(data) {
  const list = document.getElementById('notif-items');
  if (!list) return;
  const li = document.createElement('li');
  li.dataset.id = data.id || '';
  li.className = 'p-2 rounded bg-gray-100';
  if (data.type === 'new_contact') {
    li.innerHTML = `<div class="text-sm font-medium">Pesan baru dari user #${data.user_id}</div>
                    <div class="text-xs text-gray-600">${data.subject ?? '-'}</div>
                    <div class="text-xs text-gray-500 mt-1">${(data.message || '').substring(0,120)}</div>
                    <div class="text-xs text-gray-400 mt-1">${data.created_at || ''}</div>`;
  } else {
    li.innerHTML = `<div class="text-sm font-medium">Balasan dari admin</div>
                    <div class="text-xs text-gray-500 mt-1">${(data.reply || '').substring(0,120)}</div>`;
  }
  list.prepend(li);
} 

// subscribe to private channel for current user
const userMeta = document.querySelector('meta[name="user-id"]');
const userId = userMeta ? userMeta.getAttribute('content') : (window.Laravel && Laravel.userId);

if (userId) {
  window.Echo.private(`App.Models.User.${userId}`)
    .notification((notification) => {
      // notification is whatever toBroadcast returned (toDatabase structure)
      prependNotif(notification);
      updateCount(1);
    });
}

// mark single notification read on click
document.addEventListener('click', async (e) => {
  const li = e.target.closest('#notif-items li');
  if (!li) return;
  const id = li.dataset.id;
  if (!id) return;
  try {
    await fetch(`/notifications/${id}/read`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({}),
    });
    li.classList.remove('bg-gray-100');
    updateCount(-1);
  } catch (err) {
    console.error(err);
  }
});

// mark all read
const markAllBtn = document.getElementById('mark-all-read');
if (markAllBtn) {
  markAllBtn.addEventListener('click', async () => {
    await fetch('/notifications/read-all', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({}),
    });
    // set count 0 and mark items
    updateCount(0, 0);
    document.querySelectorAll('#notif-items li').forEach(li => li.classList.remove('bg-gray-100'));
  });
}

// fallback polling every 10s (if Echo not connected)
setInterval(async () => {
  try {
    const res = await fetch('/notifications/unread-count');
    const data = await res.json();
    if (typeof data === 'number') updateCount(0, data);
    else if (data.count) updateCount(0, data.count);
  } catch (e) { /* ignore */ }
}, 10000);


window.Alpine = Alpine;

Alpine.start();
