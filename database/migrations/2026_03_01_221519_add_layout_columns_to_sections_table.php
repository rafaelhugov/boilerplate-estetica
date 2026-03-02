<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            // image_position: how the hero image is displayed
            $table->string('image_position')->default('background')->nullable()->after('image_path');
            // text_align: horizontal text alignment inside the hero
            $table->string('text_align')->default('center')->nullable()->after('image_position');
            // text_vertical: vertical text alignment inside the hero
            $table->string('text_vertical')->default('middle')->nullable()->after('text_align');
        });
    }

    public function down(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->dropColumn(['image_position', 'text_align', 'text_vertical']);
        });
    }
};
