<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
// Tambahkan ini di routes/api.php jika belum ada
use App\Models\Service;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProfileController; // Tambahkan ini

// Tambahkan baris ini
Route::get('/services', [ServiceController::class, 'index']);

Route::get('services', function() {
    return Service::all();
});

// Route Publik
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::get('services', function() {
return \App\Models\Service::all();
});
Route::delete('bookings/{uuid}', [BookingController::class, 'destroy']);
Route::put('bookings/{uuid}', [BookingController::class, 'update']);

// Route yang ini HARUS di dalam middleware
Route::middleware('auth:api')->group(function () {
    Route::get('bookings', [BookingController::class, 'index']);
    Route::post('bookings', [BookingController::class, 'store']);
    Route::get('bookings/{uuid}', [BookingController::class, 'show']);
    Route::put('bookings/{uuid}', [BookingController::class, 'update']);
    Route::delete('bookings/{uuid}', [BookingController::class, 'destroy']);
    Route::get('pets', [PetController::class, 'index']);
    Route::post('pets', [PetController::class, 'store']);
    Route::delete('pets/{id}', [PetController::class, 'destroy']);
    Route::patch('/bookings/{uuid}/status', [BookingController::class, 'updateStatus']);
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);
});
