<?php
/**
 * Staff Forgot Password View (Clean white frame)
 *
 * @var string $title
 * @var string $csrf
 * @var array<string, string> $assets
 * @var string|null $errorMessage
 * @var string $mobileValue
 * @var \Closure(string|false|null $href): string $renderStylesheet
 * @var \Closure(string|false|null $href, bool ...$flags): string $renderScript
 */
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?= $renderStylesheet($assets['css/staff/login.css'] ?? null) ?>
</head>
<body class="staff-auth-body">
    <main class="staff-login-container">
        <div class="staff-login-card">
            <header class="staff-login-header">
                <div class="staff-brand-row">
                    <div class="staff-brand-icon">VW</div>
                    <span class="staff-brand-name">AutoCare Workshop</span>
                </div>
                <h1 class="staff-login-title">Forgot Password</h1>
                <p class="staff-login-subtitle">Enter your registered staff mobile number to receive a verification code.</p>
            </header>

            <?php if (!empty($errorMessage)): ?>
                <div class="staff-alert staff-alert-error" role="alert">
                    <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/staff/forgot-password" class="staff-form" id="staff-forgot-form">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">

                <div class="staff-form-group">
                    <label for="mobile" class="staff-label">Registered Mobile Number</label>
                    <input
                        type="tel"
                        id="mobile"
                        name="mobile"
                        required
                        autocomplete="tel"
                        placeholder="07XXXXXXXX or +947XXXXXXXX"
                        value="<?= htmlspecialchars($mobileValue, ENT_QUOTES, 'UTF-8') ?>"
                        class="staff-input"
                    >
                </div>

                <button type="submit" id="submit-forgot-btn" class="staff-btn-submit">
                    Send Verification Code
                </button>

                <footer class="staff-switch-footer">
                    <span>Remember your password?</span>
                    <a href="/staff/login" class="staff-switch-link">Back to Staff Sign In &rarr;</a>
                </footer>
            </form>
        </div>
    </main>
</body>
</html>
