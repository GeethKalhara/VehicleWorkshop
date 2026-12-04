<?php

declare(strict_types=1);

namespace Vwork\Web\Controllers;

use Vwork\Shared\Collections\IRegistry;
use Vwork\Web\Http\Request\Request;
use Vwork\Web\Http\Response\Response;

/**
 * Controller handling Front Desk Officer dashboard and operational sections.
 *
 * @phpstan-import-type StringMap from IController
 * @phpstan-type ArrivalItem array{
 *     id: int,
 *     time: string,
 *     slot: 'morning'|'afternoon'|'evening',
 *     status: 'Scheduled'|'Checked In'|'In Triage'|'Late',
 *     customer_name: string,
 *     customer_phone: string,
 *     customer_type: string,
 *     license_province: string,
 *     license_number: string,
 *     vehicle_model: string,
 *     service_description: string,
 *     assigned_bay: string
 * }
 * @phpstan-type ActiveJobItem array{
 *     id: string,
 *     bay_number: string,
 *     license_province: string,
 *     license_number: string,
 *     vehicle_model: string,
 *     customer_name: string,
 *     technician_name: string,
 *     service_title: string,
 *     stage: 'New'|'In Progress'|'Pending'|'Completed',
 *     priority: 'Urgent'|'High'|'Medium'|'Low',
 *     diagnostic_note?: string,
 *     expected_date: string,
 *     progress_percent: int,
 *     elapsed_time: string,
 *     estimated_completion: string
 * }
 * @phpstan-type PaymentItem array{
 *     id: string,
 *     invoice_number: string,
 *     customer_name: string,
 *     customer_phone: string,
 *     license_plate: string,
 *     service_summary: string,
 *     amount: int,
 *     status: 'Unpaid'|'Paid'|'Partially Paid',
 *     method: string,
 *     payment_date?: string,
 *     created_at: string
 * }
 * @phpstan-type CustomerItem array{
 *     id: int,
 *     name: string,
 *     phone: string,
 *     email: string,
 *     type: 'Individual'|'Corporate Fleet'|'VIP',
 *     vehicles: list<array{plate: string, model: string}>,
 *     total_visits: int,
 *     last_service_date: string
 * }
 */
final readonly class StaffDashboardController extends ControllerBase
{
    public function __construct(IRegistry $registry)
    {
        parent::__construct($registry);
    }

    /**
     * Renders one Front Desk section (Intake, Active Jobs, Payments, or Customers).
     *
     * @param StringMap $attr
     */
    #[ControllerAction]
    public function dashboard(Request $req, array $attr): Response
    {
        $section = $this->getField($req->query, 'section', 'intake');
        if (!in_array($section, ['intake', 'active-jobs', 'job-history', 'payments', 'payment-history', 'customers', 'profile'], true)) {
            $section = 'intake';
        }

        $staffUser = [
            'name'  => 'Dilshan Perera',
            'role'  => 'Front Desk Officer',
            'desk'  => 'Desk 01 — Reception & Triage',
            'phone' => '+94 77 987 6543',
        ];

        /** @var list<ArrivalItem> $arrivals */
        $arrivals = [
            [
                'id'                  => 1,
                'time'                => '08:30 AM',
                'slot'                => 'morning',
                'status'              => 'Checked In',
                'customer_name'       => 'Kamal Perera',
                'customer_phone'      => '+94 77 123 4567',
                'customer_type'       => 'Regular Client',
                'license_province'    => 'WP',
                'license_number'      => 'CAK-9021',
                'vehicle_model'       => 'Honda Vezel RU1',
                'service_description' => 'Periodic 40,000 km Service + Brake Inspection',
                'assigned_bay'        => 'Bay 01',
            ],
            [
                'id'                  => 2,
                'time'                => '09:00 AM',
                'slot'                => 'morning',
                'status'              => 'Scheduled',
                'customer_name'       => 'Dilani Wickramasinghe',
                'customer_phone'      => '+94 71 888 2345',
                'customer_type'       => 'Fleet Client • Dialog Axiata',
                'license_province'    => 'WP',
                'license_number'      => 'CAB-4321',
                'vehicle_model'       => 'Toyota Land Cruiser Prado',
                'service_description' => 'Full Diagnostic Scan & Transmission Fluid Replacement',
                'assigned_bay'        => 'Bay 03',
            ],
            [
                'id'                  => 3,
                'time'                => '09:15 AM',
                'slot'                => 'morning',
                'status'              => 'Scheduled',
                'customer_name'       => 'Sunil Rathnayake',
                'customer_phone'      => '+94 75 442 1190',
                'customer_type'       => 'First Time Customer',
                'license_province'    => 'WP',
                'license_number'      => 'BBD-7714',
                'vehicle_model'       => 'Nissan X-Trail T32',
                'service_description' => 'Suspension Knock Noise Inspection & Wheel Alignment',
                'assigned_bay'        => 'Bay 02',
            ],
            [
                'id'                  => 4,
                'time'                => '09:45 AM',
                'slot'                => 'morning',
                'status'              => 'In Triage',
                'customer_name'       => 'Niroshan Fernando',
                'customer_phone'      => '+94 77 345 6789',
                'customer_type'       => 'VIP Client',
                'license_province'    => 'CP',
                'license_number'      => 'KAA-1205',
                'vehicle_model'       => 'BMW 520d G30',
                'service_description' => 'Annual Inspection, Oil & Filter Change, AC Sanitization',
                'assigned_bay'        => 'Bay 04',
            ],
            [
                'id'                  => 5,
                'time'                => '10:30 AM',
                'slot'                => 'morning',
                'status'              => 'Scheduled',
                'customer_name'       => 'Anura Senanayake',
                'customer_phone'      => '+94 70 567 8901',
                'customer_type'       => 'Regular Client',
                'license_province'    => 'WP',
                'license_number'      => 'CBC-5544',
                'vehicle_model'       => 'Toyota Premio 260',
                'service_description' => 'Front Brake Pads & Rotor Skimming',
                'assigned_bay'        => 'Bay 01',
            ],
            [
                'id'                  => 6,
                'time'                => '11:15 AM',
                'slot'                => 'morning',
                'status'              => 'Late',
                'customer_name'       => 'Ruwan Dissanayake',
                'customer_phone'      => '+94 76 991 2233',
                'customer_type'       => 'Corporate Fleet',
                'license_province'    => 'WP',
                'license_number'      => 'CAR-8090',
                'vehicle_model'       => 'Mitsubishi Montero Sport',
                'service_description' => 'Differential Fluid Service & Underbody Coating Inspection',
                'assigned_bay'        => 'Bay 05',
            ],
            [
                'id'                  => 7,
                'time'                => '01:30 PM',
                'slot'                => 'afternoon',
                'status'              => 'Scheduled',
                'customer_name'       => 'Kavinda Jayasuriya',
                'customer_phone'      => '+94 72 333 4455',
                'customer_type'       => 'Regular Client',
                'license_province'    => 'SP',
                'license_number'      => 'BAC-3012',
                'vehicle_model'       => 'Suzuki Swift RS',
                'service_description' => 'Express Lube Service & 30-Point Safety Check',
                'assigned_bay'        => 'Bay 02',
            ],
            [
                'id'                  => 8,
                'time'                => '03:00 PM',
                'slot'                => 'afternoon',
                'status'              => 'Scheduled',
                'customer_name'       => 'Hashan Thilakaratne',
                'customer_phone'      => '+94 78 777 8899',
                'customer_type'       => 'Regular Client',
                'license_province'    => 'WP',
                'license_number'      => 'CBA-9910',
                'vehicle_model'       => 'Hyundai Tucson',
                'service_description' => 'Coolant Flush & Thermostat Replacement',
                'assigned_bay'        => 'Bay 06',
            ],
        ];

        /** @var list<ActiveJobItem> $activeJobs */
        $activeJobs = [
            [
                'id'                   => 'JOB-2026-0081',
                'bay_number'           => 'Bay 01',
                'license_province'     => 'WP',
                'license_number'       => 'CAK-9021',
                'vehicle_model'        => 'Honda Vezel RU1',
                'customer_name'        => 'Kamal Perera',
                'technician_name'      => 'Kasun Bandara',
                'service_title'        => '40,000 km Service & Brake System Overhaul',
                'stage'                => 'In Progress',
                'priority'             => 'Urgent',
                'expected_date'        => '2026-11-29',
                'progress_percent'     => 65,
                'elapsed_time'         => '1h 15m',
                'estimated_completion' => '11:00 AM',
            ],
            [
                'id'                   => 'JOB-2026-0082',
                'bay_number'           => 'Bay 02',
                'license_province'     => 'WP',
                'license_number'       => 'CBA-7892',
                'vehicle_model'        => 'Toyota Aqua G-Grade',
                'customer_name'        => 'Nimal Wickramasinghe',
                'technician_name'      => 'Sanjeewa Silva',
                'service_title'        => 'Hybrid Battery Fan Cleaning & Inverter Coolant',
                'stage'                => 'Pending',
                'priority'             => 'Medium',
                'expected_date'        => '2026-12-01',
                'progress_percent'     => 90,
                'elapsed_time'         => '2h 10m',
                'estimated_completion' => '10:15 AM',
            ],
            [
                'id'                   => 'JOB-2026-0083',
                'bay_number'           => 'Bay 03',
                'license_province'     => 'WP',
                'license_number'       => 'CAB-4321',
                'vehicle_model'        => 'Toyota Land Cruiser Prado',
                'customer_name'        => 'Dilani Wickramasinghe',
                'technician_name'      => 'Mahesh Chamara',
                'service_title'        => 'Full Transmission Fluid Flush & OBD Diagnosis',
                'stage'                => 'New',
                'priority'             => 'Low',
                'diagnostic_note'      => 'Transmission hesitation at low speed; inspect fluid condition and OBD fault codes.',
                'expected_date'        => '2026-11-30',
                'progress_percent'     => 10,
                'elapsed_time'         => '35m',
                'estimated_completion' => '12:30 PM',
            ],
            [
                'id'                   => 'JOB-2026-0084',
                'bay_number'           => 'Bay 04',
                'license_province'     => 'CP',
                'license_number'       => 'KAA-1205',
                'vehicle_model'        => 'BMW 520d G30',
                'customer_name'        => 'Niroshan Fernando',
                'technician_name'      => 'Pradeep Kumara',
                'service_title'        => 'Annual Inspection & Cabin Filter Service',
                'stage'                => 'In Progress',
                'priority'             => 'High',
                'expected_date'        => '2026-12-02',
                'progress_percent'     => 45,
                'elapsed_time'         => '45m',
                'estimated_completion' => '11:45 AM',
            ],
            [
                'id'                   => 'JOB-2026-0085',
                'bay_number'           => 'Bay 05',
                'license_province'     => 'WP',
                'license_number'       => 'CAD-8812',
                'vehicle_model'        => 'Mazda CX-5',
                'customer_name'        => 'Chaminda Vaas',
                'technician_name'      => 'Rohan Senanayake',
                'service_title'        => 'Engine Decarbonization & Throttle Body Cleaning',
                'stage'                => 'Completed',
                'priority'             => 'Low',
                'expected_date'        => '2026-11-29',
                'progress_percent'     => 100,
                'elapsed_time'         => '3h 05m',
                'estimated_completion' => '09:45 AM (Done)',
            ],
            [
                'id' => 'JOB-2026-0086', 'bay_number' => 'Bay 06',
                'license_province' => 'WP', 'license_number' => 'CBB-4028',
                'vehicle_model' => 'Suzuki Swift RS', 'customer_name' => 'Saman Priyantha',
                'technician_name' => 'Kasun Bandara', 'service_title' => 'Wheel Alignment & Suspension Inspection',
                'stage' => 'New', 'priority' => 'High', 'diagnostic_note' => 'Customer reports uneven steering and vibration between 60–80 km/h.', 'expected_date' => '2026-12-03',
                'progress_percent' => 10, 'elapsed_time' => '10m', 'estimated_completion' => '03:00 PM',
            ],
            [
                'id' => 'JOB-2026-0087', 'bay_number' => 'Bay 02',
                'license_province' => 'SP', 'license_number' => 'BAD-7712',
                'vehicle_model' => 'Nissan Leaf ZE1', 'customer_name' => 'Dilhani Karunaratne',
                'technician_name' => 'Sanjeewa Silva', 'service_title' => 'Battery Health & Charging Diagnostic',
                'stage' => 'New', 'priority' => 'Urgent', 'diagnostic_note' => 'Battery range has dropped; check cell health and charging system diagnostics.', 'expected_date' => '2026-11-30',
                'progress_percent' => 10, 'elapsed_time' => '20m', 'estimated_completion' => '01:15 PM',
            ],
            [
                'id' => 'JOB-2026-0088', 'bay_number' => 'Bay 01',
                'license_province' => 'WP', 'license_number' => 'CAA-5521',
                'vehicle_model' => 'Toyota Premio 260', 'customer_name' => 'Hashan Thilakaratne',
                'technician_name' => 'Mahesh Chamara', 'service_title' => 'Brake Fluid Flush & Rotor Inspection',
                'stage' => 'In Progress', 'priority' => 'Medium', 'expected_date' => '2026-12-01',
                'progress_percent' => 55, 'elapsed_time' => '1h 05m', 'estimated_completion' => '12:15 PM',
            ],
            [
                'id' => 'JOB-2026-0089', 'bay_number' => 'Bay 05',
                'license_province' => 'CP', 'license_number' => 'KAC-1184',
                'vehicle_model' => 'Hyundai Tucson NX4', 'customer_name' => 'Ruwan Dissanayake',
                'technician_name' => 'Pradeep Kumara', 'service_title' => 'Coolant Leak Repair',
                'stage' => 'Pending', 'priority' => 'Urgent', 'expected_date' => '2026-12-04',
                'progress_percent' => 35, 'elapsed_time' => '2h 20m', 'estimated_completion' => 'Awaiting approval',
            ],
            [
                'id' => 'JOB-2026-0090', 'bay_number' => 'Bay 03',
                'license_province' => 'WP', 'license_number' => 'CAF-6630',
                'vehicle_model' => 'Honda Civic FC', 'customer_name' => 'Kavinda Jayasuriya',
                'technician_name' => 'Rohan Senanayake', 'service_title' => 'Air Conditioning Compressor Replacement',
                'stage' => 'Completed', 'priority' => 'Low', 'expected_date' => '2026-11-29',
                'progress_percent' => 100, 'elapsed_time' => '4h 10m', 'estimated_completion' => '11:20 AM (Done)',
            ],
        ];

        /** @var list<PaymentItem> $payments */
        $payments = [
            [
                'id'              => 'INV-2026-0140',
                'invoice_number'  => 'INV-2026-0140',
                'customer_name'   => 'Chaminda Vaas',
                'customer_phone'  => '+94 77 444 5566',
                'license_plate'   => 'WP CAD-8812',
                'service_summary' => 'Engine Decarbonization & Clean',
                'amount'          => 38500,
                'status'          => 'Unpaid',
                'method'          => 'Pending Counter Settlement',
                'created_at'      => 'Today, 09:45 AM',
            ],
            [
                'id'              => 'INV-2026-0139',
                'invoice_number'  => 'INV-2026-0139',
                'customer_name'   => 'Saman Priyantha',
                'customer_phone'  => '+94 71 222 3344',
                'license_plate'   => 'WP CAA-5521',
                'service_summary' => 'Oil Filter & Synthetic Lubricant',
                'amount'          => 22400,
                'status'          => 'Paid',
                'method'          => 'Credit Card (Visa)',
                'payment_date'    => '2026-11-29',
                'created_at'      => 'Today, 09:10 AM',
            ],
            [
                'id'              => 'INV-2026-0138',
                'invoice_number'  => 'INV-2026-0138',
                'customer_name'   => 'Dilhani Karunaratne',
                'customer_phone'  => '+94 76 111 9900',
                'license_plate'   => 'WP CAG-1102',
                'service_summary' => 'Front Shock Absorber Pair Replacement',
                'amount'          => 64200,
                'status'          => 'Partially Paid',
                'method'          => 'Advance LKR 30,000 via Cash',
                'payment_date'    => '2026-11-29',
                'created_at'      => 'Today, 08:45 AM',
            ],
            [
                'id'              => 'INV-2026-0137',
                'invoice_number'  => 'INV-2026-0137',
                'customer_name'   => 'Dialog Axiata Fleet Ops',
                'customer_phone'  => '+94 11 710 0000',
                'license_plate'   => 'WP CAB-4321',
                'service_summary' => 'Pre-Service Diagnostic Authorization',
                'amount'          => 15000,
                'status'          => 'Paid',
                'method'          => 'Corporate Purchase Order (PO)',
                'payment_date'    => '2026-11-28',
                'created_at'      => 'Yesterday, 04:30 PM',
            ],
        ];

        /** @var list<CustomerItem> $customers */
        $customers = [
            [
                'id'                => 101,
                'name'              => 'Kamal Perera',
                'phone'             => '+94 77 123 4567',
                'email'             => 'kamal.p@gmail.com',
                'type'              => 'Individual',
                'vehicles'          => [
                    ['plate' => 'WP CAK-9021', 'model' => 'Honda Vezel RU1'],
                    ['plate' => 'WP KW-4421', 'model' => 'Suzuki Alto 800'],
                ],
                'total_visits'      => 6,
                'last_service_date' => '2026-11-27',
            ],
            [
                'id'                => 102,
                'name'              => 'Dilani Wickramasinghe',
                'phone'             => '+94 71 888 2345',
                'email'             => 'dilani.w@dialog.lk',
                'type'              => 'Corporate Fleet',
                'vehicles'          => [
                    ['plate' => 'WP CAB-4321', 'model' => 'Toyota Land Cruiser Prado'],
                    ['plate' => 'WP CAD-1022', 'model' => 'Toyota Hilux Revo'],
                ],
                'total_visits'      => 14,
                'last_service_date' => '2026-10-18',
            ],
            [
                'id'                => 103,
                'name'              => 'Niroshan Fernando',
                'phone'             => '+94 77 345 6789',
                'email'             => 'niroshan@fernandogroup.lk',
                'type'              => 'VIP',
                'vehicles'          => [
                    ['plate' => 'CP KAA-1205', 'model' => 'BMW 520d G30'],
                    ['plate' => 'WP CBH-3390', 'model' => 'Mercedes-Benz C200'],
                ],
                'total_visits'      => 9,
                'last_service_date' => '2026-09-04',
            ],
            [
                'id'                => 104,
                'name'              => 'Sunil Rathnayake',
                'phone'             => '+94 75 442 1190',
                'email'             => 'sunil.rathnayake@outlook.com',
                'type'              => 'Individual',
                'vehicles'          => [
                    ['plate' => 'WP BBD-7714', 'model' => 'Nissan X-Trail T32'],
                ],
                'total_visits'      => 1,
                'last_service_date' => '2026-11-27',
            ],
        ];

        $jobHistory = array_values(array_filter(
            $activeJobs,
            static fn (array $job): bool => $job['stage'] === 'Completed'
        ));

        $paymentHistory = array_values(array_filter(
            $payments,
            static fn (array $payment): bool => $payment['status'] !== 'Unpaid'
        ));

        $stats = [
            'total_arrivals'     => count($arrivals),
            'checked_in_count'   => 1,
            'scheduled_count'    => 5,
            'active_jobs_count'  => count($activeJobs),
            'bay_utilization'    => '5 / 6 Bays',
            'pending_settlement' => 38500 + 64200,
            'total_collected'    => 22400 + 15000,
        ];

        $template = match ($section) {
            'active-jobs'     => 'staff/active-jobs',
            'job-history'     => 'staff/job-history',
            'payments'        => 'staff/payments',
            'payment-history' => 'staff/payment-history',
            'customers'       => 'staff/customers',
            'profile'         => 'staff/profile',
            default       => 'staff/intake',
        };

        $html = $this->view($req, $template, [
            'title'        => 'Front Desk — AutoCare Staff Portal',
            'active_route' => $section,
            'section'      => $section,
            'staffUser'    => $staffUser,
            'arrivals'     => $arrivals,
            'activeJobs'   => $activeJobs,
            'jobHistory'   => $jobHistory,
            'payments'     => $payments,
            'paymentHistory' => $paymentHistory,
            'customers'    => $customers,
            'stats'        => $stats,
        ], 'layouts/staff');

        return Response::single()->html($html);
    }

    /**
     * Renders the past check-in history page.
     *
     * @param StringMap $attr
     */
    #[ControllerAction]
    public function checkInHistory(Request $req, array $attr): Response
    {
        $staffUser = [
            'name'  => 'Dilshan Perera',
            'role'  => 'Front Desk Officer',
            'desk'  => 'Desk 01 — Reception & Triage',
            'phone' => '+94 77 987 6543',
        ];

        $checkIns = [
            ['date' => '2026-11-29', 'time' => '08:30 AM', 'customer_name' => 'Kamal Perera', 'license_plate' => 'WP CAK-9021', 'vehicle_model' => 'Honda Vezel RU1', 'checked_by' => 'Dilshan Perera', 'status' => 'Checked in'],
            ['date' => '2026-11-28', 'time' => '10:15 AM', 'customer_name' => 'Niroshan Fernando', 'license_plate' => 'CP KAA-1205', 'vehicle_model' => 'BMW 520d G30', 'checked_by' => 'Dilshan Perera', 'status' => 'Checked in'],
            ['date' => '2026-11-28', 'time' => '02:45 PM', 'customer_name' => 'Ruwan Dissanayake', 'license_plate' => 'WP CAR-8090', 'vehicle_model' => 'Mitsubishi Montero Sport', 'checked_by' => 'Tharindi Silva', 'status' => 'Checked in'],
            ['date' => '2026-11-27', 'time' => '09:20 AM', 'customer_name' => 'Sunil Rathnayake', 'license_plate' => 'WP BBD-7714', 'vehicle_model' => 'Nissan X-Trail T32', 'checked_by' => 'Dilshan Perera', 'status' => 'Checked in'],
            ['date' => '2026-11-26', 'time' => '11:40 AM', 'customer_name' => 'Dilani Wickramasinghe', 'license_plate' => 'WP CAB-4321', 'vehicle_model' => 'Toyota Land Cruiser Prado', 'checked_by' => 'Tharindi Silva', 'status' => 'Checked in'],
            ['date' => '2026-11-25', 'time' => '03:10 PM', 'customer_name' => 'Anura Senanayake', 'license_plate' => 'WP CBC-5544', 'vehicle_model' => 'Toyota Premio 260', 'checked_by' => 'Dilshan Perera', 'status' => 'Checked in'],
        ];

        $html = $this->view($req, 'staff/check-in-history', [
            'title'        => 'Check-in History — AutoCare Staff Portal',
            'active_route' => 'intake',
            'staffUser'    => $staffUser,
            'checkIns'     => $checkIns,
        ], 'layouts/staff');

        return Response::single()->html($html);
    }

    /**
     * @param array<string, string|list<string>> $data
     */
    private function getField(array $data, string $key, string $default = ''): string
    {
        $val = $data[$key] ?? $default;
        if (is_array($val)) {
            return (string) ($val[0] ?? $default);
        }

        return (string) $val;
    }
}
