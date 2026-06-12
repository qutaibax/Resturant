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
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();

            $table->string('name');

            $table->foreignId('type_id')
                ->constrained('types')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('city_name');

            $table->string('location');

            $table->string('phone_number');

           $table->decimal('initial_rating', 3, 1)->default(0);

            $table->time('open_time');

            $table->time('close_time');

            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurants');
    }
};