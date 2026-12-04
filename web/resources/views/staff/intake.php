<?php
/**
 * Front Desk intake and arrivals.
 *
 * @var list<array{
 *     id: int, time: string, slot: 'morning'|'afternoon'|'evening',
 *     status: 'Scheduled'|'Checked In'|'In Triage'|'Late',
 *     customer_name: string, customer_phone: string, customer_type: string,
 *     license_province: string, license_number: string, vehicle_model: string,
 *     service_description: string, assigned_bay: string
 * }> $arrivals
 * @var array{
 *     total_arrivals: int, checked_in_count: int, scheduled_count: int,
 *     active_jobs_count: int, bay_utilization: string,
 *     pending_settlement: int, total_collected: int
 * } $stats
 */

$escape = static fn (string|int|float|null $value): string => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8',
);
$status_labels = [
    'Scheduled' => 'Expected',
    'Checked In' => 'Checked in',
    'In Triage' => 'Checking vehicle',
    'Late' => 'Running late',
];
?>

<div class="fd-page">
    <header class="fd-page-heading">
        <div>
            <p class="fd-eyebrow">Front Desk</p>
            <h1 class="fd-page-title">Today’s arrivals</h1>
            <p class="fd-page-description">Check in customers and see who is expected next.</p>
        </div>
        <div class="fd-page-actions">
            <a href="/staff/check-in-history" class="fd-button fd-button--secondary">View check-in history</a>
        </div>
    </header>

    <section class="fd-summary-grid" aria-label="Today at a glance">
        <article class="fd-summary-card">
            <span class="fd-summary-label">Today’s bookings</span>
            <strong class="fd-summary-value"><?= $stats['total_arrivals'] ?></strong>
        </article>
        <article class="fd-summary-card">
            <span class="fd-summary-label">Checked in</span>
            <strong class="fd-summary-value"><?= $stats['checked_in_count'] ?></strong>
        </article>
        <article class="fd-summary-card">
            <span class="fd-summary-label">Pending</span>
            <strong class="fd-summary-value"><?= $stats['scheduled_count'] ?></strong>
        </article>
    </section>

    <section class="fd-card">
        <header class="fd-card-header">
            <div>
                <h2 class="fd-card-title">Arrival list</h2>
                <p class="fd-card-description">Search or filter today’s bookings.</p>
            </div>
            <div class="fd-card-controls">
                <label class="fd-search-field">
                    <span class="fd-visually-hidden">Search arrivals</span>
                    <input type="search" id="intake-search-filter" class="fd-filter-input" placeholder="Search customer, phone or plate">
                </label>

                <label>
                    <span class="fd-visually-hidden">Filter by arrival status</span>
                    <select id="intake-status-filter" class="fd-filter-select">
                        <option value="all">Any status</option>
                        <option value="Scheduled">Expected</option>
                        <option value="Checked In">Checked in</option>
                        <option value="In Triage">Checking vehicle</option>
                        <option value="Late">Running late</option>
                    </select>
                </label>
            </div>
        </header>

        <div class="fd-table-scroll-wrap">
            <table class="fd-data-table">
                <thead>
                    <tr>
                        <th scope="col">Time</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Vehicle</th>
                        <th scope="col">Service</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody id="intake-tbody">
                    <?php foreach ($arrivals as $arrival): ?>
                        <tr
                            class="fd-table-row"
                            data-slot="<?= $escape($arrival['slot']) ?>"
                            data-status="<?= $escape($arrival['status']) ?>"
                            data-query="<?= strtolower($escape(
                                $arrival['customer_name'] . ' ' . $arrival['customer_phone'] . ' '
                                . $arrival['license_province'] . ' ' . $arrival['license_number'] . ' '
                                . $arrival['vehicle_model']
                            )) ?>"
                        >
                            <td>
                                <strong><?= $escape($arrival['time']) ?></strong>
                                <span class="fd-status-pill fd-status-pill--<?= strtolower(str_replace(' ', '-', $arrival['status'])) ?>">
                                    <?= $escape($status_labels[$arrival['status']]) ?>
                                </span>
                            </td>
                            <td>
                                <strong class="fd-cell-title"><?= $escape($arrival['customer_name']) ?></strong>
                                <span class="fd-cell-detail"><?= $escape($arrival['customer_phone']) ?></span>
                            </td>
                            <td>
                                <strong class="fd-plate-text"><?= $escape($arrival['license_province'] . ' ' . $arrival['license_number']) ?></strong>
                                <span class="fd-cell-detail"><?= $escape($arrival['vehicle_model']) ?></span>
                            </td>
                            <td>
                                <span class="fd-cell-title"><?= $escape($arrival['service_description']) ?></span>

                            </td>
                            <td>
                                <?php if ($arrival['status'] === 'Scheduled' || $arrival['status'] === 'Late'): ?>
                                    <button type="button" class="fd-button fd-button--small fd-button--primary" data-intake-id="<?= $arrival['id'] ?>">
                                        Check in
                                    </button>
                                <?php elseif ($arrival['status'] === 'In Triage'): ?>
                                    <button type="button" class="fd-button fd-button--small fd-button--secondary" data-intake-id="<?= $arrival['id'] ?>">
                                        View check-in
                                    </button>
                                <?php else: ?>
                                    <span class="fd-status-pill fd-status-pill--success">On site</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <footer class="fd-card-footer">
            <span>Showing <strong id="intake-visible-count"><?= count($arrivals) ?></strong> of <?= count($arrivals) ?> arrivals</span>
            <a href="#full-schedule" id="btn-view-all-schedule">View full schedule</a>
        </footer>
    </section>
</div>
