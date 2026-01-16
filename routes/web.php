<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChurchController;
use App\Http\Controllers\CamperController;
use App\Http\Controllers\CampController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\DistributionController;
use App\Http\Controllers\CamperSearchController;
use App\Http\Controllers\QuickRegistrationController;

Route::get('/', function () {
    return redirect()->route('camps.index');
});

Route::resource('churches', ChurchController::class);
Route::resource('campers', CamperController::class);
Route::resource('camps', CampController::class);
Route::resource('registrations', RegistrationController::class);

// Distribution
Route::get('/camps/{campId}/distribution', [DistributionController::class, 'page'])->name('distribution.page');
Route::post('/camps/{campId}/distribution/run', [DistributionController::class, 'runFixed'])->name('distribution.run');

// API search (Select2)
Route::get('/api/campers/search', [CamperSearchController::class, 'search'])->name('api.campers.search');

// Quick registrations
Route::get('/quick-registrations', [QuickRegistrationController::class, 'index'])->name('quick.index');
Route::post('/quick-registrations/register', [QuickRegistrationController::class, 'register'])->name('quick.register');
Route::post('/quick-registrations/create-and-register', [QuickRegistrationController::class, 'createAndRegister'])->name('quick.createAndRegister');
