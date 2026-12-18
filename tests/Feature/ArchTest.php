<?php

use App\Concerns\HasUserStamps;

arch()->preset()->php();
arch()->preset()->security();
arch()->preset()->laravel();

arch('lookup models use HasUserStamps trait')
    ->expect(fn (): string => "\App\Models")
    ->toUseTrait(HasUserStamps::class);
