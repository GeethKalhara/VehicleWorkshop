<?php
/**
 * Past vehicle check-in history.
 *
 * @var list<array{
 *     date: string, time: string, customer_name: string,
 *     license_plate: string, vehicle_model: string,
 *     checked_by: string, status: string
 * }> $checkIns
 */

$escape = static fn (string $value): string => htmlspecialchars(
    $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8',
);
?>

<div class="fd-page">
    <header class="fd-page-heading">
        <div>
            <p class="fd-eyebrow">Front Desk</p>
            <h1 class="fd-page-title">Check-in history</h1>
            <p class="fd-page-description">Review previous vehicle check-ins.</p>
        </div>
        <a href="/staff/dashboard?section=intake" class="fd-button fd-button--secondary">
            Back to intake
        </a>
    </header>

    <section class="fd-card">
        <header class="fd-card-header">
            <div>
                <h2 class="fd-card-title">Past check-ins</h2>
                <p class="fd-card-description">
                    Showing <strong id="checkin-history-visible-count"><?= count($checkIns) ?></strong> of <?= count($checkIns) ?> records
                </p>
            </div>
            <div class="fd-card-controls">
                <label class="fd-search-field">
                    <span class="fd-visually-hidden">Search vehicle number</span>
                    <input type="search" id="checkin-history-search" class="fd-filter-input" placeholder="Search vehicle number">
                </label>
                <label>
                    <span class="fd-visually-hidden">From date</span>
                    <input type="date" id="checkin-history-date-from" class="fd-filter-select" aria-label="From date">
                </label>
                <label>
                    <span class="fd-visually-hidden">To date</span>
                    <input type="date" id="checkin-history-date-to" class="fd-filter-select" aria-label="To date">
                </label>
                <button type="button" id="checkin-history-reset" class="fd-button fd-button--secondary">Reset</button>
            </div>
        </header>

        <div class="fd-table-scroll-wrap">
            <table class="fd-data-table">
                <thead>
                    <tr>
                        <th scope="col">Date</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Vehicle</th>
                        <th scope="col">Checked by</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody id="checkin-history-tbody">
                    <?php foreach ($checkIns as $checkIn): ?>
                        <tr
                            class="fd-table-row"
                            data-date="<?= $escape($checkIn['date']) ?>"
                            data-query="<?= strtolower($escape(
                                $checkIn['customer_name'] . ' ' . $checkIn['license_plate']
                                . ' ' . $checkIn['vehicle_model']
                            )) ?>"
                        >
                            <td>
                                <strong><?= $escape($checkIn['date']) ?></strong>
                                <span class="fd-cell-detail"><?= $escape($checkIn['time']) ?></span>
                            </td>
                            <td><strong class="fd-cell-title"><?= $escape($checkIn['customer_name']) ?></strong></td>
                            <td>
                                <strong class="fd-plate-text"><?= $escape($checkIn['license_plate']) ?></strong>
                                <span class="fd-cell-detail"><?= $escape($checkIn['vehicle_model']) ?></span>
                            </td>
                            <td><span class="fd-cell-title"><?= $escape($checkIn['checked_by']) ?></span></td>
                            <td><span class="fd-status-pill fd-status-pill--success"><?= $escape($checkIn['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
