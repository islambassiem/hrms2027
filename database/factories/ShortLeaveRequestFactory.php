<?php

namespace Database\Factories;

use App\Enums\ShortLeaveRequestTypeEnum;
use App\Enums\WorkflowStatusEnum;
use App\Models\Employee;
use App\Models\ShortLeaveRequest;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ShortLeaveRequest>
 */
class ShortLeaveRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_id' => Employee::factory(),
            'type' => fake()->randomElement(ShortLeaveRequestTypeEnum::cases()),
            'date' => CarbonImmutable::parse(fake()->date()),
            'from' => $from = CarbonImmutable::parse(fake()->dateTime()),
            'to' => CarbonImmutable::parse($from->addHours(3)),
            'status' => fake()->randomElement(WorkflowStatusEnum::cases()),
        ];
    }
}
