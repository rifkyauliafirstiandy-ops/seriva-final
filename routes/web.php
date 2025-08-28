<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MoodController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\QuotesController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EdukasiController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ProfileController;
// Landing Page
Route::get('/', function () {
    return view('welcome');
});

// Semua fitur butuh login & email terverifikasi
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile Routes - TAMBAHKAN ROUTE PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Mood Tracker
    Route::resource('mood', MoodController::class)->only(['index', 'store']);
    Route::get('/mood/calendar', [MoodController::class, 'calendar'])->name('mood.calendar');
    Route::get('/mood/details', [MoodController::class, 'details'])->name('mood.details');
    Route::get('/mood/details/page', [MoodController::class, 'detailsPage'])->name('mood.details.page');
    Route::get('/mood/monthly-data', [MoodController::class, 'monthlyData'])->name('mood.monthly.data');

// Journal Routes
Route::resource('journal', JournalController::class)->only(['index', 'store', 'edit', 'update', 'destroy']);
    Route::get('/journal/data', [JournalController::class, 'getJournalData'])->name('journal.data');

    // Chatbot
    Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot.index');
    Route::post('/chatbot', [ChatbotController::class, 'chat'])->name('chatbot.chat');
    Route::post('/chatbot/clear', [ChatbotController::class, 'clear'])->name('chatbot.clear');

    // Quotes Harian
    Route::get('/quotes', [QuotesController::class, 'index'])->name('quotes.index');

    // Statistik Mood
    Route::get('/stats', [StatsController::class, 'index'])->name('stats.index');

    // Edukasi
    Route::get('/edukasi', [EdukasiController::class, 'index'])->name('edukasi.index');

    // About
    Route::get('/about', [AboutController::class, 'index'])->name('about.index');
});

// Autentikasi (login, register, dll)
require __DIR__ . '/auth.php';
