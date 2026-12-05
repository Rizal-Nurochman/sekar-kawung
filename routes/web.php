<?php

use App\Http\Controllers\Admin\ActiveReportController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BoundaryImageController;
use App\Http\Controllers\Admin\CalculatorController as AdminCalculatorController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReportPdfController as AdminReportPdfController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OldHomeController;
use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\CalculatorController as PublicCalculatorController;
use App\Http\Controllers\Public\ReportPdfController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Superadmin\ActivityController as SuperadminActivityController;
use App\Http\Controllers\Superadmin\ActivityOptionController as SuperadminActivityOptionController;
use App\Http\Controllers\Superadmin\ActivityUnitController as SuperadminActivityUnitController;
use App\Http\Controllers\Superadmin\BoundaryController as SuperadminBoundaryController;
use App\Http\Controllers\Superadmin\DashboardController as SuperadminDashboardController;
use App\Http\Controllers\Superadmin\EmissionFactorController as SuperadminEmissionFactorController;
use App\Http\Controllers\Superadmin\OptionController as SuperadminOptionController;
use App\Http\Controllers\Superadmin\ProcessController as SuperadminProcessController;
use App\Http\Controllers\Superadmin\SchemeController as SuperadminSchemeController;
use App\Http\Controllers\Superadmin\SourceController as SuperadminSourceController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/old', OldHomeController::class)->name('oldHome');
Route::redirect('/v2', '/');

Route::get('/calculator', [PublicCalculatorController::class, 'edit'])->name('calculator');
Route::post('/calculator/mulai', [PublicCalculatorController::class, 'start'])->name('calculator.start');
Route::post('/calculator/langkah', [PublicCalculatorController::class, 'step'])->name('calculator.step');
Route::post('/calculator/ulasan/kembali', [PublicCalculatorController::class, 'backFromReview'])->name('calculator.backFromReview');
Route::post('/calculator/ulang', [PublicCalculatorController::class, 'reset'])->name('calculator.reset');
Route::post('/calculator/kustom/simpan', [PublicCalculatorController::class, 'customSave'])->name('calculator.custom.save');
Route::post('/calculator/kustom/ulasan', [PublicCalculatorController::class, 'customReview'])->name('calculator.custom.review');
Route::post('/calculator/kustom/ulasan/kembali', [PublicCalculatorController::class, 'backFromCustomReview'])->name('calculator.custom.backFromReview');
Route::get('/calculator/pdf', [ReportPdfController::class, '__invoke'])->name('calculator.pdf');
Route::view('/methodology', 'landing.methodology')->name('methodology');
Route::get('/about', AboutController::class)->name('about');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::get('/health', function () {
    return response()->json([
        'status' => 'OP',
        'message' => 'Laravel is OP',
    ]);
});

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
    });

    Route::middleware('auth')->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::resource('boundary-images', BoundaryImageController::class)->only(['index', 'update', 'destroy'])->middleware('admin')->parameters(['boundary-images' => 'boundary']);
        Route::get('/kalkulator', [AdminCalculatorController::class, 'edit'])->name('calculator.edit');
        Route::post('/kalkulator/mulai', [AdminCalculatorController::class, 'start'])->name('calculator.start');
        Route::post('/kalkulator/langkah', [AdminCalculatorController::class, 'step'])->name('calculator.step');
        Route::post('/kalkulator/ulasan/kembali', [AdminCalculatorController::class, 'backFromReview'])->name('calculator.backFromReview');
        Route::post('/kalkulator/ulang', [AdminCalculatorController::class, 'reset'])->name('calculator.reset');
        Route::post('/kalkulator', [AdminCalculatorController::class, 'store'])->name('calculator.store');
        Route::resource('reports', ReportController::class)->except(['create', 'store']);
        Route::get('reports/{report}/pdf', [AdminReportPdfController::class, '__invoke'])->name('reports.pdf');
        Route::post('reports/{report}/activate', [ActiveReportController::class, 'store'])->name('reports.activate');
        Route::delete('reports/{report}/activate', [ActiveReportController::class, 'destroy'])->name('reports.deactivate');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });
});

Route::prefix('superadmin')->name('superadmin.')->middleware(['auth', 'superadmin'])->group(function (): void {
    Route::get('/', [SuperadminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('schemes', SuperadminSchemeController::class)->except(['show']);
    Route::resource('boundaries', SuperadminBoundaryController::class)->except(['show']);
    Route::resource('processes', SuperadminProcessController::class)->except(['show']);
    Route::resource('activities', SuperadminActivityController::class)->except(['show']);
    Route::resource('activity-units', SuperadminActivityUnitController::class)->except(['show'])->parameters(['activity-units' => 'activityUnit']);
    Route::resource('sources', SuperadminSourceController::class)->except(['show']);
    Route::resource('emission-factors', SuperadminEmissionFactorController::class)->except(['show'])->parameters(['emission-factors' => 'emissionFactor']);
    Route::resource('options', SuperadminOptionController::class)->except(['show']);
    Route::get('activities/{activity}/options/edit', [SuperadminActivityOptionController::class, 'edit'])->name('activity-options.edit');
    Route::put('activities/{activity}/options', [SuperadminActivityOptionController::class, 'update'])->name('activity-options.update');
});
