<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Shared Authenticated Routes (Accessible by both Admin and Patient)
Route::middleware('role:patient,admin')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/prescriptions', [AppointmentController::class, 'prescriptions'])->name('prescriptions.index');
});

// Patient-Only Routes
Route::middleware('role:patient')->group(function () {
    Route::get('/dashboard', [AppointmentController::class, 'index'])->name('dashboard');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
});

// Admin-Only Routes
Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AppointmentController::class, 'adminDashboard'])->name('dashboard');
    Route::post('/doctors', [AppointmentController::class, 'storeDoctor'])->name('doctors.store');
    Route::patch('/appointments/{id}/accept', [AppointmentController::class, 'accept'])->name('appointments.accept');
    Route::patch('/appointments/{id}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::patch('/appointments/{id}/reschedule', [AppointmentController::class, 'reschedule'])->name('appointments.reschedule');
    Route::patch('/appointments/{id}/reopen', [AppointmentController::class, 'reopen'])->name('appointments.reopen');
    Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');
});

// Safety fallback if /logout is ever visited via GET
Route::get('/logout', function (Request $request) {
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
});

require __DIR__.'/auth.php';

// Optional: Preview/trigger specific HTTP error codes directly
Route::get('/error/{code}', function (int $code) {
    abort_if(! in_array($code, [401, 402, 403, 404], true), 404);
    abort($code);
})->name('error.test');

// Catch-all fallback for any compromised or undefined route (MUST be last)
Route::fallback(function () {
    abort(404);
});