<?php

use Illuminate\Support\Facades\File;

it('all action classes have a handle method', function (): void {
    $files = File::allFiles(app_path('Actions'));

    foreach ($files as $file) {
        $class = 'App\\Actions\\'.str_replace(
            ['/', '.php'],
            ['\\', ''],
            $file->getRelativePathname()
        );

        if (! class_exists($class)) {
            continue;
        }

        expect($class)->toHaveMethod('handle');
    }
});
