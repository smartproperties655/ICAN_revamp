<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // Add new speakers JSON column
            $table->json('speakers')->nullable()->after('faqs');

            // Drop old 4 speaker columns
            $table->dropColumn([
                'speaker_name',
                'speaker_detail',
                'speaker_image',
                'speaker_linkedin',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('speakers');
            $table->string('speaker_name')->nullable();
            $table->text('speaker_detail')->nullable();
            $table->string('speaker_image')->nullable();
            $table->string('speaker_linkedin')->nullable();
        });
    }
};