<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('selamat_datang');

});

Route::get('/hello', function () {
    return ('Hello, Bayy');
});
Route::get('/user/{name}', function ($name) {
    return "Nama saya $name";
});
Route::get('/greet/{name?}', function($name = 'Guest') {
    return "Halo, $name";
});
Route::get('/profile', function () {
    return view('profile');
});
Route::get('/about', function () {
    return view('about', ['name' => 'Bayuu  ']);
});
Route::get('/home', function () {
    return 'Halo, Ini adalah halaman Home';
})->name('home.page');
?>