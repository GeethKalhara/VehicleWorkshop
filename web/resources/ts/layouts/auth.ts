import { initCarBackgroundAnimation } from "@/shared/background";
import { initPasswordToggle } from "@/shared/password-toggle";

/**
 * Handles confirmation password visibility toggle
 */
function initConfirmPasswordToggle(): void {
   const toggleBtn = document.getElementById('toggle-confirm-password');
   const passwordInput = document.getElementById('password_confirmation') as HTMLInputElement | null;
   const eyeIcon = document.getElementById('confirm-eye-icon');
   const eyeOffIcon = document.getElementById('confirm-eye-off-icon');

   if (toggleBtn && passwordInput && eyeIcon && eyeOffIcon) {
      const setPasswordVisibility = (isVisible: boolean): void => {
         passwordInput.type = isVisible ? 'text' : 'password';
         eyeIcon.classList.toggle('hidden', isVisible);
         eyeOffIcon.classList.toggle('hidden', !isVisible);
      };

      toggleBtn.addEventListener('click', () => {
         setPasswordVisibility(passwordInput.type === 'password');
      });

      passwordInput.parentElement?.addEventListener('mouseleave', () => {
         setPasswordVisibility(false);
      });
   }
}

/**
 * 6-digit OTP input grid interaction (auto-jump, backspace, paste)
 */
function initOtpInputs(): void {
   const grid = document.getElementById('otp-inputs-grid');
   const hiddenFullOtp = document.getElementById('otp-full-value') as HTMLInputElement | null;
   if (!grid || !hiddenFullOtp) return;

   const boxes = Array.from(grid.querySelectorAll<HTMLInputElement>('.otp-digit-box'));
   if (boxes.length === 0) return;

   const syncHiddenValue = (): void => {
      const fullCode = boxes.map((box) => box.value).join('');
      hiddenFullOtp.value = fullCode;
   };

   boxes.forEach((box, index) => {
      box.addEventListener('input', (e: Event) => {
         const inputEvent = e as InputEvent;
         const val = box.value.replace(/[^0-9]/g, '');
         box.value = val ? (val[val.length - 1] ?? '') : '';

         box.classList.toggle('is-filled', box.value !== '');

         syncHiddenValue();

         // Auto-advance to next box if digit entered
         if (box.value && index < boxes.length - 1 && inputEvent.inputType !== 'deleteContentBackward') {
            boxes[index + 1]?.focus();
            boxes[index + 1]?.select();
         }
      });

      box.addEventListener('keydown', (e: KeyboardEvent) => {
         if (e.key === 'Backspace') {
            if (!box.value && index > 0) {
               boxes[index - 1]?.focus();
               boxes[index - 1]?.select();
            } else {
               box.value = '';
               box.classList.remove('is-filled');
               syncHiddenValue();
            }
         } else if (e.key === 'ArrowLeft' && index > 0) {
            boxes[index - 1]?.focus();
         } else if (e.key === 'ArrowRight' && index < boxes.length - 1) {
            boxes[index + 1]?.focus();
         }
      });

      box.addEventListener('paste', (e: ClipboardEvent) => {
         e.preventDefault();
         const pasted = e.clipboardData?.getData('text') ?? '';
         const digits = pasted.replace(/[^0-9]/g, '').slice(0, boxes.length);

         digits.split('').forEach((digit, i) => {
            if (boxes[i]) {
               boxes[i].value = digit;
               boxes[i].classList.add('is-filled');
            }
         });

         syncHiddenValue();

         const nextFocusIndex = Math.min(digits.length, boxes.length - 1);
         boxes[nextFocusIndex]?.focus();
      });
   });
}

/**
 * OTP Resend countdown timer and resend AJAX trigger
 */
function initOtpTimer(): void {
   const timerBox = document.getElementById('otp-timer-box');
   const secondsEl = document.getElementById('otp-timer-seconds');
   const resendBtn = document.getElementById('btn-resend-otp') as HTMLButtonElement | null;
   if (!timerBox || !secondsEl || !resendBtn) return;

   let countdown = 60;
   let intervalId: ReturnType<typeof setInterval> | null = null;

   const startTimer = (): void => {
      countdown = 60;
      secondsEl.textContent = `${countdown}s`;
      timerBox.removeAttribute('hidden');
      resendBtn.setAttribute('hidden', '');
      resendBtn.disabled = true;

      if (intervalId) clearInterval(intervalId);

      intervalId = setInterval(() => {
         countdown--;
         secondsEl.textContent = `${countdown}s`;

         if (countdown <= 0) {
            if (intervalId) clearInterval(intervalId);
            timerBox.setAttribute('hidden', '');
            resendBtn.removeAttribute('hidden');
            resendBtn.disabled = false;
         }
      }, 1000);
   };

   startTimer();

   resendBtn.addEventListener('click', async () => {
      const mobile = resendBtn.dataset.mobile ?? '';
      const csrf = resendBtn.dataset.csrf ?? '';

      resendBtn.disabled = true;

      try {
         const res = await fetch('/customer/resend-otp', {
            method: 'POST',
            headers: {
               'Content-Type': 'application/json',
               'X-CSRF-Token': csrf,
            },
            body: JSON.stringify({ mobile, _csrf: csrf }),
         });

         if (res.ok) {
            startTimer();
         } else {
            resendBtn.disabled = false;
         }
      } catch {
         startTimer();
      }
   });
}

/**
 * Live validation for New Password requirements and Confirmation match
 */
function initPasswordRequirements(): void {
   const passwordInput = document.getElementById('password') as HTMLInputElement | null;
   const confirmInput = document.getElementById('password_confirmation') as HTMLInputElement | null;
   const reqLength = document.getElementById('req-length');
   const reqLetterNumber = document.getElementById('req-letter-number');
   const matchHint = document.getElementById('password-match-status');

   if (!passwordInput) return;

   const updateRequirements = (): void => {
      const val = passwordInput.value;

      // Rule 1: 8+ chars
      const isLengthValid = val.length >= 8;
      if (reqLength) {
         reqLength.classList.toggle('is-valid', isLengthValid);
         const icon = reqLength.querySelector('.req-icon');
         if (icon) icon.textContent = isLengthValid ? '✓' : '○';
      }

      // Rule 2: Letters and Numbers
      const isAlphaNumValid = /[a-zA-Z]/.test(val) && /[0-9]/.test(val);
      if (reqLetterNumber) {
         reqLetterNumber.classList.toggle('is-valid', isAlphaNumValid);
         const icon = reqLetterNumber.querySelector('.req-icon');
         if (icon) icon.textContent = isAlphaNumValid ? '✓' : '○';
      }

      checkMatch();
   };

   const checkMatch = (): void => {
      if (!confirmInput || !matchHint) return;

      const p1 = passwordInput.value;
      const p2 = confirmInput.value;

      if (!p2) {
         matchHint.textContent = '';
         matchHint.className = 'password-match-hint';
         return;
      }

      if (p1 === p2) {
         matchHint.textContent = '✓ Passwords match';
         matchHint.className = 'password-match-hint is-matching';
      } else {
         matchHint.textContent = '✗ Passwords do not match';
         matchHint.className = 'password-match-hint is-mismatch';
      }
   };

   passwordInput.addEventListener('input', updateRequirements);
   if (confirmInput) {
      confirmInput.addEventListener('input', checkMatch);
   }
}

document.addEventListener('DOMContentLoaded', () => {
   initPasswordToggle();
   initConfirmPasswordToggle();
   initOtpInputs();
   initOtpTimer();
   initPasswordRequirements();
   initCarBackgroundAnimation();
});
