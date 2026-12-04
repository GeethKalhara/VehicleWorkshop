<?php
/**
 * Staff Portal Shell Layout
 *
 * @var string $title
 * @var string $csrf
 * @var string $content
 * @var string $content_name
 * @var array<string, string> $assets
 * @var \Closure(string|false|null $href): string $renderStylesheet
 * @var \Closure(string|false|null $href, bool ...$flags): string $renderScript
 * @var string|null $active_route
 * @var array{name?: string, role?: string, desk?: string, phone?: string}|null $staffUser
 * @var list<array{
 *     id: int,
 *     title: string,
 *     message: string,
 *     type: 'success'|'info'|'warning',
 *     time_ago: string,
 *     is_read: bool
 * }>|null $notifications
 */

$__filename__ = 'layouts/' . basename(__FILE__, '.php');
$staff_name = $staffUser['name'] ?? 'Dilshan Perera';
$staff_role = $staffUser['role'] ?? 'Front Desk Officer';
$staff_initials = implode('', array_map(
    static fn (string $part): string => strtoupper(substr($part, 0, 1)),
    array_slice(explode(' ', trim($staff_name)), 0, 2),
));

$current_route = $active_route ?? 'intake';
$route_labels = [
    'intake'      => 'Intake',
    'active-jobs' => 'Workshop jobs',
    'job-history' => 'Workshop jobs',
    'payments'        => 'Payments',
    'payment-history' => 'Payments',
    'customers'   => 'Customers',
    'profile'     => 'Profile',
];
$current_route_label = $route_labels[$current_route] ?? 'Intake';

$staff_notifications = $notifications ?? [
    [
        'id'       => 1,
        'title'    => 'New Arrival Checked In',
        'message'  => 'Kamal Perera (WP CAK-9021) checked into Bay 01 for Periodic Service.',
        'type'     => 'success',
        'time_ago' => '5 mins ago',
        'is_read'  => false,
    ],
    [
        'id'       => 2,
        'title'    => 'Job Ready for Counter Settlement',
        'message'  => 'JOB-0085 (WP CAD-8812) finished quality wash. Invoice ready.',
        'type'     => 'info',
        'time_ago' => '15 mins ago',
        'is_read'  => false,
    ],
    [
        'id'       => 3,
        'title'    => 'Arrival Delayed',
        'message'  => 'Ruwan Dissanayake (WP CAR-8090) slot 11:15 AM marked late.',
        'type'     => 'warning',
        'time_ago' => '30 mins ago',
        'is_read'  => true,
    ],
];
$unread_count = count(array_filter($staff_notifications, static fn (array $n): bool => empty($n['is_read'])));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

    <?= $renderStylesheet($assets["css/$__filename__.css"] ?? null) ?>
    <?= $renderStylesheet($assets['css/staff/dashboard.css'] ?? null) ?>

    <?= $renderScript($assets["ts/$__filename__.ts"] ?? null) ?>
    <?= $renderScript($assets['ts/staff/dashboard.ts'] ?? null) ?>
</head>
<body class="staff-layout-body">
    <div class="staff-layout-wrapper">
        <!-- Mobile Drawer Backdrop -->
        <div id="staff-mobile-backdrop" class="staff-mobile-backdrop"></div>

        <!-- ======================================================== -->
        <!-- LEFT SIDEBAR: Dark Industrial Operations Nav             -->
        <!-- ======================================================== -->
        <aside id="staff-sidebar" class="staff-sidebar" aria-label="Staff Operations Navigation">
            <!-- Sidebar Header -->
            <div class="staff-sidebar-brand-header">
                <a href="/staff/dashboard?section=intake" class="staff-sidebar-brand">
                    <div class="staff-sidebar-logo-icon">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#ffffff" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div class="staff-sidebar-brand-meta">
                        <span class="staff-sidebar-brand-name">AutoCare</span>
                        <span class="staff-sidebar-brand-badge">FRONT DESK</span>
                    </div>
                </a>

                <!-- Mobile Close Button -->
                <button type="button" id="staff-sidebar-close" class="staff-sidebar-close" aria-label="Close sidebar">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Operations Navigation Links (4 core sections) -->
            <nav class="staff-sidebar-nav">
                <div class="staff-sidebar-section">
                    <span class="staff-sidebar-section-title">MENU</span>

                    <!-- 1. Intake -->
                    <a href="/staff/dashboard?section=intake" class="staff-nav-link <?= $current_route === 'intake' ? 'active' : '' ?>" data-section="intake">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        <span>Intake</span>
                    </a>

                    <!-- 2. Active Jobs -->
                    <a href="/staff/dashboard?section=active-jobs" class="staff-nav-link <?= in_array($current_route, ['active-jobs', 'job-history'], true) ? 'active' : '' ?>" data-section="active-jobs">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <span>Workshop jobs</span>
                    </a>

                    <!-- 3. Payments -->
                    <a href="/staff/dashboard?section=payments" class="staff-nav-link <?= in_array($current_route, ['payments', 'payment-history'], true) ? 'active' : '' ?>" data-section="payments">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                        <span>Payments</span>
                    </a>

                    <!-- 4. Customers & Vehicles -->
                    <a href="/staff/dashboard?section=customers" class="staff-nav-link <?= $current_route === 'customers' ? 'active' : '' ?>" data-section="customers">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>Customers</span>
                    </a>

                    <!-- 5. Profile -->
                    <a href="/staff/dashboard?section=profile" class="staff-nav-link <?= $current_route === 'profile' ? 'active' : '' ?>" data-section="profile">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 00-16 0M12 13a5 5 0 100-10 5 5 0 000 10z" />
                        </svg>
                        <span>Profile</span>
                    </a>
                </div>
            </nav>

            <!-- Sidebar User Profile Footer -->
            <div class="staff-sidebar-footer">
                <div class="staff-sidebar-avatar"><?= htmlspecialchars($staff_initials, ENT_QUOTES, 'UTF-8') ?></div>
                <div class="staff-sidebar-user-info">
                    <span class="staff-sidebar-user-name"><?= htmlspecialchars($staff_name, ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="staff-sidebar-user-role"><?= htmlspecialchars($staff_role, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </div>
        </aside>

        <!-- ======================================================== -->
        <!-- MAIN CONTENT AREA: Topbar + Dynamic Section Area         -->
        <!-- ======================================================== -->
        <div class="staff-main-area">
            <!-- Topbar Header -->
            <header class="staff-topbar">
                <div class="staff-topbar-left">
                    <button type="button" id="staff-sidebar-toggle" class="staff-sidebar-toggle" aria-label="Open sidebar">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div class="staff-breadcrumb">
                        <span class="staff-breadcrumb-active" id="topbar-section-title"><?= htmlspecialchars($current_route_label, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>

                <!-- Center Quick Search -->
                <div class="staff-topbar-center">
                    <div class="staff-search-box">
                        <svg class="staff-search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input
                            type="search"
                            id="staff-global-search"
                            class="staff-search-input"
                            placeholder="Search this page"
                            aria-label="Global search"
                        >
                    </div>
                </div>

                <!-- Notifications and sign out -->
                <div class="staff-topbar-right">
                    <!-- Notification Bell Popover -->
                    <div class="staff-notif-wrapper">
                        <button type="button" id="staff-notif-btn" class="staff-icon-btn" aria-label="Notifications" aria-expanded="false">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <?php if ($unread_count > 0): ?>
                                <span class="staff-notif-badge"><?= $unread_count ?></span>
                            <?php endif; ?>
                        </button>

                        <!-- Notification Dropdown -->
                        <div id="staff-notif-dropdown" class="staff-notif-dropdown" hidden>
                            <div class="staff-notif-header">
                                <span class="staff-notif-title">Updates</span>
                                <span class="staff-notif-count"><?= $unread_count ?> unread</span>
                            </div>
                            <ul class="staff-notif-list">
                                <?php foreach ($staff_notifications as $notif): ?>
                                    <li class="staff-notif-item <?= $notif['is_read'] ? 'is-read' : 'is-unread' ?>">
                                        <div class="staff-notif-dot staff-notif-dot--<?= $notif['type'] ?>"></div>
                                        <div class="staff-notif-content">
                                            <p class="staff-notif-item-title"><?= htmlspecialchars($notif['title'], ENT_QUOTES, 'UTF-8') ?></p>
                                            <p class="staff-notif-item-msg"><?= htmlspecialchars($notif['message'], ENT_QUOTES, 'UTF-8') ?></p>
                                            <span class="staff-notif-item-time"><?= htmlspecialchars($notif['time_ago'], ENT_QUOTES, 'UTF-8') ?></span>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>

                    <!-- User Pill & Logout -->
                    <div class="staff-user-menu">
                        <button type="button" id="staff-logout-open-btn" class="staff-logout-btn" title="Sign out">
                            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span class="staff-logout-label">Sign Out</span>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Main Page Content Body -->
            <main class="staff-content-container">
                <?= $content ?>
            </main>
        </div>
    </div>

    <!-- Centered Logout Confirmation Modal -->
    <div id="staff-logout-modal" class="staff-modal-backdrop" hidden>
        <div class="staff-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="staff-logout-modal-title">
            <div class="staff-modal-icon staff-modal-icon--warning">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h3 id="staff-logout-modal-title" class="staff-modal-title">Sign out?</h3>
            <p class="staff-modal-desc">
                Are you sure you want to sign out?
            </p>
            <div class="staff-modal-actions">
                <button type="button" id="staff-logout-cancel-btn" class="staff-btn staff-btn--outline">
                    Stay signed in
                </button>
                <a href="/staff/login" class="staff-btn staff-btn--danger">
                    Sign out
                </a>
            </div>
        </div>
    </div>
</body>
</html>
