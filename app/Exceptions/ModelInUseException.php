<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Database\Eloquent\Model;

class ModelInUseException extends Exception
{
    public function __construct(Model $model)
    {
        $name = class_basename($model);

        parent::__construct(
            "Cannot delete {$name} because it is being referenced by other records."
        );
    }
}
