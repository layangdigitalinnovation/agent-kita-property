<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Tips Memilih Rumah Pertama di Tangerang Selatan untuk Milenial',
                'slug' => 'tips-memilih-rumah-pertama-di-tangerang-selatan',
                'category' => 'Tips',
                'excerpt' => 'Panduan lengkap memilih hunian strategis, legalitas SHM, fasilitas umum, dan tips anggaran tepat bagi generasi muda.',
                'cover_image' => 'articles/tips-rumah-pertama.jpg',
                'body' => "Membeli rumah pertama merupakan salah satu tonggak pencapaian terbesar dalam hidup, terutama bagi generasi milenial dan keluarga muda. Tangerang Selatan dan sekitarnya kini menjadi kawasan paling diminati karena keseimbangan antara fasilitas modern, akses transportasi terpadu, dan nilai investasi yang terus meningkat.\n\nBerikut panduan penting dari Agent Kita Property sebelum Anda memutuskan membeli rumah pertama:\n\n### 1. Tentukan Anggaran Realistis (Formula 30%)\nPastikan cicilan bulanan KPR tidak melebihi 30% dari total pendapatan bulanan Anda dan pasangan. Jangan lupa siapkan dana darurat serta alokasi biaya tambahan seperti BPHTB, biaya notaris, dan provisi bank (sekitar 5-7% dari harga properti).\n\n### 2. Prioritaskan Aksesibilitas & Transportasi Publik\nPilihlah lokasi yang memiliki konektivitas kuat ke tempat kerja atau pusat aktivitas, seperti dekat akses Gerbang Tol (JORR / Tol Serpong-Cinere) atau dekat stasiun KRL Commuter Line dan MRT di masa depan.\n\n### 3. Cek Kelengkapan Legalitas Sejak Awal\nPastikan legalitas developer dan tanah berstatus jelas:\n- Sertifikat Hak Milik (SHM) atau HGB murni yang sudah pecah per unit.\n- Izin Mendirikan Bangunan (IMB) atau Persetujuan Bangunan Gedung (PBG).\n- Surat Izin Penunjukan Penggunaan Tanah (SIPPT) untuk kawasan perumahan.\n\n### 4. Manfaatkan Program Promo & Subsidi KPR\nSaat ini banyak perbankan dan developer rekanan Agent Kita Property menawarkan promo suku bunga fixed rendah (mulai 2,65%), gratis biaya KPR, hingga program DP 0% atau subsidi DP.\n\n### 5. Konsultasikan dengan Tim Ahli Agent Kita Property\nAgar tidak salah langkah dalam memilih unit terbaik dan pengurusan administrasi bank yang rumit, tim konsultan berlisensi Agent Kita Property siap mendampingi Anda dari survei lokasi hingga serah terima kunci secara gratis.",
                'published_at' => now()->subDay(),
                'created_at' => now()->subDay(),
                'updated_at' => now()->subDay(),
            ],
            [
                'title' => 'Simulasi KPR 2026: Cara Cerdas Hitung Bunga Fixed & Floating',
                'slug' => 'simulasi-kpr-2026-cara-hitung-bunga-fixed-floating',
                'category' => 'KPR',
                'excerpt' => 'Kupas tuntas perbedaan bunga KPR fixed vs floating, estimasi DP, serta strategi agar pengajuan KPR disetujui bank.',
                'cover_image' => 'articles/simulasi-kpr.jpg',
                'body' => "Mengajukan Kredit Pemilikan Rumah (KPR) adalah solusi paling populer bagi masyarakat Indonesia untuk memiliki hunian impian. Namun, banyak debitur pemula merasa kaget saat masa bunga tetap (fixed rate) berakhir dan beralih ke bunga mengambang (floating rate).\n\nBerikut adalah edukasi komprehensif mengenai simulasi KPR dan strategi finansialnya:\n\n### Perbedaan Bunga Fixed vs Floating\n- **Fixed Rate (Bunga Tetap):** Suku bunga dipatok pada angka tertentu selama periode promo (misal 2,65% - 4,5% selama 1 hingga 5 tahun pertama). Cicilan per bulan selama masa ini dijamin stabil dan tidak akan naik.\n- **Floating Rate (Bunga Mengambang):** Setelah masa fixed berakhir, bunga akan disesuaikan mengikuti suku bunga acuan Bank Indonesia (BI Rate) dan kebijakan bank. Biasanya suku bunga floating berkisar antara 10% - 13%, sehingga nominal cicilan bisa meningkat.\n\n### Tips Lolos Analisis Kredit (SLIK OJK)\n1. **Bersihkan Riwayat Kredit:** Pastikan status kolektibilitas kredit (SLIK OJK / BI Checking) Anda berada pada Kol-1 (Lancar). Selesaikan tunggakan paylater, kartu kredit, atau pinjaman online.\n2. **Jaga Debt Service Ratio (DSR):** Total cicilan hutang yang Anda miliki tidak boleh melebihi 35-40% dari take home pay.\n3. **Lengkapi Berkas Penghasilan:** Siapkan slip gaji 3 bulan terakhir, rekening koran 3-6 bulan, SPT PPh 21, dan surat keterangan kerja aktif.\n\n### Manfaatkan Layanan Pendampingan KPR Gratis\nAgent Kita Property bekerjasama dengan puluhan bank rekanan terkemuka (BCA, Mandiri, BTN, BNI, CIMB Niaga, dll.) untuk memberikan komparasi bunga terbaik dan percepatan approval KPR Anda.",
                'published_at' => now()->subDays(3),
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3),
            ],
            [
                'title' => '5 Keuntungan Investasi Properti di Kawasan Berkembang Tangerang',
                'slug' => '5-keuntungan-investasi-properti-kawasan-berkembang-tangerang',
                'category' => 'Investasi',
                'excerpt' => 'Kenapa kawasan Tangerang Selatan dan sekitarnya menjadi primadona investasi properti dengan capital gain tinggi.',
                'cover_image' => 'articles/investasi-properti.jpg',
                'body' => "Sektor properti residensial di Tangerang Selatan dan sekitarnya terus membuktikan ketangguhannya sebagai salah satu instrumen investasi paling menguntungkan di wilayah Jabodetabek. Pertumbuhan infrastruktur masif dan tingginya arus migrasi profesional muda mendorong permintaan hunian yang konsisten.\n\nBerikut 5 alasan utama mengapa Anda wajib melirik investasi properti di kawasan ini:\n\n### 1. Capital Gain yang Progresif\nRata-rata kenaikan harga tanah dan bangunan (capital gain) di kawasan Tangerang mencapai 8% hingga 15% per tahun, jauh melampaui rata-rata inflasi nasional.\n\n### 2. Konektivitas Jalan Tol & Transportasi Terpadu\nHadirnya ruas Tol Serpong-Balaraja (Serbaraja), Tol Pamulang-Cinere, dan perluasan koridor KRL Commuter Line mempercepat mobilitas menuju pusat bisnis Jakarta (SCBD, Sudirman, TB Simatupang) dan Bandara Internasional Soekarno-Hatta.\n\n### 3. Ekosistem Kota Mandiri yang Matang\nDikelilingi fasilitas kelas dunia mulai dari pusat perbelanjaan prestisius, rumah sakit bertaraf internasional, hingga kawasan institusi pendidikan terkemuka (universitas dan sekolah internasional).\n\n### 4. Potensi Rental Yield Tinggi\nKebutuhan hunian sewa dari kalangan ekspatriat, mahasiswa, dan keluarga muda membuka peluang pendapatan pasif (rental yield) berkisar antara 5% hingga 8% per tahun.\n\n### 5. Likuiditas Pasar yang Kuat\nProperti di kawasan berkembang Tangerang memiliki daya serap pasar (liquidity) yang tinggi, sehingga memudahkan Anda jika sewaktu-waktu ingin menjual kembali unit properti untuk realisasi keuntungan.",
                'published_at' => now()->subDays(5),
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            [
                'title' => 'Panduan Lengkap Legalitas Jual Beli Rumah: Dari AJB Hingga SHM',
                'slug' => 'panduan-lengkap-legalitas-jual-beli-rumah-ajb-shm',
                'category' => 'Legalitas',
                'excerpt' => 'Kenali perbedaan PPJB, AJB, dan SHM agar transaksi jual beli properti Anda terjamin aman dan bebas sengketa.',
                'cover_image' => 'articles/legalitas-properti.jpg',
                'body' => "Keamanan transaksi adalah prioritas nomor satu dalam jual beli properti. Memahami status dokumen kepemilikan tanah dan bangunan sangat krusial agar Anda terhindar dari sengketa hukum atau kerugian finansial di kemudian hari.\n\nBerikut tahapan dan jenis dokumen legalitas yang wajib Anda ketahui:\n\n### 1. PPJB (Perjanjian Pengikatan Jual Beli)\nPPJB adalah kesepakatan awal antara penjual dan pembeli sebelum proses penandatanganan akta resmi di hadapan PPAT. PPJB mengikat hak dan kewajiban kedua pihak, mencakup jadwal pembayaran, spesifikasi bangunan, dan waktu serah terima kunci.\n\n### 2. AJB (Akta Jual Beli)\nAJB adalah bukti otentik peralihan hak atas tanah dan bangunan yang wajib dibuat dan ditandatangani di hadapan Pejabat Pembuat Akta Tanah (PPAT) yang berwenang di wilayah tersebut. Syarat pembuatan AJB meliputi lunasnya pembayaran PPh Final bagi penjual dan BPHTB bagi pembeli.\n\n### 3. SHM (Sertifikat Hak Milik)\nSHM merupakan tingkat kepemilikan tanah tertinggi dan paling kuat di mata hukum Indonesia tanpa batasan waktu (freehold). Setelah AJB ditandatangani, PPAT akan mengurus proses Balik Nama sertifikat ke Kantor Pertanahan (BPN) menjadi atas nama Anda sebagai pemilik sah baru.\n\n### 4. Verifikasi Keaslian Dokumen di BPN\nSebelum pembayaran lunas, pastikan sertifikat dicek langsung keabsahannya di kantor BPN untuk memastikan sertifikat tidak sedang dalam sitaan pengadilan, tidak menjadi jaminan hak tanggungan pihak ketiga, dan tidak berstatus sengketa.\n\n### Jaminan Keamanan Transaksi bersama Agent Kita Property\nSetiap unit properti yang dipasarkan oleh Agent Kita Property telah melalui proses verifikasi legalitas (due diligence) ketat oleh tim legal kami, menjamin kenyamanan dan ketenangan transaksi Anda dari awal hingga akhir.",
                'published_at' => now()->subDays(7),
                'created_at' => now()->subDays(7),
                'updated_at' => now()->subDays(7),
            ],
        ];

        // Clear existing test articles and reseed with complete 4 articles
        Article::truncate();

        foreach ($articles as $articleData) {
            Article::create($articleData);
        }
    }
}
