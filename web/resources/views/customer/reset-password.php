<?php
/**
 * Customer Forgot Password - Step 3: Set New Password
 *
 * @var string $csrf
 * @var array<string, string> $assets
 * @var string|null $error
 * @var string|null $success
 * @var string $mobile
 * @var string $token
 */
?>

<!-- Step Indicator -->
<div class="auth-steps-bar" aria-label="Password reset progress">
    <div class="auth-step-item is-complete">
        <span class="auth-step-number">✓</span>
        <span class="auth-step-label">Mobile</span>
    </div>
    <div class="auth-step-line is-complete"></div>
    <div class="auth-step-item is-complete">
        <span class="auth-step-number">✓</span>
        <span class="auth-step-label">Verify</span>
    </div>
    <div class="auth-step-line is-complete"></div>
    <div class="auth-step-item is-active">
        <span class="auth-step-number">3</span>
        <span class="auth-step-label">New Password</span>
    </div>
</div>

<h2 class="auth-form-heading">
    Set New Password
</h2>
<p class="auth-form-subheading">
    Your mobile number has been verified. Choose a secure new password for your account.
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

<!-- Step 3 Form -->
<form method="POST" action="/customer/reset-password" class="auth-form" id="reset-password-form">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
    <input type="hidden" name="mobile" value="<?= htmlspecialchars($mobile) ?>">
    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

    <!-- New Password -->
    <div class="form-group">
        <label for="password" class="auth-form-label">
            New Password
        </label>
        <div class="input-password-wrapper">
            <input
                type="password"
                id="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="At least 8 characters"
                minlength="8"
                class="form-input-password"
                autofocus
            >
            <button
                type="button"
                id="toggle-password"
                aria-label="Toggle password visibility"
                class="btn-password-toggle"
            >
                <svg id="eye-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <svg id="eye-off-icon" class="hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                </svg>
            </button>
        </div>

        <!-- Password Strength / Requirements Checklist -->
        <div class="password-requirements" id="password-requirements">
            <span class="password-req-item" id="req-length">
                <span class="req-icon">○</span> 8+ characters
            </span>
            <span class="password-req-item" id="req-letter-number">
                <span class="req-icon">○</span> Letters & numbers
            </span>
        </div>
    </div>

    <!-- Confirm Password -->
    <div class="form-group">
        <label for="password_confirmation" class="auth-form-label">
            Confirm New Password
        </label>
        <div class="input-password-wrapper">
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Re-enter new password"
                minlength="8"
                class="form-input-password"
            >
            <button
                type="button"
                id="toggle-confirm-password"
                aria-label="Toggle confirm password visibility"
                class="btn-password-toggle"
            >
                <svg id="confirm-eye-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <svg id="confirm-eye-off-icon" class="hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                </svg>
            </button>
        </div>
        <div id="password-match-status" class="password-match-hint"></div>
    </div>

    <!-- Submit CTA Button -->
    <div style="padding-top: 0.5rem;">
        <button type="submit" id="submit-reset-btn" class="btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span>Reset Password & Sign In</span>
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
