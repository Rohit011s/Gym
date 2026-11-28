<?php

use App\Http\Controllers\Website\AboutController;
use App\Http\Controllers\Website\ClassScheduleController;
use App\Http\Controllers\Website\ContactController;
use App\Http\Controllers\Website\GalleryController;
use App\Http\Controllers\Website\HomeController;
use App\Http\Controllers\Website\MembershipController;
use App\Http\Controllers\Website\PrivacyPolicyController;
use App\Http\Controllers\Website\ProgramController;
use App\Http\Controllers\Website\TrainerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| GymFlow Public Website Routes
|--------------------------------------------------------------------------
| All public pages are server-rendered Blade monolithic routes.
| Admin boundaries are isolated under /admin (Filament).
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/programs', [ProgramController::class, 'index'])->name('programs.index');
Route::get('/programs/{slug}', [ProgramController::class, 'show'])->name('programs.show');
Route::get('/membership', [MembershipController::class, 'index'])->name('membership');
Route::get('/trainers', [TrainerController::class, 'index'])->name('trainers');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::get('/privacy-policy', [PrivacyPolicyController::class, 'index'])->name('privacy-policy');
Route::get('/class-schedule', [ClassScheduleController::class, 'index'])->name('class-schedule');
