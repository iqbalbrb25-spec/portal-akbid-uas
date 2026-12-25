<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\CommunityService;
use App\Models\Facility;
use App\Models\News;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@akbid.ac.id'],
            [
                'name' => 'Administrator Akbid',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $editor = User::updateOrCreate(
            ['email' => 'editor@akbid.ac.id'],
            [
                'name' => 'Editor Konten Akbid',
                'password' => Hash::make('password'),
                'role' => 'editor',
            ]
        );

        $programs = [
            [
                'name' => 'D3 Kebidanan',
                'slug' => 'd3-kebidanan',
                'degree' => 'Diploma III (A.Md.Keb)',
                'description' => 'Program studi unggulan yang mencetak bidan vokasi terampil, humanis, dan profesional dalam pelayanan kesehatan ibu dan anak di rumah sakit, puskesmas, maupun praktik mandiri.',
                'image_path' => null,
            ],
            [
                'name' => 'S1 Kebidanan',
                'slug' => 's1-kebidanan',
                'degree' => 'Sarjana Kebidanan (S.Keb)',
                'description' => 'Program pendidikan akademik kebidanan yang berfokus pada pengembangan ilmu kebidanan berbasis bukti (evidence-based practice), riset kesehatan ibu dan anak, serta kepemimpinan klinis.',
                'image_path' => null,
            ],
        ];

        foreach ($programs as $program) {
            Program::updateOrCreate(['slug' => $program['slug']], $program);
        }

        $facilities = [
            [
                'name' => 'Laboratorium Kebidanan',
                'slug' => 'laboratorium-kebidanan',
                'description' => 'Laboratorium simulasi persalinan, nifas, bayi baru lahir, dan keterampilan klinik dasar kebidanan dengan manekin modern.',
                'image_path' => null,
            ],
            [
                'name' => 'Perpustakaan Kampus',
                'slug' => 'perpustakaan-kampus',
                'description' => 'Koleksi buku teks kebidanan, jurnal ilmiah nasional & internasional, serta ruang baca nyaman dengan akses internet cepat.',
                'image_path' => null,
            ],
            [
                'name' => 'Ruang Kelas Modern',
                'slug' => 'ruang-kelas-modern',
                'description' => 'Ruang kuliah ber-AC yang dilengkapi proyektor multimedia dan sistem audio untuk mendukung pembelajaran interaktif.',
                'image_path' => null,
            ],
            [
                'name' => 'Asrama Mahasiswa',
                'slug' => 'asrama-mahasiswa',
                'description' => 'Hunian aman, bersih, dan kondusif bagi mahasiswa dengan pengawasan pembina asrama serta fasilitas penunjang kegiatan bersama.',
                'image_path' => null,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['slug' => $facility['slug']], $facility);
        }

        $newsItems = [
            [
                'user_id' => $admin->id,
                'title' => 'Akademi Kebidanan Gelar Wisuda Angkatan XVI Tahun 2026',
                'slug' => 'akademi-kebidanan-gelar-wisuda-angkatan-xvi-2026',
                'excerpt' => 'Sebanyak 120 lulusan D3 Kebidanan resmi diwisuda dan siap mengabdi di berbagai fasilitas layanan kesehatan.',
                'content' => 'Akademi Kebidanan menyelenggarakan Sidang Terbuka Senat dalam rangka Wisuda dan Angkat Sumpah Bidan Angkatan XVI. Direktur menyampaikan apresiasi kepada seluruh lulusan yang telah menunjukkan dedikasi tinggi selama masa studi dan praktik klinik.',
                'image_path' => null,
                'published_at' => now()->subDays(3),
            ],
            [
                'user_id' => $editor->id,
                'title' => 'Pelatihan Kegawatdaruratan Maternal & Neonatal bagi Mahasiswa Tingkat Akhir',
                'slug' => 'pelatihan-kegawatdaruratan-maternal-neonatal-2026',
                'excerpt' => 'Workshop intensif selama tiga hari untuk meningkatkan kesiapsiagaan mahasiswa menghadapi kasus kegawatdaruratan.',
                'content' => 'Bekerja sama dengan Ikatan Bidan Indonesia (IBI) setempat, Akademi Kebidanan mengadakan pelatihan keterampilan kegawatdaruratan maternal dan neonatal yang diikuti oleh seluruh mahasiswa tingkat akhir.',
                'image_path' => null,
                'published_at' => now()->subDays(7),
            ],
            [
                'user_id' => $editor->id,
                'title' => 'Kunjungan Studi Banding dan Kerja Sama Lahan Praktik Rumah Sakit',
                'slug' => 'kunjungan-studi-banding-kerja-sama-rumah-sakit',
                'excerpt' => 'Perluasan jejaring rumah sakit pendidikan guna mendukung kompetensi klinis mahasiswa kebidanan.',
                'content' => 'Pimpinan Akademi Kebidanan menandatangani nota kesepahaman (MoU) dengan beberapa rumah sakit daerah untuk memperluas fasilitas praktik klinik kebidanan bagi mahasiswa.',
                'image_path' => null,
                'published_at' => now()->subDays(12),
            ],
        ];

        foreach ($newsItems as $item) {
            News::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $announcements = [
            [
                'user_id' => $admin->id,
                'title' => 'Pendaftaran Mahasiswa Baru Gelombang I Tahun Akademik 2027/2028',
                'slug' => 'pendaftaran-mahasiswa-baru-gelombang-1-2027',
                'content' => 'Penerimaan Mahasiswa Baru Gelombang I resmi dibuka. Calon mahasiswa dapat mengisi formulir pendaftaran dan menyiapkan berkas administrasi sesuai ketentuan.',
                'event_date' => now()->addDays(14)->toDateString(),
                'is_active' => true,
            ],
            [
                'user_id' => $editor->id,
                'title' => 'Jadwal Ujian Akhir Semester (UAS) Ganjil 2026/2027',
                'slug' => 'jadwal-uas-ganjil-2026-2027',
                'content' => 'Diberitahukan kepada seluruh mahasiswa bahwa Ujian Akhir Semester Ganjil akan dilaksanakan mulai minggu depan. Harap memperhatikan tata tertib ujian dan membawa kartu peserta.',
                'event_date' => now()->addDays(7)->toDateString(),
                'is_active' => true,
            ],
            [
                'user_id' => $admin->id,
                'title' => 'Pengumpulan Laporan Praktik Kerja Lapangan (PKL)',
                'slug' => 'pengumpulan-laporan-pkl-2026',
                'content' => 'Batas akhir pengumpulan laporan Praktik Kerja Lapangan (PKL) ke bagian akademik paling lambat akhir bulan ini.',
                'event_date' => now()->addDays(20)->toDateString(),
                'is_active' => true,
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::updateOrCreate(['slug' => $announcement['slug']], $announcement);
        }

        $communityServices = [
            [
                'user_id' => $admin->id,
                'title' => 'Penyuluhan Kesehatan Ibu Hamil & Pencegahan Stunting',
                'slug' => 'penyuluhan-kesehatan-ibu-hamil-pencegahan-stunting',
                'category' => 'Penyuluhan',
                'location' => 'Desa Sukamaju, Kecamatan Tengah',
                'activity_date' => now()->subDays(10)->toDateString(),
                'lead_name' => 'Bd. Siti Rahmawati, M.Keb',
                'summary' => 'Edukasi gizi seimbang selama 1.000 hari pertama kehidupan bagi 45 ibu hamil dan kader posyandu.',
                'content' => 'Tim dosen dan mahasiswa Akademi Kebidanan melaksanakan penyuluhan intensif mengenai pentingnya asupan gizi seimbang, pemantauan kehamilan rutin (ANC), dan pencegahan stunting sejak dini kepada masyarakat Desa Sukamaju.',
                'image_path' => null,
            ],
            [
                'user_id' => $editor->id,
                'title' => 'Posyandu Balita & Pemeriksaan Tumbuh Kembang',
                'slug' => 'posyandu-balita-pemeriksaan-tumbuh-kembang',
                'category' => 'Posyandu',
                'location' => 'Kelurahan Harapan Baru',
                'activity_date' => now()->subDays(22)->toDateString(),
                'lead_name' => 'Bd. Nurul Hidayah, M.Tr.Keb',
                'summary' => 'Pendampingan penimbangan, pengukuran tinggi badan, serta konseling MP-ASI untuk 60 balita.',
                'content' => 'Mahasiswa semester akhir mendampingi kader posyandu setempat dalam pelayanan penimbangan balita, deteksi dini tumbuh kembang, serta pemberian makanan tambahan (PMT) bergizi.',
                'image_path' => null,
            ],
            [
                'user_id' => $editor->id,
                'title' => 'Bakti Sosial Pemeriksaan Kesehatan Gratis Ibu & Lansia',
                'slug' => 'bakti-sosial-pemeriksaan-kesehatan-gratis',
                'category' => 'Bakti Sosial',
                'location' => 'Balai Warga RT 04, Kelurahan Sejahtera',
                'activity_date' => now()->subDays(35)->toDateString(),
                'lead_name' => 'Bd. Dewi Lestari, S.ST., M.Kes',
                'summary' => 'Pemeriksaan tekanan darah, gula darah, dan konseling kesehatan reproduksi bagi lebih dari 80 warga.',
                'content' => 'Dalam rangka memperingati Hari Kesehatan Nasional, sivitas akademika menggelar bakti sosial berupa pemeriksaan kesehatan gratis dan pembagian paket kebutuhan kesehatan dasar.',
                'image_path' => null,
            ],
        ];

        foreach ($communityServices as $service) {
            CommunityService::updateOrCreate(['slug' => $service['slug']], $service);
        }
    }
}
