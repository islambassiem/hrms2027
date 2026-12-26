<?php

use App\Enums\LeaveDayBasisEnum;
use App\Enums\LeaveTypeMethodEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('leave_types', function (Blueprint $table): void {
            $table->id();
            $table->string('name_en');
            $table->string('name_ar');
            $table->string('code', 30)->nullable()->unique();
            $table->string('method')->default(LeaveTypeMethodEnum::PER_EVENT->value); // accrual, tiered, per_event, unpaid
            $table->string('day_basis')->default(LeaveDayBasisEnum::CALENDAR->value); // calendar, working
            $table->decimal('days_per_event', 6, 2)->nullable();
            $table->unsignedSmallInteger('use_within_days')->nullable(); // days after the event
            $table->unsignedTinyInteger('max_times_in_service')->nullable();
            $table->unsignedSmallInteger('min_service_months')->default(0);
            $table->string('gender')->nullable(); // null = any
            $table->boolean('requires_attachment')->default(false);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_types');
    }
};
