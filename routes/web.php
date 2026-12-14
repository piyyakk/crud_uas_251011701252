<?php
use App\Http\Controllers\{AuthController, ProdukController};
use Illuminate\Support\Facades\Route;

Route::get('/', [ProdukController::class, 'home'])->name('home');
Route::get('/katalog/{produk}', [ProdukController::class, 'detail'])->name('detail');
Route::get('/assets/images/{nama}', [ProdukController::class, 'foto']);

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/produk/pdf', [ProdukController::class, 'pdf'])->name('produk.pdf');
    Route::resource('produk', ProdukController::class);
});