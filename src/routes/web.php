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

/*
|--------------------------------------------------------------------------
| RC3ID IT Work Hub — Routes
|--------------------------------------------------------------------------
|
| Semua route di bawah akan dilindungi auth setelah modul auth selesai.
| Sementara ini langsung accessible untuk development.
|
*/

Route::get('/', fn () => redirect()->route('dashboard'));

Route::get('/dashboard',  [DashboardController::class, 'index'])->name('dashboard');
Route::get('/tickets',    [TicketController::class,    'index'])->name('tickets');
Route::get('/releases',   [ReleaseController::class,   'index'])->name('releases');
Route::get('/uptime',     [UptimeController::class,    'index'])->name('uptime');
Route::get('/security',   [SecurityController::class,  'index'])->name('security');
Route::get('/backups',    [BackupController::class,    'index'])->name('backups');
Route::get('/idp',        [IdpController::class,       'index'])->name('idp');
Route::get('/reports',    [ReportController::class,    'index'])->name('reports');
Route::get('/docs',       [DocsController::class,      'index'])->name('docs.index');
