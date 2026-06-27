/* =============================================================
   KARUNADU HOTEL — Admin JavaScript
   ============================================================= */
'use strict';

document.addEventListener('DOMContentLoaded', () => {
  initSidebar();
  initTopbarClock();
  initNotifPanel();
  initRealTimePolling();
  initConfirmDialogs();
  initCharts();
  initDataTables();
});

/* ---- SIDEBAR TOGGLE ---- */
function initSidebar() {
  const sidebar  = document.getElementById('adminSidebar');
  const content  = document.getElementById('adminContent');
  const toggle1  = document.getElementById('sidebarToggle');
  const toggle2  = document.getElementById('topbarToggle');
  if (!sidebar) return;

  function toggleSidebar() {
    if (window.innerWidth <= 992) {
      sidebar.classList.toggle('show');
    } else {
      sidebar.classList.toggle('collapsed');
      content.classList.toggle('expanded');
      localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
    }
  }

  toggle1?.addEventListener('click', toggleSidebar);
  toggle2?.addEventListener('click', toggleSidebar);

  // Restore state
  if (localStorage.getItem('sidebarCollapsed') === 'true' && window.innerWidth > 992) {
    sidebar.classList.add('collapsed');
    content.classList.add('expanded');
  }

  // Close on outside click (mobile)
  document.addEventListener('click', (e) => {
    if (window.innerWidth <= 992 && sidebar.classList.contains('show') &&
        !sidebar.contains(e.target) && !toggle2?.contains(e.target)) {
      sidebar.classList.remove('show');
    }
  });
}

/* ---- TOPBAR CLOCK ---- */
function initTopbarClock() {
  const el = document.getElementById('topbarTime');
  if (!el) return;
  const update = () => {
    const now = new Date();
    el.textContent = now.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit', hour12: true });
  };
  update();
  setInterval(update, 1000);
}

/* ---- NOTIFICATION PANEL ---- */
function initNotifPanel() {
  const btn   = document.getElementById('adminNotifBtn');
  const panel = document.getElementById('adminNotifPanel');
  if (!btn || !panel) return;

  btn.addEventListener('click', (e) => {
    e.stopPropagation();
    const isOpen = panel.style.display === 'block';
    panel.style.display = isOpen ? 'none' : 'block';
    if (!isOpen) loadNotifPanel();
  });

  document.addEventListener('click', (e) => {
    if (!panel.contains(e.target) && e.target !== btn) panel.style.display = 'none';
  });
}

async function loadNotifPanel() {
  const body = document.getElementById('notifPanelBody');
  if (!body) return;
  try {
    const res  = await fetch('/admin/recent-notifications', { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    const data = await res.json();
    if (!data.data || data.data.length === 0) {
      body.innerHTML = '<div class="text-center py-3 text-muted" style="font-size:.85rem;">No pending requests</div>';
      return;
    }
    body.innerHTML = data.data.map(call => `
      <div class="notif-item" style="padding:12px 20px;border-bottom:1px solid #f0e8d0;display:flex;gap:10px;align-items:flex-start;">
        <div style="width:36px;height:36px;border-radius:50%;background:rgba(139,26,26,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <i class="fas fa-bell" style="color:#8B1A1A;font-size:.9rem;"></i>
        </div>
        <div style="flex:1;min-width:0;">
          <div style="font-weight:700;font-size:.85rem;">Room ${call.room_number}</div>
          <div style="font-size:.8rem;color:#7A6152;">${call.request_type} · ${call.user?.name ?? 'Guest'}</div>
          <div style="font-size:.75rem;color:#aaa;margin-top:2px;">${timeAgo(call.created_at)}</div>
        </div>
        <button onclick="acknowledgeCall(${call.id}, this)" class="btn-action btn-action-approve" style="flex-shrink:0;font-size:.75rem;">Ack</button>
      </div>`).join('');
  } catch {
    body.innerHTML = '<div class="text-center py-3 text-muted" style="font-size:.85rem;">Failed to load</div>';
  }
}

function timeAgo(dateStr) {
  const diff = Math.floor((Date.now() - new Date(dateStr)) / 1000);
  if (diff < 60) return 'just now';
  if (diff < 3600) return Math.floor(diff / 60) + 'm ago';
  if (diff < 86400) return Math.floor(diff / 3600) + 'h ago';
  return Math.floor(diff / 86400) + 'd ago';
}

/* ---- REAL-TIME POLLING (every 30s) ---- */
function initRealTimePolling() {
  setInterval(async () => {
    try {
      const res  = await fetch('/admin/recent-notifications', { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      const data = await res.json();
      const count = data.data?.length ?? 0;
      const dot   = document.querySelector('.notif-dot');
      if (dot) dot.style.display = count > 0 ? 'block' : 'none';
      // Update sidebar badge
      const badge = document.querySelector('.nav-badge.urgent');
      if (badge) badge.textContent = count;
    } catch { /* silent */ }
  }, 30000);
}

/* ---- CONFIRM DIALOGS ---- */
function initConfirmDialogs() {
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', (e) => {
      if (!confirm(el.dataset.confirm || 'Are you sure?')) e.preventDefault();
    });
  });
}

/* ---- ACKNOWLEDGE CALL (AJAX) ---- */
async function acknowledgeCall(id, btn) {
  btn.disabled = true;
  btn.textContent = '...';
  try {
    const res  = await fetch(`/admin/staff-calls/${id}/acknowledge`, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
    });
    const data = await res.json();
    if (data.success) {
      btn.closest('.notif-item')?.remove();
      showAdminToast('Call acknowledged!', 'success');
    }
  } catch { btn.disabled = false; btn.textContent = 'Ack'; }
}

/* ---- CHARTS ---- */
function initCharts() {
  initRevenueChart();
  initBookingDonut();
  initRoomStatusChart();
}

function initRevenueChart() {
  const canvas = document.getElementById('revenueChart');
  if (!canvas) return;
  const labels = JSON.parse(canvas.dataset.labels || '[]');
  const values = JSON.parse(canvas.dataset.values || '[]');
  new Chart(canvas, {
    type: 'line',
    data: {
      labels,
      datasets: [{
        label: 'Revenue (₹)',
        data: values,
        borderColor: '#8B1A1A',
        backgroundColor: 'rgba(139,26,26,0.08)',
        borderWidth: 2.5,
        pointBackgroundColor: '#8B1A1A',
        pointRadius: 4,
        fill: true,
        tension: 0.4,
      }],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => '₹' + ctx.parsed.y.toLocaleString('en-IN') } } },
      scales: {
        y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { callback: v => '₹' + (v/1000).toFixed(0) + 'k' } },
        x: { grid: { display: false } },
      },
    },
  });
}

function initBookingDonut() {
  const canvas = document.getElementById('bookingDonut');
  if (!canvas) return;
  const labels = JSON.parse(canvas.dataset.labels || '[]');
  const values = JSON.parse(canvas.dataset.values || '[]');
  new Chart(canvas, {
    type: 'doughnut',
    data: {
      labels,
      datasets: [{
        data: values,
        backgroundColor: ['#f1c40f','#2ecc71','#3498db','#95a5a6','#e74c3c','#1a1a2e'],
        borderWidth: 2,
        borderColor: '#fff',
      }],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 12 } } },
      cutout: '65%',
    },
  });
}

function initRoomStatusChart() {
  const canvas = document.getElementById('roomStatusChart');
  if (!canvas) return;
  const labels = JSON.parse(canvas.dataset.labels || '[]');
  const values = JSON.parse(canvas.dataset.values || '[]');
  new Chart(canvas, {
    type: 'bar',
    data: {
      labels,
      datasets: [{
        label: 'Rooms',
        data: values,
        backgroundColor: ['rgba(46,204,113,0.7)','rgba(231,76,60,0.7)','rgba(243,156,18,0.7)','rgba(52,152,219,0.7)'],
        borderRadius: 8,
        borderSkipped: false,
      }],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } }, x: { grid: { display: false } } },
    },
  });
}

/* ---- DATA TABLE SEARCH ---- */
function initDataTables() {
  const searchInputs = document.querySelectorAll('[data-table-search]');
  searchInputs.forEach(input => {
    const tableId = input.dataset.tableSearch;
    const table   = document.getElementById(tableId);
    if (!table) return;
    input.addEventListener('input', () => {
      const q = input.value.toLowerCase();
      table.querySelectorAll('tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  });
}

/* ---- STATUS UPDATE (AJAX forms) ---- */
async function updateStatus(url, status, successMsg) {
  try {
    const res  = await fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json',
      },
      body: JSON.stringify({ status }),
    });
    const data = await res.json();
    if (data.success !== false) {
      showAdminToast(successMsg || 'Updated successfully', 'success');
      setTimeout(() => location.reload(), 1000);
    }
  } catch {
    showAdminToast('Update failed. Please try again.', 'error');
  }
}

/* ---- ADMIN TOAST ---- */
function showAdminToast(message, type = 'success') {
  const existing = document.querySelector('.admin-toast');
  if (existing) existing.remove();
  const toast = document.createElement('div');
  toast.className = 'admin-toast';
  const bg = type === 'success' ? 'linear-gradient(135deg,#1a7a3f,#2ecc71)' : 'linear-gradient(135deg,#8B1A1A,#C0392B)';
  toast.style.cssText = `position:fixed;bottom:24px;right:24px;z-index:9999;padding:13px 20px;background:${bg};color:#fff;border-radius:10px;font-weight:600;font-size:.9rem;display:flex;align-items:center;gap:10px;box-shadow:0 8px 30px rgba(0,0,0,.2);animation:slideInRight .4s ease;`;
  toast.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>${message}`;
  document.body.appendChild(toast);
  setTimeout(() => { toast.style.opacity='0'; toast.style.transform='translateX(20px)'; toast.style.transition='all .4s ease'; setTimeout(() => toast.remove(), 400); }, 3500);
}

/* ---- INLINE STATUS CHANGE SELECTS ---- */
document.querySelectorAll('[data-status-url]').forEach(sel => {
  sel.addEventListener('change', () => {
    updateStatus(sel.dataset.statusUrl, sel.value, 'Status updated');
  });
});

// Inject slideInRight keyframe
const style = document.createElement('style');
style.textContent = '@keyframes slideInRight{from{transform:translateX(40px);opacity:0}to{transform:translateX(0);opacity:1}}';
document.head.appendChild(style);
