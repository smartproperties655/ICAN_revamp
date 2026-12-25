<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('universal_pages', function (Blueprint $table) {
            $table->boolean('link_boxes_enabled')->default(false)->after('quick_facts_items');
            $table->string('link_boxes_title')->nullable()->after('link_boxes_enabled');
            $table->text('link_boxes_description')->nullable()->after('link_boxes_title');
            $table->json('link_boxes_items')->nullable()->after('link_boxes_description');
        });
    }

    public function down(): void
    {
        Schema::table('universal_pages', function (Blueprint $table) {
            $table->dropColumn(['link_boxes_enabled', 'link_boxes_title', 'link_boxes_description', 'link_boxes_items']);
        });
    }
};
