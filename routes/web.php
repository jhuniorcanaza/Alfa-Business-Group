<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WhatsappWebhookController;
use App\Http\Controllers\WhatsappTestController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;

// WhatsApp Webhook (sin autenticación)
Route::get('/api/webhook/whatsapp', [WhatsappWebhookController::class, 'verify']);
Route::post('/api/webhook/whatsapp', [WhatsappWebhookController::class, 'receive']);

// WhatsApp Test routes (solo para development)
if (app()->isLocal()) {
    Route::get('/test-whatsapp', [WhatsappTestController::class, 'testMessage']);
    Route::get('/test-whatsapp-confirm', [WhatsappTestController::class, 'testConfirm']);
    Route::get('/test-whatsapp-conversations', [WhatsappTestController::class, 'getConversations']);
}

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::get('/dashboard/reporte', [DashboardController::class, 'createReport'])
    ->middleware(['auth'])
    ->name('dashboard.reporte');

Route::get('/dashboard/historial', [DashboardController::class, 'historial'])
    ->middleware(['auth'])
    ->name('dashboard.historial');

Route::post('/dashboard', [DashboardController::class, 'handlePost'])
    ->middleware(['auth'])
    ->name('dashboard.store');

Route::put('/dashboard/reporte/hoy', [DashboardController::class, 'updateTodayReport'])
    ->middleware(['auth'])
    ->name('dashboard.reporte.update');

Route::get('/dashboard/team-leader/asesor/{asesorId}/historial', [DashboardController::class, 'teamLeaderAsesorHistorial'])
    ->middleware(['auth'])
    ->name('team-leader.historial');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
