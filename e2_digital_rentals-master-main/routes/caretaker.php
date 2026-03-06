<?php

use App\Http\Controllers\Caretaker\ExpensesController;
use App\Http\Controllers\Caretaker\HomeController;
use App\Http\Controllers\Caretaker\HousesController;
use App\Http\Controllers\Caretaker\InvoicesController;
use App\Http\Controllers\Caretaker\WaterInvoicesController;
use App\Http\Controllers\Caretaker\WaterReadingController;
use App\Http\Controllers\Caretaker\ProfileController;
use App\Http\Controllers\Caretaker\PropertiesController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])
    ->prefix('caretaker')
    ->middleware(['auth', 'role:caretaker'])
    ->name('caretaker.')->group(function () {
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::resource('properties', PropertiesController::class);
        Route::resource('houses', HousesController::class);
        Route::resource('expenses', ExpensesController::class);

        // Route::controller(InvoicesController::class)->group(function () {
        //     Route::get('invoices', 'index')->name('invoices.index');
        //     Route::get('invoices/{id}/pdf', 'print')->name('invoices.print');
        //     Route::get('invoices/{id}', 'show')->name('invoices.show');
        // });

        Route::get('/notifications', [HomeController::class, 'notifications'])
            ->name('notifications');

        Route::controller(WaterInvoicesController::class)->group(function () {
            Route::get('water', 'index')->name('water.index');
            Route::get('water/{id}/show', 'show')->name('water.show');
            Route::get('water/{id}/print', 'print')->name('water.print');
            Route::get('water/{id}/edit', 'edit')->name('water.edit');
        });
        Route::get('water-readings', WaterReadingController::class)->name('water-readings.index');

        // Group route according to controller ProfileController
        Route::controller(ProfileController::class)->group(function () {
            Route::get('/user-profile', 'index')
                ->name('profile');
            Route::get('/user-profile-activity', 'login_activities')
                ->name('login_activities');
            Route::get('/user-profile-settings', 'security_settings')
                ->name('security_settings');
        });

    });
