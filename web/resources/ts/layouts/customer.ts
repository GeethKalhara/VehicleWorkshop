import { start } from "@sneze/x-attributes";

start();

/**
 * Customer Layout TypeScript
 * Controls mobile drawer, sub-navbar interactions, and dropdowns.
 */

function initMobileDrawer(): void {
   const toggleBtn = document.getElementById('sidebar-toggle-btn');
   const closeBtn = document.getElementById('sidebar-close-btn');
   const sidebar = document.getElementById('portal-sidebar');
   const backdrop = document.getElementById('mobile-backdrop');

   if (!sidebar || !backdrop) return;

   const openSidebar = (): void => {
      sidebar.classList.add('sidebar-open');
      backdrop.classList.add('active');
      document.body.style.overflow = 'hidden';
   };

   const closeSidebar = (): void => {
      sidebar.classList.remove('sidebar-open');
      backdrop.classList.remove('active');
      document.body.style.overflow = '';
   };

   if (toggleBtn) {
      toggleBtn.addEventListener('click', (e) => {
         e.stopPropagation();
         openSidebar();
      });
   }

   if (closeBtn) {
      closeBtn.addEventListener('click', (e) => {
         e.stopPropagation();
         closeSidebar();
      });
   }

   backdrop.addEventListener('click', () => {
      closeSidebar();
   });

   // Close on escape key
   document.addEventListener('keydown', (e: KeyboardEvent) => {
      if (e.key === 'Escape' && sidebar.classList.contains('sidebar-open')) {
         closeSidebar();
      }
   });
}

function initNotificationPanel(): void {
   const triggerBtn = document.getElementById('notification-trigger');
   const panel = document.getElementById('notification-panel');
   const menuWrap = document.getElementById('notification-menu-wrap');
   const markAllBtn = document.getElementById('notification-mark-all') as HTMLButtonElement | null;
   const badge = document.getElementById('notification-badge');
   const countPill = document.getElementById('notification-unread-pill');
   const unreadCountEl = document.getElementById('notification-unread-count');
   const list = document.getElementById('notification-list');
   const csrfToken = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';

   if (!triggerBtn || !panel || !menuWrap) return;

   const updateUnreadDisplay = (count: number): void => {
      if (badge) {
         if (count > 0) {
            badge.textContent = String(count);
            badge.classList.remove('is-read');
            badge.setAttribute('aria-label', `${count} unread notifications`);
         } else {
            badge.textContent = '';
            badge.classList.add('is-read');
            badge.removeAttribute('aria-label');
         }
      }

      if (countPill) {
         if (count > 0) {
            countPill.removeAttribute('hidden');
         } else {
            countPill.setAttribute('hidden', '');
         }
      }

      if (unreadCountEl) {
         unreadCountEl.textContent = String(count);
      }

      if (markAllBtn) {
         markAllBtn.disabled = count === 0;
      }
   };

   const openPanel = (): void => {
      panel.removeAttribute('hidden');
      triggerBtn.setAttribute('aria-expanded', 'true');
   };

   const closePanel = (): void => {
      panel.setAttribute('hidden', '');
      triggerBtn.setAttribute('aria-expanded', 'false');
   };

   const togglePanel = (): void => {
      if (panel.hasAttribute('hidden')) {
         openPanel();
      } else {
         closePanel();
      }
   };

   triggerBtn.addEventListener('click', (e: MouseEvent) => {
      e.stopPropagation();
      togglePanel();
   });

   // Close when clicking outside of the notification menu
   document.addEventListener('click', (e: MouseEvent) => {
      const target = e.target as Node | null;
      if (!panel.hasAttribute('hidden') && target && !menuWrap.contains(target)) {
         closePanel();
      }
   });

   // Close on Escape key and refocus trigger
   document.addEventListener('keydown', (e: KeyboardEvent) => {
      if (e.key === 'Escape' && !panel.hasAttribute('hidden')) {
         closePanel();
         triggerBtn.focus();
      }
   });

   // Handle Mark All Read
   if (markAllBtn) {
      markAllBtn.addEventListener('click', async (e: MouseEvent) => {
         e.stopPropagation();

         // Optimistic UI update
         const items = panel.querySelectorAll<HTMLElement>('.notification-item.is-unread');
         items.forEach((item) => {
            item.classList.remove('is-unread');
         });

         updateUnreadDisplay(0);

         try {
            await fetch('/customer/api/notifications/mark-read', {
               method: 'POST',
               headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-Token': csrfToken,
               },
               body: JSON.stringify({ _csrf: csrfToken }),
            });
         } catch (err) {
            console.error('Failed to mark notifications as read:', err);
         }
      });
   }

   // Handle click on individual notification items
   if (list) {
      list.addEventListener('click', (e: MouseEvent) => {
         const target = e.target as Element | null;
         const item = target?.closest<HTMLButtonElement>('.notification-item');
         if (!item) return;

         if (item.classList.contains('is-unread')) {
            item.classList.remove('is-unread');
            const remainingUnread = panel.querySelectorAll('.notification-item.is-unread').length;
            updateUnreadDisplay(remainingUnread);

            // Optional non-blocking API call
            fetch('/customer/api/notifications/mark-read', {
               method: 'POST',
               headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-Token': csrfToken,
               },
               body: JSON.stringify({
                  _csrf: csrfToken,
                  id: item.dataset.notificationId,
               }),
            }).catch(() => {});
         }

         const link = item.dataset.notificationLink;
         if (link) {
            closePanel();
            window.location.href = link;
         }
      });
   }
}

function initLogoutModal(): void {
   const triggerBtn = document.getElementById('logout-trigger-btn');
   const dialog = document.getElementById('logout-confirm-dialog') as HTMLDialogElement | null;
   const cancelBtn = document.getElementById('logout-cancel-btn');
   const closeBtn = document.getElementById('logout-close-btn');
   const confirmBtn = document.getElementById('logout-confirm-btn');
   const logoutForm = document.getElementById('customer-logout-form') as HTMLFormElement | null;

   if (!dialog || !logoutForm) return;

   const openModal = (): void => {
      dialog.showModal();
   };

   const closeModal = (): void => {
      dialog.close();
   };

   if (triggerBtn) {
      triggerBtn.addEventListener('click', (e: MouseEvent) => {
         e.preventDefault();
         openModal();
      });
   }

   if (cancelBtn) {
      cancelBtn.addEventListener('click', () => {
         closeModal();
      });
   }

   if (closeBtn) {
      closeBtn.addEventListener('click', () => {
         closeModal();
      });
   }

   if (confirmBtn) {
      confirmBtn.addEventListener('click', () => {
         logoutForm.submit();
      });
   }

   // Close on backdrop click
   dialog.addEventListener('click', (e: MouseEvent) => {
      if (e.target === dialog) {
         closeModal();
      }
   });
}

document.addEventListener('DOMContentLoaded', () => {
   initMobileDrawer();
   initNotificationPanel();
   initLogoutModal();
});
