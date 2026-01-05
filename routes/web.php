<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;

// Admin CRUD kontroleri 
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DentistController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AppointmentController;

// Use-case kontroleri 
use App\Http\Controllers\UseCases\ScheduleController;
use App\Http\Controllers\UseCases\TreatmentController;
use App\Http\Controllers\UseCases\PaymentController;

/*
|--------------------------------------------------------------------------
| Public routes 
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Authenticated basic routes (Breeze)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Breeze profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Admin panel (CRUD) - samo admin
    |--------------------------------------------------------------------------
    | /admin/patients, /admin/dentists, /admin/services, /admin/appointments
    */
    Route::middleware('role:admin')->prefix('admin')->as('admin.')->group(function () {
        Route::resource('patients', PatientController::class);
        Route::resource('dentists', DentistController::class);
        Route::resource('services', ServiceController::class);
        Route::resource('appointments', AppointmentController::class);
    });

    /*
    |--------------------------------------------------------------------------
    | Use case nije admin crud
    |--------------------------------------------------------------------------
    */

    // UC1: Zakazivanje termina (reception/admin)
    Route::middleware('role:reception,admin')->group(function () {
        Route::get('/schedule', [ScheduleController::class, 'create'])->name('schedule.create');
        Route::post('/schedule', [ScheduleController::class, 'store'])->name('schedule.store');

        // UC3: Naplata (reception/admin)
        Route::post('/appointments/{appointment}/pay', [PaymentController::class, 'store'])
            ->name('appointments.pay');
    });

    // UC2: Unos tretmana (dentist/admin)
    Route::middleware('role:dentist,admin')->group(function () {
        Route::post('/appointments/{appointment}/treatment', [TreatmentController::class, 'store'])
            ->name('appointments.treatment');
    });
});

require __DIR__.'/auth.php';
