<?php
/**
 * Completed vehicle service job history.
 *
 * @var list<array{
 *     id: string, bay_number: string, license_province: string, license_number: string,
 *     vehicle_model: string, customer_name: string, technician_name: string,
 *     service_title: string, stage: 'Completed', progress_percent: int,
 *     elapsed_time: string, estimated_completion: string, expected_date: string
 * }> $jobHistory
 */

$escape = static fn (string|int|float|null $value): string => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);
$formatDate = static function (string $date): string {
    try {
        return (new DateTimeImmutable($date))->format('F j, Y');
    } catch (Exception) {
        return $date;
    }
};
?>

<div class="fd-page">
    <header class="fd-page-heading">
        <div>
            <p class="fd-eyebrow">Workshop</p>
            <h1 class="fd-page-title">Job history</h1>
            <p class="fd-page-description">Review completed vehicle service jobs.</p>
        </div>
        <a href="/staff/dashboard?section=active-jobs" class="fd-button fd-button--secondary">Back to job board</a>
    </header>

    <section class="fd-card">
        <header class="fd-card-header">
            <div>
                <h2 class="fd-card-title">Completed jobs <span class="fd-count-chip" id="job-history-visible-count"><?= count($jobHistory) ?></span></h2>
                <p class="fd-card-description">Search jobs or filter by completion date.</p>
            </div>
            <div class="fd-card-controls">
                <label class="fd-search-field">
                    <span class="fd-visually-hidden">Search job history</span>
                    <input type="search" id="job-history-search" class="fd-filter-input" placeholder="Search job, vehicle or customer">
                </label>
                <label>
                    <span class="fd-visually-hidden">From date</span>
                    <input type="date" id="job-history-date-from" class="fd-filter-select" aria-label="From date">
                </label>
                <label>
                    <span class="fd-visually-hidden">To date</span>
                    <input type="date" id="job-history-date-to" class="fd-filter-select" aria-label="To date">
                </label>
            </div>
        </header>

        <div class="fd-table-scroll-wrap">
            <table class="fd-data-table">
                <thead>
                    <tr>
                        <th scope="col">Job</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Vehicle</th>
                        <th scope="col">Service</th>
                        <th scope="col">Technician</th>
                        <th scope="col">Completed</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody id="job-history-tbody">
                    <?php foreach ($jobHistory as $job): ?>
                        <?php
                            $plate = $job['license_province'] . ' ' . $job['license_number'];
                        ?>
                        <tr
                            class="fd-table-row"
                            data-date="<?= $escape($job['expected_date']) ?>"
                            data-query="<?= strtolower($escape(
                                $job['id'] . ' ' . $plate . ' ' . $job['vehicle_model'] . ' '
                                . $job['customer_name'] . ' ' . $job['service_title'] . ' ' . $job['technician_name']
                            )) ?>"
                        >
                            <td>
                                <strong class="fd-plate-text"><?= $escape($job['id']) ?></strong>
                                <span class="fd-cell-detail"><?= $escape($job['bay_number']) ?></span>
                            </td>
                            <td><strong class="fd-cell-title"><?= $escape($job['customer_name']) ?></strong></td>
                            <td>
                                <strong class="fd-plate-text"><?= $escape($plate) ?></strong>
                                <span class="fd-cell-detail"><?= $escape($job['vehicle_model']) ?></span>
                            </td>
                            <td><span class="fd-cell-title"><?= $escape($job['service_title']) ?></span></td>
                            <td><strong class="fd-cell-title"><?= $escape($job['technician_name']) ?></strong></td>
                            <td>
                                <strong><?= $escape($formatDate($job['expected_date'])) ?></strong>
                                <span class="fd-cell-detail"><?= $escape($job['estimated_completion']) ?></span>
                            </td>
                            <td>
                                <button type="button" class="fd-button fd-button--small fd-button--secondary">View details</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
