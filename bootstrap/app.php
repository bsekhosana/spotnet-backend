<?php

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

$app = Application::configure(basePath: dirname(__DIR__));

$app->withCommands([__DIR__.'/../routes/console.php']);

$app->withMiddleware(function (Middleware $middleware) {
    // Global middleware
    $middleware->append([
        //\Spatie\Csp\AddCspHeaders::class,
    ]);

    // Grouped middleware: web
    $middleware->appendToGroup('web', [
        \App\Http\Middleware\BootstrapTheme::class,
    ]);

    // Grouped middleware: api
    $middleware->appendToGroup('api', [
        //
    ]);

    // Throttle API requests using the "api" limiter set in RouteServiceProvider
    $middleware->throttleApi('api', true);

    // Middleware aliases
    $middleware->alias([
        'auth'      => \App\Http\Middleware\Authenticate::class,
        'guest'     => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'verified'  => \App\Http\Middleware\EnsureEmailIsVerified::class,
        'last_seen' => \App\Http\Middleware\LastSeen::class,
        'otp'       => \App\Http\Middleware\OTP::class,
        'role'      => \App\Http\Middleware\RoleMiddleware::class,
    ]);
});

$app->withSchedule(function (Schedule $schedule) {
    // Laravel Framework
    $schedule->command('cache:prune-stale-tags')->hourly();

    // Laravel Horizon
    $schedule->command('horizon:snapshot')->everyFiveMinutes();

    // Backups
    $schedule->command('db:backup')->dailyAt('23:59')->runInBackground();

    // Project Cronjobs
    $schedule->command('cronjob:housekeeping')->dailyAt('03:33');
    $schedule->command('cronjob:geoip-update')->weeklyOn(Schedule::SUNDAY, '03:03')->runInBackground();

    // Custom
    // $schedule->command('example:command')->dailyAt('03:00');
});

$app->withExceptions(function (Exceptions $exceptions) {
    $exceptions->dontFlash([
        'password',
        'password_confirmation',
        'current_password',
        'new_password',
    ]);

    $exceptions->dontReport([
        \RedisException::class,
    ]);

    $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, Request $request) {
        if (\Str::startsWith($e->getMessage(), ['The route', 'No query results for model'])) {
            throw new NotFoundHttpException('The page you are looking for could not be found.');
        }
    });

    $exceptions->render(function (Throwable $e, Request $request) {
        // Transform API exceptions into JSON responses.
        if ($request->is('api/*')) {
            return \App\Exceptions\Api\ExceptionHandler::handle($e);
        }
    });
});

return $app->create();
