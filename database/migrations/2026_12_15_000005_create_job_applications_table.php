<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_listing_id')->constrained('job_listings')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('application_code', 40)->unique();
            $table->string('applicant_name');
            $table->string('applicant_email');
            $table->string('applicant_phone', 50);
            $table->string('applicant_education', 100)->nullable();
            $table->text('applicant_address')->nullable();
            $table->text('cover_note')->nullable();
            $table->boolean('confirmed_requirements')->default(true);
            $table->string('status', 30)->default('Menunggu')->index();
            $table->text('admin_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['job_listing_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
