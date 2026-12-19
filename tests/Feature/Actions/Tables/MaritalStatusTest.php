<?php

use App\Actions\Tables\MaritalStatus\CreateMaritalStatusAction;
use App\Actions\Tables\MaritalStatus\DeleteMaritalStatusAction;
use App\Actions\Tables\MaritalStatus\UpdateMaritalStatusAction;
use App\Data\MaritalStatusData;
use App\Exceptions\ModelInUseException;
use App\Models\MaritalStatus;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseMissing;

it('creates a marital status model', function (): void {
    $payload = MaritalStatus::factory()->make();

    $created = resolve(CreateMaritalStatusAction::class, [
        'data' => MaritalStatusData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(MaritalStatus::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('marital_statuses', 1);
});

it('fails to create a marital status model when required fields are missing', function (array $overrides): void {
    $maritalStatus = MaritalStatus::factory()->make($overrides);

    expect(fn () => resolve(CreateMaritalStatusAction::class, [
        'data' => MaritalStatusData::from($maritalStatus),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required marital status fields');

it('updates a marital status model', function (): void {
    $status = MaritalStatus::factory()->create();
    $payload = MaritalStatus::factory()->make();

    $updated = resolve(UpdateMaritalStatusAction::class, [
        'data' => MaritalStatusData::from($payload),
        'status' => $status,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(MaritalStatus::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());

    assertDatabaseCount('marital_statuses', 1);
});

it('fails to update a marital status model when required fields are missing', function (array $overrides): void {
    $gender = MaritalStatus::factory()->make($overrides);

    expect(fn () => resolve(UpdateMaritalStatusAction::class, [
        'data' => MaritalStatusData::from($gender),
        'status' => MaritalStatus::factory()->create(),
    ])->handle())->toThrow(ValidationException::class);

})->with('missing required marital status fields');

it('deletes a marital status model', function (): void {
    $status = MaritalStatus::factory()->create();

    resolve(DeleteMaritalStatusAction::class, [
        'status' => $status,
    ])->handle();

    assertDatabaseMissing('marital_statuses', [
        'id' => $status->id,
    ]);
});

it('fails to delete a gender model when it is referenced', function (): void {
    Schema::create('temporary_marital_status_references', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('marital_status_id')->constrained('marital_statuses');
    });

    try {
        $status = MaritalStatus::factory()->create();

        DB::table('temporary_marital_status_references')->insert([
            'marital_status_id' => $status->id,
        ]);

        expect(fn () => resolve(DeleteMaritalStatusAction::class, [
            'status' => $status,
        ])->handle())->toThrow(ModelInUseException::class);
    } finally {
        Schema::dropIfExists('temporary_marital_status_references');
    }
});

dataset('missing required marital status fields', [
    'missing English name' => [['name_en' => null]],
    'very short English name' => [['name_en' => str_repeat('a', 1)]],
    'very long English name' => [['name_en' => str_repeat('a', 101)]],
    'missing Arabic name' => [['name_ar' => null]],
    'very short Arabic name' => [['name_ar' => str_repeat('a', 1)]],
    'very long Arabic name' => [['name_ar' => str_repeat('a', 101)]],
]);
