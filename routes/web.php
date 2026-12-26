<?php

use App\Http\Controllers\ItemController;
use App\Http\Controllers\ItemPrintController;
use App\Http\Controllers\ReferenceController;
use App\Http\Controllers\SpellController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::get('/reference', ReferenceController::class)->name('reference');

Route::get('/spells', [SpellController::class, 'index'])
    ->name('spells.index');

Route::get('/spells/{slug}', [SpellController::class, 'show'])
    ->name('spells.show');

Route::get('/items', [ItemController::class, 'index'])
    ->name('items.index');

Route::get('/items/print', ItemPrintController::class)->name('items.print');

Route::get('/items/{slug}', [ItemController::class, 'show'])
    ->name('items.show');

Route::get('/items/card/{slug}', [ItemController::class, 'card'])
    ->name('items.card');

Route::view('/cards/print', 'cards.print')
    ->name('cards.print');
