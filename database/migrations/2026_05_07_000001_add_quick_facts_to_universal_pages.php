<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('universal_pages', function (Blueprint $table) {
            $table->boolean('quick_facts_enabled')->default(false)->after('cta2_secondary_link');
            $table->string('quick_facts_title')->nullable()->after('quick_facts_enabled');
            $table->text('quick_facts_description')->nullable()->after('quick_facts_title');
            $table->json('quick_facts_items')->nullable()->after('quick_facts_description');
        });
    }

    public function down(): void
    {
        Schema::table('universal_pages', function (Blueprint $table) {
            $table->dropColumn(['quick_facts_enabled', 'quick_facts_title', 'quick_facts_description', 'quick_facts_items']);
        });
    }
};
