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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained()->onDelete('cascade');
            $table->foreignId('model_id')->constrained()->onDelete('cascade');
            $table->year('year')->nullable();
            $table->integer('mileage')->nullable()->comment('Пробег в километрах');
            $table->string('color', 50)->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Индексы
            $table->index(['brand_id', 'model_id']);
            $table->index('year');
            $table->index('mileage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
