<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Alumni;

class AlumniSeeder extends Seeder
{
    public function run(): void
    {
        $alumni = [
            [
                'name' => 'Rizki Pratama',
                'graduation_year' => 2020,
                'university' => 'UI',
                'major' => 'Teknik Informatika',
                'description' => 'Lulus dengan predikat cumlaude dan saat ini bekerja sebagai software engineer di perusahaan teknologi terkemuka.',
            ],
            [
                'name' => 'Siti Aminah',
                'graduation_year' => 2020,
                'university' => 'UGM',
                'major' => 'Kedokteran',
                'description' => 'Menyelesaikan pendidikan kedokteran dan saat ini sedang menjalani profesi sebagai dokter di rumah sakit daerah.',
            ],
            [
                'name' => 'Budi Santoso',
                'graduation_year' => 2020,
                'university' => '-',
                'major' => 'Wirausaha',
                'description' => 'Mengembangkan usaha kuliner yang kini memiliki 10 cabang di berbagai kota.',
            ],
            [
                'name' => 'Dewi Lestari',
                'graduation_year' => 2021,
                'university' => 'IPB',
                'major' => 'Manajemen',
                'description' => 'Lulus dengan predikat summa cumlaude dan bekerja sebagai analis di perusahaan multinasional.',
            ],
            [
                'name' => 'Ahmad Fauzi',
                'graduation_year' => 2021,
                'university' => 'ITB',
                'major' => 'Teknik Mesin',
                'description' => 'Bekerja sebagai engineer di perusahaan otomotif terkemuka di Jepang.',
            ],
            [
                'name' => 'Fitri Handayani',
                'graduation_year' => 2021,
                'university' => 'UNJ',
                'major' => 'Pendidikan',
                'description' => 'Mengabdikan diri sebagai guru di daerah terpencil dan mendapat penghargaan sebagai guru inspiratif.',
            ],
            [
                'name' => 'Eko Prasetyo',
                'graduation_year' => 2022,
                'university' => 'UI',
                'major' => 'Hukum',
                'description' => 'Lulus dengan cumlaude dan saat ini bekerja sebagai pengacara di firma hukum ternama.',
            ],
            [
                'name' => 'Maya Sari',
                'graduation_year' => 2022,
                'university' => 'UI',
                'major' => 'Farmasi',
                'description' => 'Bekerja sebagai apoteker di rumah sakit dan aktif dalam penelitian pengembangan obat.',
            ],
            [
                'name' => 'Rudi Hermawan',
                'graduation_year' => 2022,
                'university' => 'ITS',
                'major' => 'Teknik Elektro',
                'description' => 'Mendirikan startup di bidang energi terbarukan dan mendapat penghargaan sebagai pengusaha muda inspiratif.',
            ],
            [
                'name' => 'Linda Wijaya',
                'graduation_year' => 2023,
                'university' => 'UGM',
                'major' => 'Psikologi',
                'description' => 'Bekerja sebagai psikolog di rumah sakit dan aktif memberikan konseling untuk komunitas.',
            ],
            [
                'name' => 'Hendra Gunawan',
                'graduation_year' => 2023,
                'university' => 'UI',
                'major' => 'Akuntansi',
                'description' => 'Bekerja sebagai auditor di kantor akuntan publik terkemuka dan memiliki sertifikasi profesional.',
            ],
            [
                'name' => 'Nina Susanti',
                'graduation_year' => 2023,
                'university' => 'UNPAD',
                'major' => 'Sastra Inggris',
                'description' => 'Bekerja sebagai penerjemah dan penulis lepas untuk beberapa media internasional.',
            ],
            [
                'name' => 'Andi Pratama',
                'graduation_year' => 2024,
                'university' => 'ITB',
                'major' => 'Teknik Informatika',
                'description' => 'Lulus dengan predikat cumlaude dan saat ini melanjutkan studi S2 di luar negeri dengan beasiswa.',
            ],
            [
                'name' => 'Rina Susanti',
                'graduation_year' => 2024,
                'university' => 'IPB',
                'major' => 'Manajemen',
                'description' => 'Mendirikan usaha katering sehat yang kini telah memiliki banyak pelanggan setia.',
            ],
            [
                'name' => 'Doni Setiawan',
                'graduation_year' => 2024,
                'university' => 'UNJ',
                'major' => 'Pendidikan',
                'description' => 'Mengabdikan diri sebagai guru honorer di desa kelahirannya dan aktif dalam kegiatan sosial.',
            ],
            [
                'name' => 'Fajar Nugroho',
                'graduation_year' => 2025,
                'university' => 'UI',
                'major' => 'Teknik Sipil',
                'description' => 'Baru lulus dan telah diterima bekerja di perusahaan konstruksi ternama di Indonesia.',
            ],
            [
                'name' => 'Siti Rahayu',
                'graduation_year' => 2025,
                'university' => 'UI',
                'major' => 'Keperawatan',
                'description' => 'Lulus dengan predikat cumlaude dan saat ini bekerja sebagai perawat di rumah sakit swasta ternama.',
            ],
            [
                'name' => 'Budi Santoso',
                'graduation_year' => 2025,
                'university' => 'IPB',
                'major' => 'Agribisnis',
                'description' => 'Mengembangkan usaha pertanian organik di kampung halaman dan membuka lapangan kerja bagi warga sekitar.',
            ],
        ];

        foreach ($alumni as $alumnus) {
            Alumni::create($alumnus);
        }
    }
}
