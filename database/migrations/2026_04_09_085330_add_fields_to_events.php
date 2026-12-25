<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable()->after('title');
            $table->string('tagline')->nullable()->after('slug');
            $table->string('hero_image')->nullable()->after('event_category_id');
            $table->string('brochure')->nullable()->after('hero_image');

            // Date / Time / Venue
            $table->date('event_date')->nullable()->after('brochure');
            $table->string('event_time')->nullable()->after('event_date');
            $table->string('venue')->nullable()->after('event_time'); // Address or "Online"

            // Fee
            $table->string('currency')->default('PKR')->after('venue');
            $table->decimal('price', 10, 2)->nullable()->after('currency');
            $table->decimal('original_price', 10, 2)->nullable()->after('price');
            $table->boolean('is_free')->default(false)->after('original_price');

            // Quick info
            $table->string('duration')->nullable()->after('is_free');
            $table->string('language')->nullable()->after('duration');
            $table->string('certificate')->nullable()->after('language');
            $table->string('delivery_mode')->nullable()->after('certificate');

            // Tab content
            $table->longText('about_event')->nullable()->after('delivery_mode');
            $table->json('who_should_attend')->nullable()->after('about_event');
            $table->json('what_you_learn')->nullable()->after('who_should_attend');
            $table->json('what_to_expect')->nullable()->after('what_you_learn');
            $table->json('agenda')->nullable()->after('what_to_expect');
            $table->json('faqs')->nullable()->after('agenda');

            // Speaker
            $table->string('speaker_name')->nullable()->after('faqs');
            $table->string('speaker_detail')->nullable()->after('speaker_name');
            $table->string('speaker_image')->nullable()->after('speaker_detail');
            $table->string('speaker_linkedin')->nullable()->after('speaker_image');

            // SEO & Status
            $table->string('meta_title')->nullable()->after('speaker_linkedin');
            $table->text('meta_description')->nullable()->after('meta_title');
            $table->boolean('is_published')->default(false)->after('meta_description');
            $table->integer('sort_order')->default(0)->after('is_published');

            // Register link
            $table->string('register_link')->nullable()->after('sort_order');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'slug',
                'tagline',
                'hero_image',
                'brochure',
                'event_date',
                'event_time',
                'venue',
                'currency',
                'price',
                'original_price',
                'is_free',
                'duration',
                'language',
                'certificate',
                'delivery_mode',
                'about_event',
                'who_should_attend',
                'what_you_learn',
                'what_to_expect',
                'agenda',
                'faqs',
                'speaker_name',
                'speaker_detail',
                'speaker_image',
                'speaker_linkedin',
                'meta_title',
                'meta_description',
                'is_published',
                'sort_order',
                'register_link',
            ]);
        });
    }
};