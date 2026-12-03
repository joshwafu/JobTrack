<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\JobApplicationController;

Route::get('/', function () {
    return view('welcome');
});

//Guest routes (users who are not logged in
Route::middleware('guest')->group(function () {
    
    //Registration
    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisteredUserController::class, 'store']);

    //Login
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

//Authenticated routes (users who are logged in)
Route::middleware('auth')->group(function () {
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    //Logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

    //company management
    Route::get('/companies', [CompanyController::class, 'index'])
        ->name('companies.index');

    Route::get('/companies/create', [CompanyController::class, 'create'])
        ->name('companies.create');

    Route::post('/companies', [CompanyController::class, 'store'])
        ->name('companies.store');

    // Show company details
    Route::get('/companies/{id}', [CompanyController::class, 'show'])
        ->name('companies.show');

    Route::get('/companies/{company}/edit', [CompanyController::class, 'edit'])
        ->name('companies.edit');

    Route::put('/companies/{company}', [CompanyController::class, 'update'])
        ->name('companies.update');

    Route::delete('/companies/{company}', [CompanyController::class, 'destroy'])
        ->name('companies.destroy');

    //job application management
    Route::get('/applications', [JobApplicationController::class, 'index'])
        ->name('applications.index');

    Route::get('/applications/create', [JobApplicationController::class, 'create'])
        ->name('applications.create');

    Route::post('/applications', [JobApplicationController::class, 'store'])
        ->name('applications.store');

    Route::get('/applications/{id}', [JobApplicationController::class, 'show'])
        ->name('applications.show');

    Route::get('/applications/{id}/edit', [JobApplicationController::class, 'edit'])
    ->name('applications.edit');

    Route::put('/applications/{id}', [JobApplicationController::class, 'update'])
        ->name('applications.update');
        
    Route::delete('/applications/{id}', [JobApplicationController::class, 'destroy'])
        ->name('applications.destroy');
});