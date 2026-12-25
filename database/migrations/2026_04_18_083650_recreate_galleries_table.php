<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Drop old galleries table and recreate with new structure
        Schema::dropIfExists('galleries');

        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();          // optional label e.g. "Main Gallery"
            $table->json('slide1')->nullable();           // array of {src, alt, sort_order}
            $table->json('slide2')->nullable();
            $table->json('slide3')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galleries');
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->integer('slide')->nullable();
            $table->string('images')->nullable();
            $table->timestamps();
        });
    }
};