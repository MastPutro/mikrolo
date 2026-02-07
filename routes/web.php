<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\MikrotikController;
use App\Http\Controllers\GISMapController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/mikrotik', [MikrotikController::class, 'index'])->name('mikrotik.index');
    Route::get('/api/mikrotik/resources', [MikrotikController::class, 'getResourcesApi'])->name('mikrotik.getResourcesApi');

    // GIS Map page
    Route::get('/gis-map', [GISMapController::class, 'index'])->name('gis.map');

    // GIS Map Route
    Route::get('/gis-map', function () {
        return Inertia::render('PetaSebaran/CustomerGISMap');
    })->name('gis.map');
});

require __DIR__.'/auth.php';
