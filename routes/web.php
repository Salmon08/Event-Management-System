<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\EventRegistrationController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

Route::get('/', function(){
    return Auth::check() ? redirect('/events') : redirect('/login');
});

// Route::get('/', function () {
//     return Inertia::render('Login', [
//         'canLogin' => Route::has('login'),
//         'canRegister' => Route::has('register'),
//         'laravelVersion' => Application::VERSION,
//         'phpVersion' => PHP_VERSION,
//     ]);
// });

// Route::get('/dashboard', function () {
//     return Inertia::render('Dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    // Route::get('/cus-register', [AuthController::class, 'showRegister']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {

    // Route::get('/dashboard', fn() => Inertia\Inertia::render('Dashboard'));
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{id}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{id}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{id}', [EventController::class, 'destroy'])->name('events.destroy');

    // Route::post('/events/{event}/register', [EventRegistrationController::class, 'registerWithPayPal']);

    Route::post('/payu/get-hash', [PaymentController::class, 'getPayUHash'])->name('payu.get-hash');
    Route::post('/payu/initiate', [PaymentController::class, 'initiatePayment']);

    Route::post('/payu/success/{event}', [PaymentController::class, 'paymentSuccess'])->name('payu.success');
    Route::post('/payu/failure', [PaymentController::class, 'paymentFailure'])->name('payu.failure');


    // Route::post('/events/register', [EventRegistrationController::class, 'store']);
    // Route::post('/events/{event}/register', [EventRegistrationController::class, 'store'])
    //     ->middleware('role:user');
    // Route::delete('/events/{event}/unregister', [EventRegistrationController::class, 'destroy'])
    //     ->middleware('role:user');

    Route::get('/my-events', [EventController::class, 'myEvents'])->name('events.my');

    Route::get('/browse-events', [EventController::class, 'browse'])->name('events.browse');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
