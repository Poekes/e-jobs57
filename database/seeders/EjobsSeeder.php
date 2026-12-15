<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\JobApplicationField;
use App\Models\JobListing;
use App\Models\Partner;
use App\Models\SiteSetting;
use App\Support\EjobsData;
use Illuminate\Database\Seeder;

class EjobsSeeder extends Seeder
{
    public function run(): void
    {
        $partnersByName = [];

        foreach (EjobsData::partners() as $index => $partnerData) {
            $partner = Partner::query()->updateOrCreate(
                ['name' => $partnerData['name']],
                [
                    'abbr' => $partnerData['abbr'],
                    'logo_path' => $partnerData['logo'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
            $partnersByName[$partner->name] = $partner;
        }

        $deadlines = [
            1 => '2026-12-30',
            2 => '2026-12-28',
            3 => '2026-12-25',
            4 => '2026-12-24',
            5 => '2026-12-22',
            6 => '2026-12-20',
            7 => '2026-12-05',
            8 => '2026-12-01',
        ];

        foreach (EjobsData::jobs() as $jobData) {
            $partner = $partnersByName[$jobData['company']] ?? null;
            if (! $partner) {
                continue;
            }

            $job = JobListing::query()->updateOrCreate(
                ['slug' => $jobData['slug']],
                [
                    'partner_id' => $partner->id,
                    'title' => $jobData['title'],
                    'location' => $jobData['location'],
                    'education_level' => $jobData['educationLevel'],
                    'education_text' => $jobData['educationText'],
                    'deadline' => $deadlines[$jobData['id']] ?? '2026-12-31',
                    'status' => $jobData['status'],
                    'accepts_online_applications' => true,
                    'short_qualification' => $jobData['shortQual'],
                    'description' => '<p>'.e($jobData['description']).'</p>',
                    'qualifications' => $jobData['qualifications'],
                    'documents' => $jobData['documents'],
                ]
            );

            if ($job->applicationFields()->count() === 0) {
                foreach (SiteSetting::defaultApplicationFieldDefinitions() as $fieldIdx => $fieldDef) {
                    JobApplicationField::query()->create([
                        'job_listing_id' => $job->id,
                        'label' => $fieldDef['label'],
                        'field_type' => $fieldDef['field_type'],
                        'placeholder' => $fieldDef['placeholder'] ?? null,
                        'helper_text' => $fieldDef['helper_text'] ?? null,
                        'options' => $fieldDef['options'] ?? [],
                        'is_required' => (bool) ($fieldDef['is_required'] ?? true),
                        'sort_order' => $fieldIdx + 1,
                    ]);
                }
            }
        }

        $galleries = [
            [
                'title' => 'Tes Tertulis & Seleksi Calon Tenaga Kerja',
                'category' => 'Kegiatan Rekrutmen',
                'description' => 'Pelaksanaan tes tertulis dan verifikasi peserta seleksi calon tenaga kerja.',
                'image_path' => '/images/gallery/kegiatan-1.jpg',
            ],
            [
                'title' => 'Pembekalan & Pengarahan Calon Tenaga Kerja',
                'category' => 'Aktivitas Pencari Kerja',
                'description' => 'Sesi pengarahan kesiapan kerja dan kelengkapan administrasi sebelum seleksi.',
                'image_path' => '/images/gallery/kegiatan-2.jpg',
            ],
            [
                'title' => 'Presentasi & Briefing Rekrutmen Industri',
                'category' => 'Kegiatan Rekrutmen',
                'description' => 'Penyampaian informasi profil perusahaan dan tahapan tes kepada peserta.',
                'image_path' => '/images/gallery/kegiatan-3.jpg',
            ],
            [
                'title' => 'Pengarahan Peserta Seleksi di Aula',
                'category' => 'Aktivitas Pencari Kerja',
                'description' => 'Pendampingan dan pembekalan etika seleksi bagi calon tenaga kerja putra dan putri.',
                'image_path' => '/images/gallery/kegiatan-4.jpg',
            ],
            [
                'title' => 'Seleksi Daring Bersama Tim HRD Mitra',
                'category' => 'Kerja Sama Perusahaan',
                'description' => 'Pelaksanaan seleksi dan wawancara daring bersama tim HRD perusahaan mitra.',
                'image_path' => '/images/gallery/kegiatan-5.jpg',
            ],
            [
                'title' => 'Rekrutmen PT. Yamaha Motor Indonesia Manufacturing',
                'category' => 'Kerja Sama Perusahaan',
                'description' => 'Kegiatan rekrutmen resmi perusahaan mitra industri otomotif nasional.',
                'image_path' => '/images/gallery/kegiatan-6.jpg',
            ],
        ];

        Gallery::query()->where('image_path', 'like', '/images/gallery/galeri-%')->delete();

        foreach ($galleries as $index => $item) {
            Gallery::query()->updateOrCreate(
                ['image_path' => $item['image_path']],
                [
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'description' => $item['description'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }

        foreach (SiteSetting::defaults() as $key => $value) {
            SiteSetting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
