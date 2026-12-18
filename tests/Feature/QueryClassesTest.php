<?php

use App\Contracts\QueryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\File;

it('all query classes return an eloquent query builder', function (): void {
    $directory = app_path('Queries');

    $files = File::allFiles($directory);

    foreach ($files as $file) {
        $class = 'App\\Queries\\'.str_replace(
            ['/', '.php'],
            ['\\', ''],
            $file->getRelativePathname()
        );

        if (! class_exists($class)) {
            continue;
        }

        $instance = resolve($class);

        expect($class)
            ->toHaveMethod('query');

        expect($class)
            ->toImplement(QueryInterface::class);

        expect($instance->query())
            ->toBeInstanceOf(Builder::class);
    }
});
