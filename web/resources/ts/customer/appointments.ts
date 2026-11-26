const tabButtons = Array.from(document.querySelectorAll<HTMLButtonElement>('.appointment-tab-btn'));
const searchInput = document.querySelector<HTMLInputElement>('#appointments-search-input');
const exportButton = document.querySelector<HTMLButtonElement>('.btn-appointments-export');
const rows = Array.from(document.querySelectorAll<HTMLTableRowElement>('.appointment-row'));
const footerCount = document.querySelector<HTMLElement>('.footer-count-text');
const detailsDialog = document.querySelector<HTMLDialogElement>('#appointment-details-dialog');
const rescheduleDialog = document.querySelector<HTMLDialogElement>('#appointment-reschedule-dialog');
const cancelDialog = document.querySelector<HTMLDialogElement>('#appointment-cancel-dialog');
const rescheduleForm = document.querySelector<HTMLFormElement>('#appointment-reschedule-form');

let activeTab = 'all';
let selectedRow: HTMLTableRowElement | null = null;

const closeMenus = (): void => {
   document.querySelectorAll<HTMLElement>('.appointment-action-menu').forEach((menu) => {
      menu.hidden = true;
   });
};

const applyFilters = (): void => {
   const query = searchInput?.value.trim().toLowerCase() ?? '';
   let visibleCount = 0;

   rows.forEach((row) => {
      const tabMatches = activeTab === 'all' || row.dataset.tabCategory === activeTab;
      const searchMatches = query === '' || (row.dataset.search ?? '').includes(query);
      const visible = tabMatches && searchMatches;
      row.hidden = !visible;
      if (visible) visibleCount += 1;
   });

   if (footerCount) {
      footerCount.textContent = `${visibleCount} appointment${visibleCount === 1 ? '' : 's'}`;
   }
};

tabButtons.forEach((button) => {
   button.addEventListener('click', () => {
      activeTab = button.dataset.tab ?? 'all';
      tabButtons.forEach((tab) => {
         const selected = tab === button;
         tab.classList.toggle('active', selected);
         tab.setAttribute('aria-selected', String(selected));
      });
      applyFilters();
   });
});

searchInput?.addEventListener('input', applyFilters);

exportButton?.addEventListener('click', () => {
   const visibleRows = rows.filter((row) => !row.hidden);
   const csvRows = [['Date', 'Time', 'Vehicle', 'License Plate', 'Service', 'Status']];

   visibleRows.forEach((row) => {
      csvRows.push([
         row.dataset.date ?? '',
         row.dataset.time ?? '',
         row.dataset.vehicle ?? '',
         row.dataset.plate ?? '',
         row.dataset.service ?? '',
         row.dataset.status ?? '',
      ]);
   });

   const csv = csvRows
      .map((row) => row.map((cell) => `"${cell.replaceAll('"', '""')}"`).join(','))
      .join('\n');
   const url = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
   const link = document.createElement('a');
   link.href = url;
   link.download = 'appointments.csv';
   link.click();
   URL.revokeObjectURL(url);
});

rows.forEach((row) => {
   const trigger = row.querySelector<HTMLButtonElement>('.appointment-action-trigger');
   const menu = row.querySelector<HTMLElement>('.appointment-action-menu');

   trigger?.addEventListener('click', (event) => {
      event.stopPropagation();
      const willOpen = menu?.hidden ?? false;
      closeMenus();
      if (menu) menu.hidden = !willOpen;
   });

   menu?.querySelectorAll<HTMLButtonElement>('[data-appointment-action]').forEach((button) => {
      button.addEventListener('click', () => {
         selectedRow = row;
         closeMenus();
         const action = button.dataset.appointmentAction;

         if (action === 'details') {
            const detailValues: Record<string, string> = {
               date: row.dataset.date ?? '',
               time: row.dataset.time ?? '',
               vehicle: row.dataset.vehicle ?? '',
               plate: row.dataset.plate ?? '',
               service: row.dataset.service ?? '',
               status: row.dataset.status ?? '',
               notes: row.dataset.notes ?? '',
            };

            Object.entries(detailValues).forEach(([key, value]) => {
               document.getElementById(`appointment-detail-${key}`)?.replaceChildren(document.createTextNode(value));
            });
            detailsDialog?.showModal();
         }

         if (action === 'reschedule') {
            rescheduleDialog?.showModal();
         }

         if (action === 'cancel') {
            const summary = document.querySelector<HTMLElement>('#appointment-cancel-summary');
            if (summary) {
               summary.textContent = `${row.dataset.vehicle ?? 'This vehicle'} · ${row.dataset.date ?? ''} at ${row.dataset.time ?? ''} will be cancelled.`;
            }
            cancelDialog?.showModal();
         }
      });
   });
});

document.addEventListener('click', closeMenus);

document.querySelectorAll<HTMLButtonElement>('[data-dialog-close]').forEach((button) => {
   button.addEventListener('click', () => {
      const dialog = document.getElementById(button.dataset.dialogClose ?? '') as HTMLDialogElement | null;
      dialog?.close();
   });
});

[detailsDialog, rescheduleDialog, cancelDialog].forEach((dialog) => {
   dialog?.addEventListener('click', (event) => {
      if (event.target === dialog) dialog.close();
   });
});

rescheduleForm?.addEventListener('submit', (event) => {
   event.preventDefault();
   if (!selectedRow || !rescheduleForm.reportValidity()) return;

   const dateInput = document.querySelector<HTMLInputElement>('#appointment-reschedule-date');
   const timeInput = document.querySelector<HTMLSelectElement>('#appointment-reschedule-time');
   if (!dateInput || !timeInput) return;

   const date = new Date(`${dateInput.value}T00:00:00`);
   selectedRow.dataset.date = Number.isNaN(date.getTime())
      ? selectedRow.dataset.date ?? ''
      : date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
   selectedRow.dataset.time = timeInput.value;

   const dateCell = selectedRow.querySelector('.appointment-date');
   const timeCell = selectedRow.querySelector('.appointment-time');
   if (dateCell) dateCell.textContent = selectedRow.dataset.date;
   if (timeCell) timeCell.textContent = selectedRow.dataset.time;

   rescheduleDialog?.close();
   rescheduleForm.reset();
});

document.querySelector('#appointment-confirm-cancel')?.addEventListener('click', () => {
   if (!selectedRow) return;

   selectedRow.dataset.status = 'Cancelled';
   selectedRow.dataset.tabCategory = 'other';
   const statusBadge = selectedRow.querySelector('.appointment-status-badge');
   if (statusBadge) {
      statusBadge.className = 'appointment-status-badge status-badge-cancelled';
      const statusText = statusBadge.querySelector(':scope > span:last-child');
      if (statusText) statusText.textContent = 'Cancelled';
   }

   selectedRow.querySelector('.appointment-action-menu')?.remove();
   selectedRow.querySelector('.appointment-action-trigger')?.remove();
   cancelDialog?.close();
   applyFilters();
});

applyFilters();

export { };
