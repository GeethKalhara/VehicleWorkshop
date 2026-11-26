<?php

declare(strict_types=1);

namespace Vwork\Web\Controllers;

use Vwork\Shared\Collections\IRegistry;
use Vwork\Web\Http\Cookies\HttpCookies;
use Vwork\Web\Http\Request\Request;
use Vwork\Web\Http\Response\Response;

/**
 * Handles Customer authentication flows (Login, Register, Logout).
 *
 * @phpstan-import-type StringMap from IController
 */
final readonly class CustomerAuthController extends ControllerBase
{
    public function __construct(IRegistry $registry)
    {
        parent::__construct($registry);
    }

    /**
     * Renders the Customer Login page (GET /customer/login)
     *
     * @param StringMap $attr
     */
    #[ControllerAction]
    public function loginPage(Request $req, array $attr): Response
    {
        $error = $this->getNullableField($req->query, 'error');
        $success = $this->getNullableField($req->query, 'success');
        $mobile = $this->getField($req->query, 'mobile');

        return $this->renderLogin($req, $error, $success, $mobile);
    }

    private function renderLogin(Request $req, ?string $error = null, ?string $success = null, string $mobile = ''): Response
    {
        $html = $this->view($req, 'customer/login', [
            'title'     => 'Sign In - AutoCare Customer Portal',
            'error'     => $error,
            'success'   => $success,
            'mobile'    => $mobile,
        ], 'layouts/auth');

        return Response::single()->html($html);
    }

    /**
     * Renders the Customer Registration page (GET /customer/register)
     *
     * @param StringMap $attr
     */
    #[ControllerAction]
    public function registerPage(Request $req, array $attr): Response
    {
        return $this->renderRegister($req);
    }

    /**
     * @param array{
     *  first_name?: string,
     *  last_name?: string,
     *  mobile?: string,
     *  email?: string
     * } $old
     */
    private function renderRegister(Request $req, ?string $error = null, ?string $success = null, array $old = []): Response
    {
        $html = $this->view($req, 'customer/register', [
            'title'   => 'Create Account - AutoCare Customer Portal',
            'error'   => $error,
            'success' => $success,
            'old' => $old + array_fill_keys(['first_name', 'last_name', 'mobile', 'email'], ''),
        ], 'layouts/auth');

        return Response::single()->html($html);
    }

    /**
     * @param StringMap $attr
     */
    #[ControllerAction]
    public function logout(Request $req, array $attr): Response
    {
        return Response::single()
            ->redirect('/customer/login')
            ->expireCookie(HttpCookies::SessionToken);
    }

    /**
     * Renders Step 1: Forgot Password request page (GET /customer/forgot-password)
     *
     * @param StringMap $attr
     */
    #[ControllerAction]
    public function forgotPasswordPage(Request $req, array $attr): Response
    {
        $mobile = $this->getField($req->query, 'mobile');
        return $this->renderForgotPassword($req, null, null, $mobile);
    }

    /**
     * Handles Step 1 submission: validates mobile and sends mock OTP (POST /customer/forgot-password)
     *
     * @param StringMap $attr
     */
    #[ControllerAction]
    public function sendOtp(Request $req, array $attr): Response
    {
        $mobile = trim($this->getField($req->formData, 'mobile'));

        if ($mobile === '') {
            return $this->renderForgotPassword($req, 'Please enter your registered mobile number.', null, $mobile);
        }

        if (!preg_match('/^07[0-9]{8}$/', $mobile)) {
            return $this->renderForgotPassword($req, 'Please enter a valid 10-digit mobile number starting with 07.', null, $mobile);
        }

        // Mock OTP send successful -> Proceed to Step 2
        return Response::single()->redirect(
            '/customer/verify-otp?mobile=' . urlencode($mobile) . '&sent=1'
        );
    }

    private function renderForgotPassword(Request $req, ?string $error = null, ?string $success = null, string $mobile = ''): Response
    {
        $html = $this->view($req, 'customer/forgot-password', [
            'title'   => 'Forgot Password - AutoCare Customer Portal',
            'error'   => $error,
            'success' => $success,
            'mobile'  => $mobile,
        ], 'layouts/auth');

        return Response::single()->html($html);
    }

    /**
     * Renders Step 2: Verify OTP page (GET /customer/verify-otp)
     *
     * @param StringMap $attr
     */
    #[ControllerAction]
    public function verifyOtpPage(Request $req, array $attr): Response
    {
        $mobile = $this->getField($req->query, 'mobile');
        if ($mobile === '') {
            return Response::single()->redirect('/customer/forgot-password');
        }

        $sent = $this->getNullableField($req->query, 'sent');
        $success = $sent !== null ? 'A 6-digit verification code has been sent to your mobile.' : null;

        return $this->renderVerifyOtp($req, null, $success, $mobile);
    }

    /**
     * Handles Step 2 OTP verification (POST /customer/verify-otp)
     *
     * @param StringMap $attr
     */
    #[ControllerAction]
    public function verifyOtp(Request $req, array $attr): Response
    {
        $mobile = trim($this->getField($req->formData, 'mobile'));
        $otp = trim($this->getField($req->formData, 'otp'));

        if ($mobile === '') {
            return Response::single()->redirect('/customer/forgot-password');
        }

        if ($otp === '' || strlen($otp) !== 6 || !ctype_digit($otp)) {
            return $this->renderVerifyOtp($req, 'Please enter a valid 6-digit verification code.', null, $mobile);
        }

        // In mock mode, any 6-digit code or test code '123456' is accepted
        $resetToken = bin2hex(random_bytes(16));

        return Response::single()->redirect(
            '/customer/reset-password?token=' . urlencode($resetToken) . '&mobile=' . urlencode($mobile)
        );
    }

    /**
     * Handles AJAX Resend OTP request (POST /customer/resend-otp)
     *
     * @param StringMap $attr
     */
    #[ControllerAction]
    public function resendOtp(Request $req, array $attr): Response
    {
        return Response::single()->json([
            'success' => true,
            'message' => 'A new 6-digit verification code has been sent to your mobile.',
        ]);
    }

    private function renderVerifyOtp(Request $req, ?string $error = null, ?string $success = null, string $mobile = ''): Response
    {
        $masked = strlen($mobile) >= 10
            ? substr($mobile, 0, 3) . ' **** ' . substr($mobile, -4)
            : $mobile;

        $html = $this->view($req, 'customer/verify-otp', [
            'title'         => 'Verify Code - AutoCare Customer Portal',
            'error'         => $error,
            'success'       => $success,
            'mobile'        => $mobile,
            'masked_mobile' => $masked,
        ], 'layouts/auth');

        return Response::single()->html($html);
    }

    /**
     * Renders Step 3: Set New Password page (GET /customer/reset-password)
     *
     * @param StringMap $attr
     */
    #[ControllerAction]
    public function resetPasswordPage(Request $req, array $attr): Response
    {
        $mobile = $this->getField($req->query, 'mobile');
        $token = $this->getField($req->query, 'token');

        if ($mobile === '' || $token === '') {
            return Response::single()->redirect('/customer/forgot-password');
        }

        return $this->renderResetPassword($req, null, null, $mobile, $token);
    }

    /**
     * Handles Step 3 New Password submission (POST /customer/reset-password)
     *
     * @param StringMap $attr
     */
    #[ControllerAction]
    public function resetPassword(Request $req, array $attr): Response
    {
        $mobile = trim($this->getField($req->formData, 'mobile'));
        $token = trim($this->getField($req->formData, 'token'));
        $password = $this->getField($req->formData, 'password');
        $confirmPassword = $this->getField($req->formData, 'password_confirmation');

        if ($mobile === '' || $token === '') {
            return Response::single()->redirect('/customer/forgot-password');
        }

        if (strlen($password) < 8) {
            return $this->renderResetPassword($req, 'Password must be at least 8 characters long.', null, $mobile, $token);
        }

        if (!preg_match('/[a-zA-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
            return $this->renderResetPassword($req, 'Password must contain both letters and numbers.', null, $mobile, $token);
        }

        if ($password !== $confirmPassword) {
            return $this->renderResetPassword($req, 'Passwords do not match. Please re-enter.', null, $mobile, $token);
        }

        // Mock password update successful -> Redirect to login with success message
        return Response::single()->redirect(
            '/customer/login?success=' . urlencode('Password reset successfully! Please sign in with your new password.') . '&mobile=' . urlencode($mobile)
        );
    }

    private function renderResetPassword(Request $req, ?string $error = null, ?string $success = null, string $mobile = '', string $token = ''): Response
    {
        $html = $this->view($req, 'customer/reset-password', [
            'title'   => 'Set New Password - AutoCare Customer Portal',
            'error'   => $error,
            'success' => $success,
            'mobile'  => $mobile,
            'token'   => $token,
        ], 'layouts/auth');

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

    /**
     * @param array<string, string|list<string>> $data
     */
    private function getNullableField(array $data, string $key): ?string
    {
        $val = $data[$key] ?? null;
        if ($val === null) {
            return null;
        }
        if (is_array($val)) {
            return isset($val[0]) ? (string) $val[0] : null;
        }

        return (string) $val;
    }
}
