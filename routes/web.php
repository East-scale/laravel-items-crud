<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;  // Add this line
use App\Http\Controllers\ItemController;

if (request()->header('x-forwarded-proto') == 'https') {
    URL::forceScheme('https');
}

Route::get('/', [ItemController::class, 'index'])->name('items.index');
Route::resource('items', ItemController::class);