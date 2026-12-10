<?php

namespace App\Support;

class EjobsData
{
    /**
     * @return array<int, array{id: int, name: string, abbr: string, logo: ?string}>
     */
    public static function partners(): array
    {
        return [
            ['id' => 1, 'name' => 'PT. Aisin Indonesia', 'abbr' => 'AI', 'logo' => '/images/partners/aisin.svg'],
            ['id' => 2, 'name' => 'PT. Advics Manufacturing Indonesia', 'abbr' => 'AM', 'logo' => '/images/partners/advics.svg'],
            ['id' => 3, 'name' => 'PT. Federal Izumi Manufacturing', 'abbr' => 'FI', 'logo' => '/images/partners/federal-izumi.png'],
            ['id' => 4, 'name' => 'PT. Mekar Armada Jaya', 'abbr' => 'MA', 'logo' => '/images/partners/mekar-armada.png'],
            ['id' => 5, 'name' => 'PT. Solaria', 'abbr' => 'SL', 'logo' => '/images/partners/solaria.svg'],
            ['id' => 6, 'name' => 'PT. Yamaha Motor Indonesia Manufacturing', 'abbr' => 'YM', 'logo' => '/images/partners/yamaha.svg'],
            ['id' => 7, 'name' => 'PT. Tokai Rika Indonesia', 'abbr' => 'TR', 'logo' => '/images/partners/tokai-rika.png'],
            ['id' => 8, 'name' => 'PT. Dynaplast', 'abbr' => 'DP', 'logo' => '/images/partners/dynaplast.png'],
            ['id' => 9, 'name' => 'PT. Arta Batrindo', 'abbr' => 'AB', 'logo' => '/images/partners/arta-batrindo.png'],
            ['id' => 10, 'name' => 'PT. Bina Karya Prima', 'abbr' => 'BK', 'logo' => '/images/partners/bina-karya-prima.webp'],
            ['id' => 11, 'name' => 'PT. Sarana Inti Presisi', 'abbr' => 'SIP', 'logo' => null],
            ['id' => 12, 'name' => 'PT. Sinar Alum Sarana', 'abbr' => 'SA', 'logo' => '/images/partners/sinar-alum.png'],
            ['id' => 13, 'name' => 'PT. Gajah Tunggal', 'abbr' => 'GT', 'logo' => '/images/partners/gajah-tunggal.png'],
            ['id' => 14, 'name' => 'PT. Loves Semprong', 'abbr' => 'LS', 'logo' => '/images/partners/loves-semprong.svg'],
            ['id' => 15, 'name' => 'PT. Satya Raya Keramindo Indah', 'abbr' => 'SR', 'logo' => '/images/partners/satya-raya.png'],
        ];
    }

    /**
     * @return array<int, array{
     *     id: int,
     *     slug: string,
     *     title: string,
     *     company: string,
     *     companyAbbr: string,
     *     companyLogo: ?string,
     *     location: string,
     *     educationLevel: string,
     *     educationText: string,
     *     deadline: string,
     *     status: string,
     *     shortQual: string,
     *     description: string,
     *     qualifications: array<int, string>,
     *     documents: array<int, string>
     * }>
     */
    public static function jobs(): array
    {
        $partnersByName = [];
        foreach (self::partners() as $partner) {
            $partnersByName[$partner['name']] = $partner;
        }

        $rawJobs = [
            [
                'id' => 1,
                'slug' => 'operator-produksi-komponen-otomotif-aisin',
                'title' => 'Operator Produksi Komponen Otomotif',
                'company' => 'PT. Aisin Indonesia',
                'location' => 'Cikarang, Jawa Barat',
                'educationLevel' => 'SMA/SMK',
                'educationText' => 'SMA / SMK Sederajat',
                'deadline' => '30 Desember 2026',
                'status' => 'Dibuka',
                'shortQual' => 'Pria/Wanita usia 18–23 tahun, lulusan SMA/SMK sederajat, tinggi min. 165 cm (P) / 155 cm (W).',
                'description' => 'Bertanggung jawab menjalankan proses produksi, perakitan, dan pengecekan komponen otomotif sesuai standar operasional (SOP) dan target kualitas perusahaan.',
                'qualifications' => [
                    'Pria / Wanita, usia 18 – 23 tahun',
                    'Pendidikan minimal SMA / SMK semua jurusan',
                    'Tinggi badan minimal Pria 165 cm, Wanita 155 cm',
                    'Sehat jasmani dan rohani, tidak bertato dan tidak buta warna',
                    'Siap mengikuti tahapan seleksi melalui E-JOBS57 Bumiayu',
                ],
                'documents' => [
                    'Daftar Riwayat Hidup (CV) terbaru',
                    'Fotokopi KTP & Kartu Keluarga (KK)',
                    'Fotokopi Ijazah terakhir & Transkrip Nilai',
                    'SKCK aktif dari Kepolisian',
                    'Kartu Kuning (AK-1) dari Disnaker',
                    'Pas foto berwarna 3x4 & 4x6 (masing-masing 2 lembar)',
                ],
            ],
            [
                'id' => 2,
                'slug' => 'operator-assembly-machining-yamaha',
                'title' => 'Operator Assembly & Machining',
                'company' => 'PT. Yamaha Motor Indonesia Manufacturing',
                'location' => 'Karawang / Pulogadung',
                'educationLevel' => 'SMA/SMK',
                'educationText' => 'SMK Teknik / SMA IPA',
                'deadline' => '28 Desember 2026',
                'status' => 'Dibuka',
                'shortQual' => 'Pria maks. 22 tahun, lulusan SMK Teknik atau SMA IPA, rata-rata nilai ijazah min. 7.0.',
                'description' => 'Melakukan proses perakitan komponen mesin dan unit kendaraan bermotor dengan ketelitian tinggi serta menjaga keselamatan kerja di lini produksi.',
                'qualifications' => [
                    'Pria, usia 18 – 22 tahun',
                    'Lulusan SMK Teknik Mesin, Otomotif, Elektro, atau SMA IPA',
                    'Nilai rata-rata ujian sekolah minimal 7.0',
                    'Belum menikah dan bersedia bekerja sistem shift',
                    'Siap ditempatkan di pabrik Karawang atau Pulogadung',
                ],
                'documents' => [
                    'Surat Lamaran Kerja & CV lengkap',
                    'Fotokopi KTP elektronik & Kartu Keluarga',
                    'Fotokopi Ijazah & SKHUN/Transkrip Nilai legalisir',
                    'SKCK masih berlaku',
                    'Kartu Kuning (AK-1)',
                    'Surat Keterangan Sehat dari Dokter',
                ],
            ],
            [
                'id' => 3,
                'slug' => 'crew-restaurant-kitchen-server-solaria',
                'title' => 'Crew Restaurant (Kitchen & Server)',
                'company' => 'PT. Solaria',
                'location' => 'Jabodetabek & Jawa Tengah',
                'educationLevel' => 'SMA/SMK',
                'educationText' => 'SMA / SMK Sederajat',
                'deadline' => '25 Desember 2026',
                'status' => 'Dibuka',
                'shortQual' => 'Pria/Wanita usia 18–26 tahun, berpenampilan rapi, komunikatif, terbuka untuk fresh graduate.',
                'description' => 'Memberikan pelayanan terbaik kepada pelanggan di area restoran, menjaga kebersihan area kerja, serta membantu persiapan penyajian makanan sesuai standar mutu.',
                'qualifications' => [
                    'Pria / Wanita, usia 18 – 26 tahun',
                    'Pendidikan minimal SMA / SMK semua jurusan',
                    'Berpenampilan rapi, ramah, dan memiliki komunikasi yang baik',
                    'Bersedia bekerja dengan sistem shift dan pada hari libur nasional',
                    'Lulusan baru (fresh graduate) dipersilakan melamar',
                ],
                'documents' => [
                    'CV & Surat Lamaran Kerja',
                    'Fotokopi KTP & Kartu Keluarga',
                    'Fotokopi Ijazah terakhir',
                    'SKCK aktif',
                    'Kartu Kuning (AK-1)',
                    'Pas foto terbaru 4x6 (2 lembar)',
                ],
            ],
            [
                'id' => 4,
                'slug' => 'staff-quality-control-qc-lab-gajah-tunggal',
                'title' => 'Staff Quality Control (QC) Lab',
                'company' => 'PT. Gajah Tunggal',
                'location' => 'Tangerang, Banten',
                'educationLevel' => 'D3',
                'educationText' => 'Minimal D3 Teknik / Kimia',
                'deadline' => '24 Desember 2026',
                'status' => 'Dibuka',
                'shortQual' => 'Pria/Wanita maks. 25 tahun, lulusan D3 Teknik/Kimia, teliti dalam pengujian standar material.',
                'description' => 'Melakukan pengujian sampel bahan baku dan produk akhir di laboratorium kualitas serta menyusun laporan hasil inspeksi harian.',
                'qualifications' => [
                    'Pria / Wanita, usia maksimal 25 tahun',
                    'Pendidikan minimal D3 Teknik Mesin, Teknik Industri, atau Analis Kimia',
                    'Teliti, jujur, dan mampu mengoperasikan komputer (Ms. Excel)',
                    'Memahami dasar pengendalian mutu industri manufaktur',
                ],
                'documents' => [
                    'CV & Surat Lamaran',
                    'Fotokopi KTP & KK',
                    'Fotokopi Ijazah D3 & Transkrip Nilai',
                    'SKCK aktif',
                    'Kartu Kuning (AK-1)',
                ],
            ],
            [
                'id' => 5,
                'slug' => 'supervisor-produksi-injection-dynaplast',
                'title' => 'Supervisor Produksi Injection',
                'company' => 'PT. Dynaplast',
                'location' => 'Cikarang, Jawa Barat',
                'educationLevel' => 'S1',
                'educationText' => 'Minimal S1 Teknik Industri / Mesin',
                'deadline' => '22 Desember 2026',
                'status' => 'Dibuka',
                'shortQual' => 'Pria maks. 28 tahun, lulusan S1 Teknik, memiliki kemampuan kepemimpinan dan manajemen lini.',
                'description' => 'Mengawasi jalannya operasional mesin injection molding, mengatur jadwal kerja operator, dan memastikan pencapaian target efisiensi produksi.',
                'qualifications' => [
                    'Pria, usia maksimal 28 tahun',
                    'Pendidikan minimal S1 Teknik Industri atau Teknik Mesin',
                    'Memiliki jiwa kepemimpinan dan kemampuan pemecahan masalah',
                    'Bersedia bekerja dalam sistem shift',
                ],
                'documents' => [
                    'CV & Portofolio pengalaman (jika ada)',
                    'Fotokopi KTP & KK',
                    'Fotokopi Ijazah S1 & Transkrip Nilai',
                    'SKCK aktif',
                    'Kartu Kuning (AK-1)',
                ],
            ],
            [
                'id' => 6,
                'slug' => 'welder-perakitan-karoseri-mekar-armada',
                'title' => 'Welder / Perakitan Karoseri',
                'company' => 'PT. Mekar Armada Jaya',
                'location' => 'Magelang, Jawa Tengah',
                'educationLevel' => 'SMA/SMK',
                'educationText' => 'SMK Teknik Pengelasan / Mesin',
                'deadline' => '20 Desember 2026',
                'status' => 'Dibuka',
                'shortQual' => 'Pria usia 19–28 tahun, menguasai las listrik/MIG, penempatan area Jawa Tengah.',
                'description' => 'Melaksanakan pekerjaan pengelasan dan perakitan rangka bodi kendaraan sesuai gambar teknik dan standar keselamatan kerja.',
                'qualifications' => [
                    'Pria, usia 19 – 28 tahun',
                    'Lulusan SMK Teknik Pengelasan atau Teknik Mesin',
                    'Menguasai dasar pengelasan listrik / MIG / TIG',
                    'Diutamakan berdomisili di Jawa Tengah dan sekitarnya',
                ],
                'documents' => [
                    'CV & Surat Lamaran',
                    'Fotokopi KTP & KK',
                    'Fotokopi Ijazah SMK',
                    'SKCK aktif',
                    'Kartu Kuning (AK-1)',
                ],
            ],
            [
                'id' => 7,
                'slug' => 'operator-produksi-sistem-rem-advics',
                'title' => 'Operator Produksi Sistem Rem',
                'company' => 'PT. Advics Manufacturing Indonesia',
                'location' => 'Karawang, Jawa Barat',
                'educationLevel' => 'SMA/SMK',
                'educationText' => 'SMK Teknik Mesin / Otomotif',
                'deadline' => '05 Desember 2026',
                'status' => 'Ditutup',
                'shortQual' => 'Pria usia 18–22 tahun, lulusan SMK Teknik, sehat jasmani dan rohani.',
                'description' => 'Menjalankan proses permesinan dan perakitan komponen sistem pengereman kendaraan roda empat.',
                'qualifications' => [
                    'Pria, usia 18 – 22 tahun',
                    'Lulusan SMK Teknik Mesin / Otomotif',
                    'Sehat jasmani dan rohani',
                ],
                'documents' => [
                    'CV & Surat Lamaran',
                    'Fotokopi KTP & KK',
                    'Fotokopi Ijazah',
                    'SKCK & Kartu AK-1',
                ],
            ],
            [
                'id' => 8,
                'slug' => 'admin-logistik-gudang-bina-karya-prima',
                'title' => 'Admin Logistik & Gudang',
                'company' => 'PT. Bina Karya Prima',
                'location' => 'Bekasi, Jawa Barat',
                'educationLevel' => 'D3',
                'educationText' => 'Minimal D3 Manajemen / Akuntansi',
                'deadline' => '01 Desember 2026',
                'status' => 'Ditutup',
                'shortQual' => 'Pria/Wanita maks. 25 tahun, menguasai administrasi stok dan Ms. Office.',
                'description' => 'Mengelola pencatatan keluar masuk barang di gudang distribusi serta melakukan stok opname berkala.',
                'qualifications' => [
                    'Pria / Wanita, usia maksimal 25 tahun',
                    'Pendidikan minimal D3 Manajemen Logistik atau Akuntansi',
                    'Cekatan dan teliti dalam administrasi data',
                ],
                'documents' => [
                    'CV & Surat Lamaran',
                    'Fotokopi KTP & KK',
                    'Fotokopi Ijazah D3',
                    'SKCK & Kartu AK-1',
                ],
            ],
        ];

        return array_map(function (array $job) use ($partnersByName) {
            $partner = $partnersByName[$job['company']] ?? null;
            $job['companyAbbr'] = $partner['abbr'] ?? 'PT';
            $job['companyLogo'] = $partner['logo'] ?? null;

            return $job;
        }, $rawJobs);
    }

    /**
     * @return ?array<string, mixed>
     */
    public static function findJobBySlug(string $slug): ?array
    {
        foreach (self::jobs() as $job) {
            if ($job['slug'] === $slug) {
                return $job;
            }
        }

        return null;
    }
}
