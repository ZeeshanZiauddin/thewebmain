<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('umrah_packages', function (Blueprint $table) {
            $table->id();

            $table->string('short_title')->nullable();
            $table->string('long_title')->nullable();
            $table->string('slug')->unique();

            $table->text('description')->nullable();
            $table->text('short_description')->nullable();

            $table->json('images')->nullable();
            $table->json('makkah')->nullable();
            $table->json('madinah')->nullable();
            $table->json('key_points')->nullable();

            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('discount', 10, 2)->nullable();

            $table->boolean('is_featured')->default(false);

            $table->foreignId('airline_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            $table->date('from_date')->nullable();
            $table->date('to_date')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('umrah_packages');
    }
};