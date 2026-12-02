<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::view('/learning-notes', 'learning-notes.index')->name('learning-notes.index');

Route::view('/sectors', 'sectors.index')->name('sectors.index');
