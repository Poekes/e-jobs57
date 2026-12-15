<?php

namespace Tests\Feature;

use App\Models\JobApplication;
use App\Models\JobApplicationAnswer;
use App\Models\JobApplicationField;
use App\Models\JobListing;
use App\Models\Partner;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminApplicationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_configure_custom_application_fields_on_job_and_global_template(): void
    {
        $admin = User::factory()->create();
        $partner = Partner::query()->create([
            'name' => 'PT. Otomotif Maju',
            'abbr' => 'OM',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($admin);

        // Admin updates global default template
        $this->get(route('admin.application-template.edit'))->assertOk();
        $this->put(route('admin.application-template.update'), [
            'custom_fields' => [
                [
                    'label' => 'Berat Badan (kg)',
                    'field_type' => 'number',
                    'placeholder' => 'Contoh: 60',
                    'helper_text' => 'Isi angka saja',
                    'is_required' => '1',
                ],
            ],
        ])->assertRedirect(route('admin.application-template.edit'));

        $template = SiteSetting::getDefaultApplicationFields();
        $this->assertCount(1, $template);
        $this->assertSame('Berat Badan (kg)', $template[0]['label']);

        // Admin creates job with custom fields
        $this->post(route('admin.jobs.store'), [
            'partner_id' => $partner->id,
            'title' => 'Quality Control',
            'location' => 'Karawang',
            'education_level' => 'SMA/SMK',
            'education_text' => 'SMA / SMK IPA',
            'deadline' => '2026-12-31',
            'status' => 'Dibuka',
            'accepts_online_applications' => '1',
            'application_instructions' => 'Lampirkan scan sertifikat jika ada.',
            'short_qualification' => 'Teliti dan tidak buta warna.',
            'description' => '<p>Tugas QC inspeksi komponen.</p>',
            'qualifications' => ['Tidak buta warna'],
            'documents' => ['CV PDF'],
            'has_custom_fields_section' => '1',
            'custom_fields' => [
                [
                    'label' => 'Apakah Anda Buta Warna?',
                    'field_type' => 'select',
                    'options_text' => 'Tidak Buta Warna, Buta Warna Parsial',
                    'is_required' => '1',
                ],
                [
                    'label' => 'Upload CV PDF',
                    'field_type' => 'file',
                    'is_required' => '1',
                ],
            ],
        ])->assertRedirect(route('admin.jobs.index'));

        $job = JobListing::query()->where('slug', 'quality-control')->firstOrFail();
        $this->assertTrue($job->accepts_online_applications);
        $this->assertSame('Lampirkan scan sertifikat jika ada.', $job->application_instructions);
        $this->assertCount(2, $job->applicationFields);
        $this->assertSame(['Tidak Buta Warna', 'Buta Warna Parsial'], $job->applicationFields[0]->options);
    }

    public function test_admin_can_review_filter_export_and_delete_applications_and_view_applicants(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create();
        $partner = Partner::query()->create([
            'name' => 'PT. Mitra Sejahtera',
            'abbr' => 'MS',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $job = JobListing::query()->create([
            'partner_id' => $partner->id,
            'title' => 'Staff Gudang',
            'slug' => 'staff-gudang',
            'location' => 'Brebes',
            'education_level' => 'SMA/SMK',
            'education_text' => 'SMA/SMK',
            'deadline' => '2026-12-31',
            'status' => 'Dibuka',
            'accepts_online_applications' => true,
            'short_qualification' => 'Jujur dan cekatan.',
            'description' => '<p>Mengelola stok gudang.</p>',
            'qualifications' => ['Jujur'],
            'documents' => ['CV'],
        ]);

        $field = JobApplicationField::query()->create([
            'job_listing_id' => $job->id,
            'label' => 'Upload CV',
            'field_type' => 'file',
            'is_required' => true,
            'sort_order' => 1,
        ]);

        $applicant = User::factory()->applicant()->create([
            'name' => 'Rina Kartika',
            'email' => 'rina@example.com',
            'phone' => '081999888777',
        ]);

        $storedCvPath = UploadedFile::fake()->create('cv-rina.pdf', 100, 'application/pdf')
            ->store("applications/{$job->id}/{$applicant->id}", 'local');

        $application = JobApplication::query()->create([
            'job_listing_id' => $job->id,
            'user_id' => $applicant->id,
            'application_code' => 'E57-20261215-TEST1',
            'applicant_name' => 'Rina Kartika',
            'applicant_email' => 'rina@example.com',
            'applicant_phone' => '081999888777',
            'applicant_education' => 'SMK Akuntansi',
            'applicant_address' => 'Paguyangan, Brebes',
            'confirmed_requirements' => true,
            'status' => JobApplication::STATUS_WAITING,
        ]);

        $answer = JobApplicationAnswer::query()->create([
            'job_application_id' => $application->id,
            'job_application_field_id' => $field->id,
            'field_label' => 'Upload CV',
            'field_type' => 'file',
            'answer_text' => 'cv-rina.pdf',
            'file_path' => $storedCvPath,
            'file_name' => 'cv-rina.pdf',
            'sort_order' => 1,
        ]);

        $this->actingAs($admin);

        // Admin views applications index & filters
        $this->get(route('admin.applications.index'))
            ->assertOk()
            ->assertSee('Rina Kartika')
            ->assertSee('E57-20261215-TEST1');

        $this->get(route('admin.applications.index', ['q' => 'Rina', 'job_id' => $job->id]))
            ->assertOk()
            ->assertSee('Rina Kartika');

        // Export CSV
        $this->get(route('admin.applications.export'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        // Admin views application detail & downloads file
        $this->get(route('admin.applications.show', $application))
            ->assertOk()
            ->assertSee('Rina Kartika')
            ->assertSee('cv-rina.pdf');

        $this->get(route('admin.applications.file', [$application, $answer]))->assertOk();

        // Admin updates status & notes
        $this->patch(route('admin.applications.status', $application), [
            'status' => JobApplication::STATUS_INTERVIEW,
            'admin_notes' => 'Jadwal interview Senin pukul 09.00 WIB.',
        ])->assertRedirect(route('admin.applications.show', $application));

        $application->refresh();
        $this->assertSame(JobApplication::STATUS_INTERVIEW, $application->status);
        $this->assertSame('Jadwal interview Senin pukul 09.00 WIB.', $application->admin_notes);
        $this->assertSame($admin->id, $application->reviewed_by);

        // Admin views registered applicants list & detail
        $this->get(route('admin.applicants.index'))
            ->assertOk()
            ->assertSee('Rina Kartika');

        $this->get(route('admin.applicants.show', $applicant))
            ->assertOk()
            ->assertSee('E57-20261215-TEST1');

        // Admin deletes application and file is removed
        $this->delete(route('admin.applications.destroy', $application))
            ->assertRedirect(route('admin.applications.index'));

        $this->assertDatabaseMissing('job_applications', ['id' => $application->id]);
        Storage::disk('local')->assertMissing((string) $storedCvPath);
    }
}
