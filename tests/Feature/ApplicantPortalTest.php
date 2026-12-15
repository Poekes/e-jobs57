<?php

namespace Tests\Feature;

use App\Models\ApplicantProfile;
use App\Models\JobApplication;
use App\Models\JobApplicationAnswer;
use App\Models\JobApplicationField;
use App\Models\JobListing;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApplicantPortalTest extends TestCase
{
    use RefreshDatabase;

    private function createPartnerAndJob(array $jobOverrides = []): JobListing
    {
        $partner = Partner::query()->create([
            'name' => 'PT. Mitra Industri Nusantara',
            'abbr' => 'MIN',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        return JobListing::query()->create(array_merge([
            'partner_id' => $partner->id,
            'title' => 'Operator Produksi',
            'slug' => 'operator-produksi-min',
            'location' => 'Cikarang',
            'education_level' => 'SMA/SMK',
            'education_text' => 'SMA / SMK Sederajat',
            'deadline' => '2026-12-31',
            'status' => 'Dibuka',
            'accepts_online_applications' => true,
            'application_instructions' => 'Pastikan mengunggah CV format PDF.',
            'short_qualification' => 'Usia 18-24 tahun, sehat jasmani dan rohani.',
            'description' => '<p>Deskripsi pekerjaan operator produksi.</p>',
            'qualifications' => ['Usia 18-24 tahun', 'Lulusan SMA/SMK'],
            'documents' => ['CV Terbaru', 'Scan KTP'],
        ], $jobOverrides));
    }

    public function test_guests_are_redirected_to_pelamar_login_when_visiting_apply_or_portal_routes(): void
    {
        $job = $this->createPartnerAndJob();

        $this->get(route('pelamar.dashboard'))->assertRedirect(route('pelamar.login'));
        $this->get(route('pelamar.apply.create', $job->slug))->assertRedirect(route('pelamar.login'));
    }

    public function test_applicant_can_register_and_is_redirected_to_intended_job_application(): void
    {
        $job = $this->createPartnerAndJob();

        $this->get(route('pelamar.register'))->assertOk()->assertSee('Buat Akun Pelamar E-JOBS57');

        $response = $this->post(route('pelamar.register.store'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'education_level' => 'SMA/SMK',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'redirect' => route('pelamar.apply.create', $job->slug, false),
        ]);

        $response->assertRedirect(route('pelamar.apply.create', $job->slug, false));

        $user = User::query()->where('email', 'budi@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_APPLICANT, $user->role);
        $this->assertAuthenticatedAs($user);

        $this->assertDatabaseHas('applicant_profiles', [
            'user_id' => $user->id,
            'education_level' => 'SMA/SMK',
        ]);
    }

    public function test_applicant_cannot_access_admin_routes(): void
    {
        $applicant = User::factory()->applicant()->create();
        $this->actingAs($applicant);

        $this->get(route('dashboard'))->assertForbidden();
        $this->get(route('admin.jobs.index'))->assertForbidden();
        $this->get(route('admin.applications.index'))->assertForbidden();
        $this->get(route('admin.applicants.index'))->assertForbidden();
    }

    public function test_applicant_login_via_main_login_redirects_to_pelamar_dashboard(): void
    {
        $applicant = User::factory()->applicant()->create();

        $this->post(route('login.store'), [
            'email' => $applicant->email,
            'password' => 'password',
        ])->assertRedirect(route('pelamar.dashboard', absolute: false));
    }

    public function test_applicant_can_update_profile_and_upload_cv(): void
    {
        Storage::fake('local');
        $applicant = User::factory()->applicant()->create();
        $this->actingAs($applicant);

        $this->get(route('pelamar.profile.edit'))->assertOk()->assertSee('Biodata');

        $this->put(route('pelamar.profile.update'), [
            'name' => 'Siti Aminah',
            'email' => $applicant->email,
            'phone' => '089876543210',
            'nik' => '3329010101010001',
            'birth_place' => 'Brebes',
            'birth_date' => '2002-05-10',
            'gender' => 'Perempuan',
            'education_level' => 'SMA/SMK',
            'major' => 'SMK N 1 Bumiayu - Akuntansi',
            'address' => 'Jl. Diponegoro Bumiayu',
            'experience_summary' => 'Magang administrasi 6 bulan.',
            'default_cv' => UploadedFile::fake()->create('cv-siti.pdf', 120, 'application/pdf'),
        ])->assertRedirect(route('pelamar.profile.edit'));

        $profile = ApplicantProfile::query()->where('user_id', $applicant->id)->firstOrFail();
        $this->assertSame('3329010101010001', $profile->nik);
        Storage::disk('local')->assertExists((string) $profile->default_cv_path);

        $this->get(route('pelamar.profile.cv'))->assertOk();
    }

    public function test_applicant_can_apply_to_open_job_with_custom_fields_and_file_upload(): void
    {
        Storage::fake('local');
        $job = $this->createPartnerAndJob();

        $heightField = JobApplicationField::query()->create([
            'job_listing_id' => $job->id,
            'label' => 'Tinggi Badan (cm)',
            'field_type' => 'number',
            'is_required' => true,
            'sort_order' => 1,
        ]);

        $shiftField = JobApplicationField::query()->create([
            'job_listing_id' => $job->id,
            'label' => 'Bersedia Shift?',
            'field_type' => 'radio',
            'options' => ['Ya, Bersedia', 'Tidak'],
            'is_required' => true,
            'sort_order' => 2,
        ]);

        $agreeField = JobApplicationField::query()->create([
            'job_listing_id' => $job->id,
            'label' => 'Tidak bertato dan tidak bertindik',
            'field_type' => 'checkbox',
            'is_required' => true,
            'sort_order' => 3,
        ]);

        $cvField = JobApplicationField::query()->create([
            'job_listing_id' => $job->id,
            'label' => 'Upload CV Terbaru',
            'field_type' => 'file',
            'is_required' => true,
            'sort_order' => 4,
        ]);

        $applicant = User::factory()->applicant()->create([
            'name' => 'Andi Wijaya',
            'phone' => '081222333444',
        ]);
        $this->actingAs($applicant);

        $this->get(route('lowongan.show', $job->slug))
            ->assertOk()
            ->assertSee('Lamar Posisi Ini Sekarang');

        $this->get(route('pelamar.apply.create', $job->slug))
            ->assertOk()
            ->assertSee('Tinggi Badan (cm)')
            ->assertSee('Bersedia Shift?')
            ->assertSee('Upload CV Terbaru');

        // Missing required fields should fail validation
        $this->post(route('pelamar.apply.store', $job->slug), [
            'applicant_name' => 'Andi Wijaya',
            'applicant_phone' => '081222333444',
            'applicant_education' => 'SMK Otomotif',
            'applicant_address' => 'Bumiayu, Brebes',
        ])->assertSessionHasErrors([
            'confirmed_requirements',
            'fields.'.$heightField->id,
            'fields.'.$shiftField->id,
            'fields.'.$agreeField->id,
            'fields.'.$cvField->id,
        ]);

        // Valid submission
        $response = $this->post(route('pelamar.apply.store', $job->slug), [
            'applicant_name' => 'Andi Wijaya',
            'applicant_phone' => '081222333444',
            'applicant_education' => 'SMK Otomotif',
            'applicant_address' => 'Bumiayu, Brebes',
            'cover_note' => 'Siap bekerja keras dan disiplin.',
            'confirmed_requirements' => '1',
            'fields' => [
                $heightField->id => '170',
                $shiftField->id => 'Ya, Bersedia',
                $agreeField->id => '1',
                $cvField->id => UploadedFile::fake()->create('cv-andi.pdf', 150, 'application/pdf'),
            ],
        ]);

        $application = JobApplication::query()
            ->where('job_listing_id', $job->id)
            ->where('user_id', $applicant->id)
            ->firstOrFail();

        $response->assertRedirect(route('pelamar.applications.show', $application));
        $this->assertSame(JobApplication::STATUS_WAITING, $application->status);

        $cvAnswer = JobApplicationAnswer::query()
            ->where('job_application_id', $application->id)
            ->where('job_application_field_id', $cvField->id)
            ->firstOrFail();

        Storage::disk('local')->assertExists((string) $cvAnswer->file_path);

        // Applicant can view their application and download their file
        $this->get(route('pelamar.applications.show', $application))
            ->assertOk()
            ->assertSee($application->application_code)
            ->assertSee('170')
            ->assertSee('Ya, Bersedia');

        $this->get(route('pelamar.applications.file', [$application, $cvAnswer]))->assertOk();

        // Duplicate application is prevented
        $this->get(route('pelamar.apply.create', $job->slug))
            ->assertRedirect(route('pelamar.applications.show', $application));

        // Another applicant cannot view or download this application
        $otherApplicant = User::factory()->applicant()->create();
        $this->actingAs($otherApplicant);
        $this->get(route('pelamar.applications.show', $application))->assertForbidden();
        $this->get(route('pelamar.applications.file', [$application, $cvAnswer]))->assertForbidden();
    }

    public function test_applicant_cannot_apply_to_closed_job(): void
    {
        $closedJob = $this->createPartnerAndJob([
            'slug' => 'lowongan-tutup',
            'status' => 'Ditutup',
        ]);

        $applicant = User::factory()->applicant()->create();
        $this->actingAs($applicant);

        $this->get(route('pelamar.apply.create', $closedJob->slug))
            ->assertRedirect(route('lowongan.show', $closedJob->slug));

        $this->post(route('pelamar.apply.store', $closedJob->slug), [
            'applicant_name' => $applicant->name,
            'applicant_phone' => '0812345',
            'applicant_education' => 'SMA',
            'applicant_address' => 'Brebes',
            'confirmed_requirements' => '1',
        ])->assertRedirect(route('lowongan.show', $closedJob->slug));

        $this->assertDatabaseCount('job_applications', 0);
    }
}
