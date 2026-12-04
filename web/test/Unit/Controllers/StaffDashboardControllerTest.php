<?php

declare(strict_types=1);

namespace Vwork\Web\Test\Unit\Controllers;

use Override;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Random\Randomizer;
use Vwork\Shared\Collections\ImmutableRegistry;
use Vwork\Shared\Collections\IRegistry;
use Vwork\Web\Controllers\StaffDashboardController;
use Vwork\Web\Http\Request\Request;
use Vwork\Web\Http\Response\Response;
use Vwork\Web\Utils\AssetParser;
use Vwork\Web\Utils\CsrfToken;
use Vwork\Web\Utils\IUtility;
use Vwork\Web\Utils\View;

final class StaffDashboardControllerTest extends TestCase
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

    private static function createController(): StaffDashboardController
    {
        $registry = new ImmutableRegistry(
            [
                View::class => static fn (IRegistry $r): View => new View('web/resources/views'),
                CsrfToken::class => static fn (IRegistry $r): CsrfToken => new CsrfToken(self::SECRET, new Randomizer()),
                AssetParser::class => static fn (IRegistry $r): AssetParser => new AssetParser('web/resources/build/assets.json'),
            ],
            [IUtility::class]
        );

        return new StaffDashboardController($registry);
    }

    private static function captureBody(Response $response): string
    {
        ob_start();
        $response->send(true);

        return (string) ob_get_clean();
    }

    private static function renderSection(?string $section): string
    {
        $_SERVER = [
            'REQUEST_METHOD' => 'GET',
            'REQUEST_URI' => '/staff/dashboard' . ($section === null ? '' : '?section=' . $section),
            'REMOTE_ADDR' => '',
        ];
        $_GET = $section === null ? [] : ['section' => $section];
        $_POST = [];

        $controller = self::createController();
        $request = Request::fromGlobals();

        return self::captureBody($controller->dashboard($request, []));
    }

    #[Test]
    public function dashboardRendersIntakeByDefaultWithoutOtherSectionContent(): void
    {
        $body = self::renderSection(null);

        $this->assertStringContainsString('Today’s arrivals', $body);
        $this->assertStringContainsString('CAK-9021', $body);
        $this->assertStringNotContainsString('JOB-2026-0081', $body);
        $this->assertStringNotContainsString('INV-2026-0140', $body);
    }

    #[Test]
    public function checkInHistoryRendersHistoryWithVehicleSearch(): void
    {
        $_SERVER = [
            'REQUEST_METHOD' => 'GET',
            'REQUEST_URI' => '/staff/check-in-history',
            'REMOTE_ADDR' => '',
        ];
        $_GET = [];
        $_POST = [];

        $controller = self::createController();
        $request = Request::fromGlobals();
        $body = self::captureBody($controller->checkInHistory($request, []));

        $this->assertStringContainsString('Check-in history', $body);
        $this->assertStringContainsString('WP CAK-9021', $body);
        $this->assertStringContainsString('checkin-history-date-from', $body);
        $this->assertStringContainsString('checkin-history-search', $body);
    }

    #[Test]
    public function dashboardRendersOnlyTheSelectedSection(): void
    {
        $jobs = self::renderSection('active-jobs');
        $payments = self::renderSection('payments');
        $customers = self::renderSection('customers');

        $this->assertStringContainsString('Current jobs', $jobs);
        $this->assertStringContainsString('JOB-2026-0081', $jobs);
        $this->assertStringNotContainsString('Today’s arrivals', $jobs);
        $this->assertStringNotContainsString('INV-2026-0140', $jobs);

        $this->assertStringContainsString('Invoices and payments', $payments);
        $this->assertStringContainsString('INV-2026-0140', $payments);
        $this->assertStringNotContainsString('JOB-2026-0081', $payments);
        $this->assertStringNotContainsString('kamal.p@gmail.com', $payments);

        $this->assertStringContainsString('Customer list', $customers);
        $this->assertStringContainsString('kamal.p@gmail.com', $customers);
        $this->assertStringNotContainsString('INV-2026-0140', $customers);
    }
}
