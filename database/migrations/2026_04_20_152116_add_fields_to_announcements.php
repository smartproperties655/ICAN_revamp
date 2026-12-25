<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->date('announcement_date')->nullable()->after('description');
            $table->string('cta_text')->nullable()->after('announcement_date');
            $table->string('cta_type')->default('url')->after('cta_text'); // url | file
            $table->string('cta_url')->nullable()->after('cta_type');
            $table->string('cta_file')->nullable()->after('cta_url');
            $table->boolean('status')->default(true)->after('cta_file');
        });
    }

    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->dropColumn(['announcement_date','cta_text','cta_type','cta_url','cta_file','status']);
        });
    }
};