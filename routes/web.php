<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\MemberController;

// Authentication Routes
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::get('logout', [AuthController::class, 'logout'])->name('logout'); // Changed to GET

// Public Routes
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('about', [DashboardController::class, 'about'])->name('about');

// Admin Routes (protected)
Route::middleware(['web'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('reports', [ReportController::class, 'index'])->name('reports');
    Route::get('settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::get('add-member', [MemberController::class, 'create'])->name('members.create');
    Route::post('add-member', [MemberController::class, 'store'])->name('members.store');
    Route::get('update-status', [MemberController::class, 'edit'])->name('members.edit');
    Route::post('update-status', [MemberController::class, 'update'])->name('members.update');
});