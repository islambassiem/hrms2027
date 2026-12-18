<?php

namespace App\Actions;

use App\Exceptions\ModelInUseException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;

class DeleteModelAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public readonly Model $model,
    ) {
        //
    }

    public function handle(): void
    {
        try {
            $this->model->delete();
        } catch (QueryException $exception) { // @phpstan-ignore catch.neverThrown
            if ($this->isForeignKeyViolation($exception)) {
                throw new ModelInUseException($this->model);
            }

            throw $exception;
        }
    }

    private function isForeignKeyViolation(QueryException $exception): bool
    {
        $sqlState = $exception->errorInfo[0] ?? null;
        $driverCode = $exception->errorInfo[1] ?? null;

        return match (true) {
            $sqlState === '23503' => true, // PostgreSQL
            $sqlState === '23000' && $driverCode === 1451 => true, // MySQL
            $sqlState === '23000' && str_contains(
                strtolower($exception->getMessage()),
                'foreign key constraint failed',
            ) => true, // SQLite
            default => false,
        };
    }
}
