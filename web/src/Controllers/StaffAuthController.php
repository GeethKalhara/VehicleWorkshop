<?php

declare(strict_types=1);

namespace Vwork\Web\Controllers;

use Vwork\Shared\Collections\IRegistry;
use Vwork\Web\Http\Request\Request;
use Vwork\Web\Http\Response\Response;

/**
 * Controller handling staff authentication.
 *
 * @phpstan-import-type StringMap from IController
 */
final readonly class StaffAuthController extends ControllerBase
{
    public function __construct(IRegistry $registry)
    {
        parent::__construct($registry);
    }

    /**
     * Renders the staff login page.
     *
     * @param StringMap $attr
     */
    #[ControllerAction]
    public function showLogin(Request $request, array $attr): Response
    {
        $mobile = $this->getField($request->query, 'mobile');
        $error = $this->getNullableField($request->query, 'error');

        $html = $this->view($request, 'staff/login', [
            'title' => 'Staff Portal Sign In — AutoCare',
            'errorMessage' => $error,
            'mobileValue' => $mobile,
        ]);

        return Response::single()->html($html);
    }

    /**
     * Frontend-only placeholder stub: no authentication or validation yet.
     *
     * @param StringMap $attr
     */
    #[ControllerAction]
    public function submitLoginStub(Request $request, array $attr): Response
    {
        $mobile = $this->getField($request->formData, 'mobile');

        $html = $this->view($request, 'staff/login', [
            'title' => 'Staff Portal Sign In — AutoCare',
            'errorMessage' => 'Frontend preview mode: authentication is not wired yet.',
            'mobileValue' => $mobile,
        ]);

        return Response::single()->html($html);
    }

    /**
     * Renders the staff forgot password page.
     *
     * @param StringMap $attr
     */
    #[ControllerAction]
    public function forgotPasswordPage(Request $request, array $attr): Response
    {
        $mobile = $this->getField($request->query, 'mobile');
        $error = $this->getNullableField($request->query, 'error');

        $html = $this->view($request, 'staff/forgot-password', [
            'title' => 'Forgot Password — AutoCare Staff Portal',
            'errorMessage' => $error,
            'mobileValue' => $mobile,
        ]);

        return Response::single()->html($html);
    }

    /**
     * Frontend-only placeholder stub for staff forgot password.
     *
     * @param StringMap $attr
     */
    #[ControllerAction]
    public function submitForgotPasswordStub(Request $request, array $attr): Response
    {
        $mobile = $this->getField($request->formData, 'mobile');

        $html = $this->view($request, 'staff/forgot-password', [
            'title' => 'Forgot Password — AutoCare Staff Portal',
            'errorMessage' => 'Frontend preview mode: OTP reset workflow is not wired yet.',
            'mobileValue' => $mobile,
        ]);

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
