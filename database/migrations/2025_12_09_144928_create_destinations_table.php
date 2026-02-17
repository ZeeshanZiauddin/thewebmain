<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('long_title')->nullable();
            $table->json('images')->nullable(); // store multiple image URLs as JSON
            $table->text('description')->nullable();
            $table->text('excerpt')->nullable();
            $table->json('faqs')->nullable(); // store FAQ items as JSON
            $table->morphs('destinationable'); // creates destinationable_id and destinationable_type
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};