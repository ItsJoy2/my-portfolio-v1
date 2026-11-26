<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('site_title_bn')->nullable();
            $table->string('meta_description_bn', 320)->nullable();
            $table->string('hero_kicker_bn')->nullable();
            $table->string('hero_heading_bn')->nullable();
            $table->string('hero_role_bn')->nullable();
            $table->text('hero_subheading_bn')->nullable();
            $table->string('about_heading_bn')->nullable();
            $table->longText('about_content_bn')->nullable();
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->string('title_bn')->nullable();
            $table->longText('description_bn')->nullable();
        });

        Schema::table('skills', function (Blueprint $table) {
            $table->string('name_bn')->nullable();
            $table->string('category_bn')->nullable();
            $table->text('description_bn')->nullable();
        });

        Schema::table('blogs', function (Blueprint $table) {
            $table->string('title_bn')->nullable();
            $table->longText('content_bn')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropColumn(['title_bn', 'content_bn']);
        });

        Schema::table('skills', function (Blueprint $table) {
            $table->dropColumn(['name_bn', 'category_bn', 'description_bn']);
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['title_bn', 'description_bn']);
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'site_title_bn',
                'meta_description_bn',
                'hero_kicker_bn',
                'hero_heading_bn',
                'hero_role_bn',
                'hero_subheading_bn',
                'about_heading_bn',
                'about_content_bn',
            ]);
        });
    }
};
