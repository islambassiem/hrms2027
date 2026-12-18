<?php

use App\Actions\DeleteModelAction;
use App\Exceptions\ModelInUseException;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

beforeEach(function (): void {
    Schema::create('temporary_models', function (Blueprint $table): void {
        $table->id();
        $table->string('name');
        $table->timestamps();
    });

    Schema::create('temporary_references', function (Blueprint $table): void {
        $table->id();

        $table->foreignId('model_id')
            ->constrained('temporary_models');
    });
});

afterEach(function (): void {
    Schema::dropIfExists('temporary_references');
    Schema::dropIfExists('temporary_models');
});

function temporaryModel(): Model
{
    return new #[Unguarded]
    #[Table(name: 'temporary_models')]
    class extends Model {};
}

it('deletes an eloquent model', function (): void {
    $model = temporaryModel();

    $model->name = 'Test';
    $model->save();

    resolve(DeleteModelAction::class, [
        'model' => $model,
    ])->handle();

    expect(
        DB::table('temporary_models')->where('id', $model->id)->exists()
    )->toBeFalse();
});

it('throws ModelInUseException when the model is referenced', function (): void {
    $model = temporaryModel();

    $model->name = 'Test';
    $model->save();

    DB::table('temporary_references')->insert([
        'model_id' => $model->id,
    ]);

    expect(fn () => resolve(DeleteModelAction::class, [
        'model' => $model,
    ])->handle())->toThrow(ModelInUseException::class);

    expect(
        DB::table('temporary_models')->where('id', $model->id)->exists()
    )->toBeTrue();
});
