<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', 'login')->name('home');

Route::get('dashboard', fn () => redirect()->route('owner.dashboard'))
    ->middleware('auth')->name('dashboard');

Route::middleware(['auth'])
    ->prefix('owner')
    ->as('owner.')
    ->group(function () {
        Route::livewire('dashboard', 'pages::owner.dashboard')->name('dashboard');
        Route::livewire('stok-masuk', 'pages::owner.stok-masuk')->name('stok-masuk');
        Route::livewire('transaksi', 'pages::owner.transaksi')->name('transaksi');
        Route::livewire('pelanggan', 'pages::owner.pelanggan')->name('pelanggan');
        Route::livewire('jadwal-kirim', 'pages::owner.jadwal-kirim')->name('jadwal-kirim');
    });

Route::redirect('dashboard-owner.html', '/owner/dashboard');
Route::redirect('stok-masuk.html', '/owner/stok-masuk');
Route::redirect('transaksi.html', '/owner/transaksi');
Route::redirect('data-pelanggan.html', '/owner/pelanggan');
Route::redirect('pesanan-antar.html', '/owner/jadwal-kirim');

require __DIR__.'/settings.php';
