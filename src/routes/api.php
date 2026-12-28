<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WebhookController;
use App\Http\Controllers\Api\TicketApiController;
use App\Http\Controllers\Api\ReleaseApiController;
use App\Http\Controllers\Api\UptimeApiController;

/*
|--------------------------------------------------------------------------
| RC3ID IT Work Hub — API Routes
|--------------------------------------------------------------------------
|
| BASE URL: https://monitor.rc3id.id/api
|
| Webhook endpoints dari repo Career RC3ID dan SiGaP TB:
|   Header wajib: X-RC3ID-Token: {WEBHOOK_TOKEN dari .env}
|
| Daftarkan RC3ID_MONITOR_URL dan RC3ID_MONITOR_TOKEN
| di GitHub Secrets kedua repo:
|   - RC3ID_MONITOR_URL  = https://monitor.rc3id.id
|   - RC3ID_MONITOR_TOKEN = {nilai WEBHOOK_TOKEN di .env IT Work Hub}
|
*/

// ── Webhook dari repo eksternal (Career RC3ID & SiGaP TB) ───────────────────
Route::prefix('webhook')
    ->middleware('verify.webhook.token')
    ->group(function () {

        // Deploy event dari GitHub Actions
        // POST /api/webhook/deploy
        Route::post('deploy', [WebhookController::class, 'deploy']);

        // Error / exception dari runtime aplikasi produksi
        // POST /api/webhook/error
        Route::post('error',  [WebhookController::class, 'error']);

        // Uptime / downtime dari UptimeRobot atau monitor server
        // POST /api/webhook/uptime
        Route::post('uptime', [WebhookController::class, 'uptime']);

        // Tiket baru dari form pelaporan internal di web Career/SiGaP TB
        // POST /api/webhook/ticket
        Route::post('ticket', [WebhookController::class, 'ticket']);
    });

// ── Internal API (dari frontend web / Electron app) ─────────────────────────
Route::prefix('v1')->group(function () {

    // Tickets
    Route::get   ('tickets',                   [TicketApiController::class,  'index']);
    Route::post  ('tickets',                   [TicketApiController::class,  'store']);
    Route::patch ('tickets/{ticket}',          [TicketApiController::class,  'update']);
    Route::patch ('tickets/{ticket}/advance',  [TicketApiController::class,  'advance']);

    // Releases
    Route::get   ('releases',                    [ReleaseApiController::class, 'index']);
    Route::post  ('releases',                    [ReleaseApiController::class, 'store']);
    Route::patch ('releases/{release}/step',     [ReleaseApiController::class, 'updateStep']);
    Route::post  ('releases/{release}/rollback', [ReleaseApiController::class, 'rollback']);

    // Uptime
    Route::get   ('uptime',           [UptimeApiController::class, 'index']);
    Route::get   ('uptime/incidents', [UptimeApiController::class, 'incidents']);

    // Health check
    Route::get('ping', fn () => response()->json([
        'status' => 'ok',
        'app'    => 'RC3ID IT Work Hub',
        'ts'     => now()->toISOString(),
    ]));
});
