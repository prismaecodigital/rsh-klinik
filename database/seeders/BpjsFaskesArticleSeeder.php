<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BpjsFaskesArticleSeeder extends Seeder
{
    /**
     * Create the draft article once, so later edits made in the CMS are never overwritten.
     */
    public function run(): void
    {
        $slug = [
            'id' => 'cara-memilih-klinik-rukun-medika-sebagai-faskes-bpjs',
            'en' => 'how-to-choose-klinik-rukun-medika-as-your-bpjs-primary-clinic',
        ];

        if (Article::where('slug->id', $slug['id'])->exists()) {
            return;
        }

        $category = Category::where('slug->id', 'informasi-bpjs')->first() ?? Category::create([
            'name' => ['id' => 'Informasi BPJS', 'en' => 'BPJS Information'],
            'slug' => ['id' => 'informasi-bpjs', 'en' => 'bpjs-information'],
        ]);

        Article::create([
            'category_id' => $category->id,
            'title' => [
                'id' => 'Cara Memilih Klinik RUKUN Medika sebagai Faskes Tingkat Pertama BPJS Kesehatan',
                'en' => 'How to Choose Klinik RUKUN Medika as Your BPJS Kesehatan Primary Clinic',
            ],
            'slug' => $slug,
            'excerpt' => [
                'id' => 'Panduan mengubah Faskes Tingkat Pertama (FKTP) ke Klinik RUKUN Medika lewat aplikasi Mobile JKN.',
                'en' => 'How to change your primary healthcare facility (FKTP) to Klinik RUKUN Medika in the Mobile JKN app.',
            ],
            'content' => [
                'id' => $this->indonesianContent(),
                'en' => $this->englishContent(),
            ],
            'status' => 'draft',
        ]);
    }

    private function indonesianContent(): string
    {
        return <<<'HTML'
            <p>Klinik RUKUN Medika melayani pasien BPJS Kesehatan. Agar dapat berobat di sini sebagai peserta JKN, pilih Klinik RUKUN Medika sebagai Fasilitas Kesehatan Tingkat Pertama (FKTP) Anda. Perubahan ini bisa dilakukan lewat aplikasi Mobile JKN.</p>
            <h2>Sebelum mengubah faskes</h2>
            <ul>
            <li>Status kepesertaan Anda aktif.</li>
            <li>Anda sudah terdaftar minimal 3 bulan di faskes saat ini.</li>
            <li>Pengecualian untuk kurang dari 3 bulan berlaku antara lain jika Anda pindah domisili atau sedang bertugas, dengan surat keterangan pendukung.</li>
            </ul>
            <h2>Langkah-langkah di Mobile JKN</h2>
            <ol>
            <li>Buka aplikasi Mobile JKN dan masuk ke akun Anda.</li>
            <li>Di Beranda, pilih <strong>Perubahan Data Peserta</strong>.</li>
            <li>Pilih peserta yang datanya akan diubah.</li>
            <li>Pada bagian <strong>Kepesertaan dan Layanan</strong>, pilih <strong>Ubah Faskes Tingkat Pertama</strong>.</li>
            <li>Jika ingin memindahkan seluruh keluarga, centang <strong>Ubah untuk Semua Anggota Keluarga</strong>.</li>
            <li>Pilih Provinsi <strong>Jawa Barat</strong>, Kota/Kabupaten <strong>Bogor</strong>, lalu Fasilitas Kesehatan Tingkat Pertama <strong>Klinik RUKUN Medika</strong>.</li>
            <li>Tekan <strong>Simpan</strong>, lalu selesaikan verifikasi (kode yang dikirim ke email Anda dan PIN).</li>
            </ol>
            <h2>Kapan mulai berlaku?</h2>
            <p>Perubahan berlaku mulai tanggal 1 bulan berikutnya. Sampai tanggal tersebut, Anda masih dilayani di faskes sebelumnya.</p>
            <h2>Butuh bantuan?</h2>
            <p>Hubungi Klinik RUKUN Medika melalui WhatsApp, atau BPJS Kesehatan Care Center 165.</p>
            HTML;
    }

    private function englishContent(): string
    {
        return <<<'HTML'
            <p>Klinik RUKUN Medika now serves BPJS Kesehatan patients. To be treated here as a JKN member, choose Klinik RUKUN Medika as your primary healthcare facility (FKTP). You can make the change in the Mobile JKN app.</p>
            <h2>Before you change</h2>
            <ul>
            <li>Your membership is active.</li>
            <li>You have been registered with your current facility for at least 3 months.</li>
            <li>Exceptions to the 3-month rule include moving home or being on assignment, with a supporting letter.</li>
            </ul>
            <h2>Steps in Mobile JKN</h2>
            <ol>
            <li>Open the Mobile JKN app and sign in.</li>
            <li>On the home screen (Beranda), choose <strong>Perubahan Data Peserta</strong>.</li>
            <li>Select the member whose data you want to change.</li>
            <li>Under <strong>Kepesertaan dan Layanan</strong>, choose <strong>Ubah Faskes Tingkat Pertama</strong>.</li>
            <li>To move your whole family, tick <strong>Ubah untuk Semua Anggota Keluarga</strong>.</li>
            <li>Choose the province <strong>Jawa Barat</strong>, the city/regency <strong>Bogor</strong>, then the facility <strong>Klinik RUKUN Medika</strong>.</li>
            <li>Tap <strong>Simpan</strong> and complete the verification (a code sent to your email, and your PIN).</li>
            </ol>
            <h2>When does it take effect?</h2>
            <p>The change takes effect on the 1st of the following month. Until then, you are still served by your previous facility.</p>
            <h2>Need help?</h2>
            <p>Contact Klinik RUKUN Medika on WhatsApp, or call the BPJS Kesehatan Care Center on 165.</p>
            HTML;
    }
}
