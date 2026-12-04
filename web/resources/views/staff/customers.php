<?php
/**
 * Customer and vehicle directory.
 *
 * @var list<array{
 *     id: int, name: string, phone: string, email: string,
 *     type: 'Individual'|'Corporate Fleet'|'VIP',
 *     vehicles: list<array{plate: string, model: string}>,
 *     total_visits: int, last_service_date: string
 * }> $customers
 */

$escape = static fn (string|int|float|null $value): string => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8',
);
$customer_type_labels = [
    'Individual' => 'Personal',
    'Corporate Fleet' => 'Fleet',
    'VIP' => 'VIP',
];
?>

<div class="fd-page">
    <header class="fd-page-heading">
        <div>
            <p class="fd-eyebrow">Front Desk</p>
            <h1 class="fd-page-title">Customers and vehicles</h1>
            <p class="fd-page-description">Find customer contact details and registered vehicles.</p>
        </div>
        <button type="button" class="fd-button fd-button--primary" id="btn-open-register-modal">
            <span aria-hidden="true">+</span>
            Add customer or vehicle
        </button>
    </header>

    <section class="fd-card">
        <header class="fd-card-header">
            <div>
                <h2 class="fd-card-title">Customer list <span class="fd-count-chip"><?= count($customers) ?></span></h2>
                <p class="fd-card-description">Search by name, contact or vehicle plate.</p>
            </div>
            <div class="fd-card-controls">
                <label class="fd-search-field">
                    <span class="fd-visually-hidden">Search customers</span>
                    <input type="search" id="customers-search-filter" class="fd-filter-input" placeholder="Search customers">
                </label>
                <label>
                    <span class="fd-visually-hidden">Filter by customer type</span>
                    <select id="customers-type-filter" class="fd-filter-select">
                        <option value="all">Any customer</option>
                        <option value="Individual">Personal</option>
                        <option value="Corporate Fleet">Fleet</option>
                        <option value="VIP">VIP</option>
                    </select>
                </label>
            </div>
        </header>
        <div class="fd-table-scroll-wrap">
            <table class="fd-data-table">
                <thead>
                    <tr>
                        <th scope="col">Customer</th>
                        <th scope="col">Contact</th>
                        <th scope="col">Type</th>
                        <th scope="col">Vehicles</th>
                        <th scope="col">Visits</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody id="customers-tbody">
                    <?php foreach ($customers as $customer): ?>
                        <tr
                            class="fd-table-row"
                            data-type="<?= $escape($customer['type']) ?>"
                            data-query="<?= strtolower($escape(
                                $customer['name'] . ' ' . $customer['phone'] . ' ' . $customer['email'] . ' '
                                . implode(' ', array_column($customer['vehicles'], 'plate'))
                            )) ?>"
                        >
                            <td>
                                <div class="fd-customer-profile-cell">
                                    <span class="fd-avatar-circle"><?= $escape(strtoupper(substr($customer['name'], 0, 1))) ?></span>
                                    <strong class="fd-cell-title"><?= $escape($customer['name']) ?></strong>
                                </div>
                            </td>
                            <td>
                                <strong class="fd-cell-title"><?= $escape($customer['phone']) ?></strong>
                                <span class="fd-cell-detail"><?= $escape($customer['email']) ?></span>
                            </td>
                            <td>
                                <span class="fd-status-pill"><?= $escape($customer_type_labels[$customer['type']]) ?></span>
                            </td>
                            <td>
                                <div class="fd-vehicles-list">
                                    <?php foreach ($customer['vehicles'] as $vehicle): ?>
                                        <span class="fd-vehicle-item">
                                            <strong><?= $escape($vehicle['plate']) ?></strong>
                                            <span><?= $escape($vehicle['model']) ?></span>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td>
                                <strong><?= $customer['total_visits'] ?></strong>
                                <span class="fd-cell-detail">Last visit <?= $escape($customer['last_service_date']) ?></span>
                            </td>
                            <td>
                                <button type="button" class="fd-button fd-button--small fd-button--secondary">View history</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<div id="modal-register-vehicle" class="staff-modal-backdrop" hidden>
    <div class="staff-modal-dialog fd-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="reg-modal-title">
        <header class="fd-modal-header">
            <div>
                <h2 id="reg-modal-title" class="staff-modal-title">Add customer or vehicle</h2>
                <p class="fd-card-description">Enter the customer and vehicle details.</p>
            </div>
            <button type="button" class="fd-modal-close" id="btn-close-register-modal" aria-label="Close">×</button>
        </header>
        <form id="form-add-customer" class="fd-modal-form">
            <div class="fd-form-grid">
                <div class="staff-form-group">
                    <label for="reg-customer-name" class="staff-label">Customer name</label>
                    <input type="text" id="reg-customer-name" required placeholder="e.g. Kasun Fernando" class="staff-input">
                </div>
                <div class="staff-form-group">
                    <label for="reg-customer-phone" class="staff-label">Mobile number</label>
                    <input type="tel" id="reg-customer-phone" required placeholder="07XXXXXXXX" class="staff-input">
                </div>
                <div class="staff-form-group">
                    <label for="reg-license-plate" class="staff-label">Number plate</label>
                    <input type="text" id="reg-license-plate" required placeholder="WP CAK-9021" class="staff-input">
                </div>
                <div class="staff-form-group">
                    <label for="reg-vehicle-model" class="staff-label">Vehicle make and model</label>
                    <input type="text" id="reg-vehicle-model" required placeholder="e.g. Honda Vezel RU1" class="staff-input">
                </div>
            </div>
            <div class="staff-form-group fd-form-full">
                <label for="reg-service-desc" class="staff-label">Vehicle notes</label>
                <textarea id="reg-service-desc" rows="2" placeholder="Add optional vehicle notes" class="staff-input"></textarea>
            </div>
            <div class="fd-modal-actions">
                <button type="button" class="fd-button fd-button--secondary" id="btn-cancel-register-modal">Cancel</button>
                <button type="submit" class="fd-button fd-button--primary">Add customer</button>
            </div>
        </form>
    </div>
</div>
