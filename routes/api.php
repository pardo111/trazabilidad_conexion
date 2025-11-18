<?php

use Illuminate\Support\Facades\Route;


Route::prefix('v1')->group(function () {

    Route::get('/meme', function () {
        return "holi salgo uwu";
    });



    
});
