/**
 * Front Desk page filters and intake registration.
 */

function initIntakeFilters(): void {
   const searchInput = document.getElementById('intake-search-filter') as HTMLInputElement | null;
   const slotFilter = document.getElementById('intake-slot-filter') as HTMLSelectElement | null;
   const statusFilter = document.getElementById('intake-status-filter') as HTMLSelectElement | null;
   const visibleCount = document.getElementById('intake-visible-count');
   const rows = Array.from(document.querySelectorAll<HTMLTableRowElement>('#intake-tbody .fd-table-row'));

   if (!rows.length) return;

   const applyFilters = (): void => {
      const query = (searchInput?.value ?? '').toLowerCase().trim();
      const selectedSlot = slotFilter?.value ?? 'all';
      const selectedStatus = statusFilter?.value ?? 'all';
      let count = 0;

      rows.forEach((row) => {
         const matchesQuery = query === '' || (row.dataset.query ?? '').includes(query);
         const matchesSlot = selectedSlot === 'all' || row.dataset.slot === selectedSlot;
         const matchesStatus = selectedStatus === 'all' || row.dataset.status === selectedStatus;
         const isVisible = matchesQuery && matchesSlot && matchesStatus;
         row.style.display = isVisible ? '' : 'none';
         if (isVisible) count++;
      });

      if (visibleCount) visibleCount.textContent = String(count);
   };

   searchInput?.addEventListener('input', applyFilters);
   slotFilter?.addEventListener('change', applyFilters);
   statusFilter?.addEventListener('change', applyFilters);
}

function initJobsFilters(): void {
   const searchInput = document.getElementById('jobs-search-filter') as HTMLInputElement | null;
   const technicianFilter = document.getElementById('jobs-technician-filter') as HTMLSelectElement | null;
   const dateFilter = document.getElementById('jobs-date-filter') as HTMLInputElement | null;
   const cards = Array.from(document.querySelectorAll<HTMLElement>('#jobs-cards-grid .service-job-card'));

   if (!cards.length) return;

   const updateColumnCounts = (): void => {
      document.querySelectorAll<HTMLElement>('.service-kanban-column').forEach((column) => {
         const visibleCards = column.querySelectorAll<HTMLElement>('.service-job-card:not([style*="display: none"])');
         const count = column.querySelector<HTMLElement>('[data-column-count]');
         if (count) count.textContent = String(visibleCards.length);

         const empty = column.querySelector<HTMLElement>('.service-kanban-empty');
         if (empty) empty.classList.toggle('is-visible', visibleCards.length === 0);
      });
   };

   const applyFilters = (): void => {
      const query = (searchInput?.value ?? '').toLowerCase().trim();
      const technician = technicianFilter?.value ?? 'all';
      const date = dateFilter?.value ?? '';

      cards.forEach((card) => {
         const matchesQuery = query === '' || (card.dataset.query ?? '').includes(query);
         const matchesTechnician = technician === 'all' || card.dataset.technician === technician;
         const matchesDate = date === '' || card.dataset.date === date;
         card.style.display = matchesQuery && matchesTechnician && matchesDate ? '' : 'none';
      });

      updateColumnCounts();
   };

   searchInput?.addEventListener('input', applyFilters);
   technicianFilter?.addEventListener('change', applyFilters);
   dateFilter?.addEventListener('change', applyFilters);

   let draggedCard: HTMLElement | null = null;

   cards.forEach((card) => {
      card.addEventListener('dragstart', () => {
         draggedCard = card;
         card.classList.add('is-dragging');
      });
      card.addEventListener('dragend', () => {
         card.classList.remove('is-dragging');
         draggedCard = null;
         document.querySelectorAll('.service-kanban-list').forEach((list) => list.classList.remove('is-drag-over'));
      });
   });

   document.querySelectorAll<HTMLElement>('.service-kanban-list').forEach((list) => {
      list.addEventListener('dragover', (event) => {
         event.preventDefault();
         list.classList.add('is-drag-over');
      });
      list.addEventListener('dragleave', () => list.classList.remove('is-drag-over'));
      list.addEventListener('drop', (event) => {
         event.preventDefault();
         list.classList.remove('is-drag-over');
         if (!draggedCard) return;

         list.insertBefore(draggedCard, list.querySelector('.service-kanban-empty'));
         draggedCard.dataset.stage = list.dataset.status ?? draggedCard.dataset.stage ?? 'New';
         updateColumnCounts();
      });
   });

   updateColumnCounts();
}

function initPaymentHistoryFilters(): void {
   const searchInput = document.getElementById('payment-history-search') as HTMLInputElement | null;
   const statusFilter = document.getElementById('payment-history-status') as HTMLSelectElement | null;
   const dateFromInput = document.getElementById('payment-history-date-from') as HTMLInputElement | null;
   const dateToInput = document.getElementById('payment-history-date-to') as HTMLInputElement | null;
   const visibleCount = document.getElementById('payment-history-visible-count');
   const rows = Array.from(document.querySelectorAll<HTMLTableRowElement>('#payment-history-tbody .fd-table-row'));

   if (!rows.length) return;

   const applyFilters = (): void => {
      const query = (searchInput?.value ?? '').toLowerCase().trim();
      const status = statusFilter?.value ?? 'all';
      const dateFrom = dateFromInput?.value ?? '';
      const dateTo = dateToInput?.value ?? '';
      let count = 0;

      rows.forEach((row) => {
         const matchesQuery = query === '' || (row.dataset.query ?? '').includes(query);
         const matchesStatus = status === 'all' || row.dataset.status === status;
         const rowDate = row.dataset.date ?? '';
         const matchesFrom = dateFrom === '' || rowDate >= dateFrom;
         const matchesTo = dateTo === '' || rowDate <= dateTo;
         const isVisible = matchesQuery && matchesStatus && matchesFrom && matchesTo;
         row.style.display = isVisible ? '' : 'none';
         if (isVisible) count++;
      });

      if (visibleCount) visibleCount.textContent = String(count);
   };

   searchInput?.addEventListener('input', applyFilters);
   statusFilter?.addEventListener('change', applyFilters);
   dateFromInput?.addEventListener('change', () => {
      if (dateToInput?.value && dateFromInput.value && dateFromInput.value > dateToInput.value) {
         dateToInput.value = dateFromInput.value;
      }
      applyFilters();
   });
   dateToInput?.addEventListener('change', () => {
      if (dateFromInput?.value && dateToInput.value && dateToInput.value < dateFromInput.value) {
         dateFromInput.value = dateToInput.value;
      }
      applyFilters();
   });
}

function initJobHistoryFilters(): void {
   const searchInput = document.getElementById('job-history-search') as HTMLInputElement | null;
   const dateFromInput = document.getElementById('job-history-date-from') as HTMLInputElement | null;
   const dateToInput = document.getElementById('job-history-date-to') as HTMLInputElement | null;
   const visibleCount = document.getElementById('job-history-visible-count');
   const rows = Array.from(document.querySelectorAll<HTMLTableRowElement>('#job-history-tbody .fd-table-row'));

   if (!rows.length) return;

   const applyFilters = (): void => {
      const query = (searchInput?.value ?? '').toLowerCase().trim();
      const dateFrom = dateFromInput?.value ?? '';
      const dateTo = dateToInput?.value ?? '';
      let count = 0;

      rows.forEach((row) => {
         const matchesQuery = query === '' || (row.dataset.query ?? '').includes(query);
         const rowDate = row.dataset.date ?? '';
         const matchesFrom = dateFrom === '' || rowDate >= dateFrom;
         const matchesTo = dateTo === '' || rowDate <= dateTo;
         const isVisible = matchesQuery && matchesFrom && matchesTo;
         row.style.display = isVisible ? '' : 'none';
         if (isVisible) count++;
      });

      if (visibleCount) visibleCount.textContent = String(count);
   };

   searchInput?.addEventListener('input', applyFilters);
   dateFromInput?.addEventListener('change', () => {
      if (dateToInput?.value && dateFromInput.value && dateFromInput.value > dateToInput.value) {
         dateToInput.value = dateFromInput.value;
      }
      applyFilters();
   });
   dateToInput?.addEventListener('change', () => {
      if (dateFromInput?.value && dateToInput.value && dateToInput.value < dateFromInput.value) {
         dateFromInput.value = dateToInput.value;
      }
      applyFilters();
   });
}

function initPaymentsFilters(): void {
   const searchInput = document.getElementById('payments-search-filter') as HTMLInputElement | null;
   const statusFilter = document.getElementById('payments-status-filter') as HTMLSelectElement | null;
   const rows = Array.from(document.querySelectorAll<HTMLTableRowElement>('#payments-tbody .fd-table-row'));

   if (!rows.length) return;

   const applyFilters = (): void => {
      const query = (searchInput?.value ?? '').toLowerCase().trim();
      const selectedStatus = statusFilter?.value ?? 'all';

      rows.forEach((row) => {
         const matchesQuery = query === '' || (row.dataset.query ?? '').includes(query);
         const matchesStatus = selectedStatus === 'all' || row.dataset.status === selectedStatus;
         row.style.display = matchesQuery && matchesStatus ? '' : 'none';
      });
   };

   searchInput?.addEventListener('input', applyFilters);
   statusFilter?.addEventListener('change', applyFilters);
}

function initCustomersFilters(): void {
   const searchInput = document.getElementById('customers-search-filter') as HTMLInputElement | null;
   const typeFilter = document.getElementById('customers-type-filter') as HTMLSelectElement | null;
   const rows = Array.from(document.querySelectorAll<HTMLTableRowElement>('#customers-tbody .fd-table-row'));

   if (!rows.length) return;

   const applyFilters = (): void => {
      const query = (searchInput?.value ?? '').toLowerCase().trim();
      const selectedType = typeFilter?.value ?? 'all';

      rows.forEach((row) => {
         const matchesQuery = query === '' || (row.dataset.query ?? '').includes(query);
         const matchesType = selectedType === 'all' || row.dataset.type === selectedType;
         row.style.display = matchesQuery && matchesType ? '' : 'none';
      });
   };

   searchInput?.addEventListener('input', applyFilters);
   typeFilter?.addEventListener('change', applyFilters);
}

function initCheckInHistoryFilters(): void {
   const searchInput = document.getElementById('checkin-history-search') as HTMLInputElement | null;
   const dateFromInput = document.getElementById('checkin-history-date-from') as HTMLInputElement | null;
   const dateToInput = document.getElementById('checkin-history-date-to') as HTMLInputElement | null;
   const resetButton = document.getElementById('checkin-history-reset');
   const visibleCount = document.getElementById('checkin-history-visible-count');
   const rows = Array.from(document.querySelectorAll<HTMLTableRowElement>('#checkin-history-tbody .fd-table-row'));

   if (!rows.length) return;

   const applyFilters = (): void => {
      const query = (searchInput?.value ?? '').toLowerCase().trim();
      const dateFrom = dateFromInput?.value ?? '';
      const dateTo = dateToInput?.value ?? '';
      let count = 0;

      rows.forEach((row) => {
         const matchesQuery = query === '' || (row.dataset.query ?? '').includes(query);
         const rowDate = row.dataset.date ?? '';
         const matchesFrom = dateFrom === '' || rowDate >= dateFrom;
         const matchesTo = dateTo === '' || rowDate <= dateTo;
         const isVisible = matchesQuery && matchesFrom && matchesTo;
         row.style.display = isVisible ? '' : 'none';
         if (isVisible) count++;
      });

      if (visibleCount) visibleCount.textContent = String(count);
   };

   searchInput?.addEventListener('input', applyFilters);
   dateFromInput?.addEventListener('change', applyFilters);
   dateToInput?.addEventListener('change', applyFilters);
   resetButton?.addEventListener('click', () => {
      if (searchInput) searchInput.value = '';
      if (dateFromInput) dateFromInput.value = '';
      if (dateToInput) dateToInput.value = '';
      applyFilters();
   });

   applyFilters();
}

function initRegisterModal(): void {
   const openBtn = document.getElementById('btn-open-register-modal');
   const closeBtn = document.getElementById('btn-close-register-modal');
   const cancelBtn = document.getElementById('btn-cancel-register-modal');
   const modal = document.getElementById('modal-register-vehicle');
   const form = document.getElementById('form-add-customer') as HTMLFormElement | null;

   if (!modal) return;

   const close = (): void => modal.setAttribute('hidden', '');
   openBtn?.addEventListener('click', () => modal.removeAttribute('hidden'));
   closeBtn?.addEventListener('click', close);
   cancelBtn?.addEventListener('click', close);

   modal.addEventListener('click', (event) => {
      if (event.target === modal) close();
   });

   document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && !modal.hasAttribute('hidden')) close();
   });

   form?.addEventListener('submit', (event) => {
      event.preventDefault();
      close();
      alert('Customer and vehicle added to the customer list.');
   });
}

function initStaffProfile(): void {
   const profileForm = document.getElementById('staff-profile-form') as HTMLFormElement | null;
   const passwordForm = document.getElementById('staff-password-form') as HTMLFormElement | null;
   const newPassword = document.getElementById('staff-new-password') as HTMLInputElement | null;
   const confirmPassword = document.getElementById('staff-confirm-password') as HTMLInputElement | null;
   const message = document.getElementById('staff-password-message');

   profileForm?.addEventListener('submit', (event) => {
      event.preventDefault();
      const submitButton = profileForm.querySelector<HTMLButtonElement>('button[type="submit"]');
      if (submitButton) {
         submitButton.textContent = 'Saved';
         window.setTimeout(() => submitButton.textContent = 'Save changes', 1600);
      }
   });

   passwordForm?.addEventListener('submit', (event) => {
      event.preventDefault();
      if (!newPassword || !confirmPassword || !message) return;

      if (newPassword.value !== confirmPassword.value) {
         message.textContent = 'New passwords do not match.';
         message.className = 'staff-profile-form-message is-error';
         confirmPassword.focus();
         return;
      }

      message.textContent = 'Password updated successfully.';
      message.className = 'staff-profile-form-message is-success';
      passwordForm.reset();
   });
}

function initGlobalSearch(): void {
   const globalInput = document.getElementById('staff-global-search') as HTMLInputElement | null;
   if (!globalInput) return;

   globalInput.addEventListener('keydown', (event) => {
      if (event.key !== 'Enter') return;

      event.preventDefault();
      const pageSearch = document.querySelector<HTMLInputElement>(
         '#intake-search-filter, #jobs-search-filter, #payments-search-filter, #customers-search-filter',
      );
      if (!pageSearch) return;

      pageSearch.value = globalInput.value.trim();
      pageSearch.dispatchEvent(new Event('input'));
   });
}

document.addEventListener('DOMContentLoaded', () => {
   initIntakeFilters();
   initJobsFilters();
   initPaymentsFilters();
   initJobHistoryFilters();
   initPaymentHistoryFilters();
   initCustomersFilters();
   initCheckInHistoryFilters();
   initRegisterModal();
   initGlobalSearch();
   initStaffProfile();
});
