<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\Settings\EquipmentController;
use App\Http\Controllers\Settings\PackageController;
use App\Http\Controllers\Settings\ServiceController;
use App\Http\Controllers\Settings\SettingsController;
use App\Http\Controllers\Settings\StaffController;
use App\Http\Controllers\TreatmentSessionController;
use Illuminate\Support\Facades\Route;

// Public Brand Logo (used on login page & app shell)
Route::get('/clinic-logo', [SettingsController::class, 'brandLogo'])->name('brand.logo');

// Authentication (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Authenticated Application Routes (Protected by Auth Middleware)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard (Tailored for Admin, Therapist, Receptionist)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Patients EMR (All authenticated staff)
    Route::resource('patients', PatientController::class);

    // Appointments & Home Service (All authenticated staff)
    Route::resource('appointments', AppointmentController::class)->only(['index', 'create', 'store']);
    Route::patch('appointments/{id}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.update-status');

    // Treatment Sessions (Bill Per Session & Package Deduction)
    Route::resource('sessions', TreatmentSessionController::class)->only(['index', 'create', 'store', 'show']);

    // Billing & Invoicing (Financial Desk: Admin & Receptionist only; restricted for Therapists)
    Route::middleware('role:admin,receptionist')->group(function () {
        Route::get('billing', [BillingController::class, 'index'])->name('billing.index');
        Route::get('billing/packages/create', [BillingController::class, 'createPackageInvoice'])->name('billing.create-package');
        Route::post('billing/packages', [BillingController::class, 'storePackageInvoice'])->name('billing.store-package');
        Route::get('billing/invoices/{id}', [BillingController::class, 'show'])->name('billing.show');
        Route::post('billing/invoices/{id}/pay', [BillingController::class, 'recordPayment'])->name('billing.record-payment');
    });

    // Exercise Library (All can view; Therapists & Admin can add/edit/prescribe)
    Route::get('exercises', [ExerciseController::class, 'index'])->name('exercises.index');
    Route::middleware('role:admin,therapist')->group(function () {
        Route::get('exercises/create', [ExerciseController::class, 'create'])->name('exercises.create');
        Route::post('exercises', [ExerciseController::class, 'store'])->name('exercises.store');
        Route::get('exercises/{exercise}/edit', [ExerciseController::class, 'edit'])->name('exercises.edit');
        Route::put('exercises/{exercise}', [ExerciseController::class, 'update'])->name('exercises.update');
        Route::patch('exercises/{exercise}/toggle', [ExerciseController::class, 'toggle'])->name('exercises.toggle');
        Route::post('exercises/prescribe', [ExerciseController::class, 'prescribe'])->name('exercises.prescribe');
    });

    // Clinic & App Settings (Admin only)
    Route::middleware('role:admin')->prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingsController::class, 'index'])->name('index');
        Route::put('/clinic', [SettingsController::class, 'updateClinic'])->name('clinic.update');

        Route::get('/staff/create', [StaffController::class, 'create'])->name('staff.create');
        Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
        Route::get('/staff/{staff}/edit', [StaffController::class, 'edit'])->name('staff.edit');
        Route::put('/staff/{staff}', [StaffController::class, 'update'])->name('staff.update');
        Route::patch('/staff/{staff}/toggle', [StaffController::class, 'toggle'])->name('staff.toggle');

        Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
        Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
        Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
        Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
        Route::patch('/services/{service}/toggle', [ServiceController::class, 'toggle'])->name('services.toggle');

        Route::get('/packages/create', [PackageController::class, 'create'])->name('packages.create');
        Route::post('/packages', [PackageController::class, 'store'])->name('packages.store');
        Route::get('/packages/{package}/edit', [PackageController::class, 'edit'])->name('packages.edit');
        Route::put('/packages/{package}', [PackageController::class, 'update'])->name('packages.update');
        Route::patch('/packages/{package}/toggle', [PackageController::class, 'toggle'])->name('packages.toggle');

        Route::get('/equipment/create', [EquipmentController::class, 'create'])->name('equipment.create');
        Route::post('/equipment', [EquipmentController::class, 'store'])->name('equipment.store');
        Route::get('/equipment/{equipment}/edit', [EquipmentController::class, 'edit'])->name('equipment.edit');
        Route::put('/equipment/{equipment}', [EquipmentController::class, 'update'])->name('equipment.update');
    });
});
