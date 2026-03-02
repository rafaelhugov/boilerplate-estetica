<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->string('overlay_image_path')->nullable()->after('title_tag');
            $table->string('overlay_image_align')->default('right')->nullable()->after('overlay_image_path');
            $table->string('overlay_image_vertical')->default('middle')->nullable()->after('overlay_image_align');
            $table->string('button_align')->default('center')->nullable()->after('subtitle_tag');
            $table->json('buttons')->nullable()->after('button_align');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->dropColumn([
                'overlay_image_path',
                'overlay_image_align',
                'overlay_image_vertical',
                'button_align',
                'buttons',
            ]);
        });
    }
};
