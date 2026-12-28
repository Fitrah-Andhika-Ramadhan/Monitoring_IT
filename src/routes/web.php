<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ReleaseController;
use App\Http\Controllers\UptimeController;
use App\Http\Controllers\SecurityController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\IdpController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DocsController;
use App\Http\Controllers\WorkLogController;
use App\Http\Controllers\Api\WebhookController;
use App\Http\Controllers\Api\TicketApiController;
use App\Http\Controllers\Api\ReleaseApiController;
use App\Http\Controllers\Api\UptimeApiController;

Route::get('/', fn () => redirect()->route('dashboard'));

// ── Dashboard --
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// ── Tickets CRUD --
Route::get   ('/tickets',              [TicketController::class, 'index'])  ->name('tickets');
Route::post  ('/tickets',              [TicketController::class, 'store'])  ->name('tickets.store');
Route::get   ('/tickets/{ticket}',     [TicketController::class, 'show'])   ->name('tickets.show');
Route::patch ('/tickets/{ticket}',     [TicketController::class, 'update']) ->name('tickets.update');
Route::delete('/tickets/{ticket}',     [TicketController::class, 'destroy'])->name('tickets.destroy');
Route::patch ('/tickets/{ticket}/move',[TicketController::class, 'move'])   ->name('tickets.move');

// ── Releases CRUD --
Route::get   ('/releases',                     [ReleaseController::class, 'index'])      ->name('releases');
Route::post  ('/releases',                     [ReleaseController::class, 'store'])      ->name('releases.store');
Route::patch ('/releases/{release}',           [ReleaseController::class, 'update'])     ->name('releases.update');
Route::delete('/releases/{release}',           [ReleaseController::class, 'destroy'])    ->name('releases.destroy');
Route::patch ('/releases/{release}/step',      [ReleaseController::class, 'updateStep']) ->name('releases.step');
Route::post  ('/releases/{release}/rollback',  [ReleaseController::class, 'rollback'])   ->name('releases.rollback');

// ── Uptime --
Route::get   ('/uptime',                   [UptimeController::class, 'index'])  ->name('uptime');
Route::post  ('/uptime/incidents',         [UptimeController::class, 'store'])  ->name('uptime.store');
Route::patch ('/uptime/incidents/{incident}/resolve', [UptimeController::class, 'resolve'])->name('uptime.resolve');
Route::delete('/uptime/incidents/{incident}', [UptimeController::class, 'destroy'])->name('uptime.destroy');

// ── Security CRUD --
Route::get   ('/security',                   [SecurityController::class, 'index'])  ->name('security');
Route::post  ('/security',                   [SecurityController::class, 'store'])  ->name('security.store');
Route::patch ('/security/{vulnerability}',   [SecurityController::class, 'update']) ->name('security.update');
Route::delete('/security/{vulnerability}',   [SecurityController::class, 'destroy'])->name('security.destroy');
Route::patch ('/security/{vulnerability}/close', [SecurityController::class, 'close'])->name('security.close');

// ── Backups CRUD --
Route::get   ('/backups',          [BackupController::class, 'index'])  ->name('backups');
Route::post  ('/backups',          [BackupController::class, 'store'])  ->name('backups.store');
Route::delete('/backups/{backup}', [BackupController::class, 'destroy'])->name('backups.destroy');

// ── IDP CRUD --
Route::get   ('/idp',                             [IdpController::class, 'index'])       ->name('idp');
Route::patch ('/idp/stages/{stage}',              [IdpController::class, 'updateStage']) ->name('idp.stage.update');
Route::post  ('/idp/evidences',                   [IdpController::class, 'storeEvidence'])->name('idp.evidence.store');
Route::patch ('/idp/evidences/{evidence}/verify', [IdpController::class, 'verifyEvidence'])->name('idp.evidence.verify');
Route::delete('/idp/evidences/{evidence}',        [IdpController::class, 'destroyEvidence'])->name('idp.evidence.destroy');

// ── Work Log --
Route::post  ('/worklog',          [WorkLogController::class, 'store'])  ->name('worklog.store');
Route::patch ('/worklog/{log}',    [WorkLogController::class, 'update']) ->name('worklog.update');
Route::delete('/worklog/{log}',    [WorkLogController::class, 'destroy'])->name('worklog.destroy');
Route::patch ('/worklog/{log}/confirm', [WorkLogController::class, 'confirm'])->name('worklog.confirm');

// ── Other pages --
Route::get('/reports', [ReportController::class, 'index'])->name('reports');
Route::get('/docs',    [DocsController::class,   'index'])->name('docs.index');

// ── API --
Route::prefix('api')->group(function () {
    Route::prefix('webhook')->middleware('verify.webhook.token')->group(function () {
        Route::post('deploy',  [WebhookController::class, 'deploy']);
        Route::post('error',   [WebhookController::class, 'error']);
        Route::post('uptime',  [WebhookController::class, 'uptime']);
        Route::post('ticket',  [WebhookController::class, 'ticket']);
    });
    Route::prefix('v1')->group(function () {
        Route::get   ('tickets',                    [TicketApiController::class,  'index']);
        Route::post  ('tickets',                    [TicketApiController::class,  'store']);
        Route::patch ('tickets/{ticket}',           [TicketApiController::class,  'update']);
        Route::patch ('tickets/{ticket}/advance',   [TicketApiController::class,  'advance']);
        Route::get   ('releases',                   [ReleaseApiController::class, 'index']);
        Route::post  ('releases',                   [ReleaseApiController::class, 'store']);
        Route::patch ('releases/{release}/step',    [ReleaseApiController::class, 'updateStep']);
        Route::post  ('releases/{release}/rollback',[ReleaseApiController::class, 'rollback']);
        Route::get   ('uptime',                     [UptimeApiController::class,  'index']);
        Route::get   ('uptime/incidents',           [UptimeApiController::class,  'incidents']);
        Route::get   ('ping', fn() => response()->json(['status'=>'ok','ts'=>now()]));
    });
});
