<?php
/**
 * Customer payments and invoices.
 *
 * @var list<array{
 *     id: string, invoice_number: string, customer_name: string, customer_phone: string,
 *     license_plate: string, service_summary: string, amount: int,
 *     status: 'Unpaid'|'Paid'|'Partially Paid', method: string, created_at: string
 * }> $payments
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
$payment_labels = [
    'Unpaid' => 'Due',
    'Paid' => 'Paid',
    'Partially Paid' => 'Part paid',
];
?>

<div class="fd-page">
    <header class="fd-page-heading">
        <div>
            <p class="fd-eyebrow">Front Desk</p>
            <h1 class="fd-page-title">Payments</h1>
            <p class="fd-page-description">Check invoice amounts and payment status.</p>
        </div>
        <a href="/staff/dashboard?section=payment-history" class="fd-button fd-button--secondary">
            View payment history
        </a>
    </header>

    <section class="fd-summary-grid" aria-label="Payment summary">
        <article class="fd-summary-card">
            <span class="fd-summary-label">Payments received</span>
            <strong class="fd-summary-value">LKR <?= number_format($stats['total_collected'], 2) ?></strong>
        </article>
        <article class="fd-summary-card">
            <span class="fd-summary-label">Still due</span>
            <strong class="fd-summary-value">LKR <?= number_format($stats['pending_settlement'], 2) ?></strong>
        </article>
    </section>

    <section class="fd-card">
        <header class="fd-card-header">
            <div>
                <h2 class="fd-card-title">Invoices and payments</h2>
                <p class="fd-card-description">Search by invoice, customer or plate.</p>
            </div>
            <div class="fd-card-controls">
                <label class="fd-search-field">
                    <span class="fd-visually-hidden">Search payments</span>
                    <input type="search" id="payments-search-filter" class="fd-filter-input" placeholder="Search payments">
                </label>
                <label>
                    <span class="fd-visually-hidden">Filter by payment status</span>
                    <select id="payments-status-filter" class="fd-filter-select">
                        <option value="all">Any status</option>
                        <option value="Unpaid">Due</option>
                        <option value="Paid">Paid</option>
                        <option value="Partially Paid">Part paid</option>
                    </select>
                </label>
            </div>
        </header>
        <div class="fd-table-scroll-wrap">
            <table class="fd-data-table">
                <thead>
                    <tr>
                        <th scope="col">Invoice</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Vehicle</th>
                        <th scope="col">Service</th>
                        <th scope="col">Amount</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody id="payments-tbody">
                    <?php foreach ($payments as $payment): ?>
                        <tr
                            class="fd-table-row"
                            data-status="<?= $escape($payment['status']) ?>"
                            data-query="<?= strtolower($escape(
                                $payment['invoice_number'] . ' ' . $payment['customer_name'] . ' '
                                . $payment['license_plate'] . ' ' . $payment['service_summary']
                            )) ?>"
                        >
                            <td>
                                <strong class="fd-plate-text"><?= $escape($payment['invoice_number']) ?></strong>
                                <span class="fd-cell-detail"><?= $escape($payment['created_at']) ?></span>
                            </td>
                            <td>
                                <strong class="fd-cell-title"><?= $escape($payment['customer_name']) ?></strong>
                                <span class="fd-cell-detail"><?= $escape($payment['customer_phone']) ?></span>
                            </td>
                            <td><span class="fd-plate-text"><?= $escape($payment['license_plate']) ?></span></td>
                            <td>
                                <span class="fd-cell-title"><?= $escape($payment['service_summary']) ?></span>
                                <span class="fd-cell-detail"><?= $escape($payment['method']) ?></span>
                            </td>
                            <td class="fd-amount">LKR <?= number_format($payment['amount'], 2) ?></td>
                            <td>
                                <span class="fd-status-pill fd-status-pill--<?= strtolower(str_replace(' ', '-', $payment['status'])) ?>">
                                    <?= $escape($payment_labels[$payment['status']]) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($payment['status'] === 'Unpaid' || $payment['status'] === 'Partially Paid'): ?>
                                    <button type="button" class="fd-button fd-button--small fd-button--primary">Collect</button>
                                <?php else: ?>
                                    <button type="button" class="fd-button fd-button--small fd-button--secondary">Receipt</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
