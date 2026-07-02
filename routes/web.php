<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AutocompleteController;
use App\Http\Controllers\InicialController;
use App\Http\Controllers\SaidaController;
use App\Http\Controllers\RelatorioController;
use Illuminate\Support\Facades\Route;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    // Logout
    Route::any('/logout', [AuthController::class, 'logout'])->name('logout');

    // Inicial / Dashboard
    Route::get('/', [InicialController::class, 'index'])->name('inicial');
    Route::get('/inicial', [InicialController::class, 'index']);
    Route::get('/inicial/ultima-atualizacao', [InicialController::class, 'ultimaAtualizacao'])->name('inicial.ultima-atualizacao');

    // Saídas
    Route::post('/saidas', [SaidaController::class, 'store'])->name('saidas.store');
    Route::post('/saidas/{id}/status', [SaidaController::class, 'atualizarStatus'])->name('saidas.status');
    Route::get('/saidas/{id}', [SaidaController::class, 'buscaSaidaPorId'])->name('saidas.show');
    Route::get('/saidas/{id}/assinaturas', [SaidaController::class, 'buscaAssinaturas'])->name('saidas.assinaturas');

    // Relatório
    Route::match(['get', 'post'], '/relatorio', [RelatorioController::class, 'index'])->name('relatorio.index');
    Route::match(['get', 'post'], '/relatorio/exportar/{formato}', [RelatorioController::class, 'exportar'])->name('relatorio.exportar');

    // Autocomplete
    Route::match(['get', 'post'], '/autocomplete/colaboradores', [AutocompleteController::class, 'colaboradores'])->name('autocomplete.colaboradores');
    Route::match(['get', 'post'], '/autocomplete/colaborador-re', [AutocompleteController::class, 'buscaColabId'])->name('autocomplete.colaborador-re');

    // Logs de Auditoria (Visualização restrita ao RH/Admin no controller)
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
});
