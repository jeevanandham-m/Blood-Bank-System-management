<?php

use App\Http\Controllers\AssignAdminController;
use App\Http\Controllers\DonorController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BloodInventoryController;
use App\Http\Controllers\BloodRequestController;
use App\Http\Controllers\DonationHistoryController;

Route::redirect('/', 'login');

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    Route::middleware('Role:user')->group(function () {
        Route::get('/donate/create', [DonorController::class, 'create'])->name('donor.create');
        Route::post('/donate', [DonorController::class, 'store'])->name('donor.store');
        Route::get('/donate/thank', [DonorController::class, 'thank'])->name('donor.thank');
        Route::get('/application-status', [DonorController::class, 'application_status'])->name('donor.application_status');

        Route::get('/donation-history', [DonationHistoryController::class, 'index'])->name('donor.history');
        Route::get('/donation-history-not-donor', [DonationHistoryController::class, 'notdonor'])->name('donor.history.not-donor');

        Route::get('/blood-request/create', [BloodRequestController::class, 'create'])->name('blood-request.create');
        Route::post('/blood-request', [BloodRequestController::class, 'store'])->name('blood-request.store');
        Route::get('/blood-request/history', [BloodRequestController::class, 'history'])->name('blood-request.history');
    });

    Route::middleware('Role:admin')->group(function () {
        Route::get('/donor-request', [DonorController::class, 'donor_request'])->name('donor.donor_request');
        Route::get('/donor-request/{donor}', [DonorController::class, 'show'])->name('donor.show');
        Route::put('/donor-request/{donor}/approve', [DonorController::class, 'approve'])->name('donor.approve');
        Route::put('/donor-request/{donor}/reject', [DonorController::class, 'reject'])->name('donor.reject');

        Route::get('/view-inventory', [BloodInventoryController::class, 'index'])->name('inventory.index');
        Route::get('/add-inventory', [BloodInventoryController::class, 'create'])->name('inventory.create');
        Route::post('/add-inventory', [BloodInventoryController::class, 'store'])->name('inventory.store');

        Route::get('/blood-requests', [BloodRequestController::class, 'adminindex'])->name('blood-requests.view');
        Route::patch('/blood-requests/{bloodrequest}/approve', [BloodRequestController::class, 'approve'])->name('blood-requests.approve');
        Route::patch('/blood-requests/{bloodrequest}/reject', [BloodRequestController::class, 'reject'])->name('blood-requests.reject');
    });

    Route::middleware('Role:superadmin')->group(function () {
        Route::get('/create-admin', [AssignAdminController::class, 'create'])->name('admin.create');
        Route::post('/create-admin', [AssignAdminController::class, 'store'])->name('admin.store');
    });
});
