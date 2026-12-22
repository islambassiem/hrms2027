<?php

use App\Concerns\GeneratesArabicText;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    class Test
    {
        use GeneratesArabicText;
    }

    $test = new Test;

    return $test->arabicWord();
});
