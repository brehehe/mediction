<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';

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
        Route::get('/queue', 'Queue\AdminRegistrationQueueIndex')->name('registration.queue');
    });

    Route::group(['namespace' => 'Master', 'prefix'=>'master'], function () {
        Route::group(['namespace' => 'Product', 'prefix'=>'product'], function () {
            Route::get('/detail','Detail\AdminMasterProductDetailIndex')->name('master.product.detail');
            Route::get('/detail/data','Detail\AdminMasterProductDetailData')->name('master.product.detail.data');
            Route::get('/category','Category\AdminMasterProductCategoryIndex')->name('master.product.category');
            Route::get('/factory','Factory\AdminMasterProductFactoryIndex')->name('master.product.factory');
            Route::get('/rack','Rack\AdminMasterProductRackIndex')->name('master.product.rack');
            Route::get('/unit','Unit\AdminMasterProductUnitIndex')->name('master.product.unit');
        });
    });
});

Route::get('logout', function () {
    auth()->logout();

    return redirect()->route('login');
})->name('logout');
