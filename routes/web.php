<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LoanHistoryController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('books/{book}/loans', [LoanHistoryController::class, 'book'])->name('books.loans.index');
    Route::resource('books', BookController::class)->except(['show']);
    Route::get('members/{member}/loans', [LoanHistoryController::class, 'member'])->name('members.loans.index');
    Route::resource('members', MemberController::class)->except(['show']);
    Route::resource('loans', LoanController::class)->only(['index', 'create', 'store']);
    Route::post('loans/{loan}/return', [LoanController::class, 'returnBook'])->name('loans.return');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
