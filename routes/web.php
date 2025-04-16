<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

// Route::get('/', function () {
//     return view('welcome');
// })->name('home');

// Route::view('dashboard', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';

Route::get('/admin/dashboard', function () {
    return view('content.dashboard.dashboard');
})->name('admin.dashboard');

Route::get('/login_admin', function () {
    return view('content.auth.login_admin');
})->name('login.admin');

Route::get('/login_register', function () {
    return view('content.auth.login_register');
})->name('login.register');

Route::group(['namespace' => 'App\Livewire\Auth'], function () {
    // Add your routes here
    Route::get('login', 'Login\AuthLoginIndex')->name('login');
    Route::get('register', 'Register\AuthRegisterIndex')->name('register');
});

Route::group(['namespace' => 'App\Livewire\Admin', 'middleware'=>['auth','verified']], function () {
    Route::get('/', 'Dashboard\AdminDashboardIndex')->name('dashboard');

    Route::group(['namespace' => 'Registration', 'prefix'=>'registration'], function () {
        Route::get('/new', 'New\AdminRegistrationNewIndex')->name('registration.new');
        Route::get('/appointments', 'Appointments\AdminRegistrationAppointmentsIndex')->name('registration.appointments');
        Route::get('/appointments/upcoming', 'Appointments\Upcoming\AdminRegistrationAppointmentsUpcomingIndex')->name('registration.appointments.upcoming');
        Route::get('/appointments/history', 'Appointments\Appointment\AdminRegistrationAppointmentsAppointmentIndex')->name('registration.appointments.appointment');
        Route::get('/queue', 'Queue\AdminRegistrationQueueIndex')->name('registration.queue');
    });
});

Route::get('logout', function () {
    auth()->logout();

    return redirect()->route('login');
})->name('logout');

// Route::prefix('admin')->group(function () {});
