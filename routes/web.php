<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\BookInController;
use App\Http\Controllers\BookOutController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/forgot-password', [AuthController::class, 'showLinkRequestForm'])->name('password.request')->middleware('guest');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email')->middleware('guest');

// Protected Routes (require authentication)
Route::middleware('auth')->group(function () {
    // Halaman utama diarahkan ke dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Kategori
    Route::resource('categories', CategoryController::class);

    // Buku
    Route::resource('books', BookController::class);

    // Buku Masuk
    Route::get('/book_ins/exportWord', [BookInController::class, 'exportWord'])->name('book_ins.exportWord');
    Route::resource('book_ins', BookInController::class);

    // Buku Keluar
    Route::get('/book_outs/{id}/exportWord', [BookOutController::class, 'exportWord'])->name('book_outs.exportWord');
    Route::get('/book_outs/exportReportWord', [BookOutController::class, 'exportReportWord'])->name('book_outs.exportReportWord');
    Route::get('/book_outs/exportPdf', [BookOutController::class, 'exportPdf'])->name('book_outs.exportPdf');
    Route::get('/book_outs/exportExcel', [BookOutController::class, 'exportExcel'])->name('book_outs.exportExcel');
    Route::get('/book_outs/exportZip', [BookOutController::class, 'exportZip'])->name('book_outs.exportZip');
    Route::get('/book_outs/{id}/print', [BookOutController::class, 'print'])->name('book_outs.print');
    Route::resource('book_outs', BookOutController::class);

    // Laporan
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/books', [ReportController::class, 'booksReport'])->name('reports.books');
});
