<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Only update if the projects table exists and type column exists
        if (Schema::hasTable('projects') && Schema::hasColumn('projects', 'type')) {
            // Use raw SQL to change enum values for PostgreSQL
            DB::statement("ALTER TABLE projects ALTER COLUMN type TYPE varchar(255)");
            
            Schema::table('projects', function (Blueprint $table) {
                $table->enum('type', [
                    'social_media_campaign',
                    'digital_strategy',
                    'video_production',
                    'campaign_management',
                    'content_creation',
                    'influencer_collaboration',
                    'brand_building',
                    'analytics_reporting'
                ])->default('social_media_campaign')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('projects') && Schema::hasColumn('projects', 'type')) {
            DB::statement("ALTER TABLE projects ALTER COLUMN type TYPE varchar(255)");
            
            Schema::table('projects', function (Blueprint $table) {
                $table->enum('type', ['web_application', 'mobile_app', 'desktop_app', 'api', 'library', 'tool', 'game', 'other'])
                    ->default('web_application')->change();
            });
        }
    }
};
