<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Applicant;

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
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
});

Route::middleware(['auth', 'role:company'])->prefix('company')->name('company.')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    Route::resource('vacancies', \App\Http\Controllers\Company\VacancyController::class)
        ->except('show');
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
