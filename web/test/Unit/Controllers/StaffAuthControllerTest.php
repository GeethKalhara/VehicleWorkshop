<?php

declare(strict_types=1);

namespace Vwork\Web\Test\Unit\Controllers;

use Override;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Random\Randomizer;
use Vwork\Shared\Collections\ImmutableRegistry;
use Vwork\Shared\Collections\IRegistry;
use Vwork\Web\Controllers\StaffAuthController;
use Vwork\Web\Http\Request\Request;
use Vwork\Web\Http\Response\Response;
use Vwork\Web\Utils\AssetParser;
use Vwork\Web\Utils\CsrfToken;
use Vwork\Web\Utils\IUtility;
use Vwork\Web\Utils\View;

final class StaffAuthControllerTest extends TestCase
{
    private const string SECRET = 'q29bvc9tqccb43xZLmmpor2imn7ewqdf2v43x';

    /** @var array<mixed, mixed> */
    private array $server;

    /** @var array<mixed, mixed> */
    private array $get;

    /** @var array<mixed, mixed> */
    private array $post;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();
        $this->server = $_SERVER;
        $this->get = $_GET;
        $this->post = $_POST;
    }

    #[Override]
    protected function tearDown(): void
    {
        $_SERVER = $this->server;
        $_GET = $this->get;
        $_POST = $this->post;
        parent::tearDown();
    }

    private static function createController(): StaffAuthController
    {
        $registry = new ImmutableRegistry(
            [
                View::class => static fn (IRegistry $r): View => new View('web/resources/views'),
                CsrfToken::class => static fn (IRegistry $r): CsrfToken => new CsrfToken(self::SECRET, new Randomizer()),
                AssetParser::class => static fn (IRegistry $r): AssetParser => new AssetParser('web/resources/build/assets.json'),
            ],
            [IUtility::class]
        );

        return new StaffAuthController($registry);
    }

    private static function captureBody(Response $response): string
    {
        ob_start();
        $response->send(true);

        return (string) ob_get_clean();
    }

    #[Test]
    public function showLoginRendersLoginView(): void
    {
        $_SERVER = ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/staff/login?mobile=0712345678', 'REMOTE_ADDR' => ''];
        $_GET = ['mobile' => '0712345678'];
        $_POST = [];

        $controller = self::createController();
        $request = Request::fromGlobals();

        $response = $controller->showLogin($request, []);
        $body = self::captureBody($response);

        $this->assertStringContainsString('Staff Portal', $body);
        $this->assertStringContainsString('0712345678', $body);
    }

    #[Test]
    public function submitLoginStubRendersStubNotice(): void
    {
        $_SERVER = ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => '/staff/login', 'REMOTE_ADDR' => ''];
        $_GET = [];
        $_POST = ['mobile' => '0776543210'];

        $controller = self::createController();
        $request = Request::fromGlobals();

        $response = $controller->submitLoginStub($request, []);
        $body = self::captureBody($response);

        $this->assertStringContainsString('Frontend preview mode', $body);
        $this->assertStringContainsString('0776543210', $body);
    }

    #[Test]
    public function forgotPasswordPageRendersView(): void
    {
        $_SERVER = ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/staff/forgot-password?mobile=0712345678', 'REMOTE_ADDR' => ''];
        $_GET = ['mobile' => '0712345678'];
        $_POST = [];

        $controller = self::createController();
        $request = Request::fromGlobals();

        $response = $controller->forgotPasswordPage($request, []);
        $body = self::captureBody($response);

        $this->assertStringContainsString('Forgot Password', $body);
        $this->assertStringContainsString('0712345678', $body);
    }

    #[Test]
    public function submitForgotPasswordStubRendersStubNotice(): void
    {
        $_SERVER = ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => '/staff/forgot-password', 'REMOTE_ADDR' => ''];
        $_GET = [];
        $_POST = ['mobile' => '0776543210'];

        $controller = self::createController();
        $request = Request::fromGlobals();

        $response = $controller->submitForgotPasswordStub($request, []);
        $body = self::captureBody($response);

        $this->assertStringContainsString('Frontend preview mode', $body);
        $this->assertStringContainsString('0776543210', $body);
    }
}
