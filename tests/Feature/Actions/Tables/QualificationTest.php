<?php

use App\Actions\Tables\Qualification\CreateQualificationAction;
use App\Actions\Tables\Qualification\DeleteQualificationAction;
use App\Actions\Tables\Qualification\UpdateQualificationAction;
use App\Data\QualificationData;
use App\Models\Qualification;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\assertDatabaseMissing;

it('creates a qualifications model', function (): void {
    $payload = Qualification::factory()->make();

    $created = resolve(CreateQualificationAction::class, [
        'data' => QualificationData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(Qualification::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());
});

it('fails to create a qualification model with invalid inputs', function (array $overrides): void {
    $payload = Qualification::factory()->make($overrides);

    expect(fn () => resolve(CreateQualificationAction::class, [
        'data' => QualificationData::from($payload),
    ])->handle())->toThrow(ValidationException::class);

})->with('invalid qualification creation inputs');

it('updates a qualification model', function (): void {
    $qualificaiton = Qualification::factory()->create();
    $payload = Qualification::factory()->make();

    $updated = resolve(UpdateQualificationAction::class, [
        'data' => QualificationData::from($payload),
        'qualification' => $qualificaiton,
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(Qualification::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());
});

it('fails to update qualification model with invalid input', function (array $overrides): void {
    $qualificaiton = Qualification::factory()->create();
    $payload = Qualification::factory()->make($overrides);

    expect(fn () => resolve(UpdateQualificationAction::class, [
        'data' => QualificationData::from($payload),
        'qualification' => $qualificaiton,
    ])->handle())->toThrow(ValidationException::class);
})->with('invalid qualification update inputs');

it('deletes a qualificaiton model', function (): void {
    $qualificaiton = Qualification::factory()->create();

    resolve(DeleteQualificationAction::class, [
        'qualification' => $qualificaiton,
    ])->handle();

    assertDatabaseMissing('qualifications', [
        'id' => $qualificaiton->id,
    ]);
});

dataset('invalid qualification creation inputs', [
    ...invalidQualification(),
    ...invalidForeignId('employee_id'),
]);

dataset('invalid qualification update inputs', [
    ...invalidQualification(),
]);

function invalidQualification()
{
    return [
        ...invalidForeignId('major_id'),
        ...invalidForeignId('major_id', required: false),
        ...invalidForeignId('educational_sublevel_id', required: false),
        ...invalidForeignId('included_specialty_id', required: false),
        ...invalidString('institution_name', max: 255),
        ...invalidString('college_name', max: 255, required: false),
        ...invalidForeignId('scientific_degree_id', required: false),
        ...invalidForeignId('graduation_country_id'),
        'is_last_qualification is missing' => [['is_last_qualification' => null]],
        'is_last_qualification is not boolean' => [['is_last_qualification' => 'true']],
        'is_authenticated is missing' => [['is_authenticated' => null]],
        'is_authenticated is not boolean' => [['is_authenticated' => 'true']],
        ...invalidForeignId('rating_id', required: false),
        'gpa is not a valid float' => [['gpa' => 3.123456]],
        'gpa is not a float' => [['gpa' => '3.123456']],
        ...invalidForeignId('gpa_type_id', required: false),
        ...invalidForeignId('study_type_id', required: false),
        ...invalidString('city', max: 255, required: false),
    ];
}
