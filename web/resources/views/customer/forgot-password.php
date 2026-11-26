<?php
/**
 * Customer Forgot Password - Step 1: Request OTP
 *
 * @var string $csrf
 * @var array<string, string> $assets
 * @var string|null $error
 * @var string|null $success
 * @var string $mobile
 */
?>

<!-- Step Indicator -->
<div class="auth-steps-bar" aria-label="Password reset progress">
    <div class="auth-step-item is-active">
        <span class="auth-step-number">1</span>
        <span class="auth-step-label">Mobile</span>
    </div>
    <div class="auth-step-line"></div>
    <div class="auth-step-item">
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
    Forgot Password?
</h2>
<p class="auth-form-subheading">
    Enter your registered mobile number and we'll send a 6-digit verification code to reset your password.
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

<!-- Step 1 Form -->
<form method="POST" action="/customer/forgot-password" class="auth-form" id="forgot-password-form">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">

    <div class="form-group">
        <label for="mobile" class="auth-form-label">
            Registered Mobile Number
        </label>
        <div class="input-with-icon-wrapper">
            <span class="input-leading-icon">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
            </span>
            <input
                type="tel"
                id="mobile"
                name="mobile"
                required
                autocomplete="tel"
                placeholder="07XXXXXXXX"
                pattern="07[0-9]{8}"
                title="Please enter a valid 10-digit Sri Lankan mobile number starting with 07"
                value="<?= htmlspecialchars($mobile) ?>"
                class="form-input form-input-with-icon"
                autofocus
            >
        </div>
        <p class="auth-field-hint">e.g. 0771234567 (10 digits)</p>
    </div>

    <!-- Submit CTA Button -->
    <div style="padding-top: 0.5rem;">
        <button type="submit" id="submit-forgot-btn" class="btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
            </svg>
            <span>Send Verification Code</span>
        </button>
    </div>

    <!-- Back to Sign In Link -->
    <div class="auth-switch-prompt">
        <p>
            Remember your password?
            <a href="/customer/login" class="auth-switch-link">
                Sign In
            </a>
        </p>
    </div>
</form>
