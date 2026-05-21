<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create Categories
        $categories = [
            ['name' => 'Berita Lokal', 'slug' => 'berita-lokal'],
            ['name' => 'Olahraga', 'slug' => 'olahraga'],
            ['name' => 'Pendidikan', 'slug' => 'pendidikan'],
            ['name' => 'Infrastruktur', 'slug' => 'infrastruktur'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate($category);
        }

        // Create Sample Posts
        $posts = [
            [
                'title' => 'Pembangunan Jalan Baru di Limbangan Segera Dimulai',
                'slug' => 'pembangunan-jalan-baru-di-limbangan',
                'content' => '<p>Pembangunan jalan baru di Limbangan akan dimulai pada bulan depan dengan total panjang 15 kilometer. Proyek ini diharapkan dapat meningkatkan konektivitas antar desa dan mendorong pertumbuhan ekonomi lokal.</p><p>Pemerintah daerah mengumumkan dimulainya proyek pembangunan jalan utama yang akan menghubungkan beberapa desa di Limbangan. Pemerintah telah mengalokasikan anggaran sebesar Rp 50 miliar untuk proyek ini. Diharapkan pekerjaan dapat selesai dalam 2 tahun.</p>',
                'category_id' => 1,
                'user_id' => 1,
                'status' => 'published',
                'views' => 125,
            ],
            [
                'title' => 'Tim Olahraga Limbangan Raih Juara di Turnamen Regional',
                'slug' => 'tim-olahraga-limbangan-raih-juara',
                'content' => '<p>Dalam pertandingan yang sengit, tim sepak bola Limbangan berhasil mempertahankan posisi mereka sebagai pemenang dalam turnamen regional tahun ini. Dalam turnamen sepak bola regional, tim Limbangan berhasil meraih gelar juara dengan mengalahkan tim lawan 3-1 di final.</p><p>Performa luar biasa dari pemain-pemain muda Limbangan menjadi kunci kemenangan mereka. Ribuan penonton memeriahkan pertandingan final di stadion utama Limbangan.</p>',
                'category_id' => 2,
                'user_id' => 1,
                'status' => 'published',
                'views' => 238,
            ],
            [
                'title' => 'Sekolah Baru Dibangun untuk Mengatasi Kekurangan Ruang Kelas',
                'slug' => 'sekolah-baru-dibangun-limbangan',
                'content' => '<p>Sambut antusiasme masyarakat, pembangunan sekolah dasar baru di pusat Limbangan sudah mencapai 60 persen. Sekolah dasar baru ini akan memiliki 12 ruang kelas modern dan dilengkapi dengan fasilitas pembelajaran digital.</p><p>Pihak sekolah berkomitmen untuk memberikan pendidikan berkualitas kepada generasi muda Limbangan dengan memanfaatkan teknologi terkini.</p>',
                'category_id' => 3,
                'user_id' => 1,
                'status' => 'published',
                'views' => 189,
            ],
            [
                'title' => 'Festival Budaya Limbangan 2024 Dihadiri Ribuan Pengunjung',
                'slug' => 'festival-budaya-limbangan-2024',
                'content' => '<p>Perayaan festival budaya tahunan Limbangan sukses besar dengan menghadirkan berbagai pertunjukan seni tradisional dan modern. Festival budaya Limbangan 2024 menjadi ajang yang dinanti-nanti oleh warga lokal dan pengunjung dari luar daerah.</p><p>Acara yang berlangsung selama tiga hari ini menampilkan keberagaman budaya dan tradisi Limbangan yang kaya dan berwarna.</p>',
                'category_id' => 1,
                'user_id' => 1,
                'status' => 'published',
                'views' => 456,
            ],
            [
                'title' => 'UMKM Limbangan Berkembang Pesat dengan Dukungan Pemerintah',
                'slug' => 'umkm-limbangan-berkembang-pesat',
                'content' => '<p>Program pembinaan UMKM dari pemerintah daerah terbukti efektif meningkatkan produksi dan penjualan pengrajin lokal. Para pengrajin lokal Limbangan kini dapat mengakses pasar yang lebih luas berkat bantuan digitalisasi dari program pemerintah.</p><p>Lebih dari 200 UMKM telah bergabung dalam program pemberdayaan ini dan mengalami peningkatan pendapatan rata-rata 40 persen.</p>',
                'category_id' => 1,
                'user_id' => 1,
                'status' => 'published',
                'views' => 312,
            ],
        ];

        foreach ($posts as $post) {
            Post::firstOrCreate(['slug' => $post['slug']], $post);
        }
    }
}
