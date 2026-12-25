<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->string('category')->default('logo_only')->after('title'); // logo_only | logo_with_description
            $table->string('logo')->nullable()->after('category');
            $table->longText('description')->nullable()->change();
            $table->integer('sort_order')->default(0)->after('description');
            $table->boolean('status')->default(true)->after('sort_order');
        });
    }

    public function down(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->dropColumn(['category', 'logo', 'sort_order', 'status']);
            $table->text('description')->nullable()->change();
        });
    }
};