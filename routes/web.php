<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\InvitationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Public Route
Route::get('/s/{code}', [ShortUrlController::class, 'redirect']);

Route::middleware(['auth'])->group(function () {

    Route::get('/shorturls', function () {
        return redirect()->route('shorturls.index');
    })->name('shorturls');

    Route::resource('shorturls', ShortUrlController::class)
        ->only(['index', 'store']);

    Route::resource('invitations', InvitationController::class)
    ->only(['index', 'store']);

    Route::get('/accept/{token}', [InvitationController::class, 'accept'])
        ->name('invitations.accept');

    Route::post('/accept/{token}', [InvitationController::class, 'completeRegistration'])
        ->name('invitations.complete');
});

require __DIR__.'/auth.php';
