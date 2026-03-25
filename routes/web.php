<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/game/');
});

Route::get('/game', function () {
    return redirect('/game/');
});
