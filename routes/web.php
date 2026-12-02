<?php

use App\Http\Controllers\AidaChatController;
use App\Http\Controllers\KomplainController;
use App\Http\Controllers\LandingPageController;
use Illuminate\Support\Facades\Route;

// Halaman Utama Landing Page (Desain ala KFC)
Route::get('/', [LandingPageController::class, 'index'])->name('home');

// Halaman Khusus Form Komplain (Tembak API ke PacificV4)
Route::get('/komplain', [KomplainController::class, 'index'])->name('komplain.index');
Route::post('/komplain', [KomplainController::class, 'store'])->name('komplain.store');

// Widget Live Chat AI CS Aida
Route::post('/chat-aida', [AidaChatController::class, 'send'])->name('aida.chat');
Route::post('/chat-aida/reset', [AidaChatController::class, 'reset'])->name('aida.reset');
