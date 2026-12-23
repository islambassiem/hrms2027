<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function (): void {
    $date = fake()->randomFloat(2, 3, 5);

    dd($date);
});
