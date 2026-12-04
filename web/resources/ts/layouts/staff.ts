/**
 * Staff Portal Shell Layout TypeScript
 * Controls mobile sidebar, notification popover, and logout confirmation modal.
 */

function initStaffSidebar(): void {
   const toggleBtn = document.getElementById('staff-sidebar-toggle');
   const closeBtn = document.getElementById('staff-sidebar-close');
   const sidebar = document.getElementById('staff-sidebar');
   const backdrop = document.getElementById('staff-mobile-backdrop');

   if (!sidebar) return;

   const open = (): void => {
      sidebar.classList.add('is-open');
      backdrop?.classList.add('is-open');
      document.body.style.overflow = 'hidden';
   };

   const close = (): void => {
      sidebar.classList.remove('is-open');
      backdrop?.classList.remove('is-open');
      document.body.style.overflow = '';
   };

   toggleBtn?.addEventListener('click', open);
   closeBtn?.addEventListener('click', close);
   backdrop?.addEventListener('click', close);
}

function initStaffNotifications(): void {
   const notifBtn = document.getElementById('staff-notif-btn');
   const dropdown = document.getElementById('staff-notif-dropdown');

   if (!notifBtn || !dropdown) return;

   notifBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      const isHidden = dropdown.hasAttribute('hidden');
      if (isHidden) {
         dropdown.removeAttribute('hidden');
         notifBtn.setAttribute('aria-expanded', 'true');
      } else {
         dropdown.setAttribute('hidden', '');
         notifBtn.setAttribute('aria-expanded', 'false');
      }
   });

   document.addEventListener('click', (e) => {
      if (!dropdown.contains(e.target as Node) && e.target !== notifBtn) {
         dropdown.setAttribute('hidden', '');
         notifBtn.setAttribute('aria-expanded', 'false');
      }
   });
}

function initStaffLogoutModal(): void {
   const openBtn = document.getElementById('staff-logout-open-btn');
   const cancelBtn = document.getElementById('staff-logout-cancel-btn');
   const modal = document.getElementById('staff-logout-modal');

   if (!modal) return;

   const open = (): void => {
      modal.removeAttribute('hidden');
   };

   const close = (): void => {
      modal.setAttribute('hidden', '');
   };

   openBtn?.addEventListener('click', open);
   cancelBtn?.addEventListener('click', close);
   modal.addEventListener('click', (e) => {
      if (e.target === modal) close();
   });

   document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !modal.hasAttribute('hidden')) {
         close();
      }
   });
}

document.addEventListener('DOMContentLoaded', () => {
   initStaffSidebar();
   initStaffNotifications();
   initStaffLogoutModal();
});
