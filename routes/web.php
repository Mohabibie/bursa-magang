<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Applicant;
use App\Http\Controllers\Company\ApplicationController as CompanyApplicationController;
use App\Http\Controllers\Admin\AdminController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin'   => redirect()->route('admin.dashboard'),
        'company' => redirect()->route('company.dashboard'),
        default   => redirect()->route('applicant.dashboard'),
    };
})->middleware('auth')->name('dashboard');
Route::resource('vacancies', \App\Http\Controllers\Company\VacancyController::class)
    ->except('show');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::get('/vacancies', [AdminController::class, 'vacancies'])->name('vacancies');
    Route::delete('/vacancies/{vacancy}', [AdminController::class, 'destroyVacancy'])->name('vacancies.destroy');
});

Route::middleware(['auth', 'role:company'])->prefix('company')->name('company.')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    Route::resource('vacancies', \App\Http\Controllers\Company\VacancyController::class)
        ->except('show');
    Route::get('vacancies/{vacancy}/applications', [CompanyApplicationController::class, 'index'])->name('applications.index');
    Route::get('vacancies/{vacancy}/applications/pdf', [CompanyApplicationController::class, 'pdf'])->name('applications.pdf');
    Route::patch('applications/{application}/status', [CompanyApplicationController::class, 'updateStatus'])->name('applications.status');
    Route::get('applications/{application}/cv', [CompanyApplicationController::class, 'downloadCv'])->name('applications.cv');    
});
Route::middleware(['auth', 'role:applicant'])->prefix('applicant')->name('applicant.')->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('applicant.vacancies.index'))->name('dashboard');
    Route::get('/vacancies', [Applicant\VacancyController::class, 'index'])->name('vacancies.index');
    Route::get('/vacancies/{vacancy}', [Applicant\VacancyController::class, 'show'])->name('vacancies.show');
    Route::post('/vacancies/{vacancy}/apply', [Applicant\ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/applications', [Applicant\ApplicationController::class, 'index'])->name('applications.index');
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
require __DIR__.'/auth.php';
