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
        Schema::table('job_listings', function (Blueprint $table) {
            $table->unsignedBigInteger('views_count')->default(0)->after('documents');
        });

        Schema::create('visitor_daily_stats', function (Blueprint $table) {
            $table->id();
            $table->date('stat_date')->index();
            $table->string('scope_key', 64);
            $table->string('type', 20)->index();
            $table->foreignId('job_listing_id')->nullable()->constrained('job_listings')->cascadeOnDelete();
            $table->unsignedBigInteger('visits')->default(0);
            $table->timestamps();

            $table->unique(['stat_date', 'scope_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitor_daily_stats');

        Schema::table('job_listings', function (Blueprint $table) {
            $table->dropColumn('views_count');
        });
    }
};
