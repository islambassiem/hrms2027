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
        Schema::create('organizational_units', function (Blueprint $table): void {
            $table->id();
            $table->string('name_en', 150);
            $table->string('name_ar', 150);
            $table->string('type')->nullable()->index();
            $table->foreignId('parent_id')->nullable()->constrained('organizational_units');
            $table->foreignId('head_id')->nullable();
            $table->string('code')->nullable();
            $table->integer('sort_order')->default(0)->index();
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
        Schema::dropIfExists('organizational_units');
    }
};
