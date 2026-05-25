<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Buku;
use App\Models\Informasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@smkn4bogor.sch.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'no_hp' => '081234567890',
            'foto' => 'default.png',
        ]);

        // Contoh Siswa
        User::create([
            'name' => 'Ahmad Rizky',
            'nisn' => '0012345678',
            'kelas' => 'XII RPL 1',
            'email' => 'ahmad@siswa.smkn4bogor.sch.id',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'no_hp' => '081298765432',
            'alamat' => 'Jl. Raya Bogor No. 45',
            'foto' => 'default.png',
        ]);

        User::create([
            'name' => 'Siti Nurhaliza',
            'nisn' => '0012345679',
            'kelas' => 'XI TKJ 2',
            'email' => 'siti@siswa.smkn4bogor.sch.id',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'no_hp' => '081311223344',
            'alamat' => 'Jl. Pajajaran No. 12',
            'foto' => 'default.png',
        ]);

        // Kategori
        $kategoris = [
            ['nama' => 'Pemrograman', 'warna' => '#f59e0b'],
            ['nama' => 'Jaringan Komputer', 'warna' => '#10b981'],
            ['nama' => 'Desain Grafis', 'warna' => '#ef4444'],
            ['nama' => 'Matematika', 'warna' => '#3b82f6'],
            ['nama' => 'Bahasa Indonesia', 'warna' => '#8b5cf6'],
            ['nama' => 'Bahasa Inggris', 'warna' => '#ec4899'],
            ['nama' => 'IPA', 'warna' => '#06b6d4'],
            ['nama' => 'IPS', 'warna' => '#f97316'],
            ['nama' => 'Agama', 'warna' => '#14b8a6'],
            ['nama' => 'Novel & Fiksi', 'warna' => '#a855f7'],
        ];

        foreach ($kategoris as $kat) {
            Kategori::create($kat);
        }

        // Buku Contoh
        $bukus = [
            [
                'judul' => 'Belajar Pemrograman PHP & Laravel',
                'penulis' => 'Budi Santoso',
                'penerbit' => 'Informatika Bandung',
                'tahun' => 2024,
                'isbn' => '978-602-1234-001',
                'jumlah' => 5,
                'jumlah_tersedia' => 5,
                'kategori_id' => 1,
                'deskripsi' => 'Buku panduan lengkap belajar PHP dari dasar hingga mahir dengan framework Laravel 11. Cocok untuk pemula maupun intermediate.',
            ],
            [
                'judul' => 'Jaringan Komputer: Konsep & Praktik',
                'penulis' => 'Dewi Lestari',
                'penerbit' => 'Andi Offset',
                'tahun' => 2023,
                'isbn' => '978-602-1234-002',
                'jumlah' => 3,
                'jumlah_tersedia' => 3,
                'kategori_id' => 2,
                'deskripsi' => 'Memahami konsep jaringan komputer dari OSI Layer hingga konfigurasi router dan switch.',
            ],
            [
                'judul' => 'Desain Grafis dengan Adobe Illustrator',
                'penulis' => 'Rina Wati',
                'penerbit' => 'Elex Media Komputindo',
                'tahun' => 2024,
                'isbn' => '978-602-1234-003',
                'jumlah' => 4,
                'jumlah_tersedia' => 4,
                'kategori_id' => 3,
                'deskripsi' => 'Panduan praktis membuat desain grafis profesional menggunakan Adobe Illustrator.',
            ],
            [
                'judul' => 'Matematika Kelas XII SMA',
                'penulis' => 'Tim Kemendikbud',
                'penerbit' => 'Kemendikbud RI',
                'tahun' => 2024,
                'isbn' => '978-602-1234-004',
                'jumlah' => 10,
                'jumlah_tersedia' => 10,
                'kategori_id' => 4,
                'deskripsi' => 'Buku teks matematika wajib untuk siswa kelas XII SMA/SMK kurikulum merdeka.',
            ],
            [
                'judul' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun' => 2019,
                'isbn' => '978-602-1234-005',
                'jumlah' => 3,
                'jumlah_tersedia' => 3,
                'kategori_id' => 10,
                'deskripsi' => 'Novel bestseller tentang perjuangan anak-anak Belitong untuk mendapatkan pendidikan yang layak.',
            ],
            [
                'judul' => 'HTML & CSS: Panduan Lengkap untuk Pemula',
                'penulis' => 'Jonas Firmansyah',
                'penerbit' => 'Nostra Books',
                'tahun' => 2024,
                'isbn' => '978-602-1234-006',
                'jumlah' => 6,
                'jumlah_tersedia' => 6,
                'kategori_id' => 1,
                'deskripsi' => 'Belajar membuat website dari nol dengan HTML5 dan CSS3. Dilengkapi dengan contoh proyek nyata.',
            ],
            [
                'judul' => 'English for Vocational Students',
                'penulis' => 'Michael Johnson',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun' => 2023,
                'isbn' => '978-602-1234-007',
                'jumlah' => 8,
                'jumlah_tersedia' => 8,
                'kategori_id' => 6,
                'deskripsi' => 'Buku bahasa Inggris khusus untuk siswa SMK dengan materi yang relevan dengan keahlian vocational.',
            ],
            [
                'judul' => 'Fisika Dasar: Mekanika & Termodinamika',
                'penulis' => 'Halliday & Resnick',
                'penerbit' => 'Erlangga',
                'tahun' => 2022,
                'isbn' => '978-602-1234-008',
                'jumlah' => 4,
                'jumlah_tersedia' => 4,
                'kategori_id' => 7,
                'deskripsi' => 'Buku referensi fisika dasar yang digunakan di berbagai universitas ternama.',
            ],
        ];

        foreach ($bukus as $buku) {
            Buku::create($buku);
        }

        // Informasi
        Informasi::create([
            'judul' => 'Selamat Datang di Perpustakaan SMKN 4 Bogor',
            'isi' => 'Perpustakaan SMKN 4 Bogor menyediakan koleksi lebih dari 5.000 buku dari berbagai kategori. Kami berkomitmen untuk mendukung kegiatan belajar mengajar dengan menyediakan sumber belajar yang berkualitas. Perpustakaan buka setiap hari Senin - Jumat pukul 07:00 - 16:00 WIB.',
            'tipe' => 'info_perpus',
            'aktif' => true,
        ]);

        Informasi::create([
            'judul' => 'Peraturan Peminjaman Buku',
            'isi' => '1. Siswa wajib menunjukkan kartu siswa saat meminjam buku. 2. Maksimal peminjaman 2 buku per siswa. 3. Masa peminjaman maksimal 7 hari. 4. Denda keterlambatan Rp 500/hari/buku. 5. Buku yang hilang atau rusak wajib diganti dengan buku yang sama. 6. Menjaga kebersihan dan ketenangan di perpustakaan.',
            'tipe' => 'aturan',
            'aktif' => true,
        ]);

        Informasi::create([
            'judul' => 'Pengumuman: Perpanjangan Jam Buka Saat Ujian',
            'isi' => 'Dalam rangka mendukung persiapan ujian semester ganjil, perpustakaan akan memperpanjang jam operasional menjadi pukul 07:00 - 18:00 WIB mulai tanggal 1 - 20 Desember 2024. Manfaatkan kesempatan ini untuk belajar di perpustakaan!',
            'tipe' => 'pengumuman',
            'aktif' => true,
        ]);
    }
}