<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('universal_pages', function (Blueprint $table) {
            $table->string('quick_facts_btn1_text')->nullable()->after('quick_facts_description');
            $table->string('quick_facts_btn1_link')->nullable()->after('quick_facts_btn1_text');
            $table->string('quick_facts_btn2_text')->nullable()->after('quick_facts_btn1_link');
            $table->string('quick_facts_btn2_link')->nullable()->after('quick_facts_btn2_text');
        });
    }

    public function down(): void
    {
        Schema::table('universal_pages', function (Blueprint $table) {
            $table->dropColumn(['quick_facts_btn1_text', 'quick_facts_btn1_link', 'quick_facts_btn2_text', 'quick_facts_btn2_link']);
        });
    }
};
