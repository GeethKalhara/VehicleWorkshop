const vehicleFilter = document.querySelector<HTMLSelectElement>('#repair-history-vehicle-filter');
const dateFromInput = document.querySelector<HTMLInputElement>('#repair-history-date-from');
const dateToInput = document.querySelector<HTMLInputElement>('#repair-history-date-to');
const resetButton = document.querySelector<HTMLButtonElement>('#repair-history-reset-btn');
const visibleCount = document.querySelector<HTMLElement>('#repair-history-visible-count');
const noResultsRow = document.querySelector<HTMLTableRowElement>('#repair-history-no-results');
const rows = Array.from(document.querySelectorAll<HTMLTableRowElement>('.repair-history-row'));

const applyHistoryFilters = (): void => {
   const vehicle = vehicleFilter?.value ?? '';
   let dateFrom = dateFromInput?.value ?? '';
   let dateTo = dateToInput?.value ?? '';

   if (dateFrom && dateTo && dateFrom > dateTo) {
      dateFrom = dateTo;
      if (dateFromInput) dateFromInput.value = dateFrom;
   }

   let visible = 0;
   rows.forEach((row) => {
      const plateMatches = vehicle === '' || row.dataset.plate === vehicle;
      const rowDate = row.dataset.date ?? '';
      const fromMatches = dateFrom === '' || rowDate >= dateFrom;
      const toMatches = dateTo === '' || rowDate <= dateTo;
      const matches = plateMatches && fromMatches && toMatches;

      row.hidden = !matches;
      if (matches) visible += 1;
   });

   if (visibleCount) {
      visibleCount.textContent = `${visible} of ${rows.length} records`;
   }

   if (noResultsRow) {
      noResultsRow.hidden = visible !== 0;
   }
};

vehicleFilter?.addEventListener('change', applyHistoryFilters);
dateFromInput?.addEventListener('change', applyHistoryFilters);
dateToInput?.addEventListener('change', applyHistoryFilters);

resetButton?.addEventListener('click', () => {
   if (vehicleFilter) vehicleFilter.value = '';
   if (dateFromInput) dateFromInput.value = '';
   if (dateToInput) dateToInput.value = '';
   applyHistoryFilters();
});

applyHistoryFilters();

export { };
