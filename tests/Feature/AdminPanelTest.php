<?php

namespace Tests\Feature;

use App\Models\Gallery;
use App\Models\JobListing;
use App\Models\Partner;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_admin_routes(): void
    {
        $this->get(route('admin.jobs.index'))->assertRedirect(route('login'));
        $this->get(route('admin.partners.index'))->assertRedirect(route('login'));
        $this->get(route('admin.galleries.index'))->assertRedirect(route('login'));
        $this->get(route('admin.settings.edit'))->assertRedirect(route('login'));
    }

    public function test_admin_can_create_update_and_delete_job_listing(): void
    {
        $admin = User::factory()->create();
        $partner = Partner::query()->create([
            'name' => 'PT. Uji Coba',
            'abbr' => 'UC',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($admin);

        $this->get(route('admin.jobs.create'))
            ->assertOk()
            ->assertSee('1. Informasi Utama Lowongan')
            ->assertSee('2. Deskripsi Pekerjaan')
            ->assertSee('3. Daftar Kualifikasi')
            ->assertSee('name="qualifications[]"', false)
            ->assertSee('name="documents[]"', false)
            ->assertSee('Tambah Kualifikasi')
            ->assertSee('Tambah Berkas');

        $createResponse = $this->post(route('admin.jobs.store'), [
            'partner_id' => $partner->id,
            'title' => 'Staff Administrasi',
            'location' => 'Bumiayu, Brebes',
            'education_level' => 'SMA/SMK',
            'education_text' => 'SMA / SMK Sederajat',
            'deadline' => '2026-12-31',
            'status' => 'Dibuka',
            'short_qualification' => 'Lulusan SMA/SMK rapi dan teliti.',
            'description' => '<p>Tugas admin kantor.</p><p><a href="https://example.com/daftar" target="_blank" rel="noopener noreferrer" class="ejobs-apply-btn">Daftar Online</a></p>',
            'qualifications' => ['Usia maks 25 tahun', 'Menguasai Ms Office', ''],
            'documents' => ['CV Terbaru', 'Fotokopi KTP'],
        ]);

        $createResponse->assertRedirect(route('admin.jobs.index'));

        $job = JobListing::query()->where('slug', 'staff-administrasi')->firstOrFail();
        $this->assertSame('Dibuka', $job->status);
        $this->assertSame(['Usia maks 25 tahun', 'Menguasai Ms Office'], $job->qualifications);
        $this->assertSame(['CV Terbaru', 'Fotokopi KTP'], $job->documents);
        $this->assertStringContainsString('ejobs-apply-btn', $job->description);

        $this->put(route('admin.jobs.update', $job), [
            'partner_id' => $partner->id,
            'title' => 'Staff Administrasi Senior',
            'slug' => $job->slug,
            'location' => 'Brebes',
            'education_level' => 'D3',
            'education_text' => 'Minimal D3',
            'deadline' => '2026-12-31',
            'status' => 'Ditutup',
            'short_qualification' => 'Pengalaman minimal 1 tahun.',
            'description' => '<p>Deskripsi diperbarui.</p>',
            'qualifications' => ['Minimal D3'],
            'documents' => ['CV'],
        ])->assertRedirect(route('admin.jobs.index'));

        $this->assertSame('Ditutup', $job->fresh()->status);

        $this->delete(route('admin.jobs.destroy', $job))
            ->assertRedirect(route('admin.jobs.index'));

        $this->assertDatabaseMissing('job_listings', ['id' => $job->id]);
    }

    public function test_admin_can_manage_partners_with_logo_upload(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $this->post(route('admin.partners.store'), [
            'name' => 'PT. Mitra Baru',
            'abbr' => 'mb',
            'sort_order' => 1,
            'is_active' => '1',
            'logo' => UploadedFile::fake()->image('logo.png'),
        ])->assertRedirect(route('admin.partners.index'));

        $partner = Partner::query()->where('name', 'PT. Mitra Baru')->firstOrFail();
        $this->assertSame('MB', $partner->abbr);
        Storage::disk('public')->assertExists($partner->logo_path);

        $this->delete(route('admin.partners.destroy', $partner))
            ->assertRedirect(route('admin.partners.index'));

        $this->assertDatabaseMissing('partners', ['id' => $partner->id]);
    }

    public function test_admin_can_manage_galleries_and_site_settings(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $this->post(route('admin.galleries.store'), [
            'title' => 'Rekrutmen Batch 1',
            'category' => Gallery::CATEGORIES[0],
            'description' => 'Kegiatan seleksi gelombang pertama.',
            'sort_order' => 1,
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('kegiatan.jpg'),
        ])->assertRedirect(route('admin.galleries.index'));

        $gallery = Gallery::query()->where('title', 'Rekrutmen Batch 1')->firstOrFail();
        Storage::disk('public')->assertExists($gallery->image_path);

        $this->put(route('admin.settings.update'), [
            'legal_document' => UploadedFile::fake()->create('surat-izin.pdf', 100, 'application/pdf'),
            'contact_address' => 'Jl. Diponegoro No. 57, Bumiayu',
            'contact_phone' => '0289-555057',
            'contact_hours' => 'Senin - Sabtu, 08.00 - 16.00 WIB',
            'contact_email' => 'admin@e-jobs57.com',
        ])->assertRedirect(route('admin.settings.edit'));

        $settings = SiteSetting::allAsMap();
        $this->assertStringEndsWith('.pdf', $settings['legal_document_path']);
        Storage::disk('public')->assertExists($settings['legal_document_path']);
        $this->assertSame('Jl. Diponegoro No. 57, Bumiayu', $settings['contact_address']);
    }
}
