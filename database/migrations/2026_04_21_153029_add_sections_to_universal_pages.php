<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('universal_pages', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable()->after('page_title');
            $table->string('page_type')->default('landing')->after('slug');
            $table->boolean('status')->default(true)->after('page_type');
            $table->string('seo_title')->nullable()->after('status');
            $table->text('seo_description')->nullable()->after('seo_title');
            $table->string('featured_image')->nullable()->after('seo_description');

            $table->boolean('hero_enabled')->default(false)->after('featured_image');
            $table->string('hero_eyebrow')->nullable();
            $table->string('hero_title')->nullable();
            $table->string('hero_subtitle')->nullable();
            $table->text('hero_description')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('hero_primary_cta_text')->nullable();
            $table->string('hero_primary_cta_link')->nullable();
            $table->string('hero_secondary_cta_text')->nullable();
            $table->string('hero_secondary_cta_link')->nullable();

            $table->boolean('bullets_enabled')->default(false);
            $table->string('bullets_title')->nullable();
            $table->text('bullets_intro')->nullable();
            $table->string('bullets_image')->nullable();
            $table->json('bullets_items')->nullable();

            $table->boolean('editor1_enabled')->default(false);
            $table->string('editor1_title')->nullable();
            $table->longText('editor1_content')->nullable();

            $table->boolean('cards1_enabled')->default(false);
            $table->string('cards1_title')->nullable();
            $table->text('cards1_intro')->nullable();
            $table->json('cards1_items')->nullable();

            $table->boolean('process_enabled')->default(false);
            $table->string('process_title')->nullable();
            $table->text('process_intro')->nullable();
            $table->json('process_items')->nullable();

            $table->boolean('cards2_enabled')->default(false);
            $table->string('cards2_title')->nullable();
            $table->text('cards2_intro')->nullable();
            $table->json('cards2_items')->nullable();

            $table->boolean('editor2_enabled')->default(false);
            $table->string('editor2_title')->nullable();
            $table->longText('editor2_content')->nullable();

            $table->boolean('cta1_enabled')->default(false);
            $table->string('cta1_title')->nullable();
            $table->text('cta1_description')->nullable();
            $table->string('cta1_primary_text')->nullable();
            $table->string('cta1_primary_link')->nullable();
            $table->string('cta1_secondary_text')->nullable();
            $table->string('cta1_secondary_link')->nullable();

            $table->boolean('faq_enabled')->default(false);
            $table->string('faq_title')->nullable();
            $table->text('faq_intro')->nullable();
            $table->json('faq_items')->nullable();

            $table->boolean('cta2_enabled')->default(false);
            $table->string('cta2_title')->nullable();
            $table->text('cta2_description')->nullable();
            $table->string('cta2_primary_text')->nullable();
            $table->string('cta2_primary_link')->nullable();
            $table->string('cta2_secondary_text')->nullable();
            $table->string('cta2_secondary_link')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('universal_pages', function (Blueprint $table) {
            $table->dropColumn([
                'slug','page_type','status','seo_title','seo_description','featured_image',
                'hero_enabled','hero_eyebrow','hero_title','hero_subtitle','hero_description','hero_image',
                'hero_primary_cta_text','hero_primary_cta_link','hero_secondary_cta_text','hero_secondary_cta_link',
                'bullets_enabled','bullets_title','bullets_intro','bullets_image','bullets_items',
                'editor1_enabled','editor1_title','editor1_content',
                'cards1_enabled','cards1_title','cards1_intro','cards1_items',
                'process_enabled','process_title','process_intro','process_items',
                'cards2_enabled','cards2_title','cards2_intro','cards2_items',
                'editor2_enabled','editor2_title','editor2_content',
                'cta1_enabled','cta1_title','cta1_description','cta1_primary_text','cta1_primary_link','cta1_secondary_text','cta1_secondary_link',
                'faq_enabled','faq_title','faq_intro','faq_items',
                'cta2_enabled','cta2_title','cta2_description','cta2_primary_text','cta2_primary_link','cta2_secondary_text','cta2_secondary_link',
            ]);
        });
    }
};