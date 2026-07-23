<?php

use App\Http\Controllers\AchadosController;
use App\Http\Controllers\PerdidosController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/profile/location', [ProfileController::class, 'updateLocation'])->name('profile.update-location');
});
Route::get('/achados', [AchadosController::class, 'index'])->name('achados.index');
Route::get('/achados/create', [AchadosController::class, 'create'])->middleware(['auth'])->name('achados.create');
Route::post('/achados/store', [AchadosController::class, 'store'])->name('achados.store');
Route::post('/achados/delete/{id}', [AchadosController::class, 'update'])->name('achados.edit');

Route::get('/perdidos', [PerdidosController::class, 'index'])->name('perdidos.index');
Route::get('/perdidos/create', [PerdidosController::class, 'create'])->middleware(['auth'])->name('perdidos.create');
Route::post('/perdidos/store', [PerdidosController::class, 'store'])->name('perdidos.store');
Route::post('/perdidos/delete/{id}', [PerdidosController::class, 'update'])->name('perdidos.edit');



require __DIR__.'/auth.php';
