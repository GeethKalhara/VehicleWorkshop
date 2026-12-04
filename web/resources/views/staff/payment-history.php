<?php
/**
 * Recorded payment history.
 *
 * @var list<array{
 *     id: string, invoice_number: string, customer_name: string, customer_phone: string,
 *     license_plate: string, service_summary: string, amount: int,
 *     status: 'Paid'|'Partially Paid', method: string, created_at: string,
 *     payment_date: string
 * }> $paymentHistory
 */

$escape = static fn (string|int|float|null $value): string => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);
$paymentLabels = ['Paid' => 'Paid', 'Partially Paid' => 'Part paid'];
?>

<div class="fd-page">
    <header class="fd-page-heading">
        <div>
            <p class="fd-eyebrow">Front Desk</p>
            <h1 class="fd-page-title">Payment history</h1>
            <p class="fd-page-description">Review completed and partially completed payments.</p>
        </div>
        <a href="/staff/dashboard?section=payments" class="fd-button fd-button--secondary">Back to payments</a>
    </header>

    <section class="fd-card">
        <header class="fd-card-header">
            <div>
                <h2 class="fd-card-title">Recorded payments <span class="fd-count-chip" id="payment-history-visible-count"><?= count($paymentHistory) ?></span></h2>
                <p class="fd-card-description">Search records or filter by payment date.</p>
            </div>
            <div class="fd-card-controls">
                <label class="fd-search-field">
                    <span class="fd-visually-hidden">Search payment history</span>
                    <input type="search" id="payment-history-search" class="fd-filter-input" placeholder="Search invoice, customer or plate">
                </label>
                <label>
                    <span class="fd-visually-hidden">Filter by payment status</span>
                    <select id="payment-history-status" class="fd-filter-select">
                        <option value="all">Any status</option>
                        <option value="Paid">Paid</option>
                        <option value="Partially Paid">Part paid</option>
                    </select>
                </label>
                <label>
                    <span class="fd-visually-hidden">From date</span>
                    <input type="date" id="payment-history-date-from" class="fd-filter-select" aria-label="From date">
                </label>
                <label>
                    <span class="fd-visually-hidden">To date</span>
                    <input type="date" id="payment-history-date-to" class="fd-filter-select" aria-label="To date">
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
                        <th scope="col">Receipt</th>
                    </tr>
                </thead>
                <tbody id="payment-history-tbody">
                    <?php foreach ($paymentHistory as $payment): ?>
                        <tr
                            class="fd-table-row"
                            data-status="<?= $escape($payment['status']) ?>"
                            data-date="<?= $escape($payment['payment_date']) ?>"
                            data-query="<?= strtolower($escape(
                                $payment['invoice_number'] . ' ' . $payment['customer_name'] . ' '
                                . $payment['license_plate'] . ' ' . $payment['service_summary']
                            )) ?>"
                        >
                            <td>
                                <strong class="fd-plate-text"><?= $escape($payment['invoice_number']) ?></strong>
                                <span class="fd-cell-detail"><?= $escape($payment['payment_date']) ?></span>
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
                                    <?= $escape($paymentLabels[$payment['status']]) ?>
                                </span>
                            </td>
                            <td>
                                <button type="button" class="fd-button fd-button--small fd-button--secondary">View receipt</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
