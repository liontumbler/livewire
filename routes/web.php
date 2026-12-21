<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::livewire('/products', 'products.index')
    ->name('products.index');

    Route::livewire('/products/create', 'products.create')
        ->name('products.create');

    Route::livewire('/products/{product}/edit', 'products.edit')
        ->name('products.edit');
});

require __DIR__.'/settings.php';
