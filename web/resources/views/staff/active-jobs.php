<?php
/**
 * Vehicle workshop service job board.
 *
 * @var list<array{
 *     id: string, bay_number: string, license_province: string, license_number: string,
 *     vehicle_model: string, customer_name: string, technician_name: string,
 *     service_title: string, stage: 'New'|'In Progress'|'Pending'|'Completed',
 *     priority: 'Urgent'|'High'|'Medium'|'Low', diagnostic_note?: string, progress_percent: int,
 *     elapsed_time: string, estimated_completion: string, expected_date: string
 * }> $activeJobs
 */

$escape = static fn (string|int|float|null $value): string => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);
$columns = ['New', 'In Progress', 'Pending', 'Completed'];
$column_slugs = ['New' => 'new', 'In Progress' => 'in-progress', 'Pending' => 'pending', 'Completed' => 'completed'];
$format_date = static function (string $date): string {
    try {
        return (new DateTimeImmutable($date))->format('F j');
    } catch (Exception) {
        return $date;
    }
};
?>

<div class="fd-page service-board-page">
    <header class="service-board-header">
        <div>
            <p class="fd-eyebrow">Workshop</p>
            <h1 class="fd-page-title">Service Job Board</h1>
            <p class="fd-page-description">Plan and track vehicle service work across the workshop.</p>
        </div>
        <div class="fd-page-actions">
            <a href="/staff/dashboard?section=job-history" class="fd-button fd-button--secondary">View job history</a>
            <button type="button" class="fd-button fd-button--primary" id="jobs-add-service">
                <span aria-hidden="true">+</span>
                Add New Service Job
            </button>
        </div>
    </header>

    <section class="service-board-toolbar" aria-label="Job board filters">
        <label class="service-board-search">
            <span class="fd-visually-hidden">Search by vehicle, customer or job ID</span>
            <input type="search" id="jobs-search-filter" class="fd-filter-input" placeholder="Search vehicle, customer or Job ID">
        </label>
        <label>
            <span class="fd-visually-hidden">Filter by technician</span>
            <select id="jobs-technician-filter" class="service-board-filter">
                <option value="all">All technicians</option>
                <?php foreach (array_unique(array_column($activeJobs, 'technician_name')) as $technician): ?>
                    <option value="<?= $escape($technician) ?>"><?= $escape($technician) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            <span class="fd-visually-hidden">Filter by expected date</span>
            <input type="date" id="jobs-date-filter" class="service-board-filter" aria-label="Filter by expected date">
        </label>
    </section>

    <section class="service-kanban" id="jobs-cards-grid" aria-label="Service job board">
        <?php foreach ($columns as $column): ?>
            <?php
                $slug = $column_slugs[$column];
            $columnJobs = array_values(array_filter($activeJobs, static fn (array $job): bool => $job['stage'] === $column));
            ?>
            <section class="service-kanban-column service-kanban-column--<?= $slug ?>" data-column="<?= $slug ?>">
                <header class="service-kanban-header">
                    <div class="service-kanban-title">
                        <span class="service-kanban-dot" aria-hidden="true"></span>
                        <h2><?= $escape($column) ?></h2>
                        <span class="service-kanban-count" data-column-count="<?= $slug ?>"><?= count($columnJobs) ?></span>
                    </div>
                    <div class="service-kanban-actions">
                        <button type="button" class="service-kanban-menu" aria-label="<?= $escape($column) ?> options">•••</button>
                        <button type="button" class="service-kanban-add" aria-label="Add job to <?= $escape($column) ?>">+</button>
                    </div>
                </header>
                <div class="service-kanban-list" data-status="<?= $escape($column) ?>">
                    <?php foreach ($columnJobs as $job): ?>
                        <?php
                            $plate = $job['license_province'] . ' ' . $job['license_number'];
                        $expectedDateLabel = $format_date((string) $job['expected_date']);
                        $diagnosticNote = (string) ($job['diagnostic_note'] ?? '');
                        ?>
                        <article
                            class="service-job-card"
                            draggable="true"
                            data-job-id="<?= $escape($job['id']) ?>"
                            data-stage="<?= $escape($job['stage']) ?>"
                            data-technician="<?= $escape($job['technician_name']) ?>"
                            data-date="<?= $escape($job['expected_date']) ?>"
                            data-query="<?= strtolower($escape($job['id'] . ' ' . $plate . ' ' . $job['vehicle_model'] . ' ' . $job['customer_name'] . ' ' . $job['service_title'] . ' ' . $diagnosticNote)) ?>"
                        >
                            <div class="service-job-card-top">
                                <span class="service-job-card-label">Service job</span>
                                <button type="button" class="service-job-menu" aria-label="Actions for <?= $escape($job['id']) ?>">•••</button>
                            </div>
                            <h3><?= $escape($job['vehicle_model']) ?></h3>
                            <strong class="service-job-plate"><?= $escape($plate) ?></strong>
                            <?php if ($job['stage'] === 'New'): ?>
                                <p class="service-job-id"><?= $escape($job['id']) ?></p>
                            <?php else: ?>
                                <p class="service-job-id"><?= $escape($job['id']) ?> · <?= $escape($job['service_title']) ?></p>
                            <?php endif; ?>
                            <div class="service-job-person">
                                <span>Customer</span>
                                <strong><?= $escape($job['customer_name']) ?></strong>
                            </div>
                            <?php if ($job['stage'] !== 'New'): ?>
                                <div class="service-job-person">
                                    <span>Technician</span>
                                    <strong><?= $escape($job['technician_name']) ?></strong>
                                </div>
                            <?php endif; ?>
                            <?php if ($job['stage'] === 'New'): ?>
                                <div class="service-job-diagnostic">
                                    <span>Diagnostic note</span>
                                    <strong><?= $escape($diagnosticNote) ?></strong>
                                </div>
                            <?php endif; ?>
                            <div class="service-job-footer">
                                <span aria-hidden="true">▣</span>
                                <time datetime="<?= $escape($job['expected_date']) ?>"><?= $escape($expectedDateLabel) ?></time>
                            </div>
                        </article>
                    <?php endforeach; ?>
                    <div class="service-kanban-empty" aria-live="polite">No jobs match this view</div>
                </div>
            </section>
        <?php endforeach; ?>
    </section>
</div>
