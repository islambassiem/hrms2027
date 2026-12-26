<?php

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
        Schema::create('leave_type_tiers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('leave_type_id')->constrained();
            $table->unsignedSmallInteger('from_day');
            $table->unsignedSmallInteger('to_day');
            $table->unsignedTinyInteger('pay_percent');
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();

            $table->unique(['leave_type_id', 'from_day']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_type_tiers');
    }
};
