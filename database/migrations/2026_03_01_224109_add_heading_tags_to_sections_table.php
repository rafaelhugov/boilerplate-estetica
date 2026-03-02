<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->string('title_tag')->default('h1')->nullable()->after('title');
            $table->string('subtitle_tag')->default('p')->nullable()->after('subtitle');
        });
    }

    public function down(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->dropColumn(['title_tag', 'subtitle_tag']);
        });
    }
};
