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
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description');
            $table->string('type'); // e.g. Cold Storage, Kitchen, Processing
            $table->string('location');
            $table->string('pricing_model'); // hour, day, session
            $table->decimal('base_price', 10, 2);
            $table->text('rules')->nullable();
            $table->json('photos')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('availability_schedule')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};
