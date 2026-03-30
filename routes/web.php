<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\ClientController as AdminClientController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Client\DashboardController as ClientDashboard;
use App\Http\Controllers\Client\AppointmentController as ClientAppointmentController;
use App\Http\Controllers\Client\ProgramController as ClientProgramController;
use App\Http\Controllers\Client\HealthController;
use App\Http\Controllers\Client\ProfileController;
use App\Http\Controllers\Client\BillingController;

// ── Guest routes ─────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class,    'showLoginForm'])->name('login');
    Route::post('/login',   [LoginController::class,    'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register',[RegisterController::class, 'register']);
    Route::get('/password/reset', fn() => view('auth.forgot-password'))->name('password.request');
});

// ── Logout ────────────────────────────────────────────────────
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ── Root redirect ─────────────────────────────────────────────
Route::get('/', function () {
    if (!auth()->check()) return redirect()->route('login');
    return redirect()->route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'client.dashboard');
})->middleware('auth');

// ── Admin portal ──────────────────────────────────────────────
Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard',         [AdminDashboard::class,             'index'])->name('dashboard');

    // Clients
    Route::get('/clients',           [AdminClientController::class,      'index'])->name('clients');
    Route::get('/clients/create',    [AdminClientController::class,      'create'])->name('clients.create');
    Route::post('/clients',          [AdminClientController::class,      'store'])->name('clients.store');
    Route::get('/clients/{id}',      [AdminClientController::class,      'show'])->name('clients.show');
    Route::get('/clients/{id}/edit', [AdminClientController::class,      'edit'])->name('clients.edit');
    Route::put('/clients/{id}',      [AdminClientController::class,      'update'])->name('clients.update');
    Route::delete('/clients/{id}',   [AdminClientController::class,      'destroy'])->name('clients.destroy');

    // Appointments
    Route::get('/appointments',       [AdminAppointmentController::class, 'index'])->name('appointments');
    Route::post('/appointments',      [AdminAppointmentController::class, 'store'])->name('appointments.store');
    Route::put('/appointments/{id}',  [AdminAppointmentController::class, 'update'])->name('appointments.update');
    Route::delete('/appointments/{id}',[AdminAppointmentController::class,'destroy'])->name('appointments.destroy');

    // Programs
    Route::get('/programs',           [AdminProgramController::class,    'index'])->name('programs');
    Route::get('/programs/create',    [AdminProgramController::class,    'create'])->name('programs.create');
    Route::post('/programs',          [AdminProgramController::class,    'store'])->name('programs.store');
    Route::get('/programs/{id}',      [AdminProgramController::class,    'show'])->name('programs.show');
    Route::put('/programs/{id}',      [AdminProgramController::class,    'update'])->name('programs.update');

    // Staff, reports, settings
    Route::get('/staff',              [StaffController::class,           'index'])->name('staff');
    Route::post('/staff',              [StaffController::class,           'store'])->name('staff.store');
    Route::get('/reports',            [ReportController::class,          'index'])->name('reports');
    Route::get('/settings',           [SettingsController::class,        'index'])->name('settings');
    Route::post('/settings',          [SettingsController::class,        'update'])->name('settings.update');
});

// ── Client portal ─────────────────────────────────────────────
Route::prefix('client')
    ->middleware(['auth', 'role:client'])
    ->name('client.')
    ->group(function () {

    Route::get('/dashboard',          [ClientDashboard::class,                'index'])->name('dashboard');

    // Appointments
    Route::get('/appointments',        [ClientAppointmentController::class,    'index'])->name('appointments');
    Route::post('/appointments',       [ClientAppointmentController::class,    'store'])->name('appointments.store');
    Route::delete('/appointments/{id}',[ClientAppointmentController::class,    'destroy'])->name('appointments.cancel');

    // Programs
    Route::get('/programs',            [ClientProgramController::class,        'index'])->name('programs');
    Route::get('/programs/{id}',       [ClientProgramController::class,        'show'])->name('programs.show');
    Route::post('/programs/{id}/log',  [ClientProgramController::class,        'log'])->name('programs.log');

    // Health record
    Route::get('/health',              [HealthController::class,               'index'])->name('health');
    Route::post('/health',             [HealthController::class,               'store'])->name('health.store');

    // Profile
    Route::get('/profile',             [ProfileController::class,              'index'])->name('profile');
    Route::put('/profile',             [ProfileController::class,              'update'])->name('profile.update');
    Route::put('/profile/password',    [ProfileController::class,              'updatePassword'])->name('profile.password');

    // Billing
    Route::get('/billing',             [BillingController::class,              'index'])->name('billing');
});
