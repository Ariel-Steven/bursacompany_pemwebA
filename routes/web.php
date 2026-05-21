<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyDashboardController;

Route::get('/', function () {
    return redirect()->route('company.dashboard');
});

Route::get('/company/dashboard', [CompanyDashboardController::class, 'index'])->name('company.dashboard');
Route::get('/company/profile', [CompanyDashboardController::class, 'profile'])->name('company.profile');
Route::get('/company/profile/edit', [CompanyDashboardController::class, 'editProfile'])->name('company.profile.edit');
Route::put('/company/profile', [CompanyDashboardController::class, 'updateProfile'])->name('company.profile.update');
Route::get('/company/settings', [CompanyDashboardController::class, 'settings'])->name('company.settings');

