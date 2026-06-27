/* =============================================================
   KARUNADU HOTEL — Main JavaScript
   Karnataka Luxury Experience
   ============================================================= */

'use strict';

// ---- AOS INIT ----
document.addEventListener('DOMContentLoaded', () => {
  if (typeof AOS !== 'undefined') {
    AOS.init({ duration: 700, once: true, offset: 60, easing: 'ease-out-cubic' });
  }

  initPreloader();
  initNavbar();
  initFlashToast();
  initCallStaff();
  initBookingWidget();
  initGalleryLightbox();
  initRoomDetailPage();
  initWebNotifications();
});

// ---- PRELOADER ----
function initPreloader() {
  const preloader = document.getElementById('preloader');
  if (!preloader) return;

  function hidePreloader() {
    preloader.style.opacity = '0';
    preloader.style.transition = 'opacity 0.5s ease';
    setTimeout(() => { if (preloader.parentElement) preloader.remove(); }, 500);
  }

  // If page already loaded (cached), hide after a short pleasant delay
  if (document.readyState === 'complete') {
    setTimeout(hidePreloader, 1500);
    return;
  }

  // Hide on load event
  window.addEventListener('load', () => setTimeout(hidePreloader, 1500));

  // Guaranteed fallback: always hide after 4 seconds no matter what
  setTimeout(hidePreloader, 4000);
}

// ---- NAVBAR ----
function initNavbar() {
  const nav = document.getElementById('mainNav');
  if (!nav) return;

  // Scroll effect
  const onScroll = () => {
    if (window.scrollY > 60) {
      nav.classList.add('scrolled');
    } else {
      nav.classList.remove('scrolled');
    }
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}

// ---- FLASH TOAST AUTO-DISMISS ----
function initFlashToast() {
  const toast = document.getElementById('flashToast');
  if (!toast) return;
  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translate(-50%, -50%) scale(0.85)';
    toast.style.transition = 'transform 0.4s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
    setTimeout(() => toast.remove(), 400);
  }, 4000);
}

// ---- BOOKING WIDGET DATE VALIDATION ----
function initBookingWidget() {
  const checkIn = document.querySelector('input[name="check_in"]');
  const checkOut = document.querySelector('input[name="check_out"]');
  if (!checkIn || !checkOut) return;

  const today = new Date().toISOString().split('T')[0];
  checkIn.min = today;

  checkIn.addEventListener('change', () => {
    const nextDay = new Date(checkIn.value);
    nextDay.setDate(nextDay.getDate() + 1);
    checkOut.min = nextDay.toISOString().split('T')[0];
    if (checkOut.value && checkOut.value <= checkIn.value) {
      checkOut.value = nextDay.toISOString().split('T')[0];
    }
  });
}

// ---- CALL STAFF SYSTEM ----
function initCallStaff() {
  const fab = document.getElementById('callStaffFab');
  const panel = document.getElementById('callStaffPanel');
  const closeBtn = document.getElementById('callPanelClose');
  const sendBtn = document.getElementById('sendCallBtn');

  if (!fab) return;

  fab.addEventListener('click', () => {
    panel.style.display = panel.style.display === 'block' ? 'none' : 'block';
  });

  if (closeBtn) closeBtn.addEventListener('click', () => { panel.style.display = 'none'; });

  // Type selection
  document.querySelectorAll('.call-type-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.call-type-btn').forEach(b => b.classList.remove('selected'));
      btn.classList.add('selected');
    });
  });

  // Send request
  if (sendBtn) {
    sendBtn.addEventListener('click', async () => {
      const selectedType = document.querySelector('.call-type-btn.selected');
      const message = document.getElementById('callMessage')?.value;
      const roomNumber = sendBtn.dataset.room;

      if (!selectedType) {
        showToast('Please select a request type', 'error');
        return;
      }

      sendBtn.disabled = true;
      sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';

      try {
        const res = await fetch('/call-staff', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          },
          body: JSON.stringify({
            room_number: roomNumber,
            request_type: selectedType.dataset.type,
            message: message,
          }),
        });

        const data = await res.json();
        if (data.success) {
          showToast(data.message, 'success');
          panel.style.display = 'none';
          document.getElementById('callMessage').value = '';
          document.querySelectorAll('.call-type-btn').forEach(b => b.classList.remove('selected'));
        } else {
          showToast(data.message || 'Failed to send request', 'error');
        }
      } catch (e) {
        showToast('Connection error. Please try again.', 'error');
      } finally {
        sendBtn.disabled = false;
        sendBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Send Request';
      }
    });
  }
}

// ---- GALLERY LIGHTBOX ----
function initGalleryLightbox() {
  const overlay = document.getElementById('lightboxOverlay');
  if (!overlay) return;

  const img = document.getElementById('lightboxImg');
  const items = document.querySelectorAll('.gallery-masonry-item, .gallery-grid-item');
  let current = 0;
  const images = [];

  items.forEach((item, i) => {
    const src = item.querySelector('img')?.src;
    if (src) images.push(src);
    item.addEventListener('click', () => {
      current = i;
      img.src = images[i];
      overlay.classList.add('active');
      document.body.style.overflow = 'hidden';
    });
  });

  overlay.querySelector('.lightbox-close')?.addEventListener('click', closeLightbox);
  overlay.addEventListener('click', (e) => { if (e.target === overlay) closeLightbox(); });

  overlay.querySelector('.lightbox-prev')?.addEventListener('click', () => {
    current = (current - 1 + images.length) % images.length;
    img.src = images[current];
  });

  overlay.querySelector('.lightbox-next')?.addEventListener('click', () => {
    current = (current + 1) % images.length;
    img.src = images[current];
  });

  document.addEventListener('keydown', (e) => {
    if (!overlay.classList.contains('active')) return;
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowLeft') { current = (current - 1 + images.length) % images.length; img.src = images[current]; }
    if (e.key === 'ArrowRight') { current = (current + 1) % images.length; img.src = images[current]; }
  });

  function closeLightbox() {
    overlay.classList.remove('active');
    document.body.style.overflow = '';
  }
}

// ---- ROOM DETAIL PAGE ----
function initRoomDetailPage() {
  const checkIn = document.getElementById('detailCheckIn');
  const checkOut = document.getElementById('detailCheckOut');
  const priceDisplay = document.getElementById('nightlyPrice');

  if (!checkIn || !checkOut || !priceDisplay) return;

  const pricePerNight = parseFloat(priceDisplay.dataset.price || 0);

  function updatePriceBreakdown() {
    if (!checkIn.value || !checkOut.value) return;
    const d1 = new Date(checkIn.value), d2 = new Date(checkOut.value);
    const nights = Math.max(1, Math.round((d2 - d1) / 86400000));
    const roomTotal = pricePerNight * nights;
    const tax = roomTotal * 0.18;
    const total = roomTotal + tax;

    document.getElementById('calcNights').textContent = nights + ' night' + (nights > 1 ? 's' : '');
    document.getElementById('calcRoomPrice').textContent = '₹' + roomTotal.toLocaleString('en-IN');
    document.getElementById('calcTax').textContent = '₹' + tax.toLocaleString('en-IN', {maximumFractionDigits: 0});
    document.getElementById('calcTotal').textContent = '₹' + total.toLocaleString('en-IN', {maximumFractionDigits: 0});

    const bookBtn = document.getElementById('bookNowBtn');
    if (bookBtn) {
      bookBtn.href = bookBtn.dataset.base + '?check_in=' + checkIn.value + '&check_out=' + checkOut.value;
    }
  }

  checkIn.addEventListener('change', () => {
    const next = new Date(checkIn.value);
    next.setDate(next.getDate() + 1);
    checkOut.min = next.toISOString().split('T')[0];
    if (!checkOut.value || checkOut.value <= checkIn.value) {
      checkOut.value = next.toISOString().split('T')[0];
    }
    updatePriceBreakdown();
  });

  checkOut.addEventListener('change', updatePriceBreakdown);
  updatePriceBreakdown();
}

// ---- PAYMENT PAGE ----
function initPaymentPage() {
  // Payment method selection
  document.querySelectorAll('.payment-method-card').forEach(card => {
    card.addEventListener('click', () => {
      document.querySelectorAll('.payment-method-card').forEach(c => c.classList.remove('active'));
      card.classList.add('active');
      document.querySelector('input[name="payment_method"]').value = card.dataset.method;

      const upiSection = document.getElementById('upiSection');
      if (upiSection) {
        upiSection.style.display = card.dataset.method === 'upi' ? 'block' : 'none';
      }
    });
  });

  // Payment type buttons
  document.querySelectorAll('.payment-type-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.payment-type-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      document.querySelector('input[name="payment_type"]').value = btn.dataset.type;

      const totalAmount = parseFloat(document.getElementById('totalAmount')?.dataset.amount || 0);
      const amountInput = document.getElementById('paymentAmount');
      if (amountInput) {
        if (btn.dataset.type === 'full') {
          amountInput.value = totalAmount.toFixed(2);
          amountInput.readOnly = true;
        } else if (btn.dataset.type === 'advance') {
          amountInput.value = (totalAmount * 0.5).toFixed(2);
          amountInput.readOnly = false;
        } else {
          amountInput.readOnly = false;
        }
      }
    });
  });
}

// ---- GALLERY TABS ----
function initGalleryTabs() {
  document.querySelectorAll('.gallery-tab').forEach(tab => {
    tab.addEventListener('click', () => {
      document.querySelectorAll('.gallery-tab').forEach(t => t.classList.remove('active'));
      tab.classList.add('active');

      const category = tab.dataset.category;
      document.querySelectorAll('.gallery-masonry-item').forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
          item.style.display = 'block';
        } else {
          item.style.display = 'none';
        }
      });
    });
  });
}

// ---- GLOBAL TOAST HELPER ----
function showToast(message, type = 'success') {
  const existing = document.querySelector('.alert-toast');
  if (existing) existing.remove();

  const toast = document.createElement('div');
  toast.className = `alert-toast alert-toast-${type}`;
  toast.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>${message}
    <button class="toast-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>`;
  document.body.appendChild(toast);

  setTimeout(() => {
    if (toast.parentElement) {
      toast.style.opacity = '0';
      toast.style.transform = 'translate(-50%, -50%) scale(0.85)';
      toast.style.transition = 'transform 0.4s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
      setTimeout(() => toast.remove(), 400);
    }
  }, 4000);
}

// ---- IMAGE UPLOAD PREVIEW ----
function initImageUpload() {
  const uploadArea = document.querySelector('.image-upload-area');
  const fileInput = document.querySelector('.image-upload-area input[type="file"]');
  const previewGrid = document.querySelector('.uploaded-images-grid');

  if (!uploadArea || !fileInput) return;

  uploadArea.addEventListener('click', () => fileInput.click());
  uploadArea.addEventListener('dragover', (e) => { e.preventDefault(); uploadArea.classList.add('dragover'); });
  uploadArea.addEventListener('dragleave', () => uploadArea.classList.remove('dragover'));
  uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.classList.remove('dragover');
    fileInput.files = e.dataTransfer.files;
    showPreviews(e.dataTransfer.files);
  });

  fileInput.addEventListener('change', () => showPreviews(fileInput.files));

  function showPreviews(files) {
    if (!previewGrid) return;
    previewGrid.innerHTML = '';
    Array.from(files).forEach(file => {
      const reader = new FileReader();
      reader.onload = (e) => {
        const item = document.createElement('div');
        item.className = 'uploaded-img-item';
        item.innerHTML = `<img src="${e.target.result}" alt="Preview">
          <button type="button" class="uploaded-img-remove" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>`;
        previewGrid.appendChild(item);
      };
      reader.readAsDataURL(file);
    });
  }
}

// Run page-specific inits
document.addEventListener('DOMContentLoaded', () => {
  if (document.querySelector('.payment-method-card')) initPaymentPage();
  if (document.querySelector('.gallery-tab')) initGalleryTabs();
  if (document.querySelector('.image-upload-area')) initImageUpload();
});

// ---- WEB NOTIFICATIONS PANEL ----
function initWebNotifications() {
  const bell = document.getElementById('notifBell');
  const panel = document.getElementById('webNotifPanel');
  const list = document.getElementById('webNotifList');
  const markAllBtn = document.getElementById('markAllWebNotifsRead');
  const badge = document.getElementById('notifBadge');

  if (!bell || !panel) return;

  bell.addEventListener('click', (e) => {
    e.stopPropagation();
    const isOpen = panel.style.display === 'block';
    panel.style.display = isOpen ? 'none' : 'block';
    if (!isOpen) {
      loadWebNotifications();
    }
  });

  document.addEventListener('click', (e) => {
    if (!panel.contains(e.target) && e.target !== bell) {
      panel.style.display = 'none';
    }
  });

  if (markAllBtn) {
    markAllBtn.addEventListener('click', async (e) => {
      e.stopPropagation();
      try {
        const res = await fetch('/notifications/read-all', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          },
        });
        const data = await res.json();
        if (data.success) {
          if (badge) badge.remove();
          const currentBadge = document.getElementById('notifBadge');
          if (currentBadge) currentBadge.remove();
          loadWebNotifications(); // Refresh list to show all read
          showToast('All notifications marked as read', 'success');
        }
      } catch (err) {
        console.error(err);
      }
    });
  }

  async function loadWebNotifications() {
    list.innerHTML = '<div class="text-center py-4"><i class="fas fa-spinner fa-spin text-muted"></i></div>';
    try {
      const res = await fetch('/recent-notifications');
      const data = await res.json();
      if (data.success) {
        // Update badge
        const currentBadge = document.getElementById('notifBadge');
        if (data.unread_count > 0) {
          if (currentBadge) {
            currentBadge.textContent = data.unread_count;
          } else {
            // Re-create badge if it didn't exist
            const newBadge = document.createElement('span');
            newBadge.id = 'notifBadge';
            newBadge.className = 'notif-badge';
            newBadge.textContent = data.unread_count;
            bell.appendChild(newBadge);
          }
        } else {
          if (currentBadge) currentBadge.remove();
        }

        if (data.data.length === 0) {
          list.innerHTML = `
            <div class="text-center py-4 text-muted">
              <i class="fas fa-bell-slash d-block mb-2 fs-4 text-muted" style="opacity: 0.5;"></i>
              <span class="small">No notifications yet</span>
            </div>
          `;
          return;
        }

        let html = '';
        data.data.forEach(item => {
          const isUnread = !item.is_read;
          const readClass = isUnread ? 'unread' : '';
          const icon = getNotifIcon(item.type);
          
          html += `
            <div class="web-notif-item ${readClass}" data-id="${item.id}" data-url="${item.action_url || ''}">
              <div class="notif-icon-wrap ${item.type || 'info'}">
                <i class="${icon}"></i>
              </div>
              <div class="notif-content-wrap">
                <div class="notif-title">${escapeHtml(item.title)}</div>
                <div class="notif-message">${escapeHtml(item.message)}</div>
                <div class="notif-time">${formatTimeAgo(item.created_at)}</div>
              </div>
              ${isUnread ? '<span class="unread-dot"></span>' : ''}
            </div>
          `;
        });
        list.innerHTML = html;

        // Add event listeners to items
        document.querySelectorAll('.web-notif-item').forEach(item => {
          item.addEventListener('click', async () => {
            const notifId = item.dataset.id;
            const actionUrl = item.dataset.url;
            
            // Mark as read
            try {
              const res = await fetch(`/notifications/${notifId}/read`, {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
              });
              const resData = await res.json();
              if (resData.success) {
                // Update badge count
                const badgeToUpdate = document.getElementById('notifBadge');
                if (resData.unread_count > 0) {
                  if (badgeToUpdate) badgeToUpdate.textContent = resData.unread_count;
                } else {
                  if (badgeToUpdate) badgeToUpdate.remove();
                }
              }
            } catch (err) {
              console.error(err);
            }

            if (actionUrl) {
              window.location.href = actionUrl;
            } else {
              item.classList.remove('unread');
              const dot = item.querySelector('.unread-dot');
              if (dot) dot.remove();
            }
          });
        });
      }
    } catch (err) {
      list.innerHTML = '<div class="text-center py-4 text-danger"><small>Failed to load notifications</small></div>';
    }
  }

  function getNotifIcon(type) {
    switch (type) {
      case 'booking': return 'fas fa-calendar-check';
      case 'payment': return 'fas fa-credit-card';
      case 'success': return 'fas fa-check-circle';
      case 'warning': return 'fas fa-exclamation-triangle';
      default: return 'fas fa-info-circle';
    }
  }

  function escapeHtml(str) {
    if (!str) return '';
    return str
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

  function formatTimeAgo(dateStr) {
    if (!dateStr) return '';
    const date = new Date(dateStr);
    const seconds = Math.floor((new Date() - date) / 1000);
    let interval = Math.floor(seconds / 31536000);

    if (interval >= 1) return interval + "y ago";
    interval = Math.floor(seconds / 2592000);
    if (interval >= 1) return interval + "mo ago";
    interval = Math.floor(seconds / 86400);
    if (interval >= 1) return interval + "d ago";
    interval = Math.floor(seconds / 3600);
    if (interval >= 1) return interval + "h ago";
    interval = Math.floor(seconds / 60);
    if (interval >= 1) return interval + "m ago";
    return "just now";
  }
}
