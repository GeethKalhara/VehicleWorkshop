<?php
/**
 * Customer Forgot Password - Step 2: Verify OTP
 *
 * @var string $csrf
 * @var array<string, string> $assets
 * @var string|null $error
 * @var string|null $success
 * @var string $mobile
 * @var string $masked_mobile
 */

$masked = !empty($masked_mobile) ? $masked_mobile : (
    strlen($mobile) >= 10
        ? substr($mobile, 0, 3) . ' **** ' . substr($mobile, -4)
        : $mobile
);
?>

<!-- Step Indicator -->
<div class="auth-steps-bar" aria-label="Password reset progress">
    <div class="auth-step-item is-complete">
        <span class="auth-step-number">✓</span>
        <span class="auth-step-label">Mobile</span>
    </div>
    <div class="auth-step-line is-complete"></div>
    <div class="auth-step-item is-active">
        <span class="auth-step-number">2</span>
        <span class="auth-step-label">Verify</span>
    </div>
    <div class="auth-step-line"></div>
    <div class="auth-step-item">
        <span class="auth-step-number">3</span>
        <span class="auth-step-label">New Password</span>
    </div>
</div>

<h2 class="auth-form-heading">
    Verify Code
</h2>
<p class="auth-form-subheading">
    Enter the 6-digit code sent to <strong class="auth-highlight-phone"><?= htmlspecialchars($masked) ?></strong>
    <a href="/customer/forgot-password" class="auth-change-phone-link" title="Enter a different mobile number">Change</a>
</p>

<!-- Feedback Messages -->
<?php if (!empty($error)): ?>
    <div class="alert-error" role="alert">
        <svg class="w-5 h-5 text-red-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="font-medium"><?= htmlspecialchars($error) ?></span>
    </div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="alert-success" role="alert">
        <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="font-medium"><?= htmlspecialchars($success) ?></span>
    </div>
<?php endif; ?>

<!-- Step 2 Form -->
<form method="POST" action="/customer/verify-otp" class="auth-form" id="verify-otp-form">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
    <input type="hidden" name="mobile" value="<?= htmlspecialchars($mobile) ?>">
    <input type="hidden" name="otp" id="otp-full-value" value="">

    <!-- 6 Digit Input Grid -->
    <div class="form-group">
        <label class="auth-form-label" style="text-align: center; display: block;">
            6-Digit Verification Code
        </label>
        <div class="otp-inputs-grid" id="otp-inputs-grid" data-otp-grid>
            <input type="text" class="otp-digit-box" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="one-time-code" data-index="0" autofocus aria-label="Digit 1">
            <input type="text" class="otp-digit-box" maxlength="1" inputmode="numeric" pattern="[0-9]" data-index="1" aria-label="Digit 2">
            <input type="text" class="otp-digit-box" maxlength="1" inputmode="numeric" pattern="[0-9]" data-index="2" aria-label="Digit 3">
            <input type="text" class="otp-digit-box" maxlength="1" inputmode="numeric" pattern="[0-9]" data-index="3" aria-label="Digit 4">
            <input type="text" class="otp-digit-box" maxlength="1" inputmode="numeric" pattern="[0-9]" data-index="4" aria-label="Digit 5">
            <input type="text" class="otp-digit-box" maxlength="1" inputmode="numeric" pattern="[0-9]" data-index="5" aria-label="Digit 6">
        </div>
        <p class="auth-field-hint" style="text-align: center;">You can type or paste the 6-digit code</p>
    </div>

    <!-- Cooldown Timer & Resend Button -->
    <div class="otp-resend-bar">
        <div class="otp-timer-box" id="otp-timer-box">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span id="otp-countdown-text">Resend code in <strong id="otp-timer-seconds">60s</strong></span>
        </div>

        <button
            type="button"
            id="btn-resend-otp"
            class="btn-resend-otp"
            data-mobile="<?= htmlspecialchars($mobile) ?>"
            data-csrf="<?= htmlspecialchars($csrf) ?>"
            hidden
        >
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <span>Resend OTP</span>
        </button>
    </div>

    <!-- Submit CTA Button -->
    <div style="padding-top: 0.5rem;">
        <button type="submit" id="submit-verify-btn" class="btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Verify & Proceed</span>
        </button>
    </div>

    <!-- Cancel / Back -->
    <div class="auth-switch-prompt">
        <p>
            Cancel and return to
            <a href="/customer/login" class="auth-switch-link">
                Sign In
            </a>
        </p>
    </div>
</form>
