<?php

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Route;

Route::get('/', function (): void {
    $now = CarbonImmutable::now();

    dd($now->format('Y-m-d'));
});
