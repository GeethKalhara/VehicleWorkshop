<?php
/**
 * Staff profile and account settings.
 *
 * @var array{name: string, role: string, desk: string, phone: string, email: string, address: string} $staffUser
 */

$escape = static fn (string|null $value): string => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);
?>

<div class="fd-page staff-profile-page">
    <header class="fd-page-heading">
        <div>
            <p class="fd-eyebrow">Account</p>
            <h1 class="fd-page-title">Profile</h1>
            <p class="fd-page-description">Manage your personal and account information.</p>
        </div>
    </header>

    <div class="staff-profile-grid">
        <aside class="staff-profile-summary" aria-label="Staff profile summary">
            <div class="staff-profile-avatar" aria-hidden="true">
                <?= $escape(strtoupper(substr($staffUser['name'], 0, 1))) ?>
            </div>
            <h2><?= $escape($staffUser['name']) ?></h2>
            <p><?= $escape($staffUser['role']) ?></p>
            <span class="staff-profile-status"><span aria-hidden="true"></span>Active</span>
        </aside>

        <div class="staff-profile-content">
            <section class="fd-card staff-profile-section">
                <header class="fd-card-header">
                    <div>
                        <h2 class="fd-card-title">Personal details</h2>
                        <p class="fd-card-description">Update your contact information.</p>
                    </div>
                </header>
                <form id="staff-profile-form" class="staff-profile-form">
                    <div class="staff-profile-form-grid">
                        <label class="staff-profile-field">
                            <span>Full name</span>
                            <input type="text" name="name" value="<?= $escape($staffUser['name']) ?>" required class="staff-input">
                        </label>
                        <label class="staff-profile-field">
                            <span>Email address</span>
                            <input type="email" name="email" value="<?= $escape($staffUser['email']) ?>" required class="staff-input">
                        </label>
                        <label class="staff-profile-field">
                            <span>Mobile number</span>
                            <input type="tel" name="phone" value="<?= $escape($staffUser['phone']) ?>" required class="staff-input">
                        </label>
                        <label class="staff-profile-field staff-profile-field--full">
                            <span>Address</span>
                            <textarea name="address" rows="3" required class="staff-input"><?= $escape($staffUser['address']) ?></textarea>
                        </label>
                    </div>
                    <div class="staff-profile-actions">
                        <button type="submit" class="fd-button fd-button--primary">Save changes</button>
                    </div>
                </form>
            </section>

            <section class="fd-card staff-profile-section">
                <header class="fd-card-header">
                    <div>
                        <h2 class="fd-card-title">Change password</h2>
                        <p class="fd-card-description">Use a strong password to protect your account.</p>
                    </div>
                </header>
                <form id="staff-password-form" class="staff-profile-form">
                    <div class="staff-profile-form-grid">
                        <label class="staff-profile-field staff-profile-field--full">
                            <span>Current password</span>
                            <input type="password" id="staff-current-password" required autocomplete="current-password" class="staff-input">
                        </label>
                        <label class="staff-profile-field">
                            <span>New password</span>
                            <input type="password" id="staff-new-password" required minlength="8" autocomplete="new-password" class="staff-input">
                        </label>
                        <label class="staff-profile-field">
                            <span>Confirm new password</span>
                            <input type="password" id="staff-confirm-password" required minlength="8" autocomplete="new-password" class="staff-input">
                        </label>
                    </div>
                    <p class="staff-profile-form-message" id="staff-password-message" aria-live="polite"></p>
                    <div class="staff-profile-actions">
                        <button type="submit" class="fd-button fd-button--secondary">Change password</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>
