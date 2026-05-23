<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('user.pages.home');
});

Route::get('/about', function () {
    return view('user.pages.about');
});

Route::get('/program', function () {
    return view('user.pages.program');
});

Route::get('/program-teens', function () {
    return view('user.pages.program.program-teens');
});

Route::get('/program-lectures', function () {
    return view('user.pages.program.program-lectures');
});

Route::get('/program-parents', function () {
    return view('user.pages.program.program-parents');
});

Route::get('/product', function () {
    return view('user.pages.product');
});

Route::get('/blog', function () {
    return view('user.pages.blog');
});
