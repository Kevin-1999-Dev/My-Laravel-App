<?php

use App\Http\Controllers\LearningNoteController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::resource('learning-notes', LearningNoteController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

Route::view('/sectors', 'sectors.index')->name('sectors.index');
