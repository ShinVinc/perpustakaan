<?php

use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\LoanController as AdminLoanController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\PublisherController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

// Dashboard: admin diarahkan ke manajemen buku, member ke katalog
Route::get('/dashboard', function () {
    return auth()->user()->isAdmin()
        ? redirect()->route('admin.books.index')
        : redirect()->route('catalog.index');
})->middleware('auth')->name('dashboard');

// Ganti bahasa (id / en)
Route::get('lang/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['id', 'en']), 404);
    session(['locale' => $locale]);

    return back();
})->name('lang.switch');

/*
|--------------------------------------------------------------------------
| Area Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('books', BookController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('publishers', PublisherController::class);
        Route::resource('members', MemberController::class);

        Route::get('loans', [AdminLoanController::class, 'index'])->name('loans.index');
        Route::patch('loans/{loan}/return', [AdminLoanController::class, 'returnBook'])
            ->name('loans.return');
    });

/*
|--------------------------------------------------------------------------
| Area Member
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:member'])
    ->group(function () {
        Route::get('katalog', [CatalogController::class, 'index'])->name('catalog.index');
        Route::post('pinjam/{book}', [LoanController::class, 'store'])->name('loans.store');
        Route::get('pinjaman-saya', [LoanController::class, 'mine'])->name('loans.mine');
    });

// Route autentikasi dari Breeze (login, register, logout, reset password, dll.)
require __DIR__.'/auth.php';
