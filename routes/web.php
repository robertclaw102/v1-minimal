<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'));
Route::get('/experience', fn () => view('experience'));
Route::get('/now', fn () => view('now'));
Route::get('/articles', fn () => view('articles'));
Route::get('/contact', fn () => view('contact'));
