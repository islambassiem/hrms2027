<?php

declare(strict_types=1);

namespace App\Concerns;

use App\Models\User;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

/**
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property-read User|null $creator
 * @property-read User|null $editor
 *
 * @method static void creating(Closure $callback)
 * @method static void updating(Closure $callback)
 *
 * @mixin Model
 */
trait HasUserStamps
{
    public static function bootHasUserStamps(): void
    {
        static::creating(function (Model $model): void {
            $userId = Auth::id();

            if (! $model->isDirty('created_by')) {
                $model->setAttribute('created_by', $userId);
            }

            if (! $model->isDirty('updated_by')) {
                $model->setAttribute('updated_by', $userId);
            }
        });

        static::updating(function (Model $model): void {
            if (! $model->isDirty('updated_by')) {
                $model->setAttribute('updated_by', Auth::id());
            }
        });
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
