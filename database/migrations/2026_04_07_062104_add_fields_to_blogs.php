<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->foreignId('blog_category_id')->nullable()->after('title')
                ->constrained('blog_categories')->nullOnDelete();
            $table->string('slug')->unique()->nullable()->after('blog_category_id');
            $table->string('feature_image')->nullable()->after('slug');
            $table->string('author')->nullable()->after('feature_image');
            $table->string('read_time')->nullable()->after('author');   // e.g. "5 min read"
            $table->json('tags')->nullable()->after('read_time');       // ["tag1", "tag2"]

            // SEO
            $table->string('meta_title')->nullable()->after('detail');
            $table->text('meta_description')->nullable()->after('meta_title');
            $table->string('meta_keywords')->nullable()->after('meta_description');

            // Status
            $table->boolean('is_published')->default(false)->after('meta_keywords');
            $table->integer('sort_order')->default(0)->after('is_published');
            $table->timestamp('published_at')->nullable()->after('sort_order');
        });
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropForeign(['blog_category_id']);
            $table->dropColumn([
                'blog_category_id',
                'slug',
                'feature_image',
                'author',
                'read_time',
                'tags',
                'meta_title',
                'meta_description',
                'meta_keywords',
                'is_published',
                'sort_order',
                'published_at',
            ]);
        });
    }
};