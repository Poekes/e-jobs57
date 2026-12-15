<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->boolean('accepts_online_applications')->default(true)->after('status');
            $table->text('application_instructions')->nullable()->after('accepts_online_applications');
        });
    }

    public function down(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->dropColumn(['accepts_online_applications', 'application_instructions']);
        });
    }
};
