<?php

use App\Http\Controllers\Auth\MyWelcomeController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Route;
use Spatie\WelcomeNotification\WelcomesNewUsers;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [LandingController::class, 'index'])->name('home');


//Language Routes
Route::get('lang/{lang}', [LanguageController::class, 'changeLanguage'])->name('lang.switch');


Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->hasRole('tenant')) {
        return redirect('/portal');
    }
    if ($user->hasRole('landlord')) {
        return redirect('/landlord');
    }
    if ($user->hasRole('caretaker')) {
        return redirect('/caretaker');
    }
    //if user has role is admin or staff
    if ($user->hasAnyRole(['admin', 'staff'])) {
        return redirect('/admin');
    }


    return redirect('/admin');
})
    ->middleware(['auth'])
    ->name('dashboard');

Route::get('/notifications', function () {
    $user = auth()->user();
    if ($user->hasRole('tenant')) {
        return redirect()->route('tenant.notifications');
    }
    if ($user->hasRole('landlord')) {
        return redirect()->route('landlord.notifications');
    }
    return redirect()->route('admin.notifications');
})
    ->middleware(['auth'])
    ->name('notifications');


require __DIR__ . '/auth.php';
require __DIR__ . '/landlord.php';
require __DIR__ . '/caretaker.php';
require __DIR__ . '/tenant.php';
require __DIR__ . '/admin.php';

Route::group(['middleware' => ['web', WelcomesNewUsers::class,]], function () {
    Route::get('welcome/{user}', [MyWelcomeController::class, 'showWelcomeForm'])->name('welcome');
    Route::post('welcome/{user}', [MyWelcomeController::class, 'savePassword']);
});

Route::get('/test', function (\App\Services\SmsNotificationService $smsService) {
    $smsService->sendNotification(
        type: 'rent_due',
        data: ['tenant_name' => 'John Doe',
            'amount' => '1000',
            'due_date' => '2023-01-01',
            ],
        phoneNumber: '254104774204');


    return 'SMS sent';


});

//Comment this back in if you need to run migrations on the server
// Route::get('/run-migrations', function () {
//     Artisan::call('migrate', ['--force' => true]);
//     return "Migrations have been run successfully.";
// });

// Comment this back in if you need to run migrations and seeders on the server
// Route::get('/run-migrations-seed', function () {
//     Artisan::call('migrate', ['--force' => true]);
//     Artisan::call('db:seed', ['--force' => true]);
//     return "Migrations and seeders have been run successfully.";
// });

