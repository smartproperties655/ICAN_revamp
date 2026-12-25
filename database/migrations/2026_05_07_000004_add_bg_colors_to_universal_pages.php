<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('universal_pages', function (Blueprint $table) {
            $table->string('hero_bg_color', 20)->nullable()->after('hero_secondary_cta_link');
            $table->string('bullets_bg_color', 20)->nullable()->after('bullets_items');
            $table->string('editor1_bg_color', 20)->nullable()->after('editor1_content');
            $table->string('cards1_bg_color', 20)->nullable()->after('cards1_items');
            $table->string('process_bg_color', 20)->nullable()->after('process_items');
            $table->string('cards2_bg_color', 20)->nullable()->after('cards2_items');
            $table->string('editor2_bg_color', 20)->nullable()->after('editor2_content');
            $table->string('cta1_bg_color', 20)->nullable()->after('cta1_secondary_link');
            $table->string('faq_bg_color', 20)->nullable()->after('faq_items');
            $table->string('cta2_bg_color', 20)->nullable()->after('cta2_secondary_link');
            $table->string('quick_facts_bg_color', 20)->nullable()->after('quick_facts_items');
            $table->string('link_boxes_bg_color', 20)->nullable()->after('link_boxes_items');
        });
    }

    public function down(): void
    {
        Schema::table('universal_pages', function (Blueprint $table) {
            $table->dropColumn([
                'hero_bg_color', 'bullets_bg_color', 'editor1_bg_color', 'cards1_bg_color',
                'process_bg_color', 'cards2_bg_color', 'editor2_bg_color', 'cta1_bg_color',
                'faq_bg_color', 'cta2_bg_color', 'quick_facts_bg_color', 'link_boxes_bg_color',
            ]);
        });
    }
};
