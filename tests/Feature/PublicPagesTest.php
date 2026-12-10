<?php

namespace Tests\Feature;

use App\Models\JobListing;
use App\Models\SiteSetting;
use Database\Seeders\EjobsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(EjobsSeeder::class);
    }

    public function test_home_page_renders_company_profile_and_footer_login_without_whatsapp(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('E-JOBS57')
            ->assertSee('/images/logo-circle.png')
            ->assertSee('Tentang Kami')
            ->assertSee('Mitra Perusahaan')
            ->assertDontSee('partner-search')
            ->assertDontSee('Cari nama perusahaan mitra...')
            ->assertSee('Kontak')
            ->assertSee('Admin Login')
            ->assertSee(route('login'), false)
            ->assertDontSee('wa.me', false)
            ->assertDontSee('WhatsApp')
            ->assertDontSee('Chat Admin')
            ->assertDontSee('Dokumentasi Utama E-JOBS57')
            ->assertDontSee('Visi &amp; Misi', false);
    }

    public function test_lowongan_page_renders_db_jobs_without_whatsapp_or_panduan(): void
    {
        $response = $this->get(route('lowongan'));

        $response->assertOk()
            ->assertSee('Lowongan Kerja Resmi')
            ->assertSee('operator-produksi-komponen-otomotif-aisin')
            ->assertDontSee('wa.me', false)
            ->assertDontSee('Panduan Alur Melamar Kerja di E-JOBS57 Bumiayu');
    }

    public function test_lowongan_detail_page_renders_rich_description_and_strips_scripts(): void
    {
        $job = JobListing::query()->where('slug', 'operator-produksi-komponen-otomotif-aisin')->firstOrFail();
        $job->update([
            'description' => '<p>Silakan daftar melalui tautan berikut:</p><p><a href="https://forms.example.com/lamar" target="_blank" rel="noopener noreferrer" class="ejobs-apply-btn">Lamar Sekarang</a></p><script>alert(1)</script>',
        ]);

        $response = $this->get(route('lowongan.show', $job->slug));

        $response->assertOk()
            ->assertSee('Operator Produksi Komponen Otomotif')
            ->assertSee('PT. Aisin Indonesia')
            ->assertSee('Lamar Sekarang')
            ->assertSee('https://forms.example.com/lamar', false)
            ->assertSee('ejobs-apply-btn', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('wa.me', false)
            ->assertDontSee('Lamar via WhatsApp');
    }

    public function test_lowongan_detail_page_returns_404_for_unknown_slug(): void
    {
        $this->get('/lowongan/tidak-ditemukan')->assertNotFound();
    }

    public function test_empty_contact_fields_are_hidden_on_home_and_footer(): void
    {
        SiteSetting::setMany([
            'contact_phone' => '',
            'contact_hours' => 'Senin - Sabtu',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Telepon Kantor')
            ->assertSee('Jam Operasional');

        SiteSetting::setMany([
            'contact_address' => '',
            'contact_phone' => '',
            'contact_hours' => '',
            'contact_email' => '',
            'social_instagram' => '',
            'social_facebook' => '',
            'social_tiktok' => '',
            'maps_embed_url' => '',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertDontSee('Alamat Kantor')
            ->assertDontSee('Telepon Kantor')
            ->assertDontSee('Jam Operasional')
            ->assertDontSee('Media Sosial Resmi')
            ->assertDontSee('Kontak Resmi')
            ->assertDontSee('id="kontak"', false);
    }

    public function test_legalitas_page_renders_surat_image_only(): void
    {
        $response = $this->get(route('legalitas'));

        $response->assertOk()
            ->assertSee('Legalitas')
            ->assertSee('/images/surat-legalitas.jpeg')
            ->assertDontSee('Preview Dokumen Ukuran Penuh');
    }

    public function test_legalitas_page_renders_pdf_when_pdf_is_configured(): void
    {
        SiteSetting::setMany([
            'legal_document_path' => 'legal/dokumen-resmi.pdf',
        ]);

        $response = $this->get(route('legalitas'));

        $response->assertOk()
            ->assertSee('dokumen-resmi.pdf')
            ->assertSee('Buka / Unduh Dokumen PDF');
    }

    public function test_galeri_page_renders_gallery_from_database(): void
    {
        $response = $this->get(route('galeri'));

        $response->assertOk()
            ->assertSee('Galeri Kegiatan')
            ->assertSee('Kegiatan Rekrutmen')
            ->assertSee('Tes Tertulis')
            ->assertSee('kegiatan-1.jpg');
    }
}
