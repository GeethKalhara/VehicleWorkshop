<?php
/**
 * Staff Portal Sign In View (Clean white frame)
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
                <h1 class="staff-login-title">Staff Portal</h1>
                <p class="staff-login-subtitle">Sign in to access your workshop workspace</p>
            </header>

            <?php if (!empty($errorMessage)): ?>
                <div class="staff-alert staff-alert-error" role="alert">
                    <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/staff/login" class="staff-form" id="staff-login-form">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">

                <div class="staff-form-group">
                    <label for="mobile" class="staff-label">Mobile Number</label>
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

                <div class="staff-form-group">
                    <div class="staff-form-label-row">
                        <label for="password" class="staff-label">Password</label>
                        <a href="/staff/forgot-password" class="staff-forgot-link">Forgot password?</a>
                    </div>
                    <div class="staff-password-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter password"
                            class="staff-input"
                        >
                        <button
                            type="button"
                            id="toggle-password"
                            class="staff-btn-password-toggle"
                            aria-label="Toggle password visibility">
                            <svg id="eye-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg id="eye-off-icon" class="hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="staff-form-group">
                    <label class="staff-checkbox-wrap">
                        <input type="checkbox" name="remember" value="1">
                        <span>Keep session active on this terminal</span>
                    </label>
                </div>

                <button type="submit" id="submit-login-btn" class="staff-btn-submit">
                    Sign In to Staff Portal
                </button>

                <footer class="staff-switch-footer">
                    <span>Vehicle owner?</span>
                    <a href="/customer/login" class="staff-switch-link">Customer Sign In &rarr;</a>
                </footer>
            </form>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var toggleBtn = document.getElementById('toggle-password');
            var passwordInput = document.getElementById('password');
            var eyeIcon = document.getElementById('eye-icon');
            var eyeOffIcon = document.getElementById('eye-off-icon');

            if (toggleBtn && passwordInput && eyeIcon && eyeOffIcon) {
                toggleBtn.addEventListener('click', function() {
                    var isPassword = passwordInput.type === 'password';
                    passwordInput.type = isPassword ? 'text' : 'password';
                    eyeIcon.classList.toggle('hidden', isPassword);
                    eyeOffIcon.classList.toggle('hidden', !isPassword);
                });
            }
        });
    </script>
</body>
</html>
