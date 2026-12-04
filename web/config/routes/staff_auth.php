<?php

declare(strict_types=1);

use Vwork\Web\Controllers\IController;
use Vwork\Web\Controllers\StaffAuthController;
use Vwork\Web\Controllers\StaffDashboardController;
use Vwork\Web\Http\HttpMethods;
use Vwork\Web\Middleware\IMiddleware;

/**
 * @var list<array{
 *  method: HttpMethods,
 *  path: string,
 *  controller: array{
 *    class: class-string<IController>,
 *    method: string
 *  },
 *  middleware: list<class-string<IMiddleware>>,
 *  context: array<string, mixed>
 * }>
 */
return [
    [
        'method'     => HttpMethods::GET,
        'path'       => '/staff/login',
        'controller' => ['class' => StaffAuthController::class, 'method' => 'showLogin'],
        'middleware' => [],
        'context'    => [],
    ],
    [
        'method'     => HttpMethods::POST,
        'path'       => '/staff/login',
        'controller' => ['class' => StaffAuthController::class, 'method' => 'submitLoginStub'],
        'middleware' => [],
        'context'    => [],
    ],
    [
        'method'     => HttpMethods::GET,
        'path'       => '/staff/forgot-password',
        'controller' => ['class' => StaffAuthController::class, 'method' => 'forgotPasswordPage'],
        'middleware' => [],
        'context'    => [],
    ],
    [
        'method'     => HttpMethods::POST,
        'path'       => '/staff/forgot-password',
        'controller' => ['class' => StaffAuthController::class, 'method' => 'submitForgotPasswordStub'],
        'middleware' => [],
        'context'    => [],
    ],

    // Front Desk Officer / Staff Dashboard routes
    [
        'method'     => HttpMethods::GET,
        'path'       => '/staff/dashboard',
        'controller' => ['class' => StaffDashboardController::class, 'method' => 'dashboard'],
        'middleware' => [],
        'context'    => [],
    ],
    [
        'method'     => HttpMethods::GET,
        'path'       => '/staff/check-in-history',
        'controller' => ['class' => StaffDashboardController::class, 'method' => 'checkInHistory'],
        'middleware' => [],
        'context'    => [],
    ],
    [
        'method'     => HttpMethods::GET,
        'path'       => '/staff/frontdesk/dashboard',
        'controller' => ['class' => StaffDashboardController::class, 'method' => 'dashboard'],
        'middleware' => [],
        'context'    => [],
    ],
    [
        'method'     => HttpMethods::GET,
        'path'       => '/staff/advisor/dashboard',
        'controller' => ['class' => StaffDashboardController::class, 'method' => 'dashboard'],
        'middleware' => [],
        'context'    => [],
    ],
];
