<?php

namespace Database\Seeders;

use App\Enums\JenisPenyedia;
use App\Enums\JenisPersyaratan;
use App\Enums\JenisPrestasi;
use App\Enums\StatusEsai;
use App\Enums\StatusPendaftaran;
use App\Enums\StatusProgram;
use App\Enums\StatusVerifikasi;
use App\Models\Dokumen;
use App\Models\Esai;
use App\Models\Jenjang;
use App\Models\Kategori;
use App\Models\KonfigurasiPenilaian;
use App\Models\Mahasiswa;
use App\Models\Pendaftaran;
use App\Models\Penyedia;
use App\Models\Persyaratan;
use App\Models\Prestasi;
use App\Models\Program;
use App\Models\RiwayatPendidikan;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Demo data covering every Sprint 1 feature: providers, programs with
 * requirements, complete student profiles, and registrations in each status
 * with documents and essays. Requires the master data seeders and the
 * admin and main student accounts from DatabaseSeeder.
 */
class DemoSeeder extends Seeder
{
    /**
     * Seed the demo data.
     */
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@beasiswaku.test')->firstOrFail();
        $konfigurasi = KonfigurasiPenilaian::versiTerbaru($admin);

        $penyedia = $this->seedPenyedia();
        $program = $this->seedProgram($penyedia, $konfigurasi);
        $mahasiswa = $this->seedMahasiswa();

        $this->seedPendaftaran($mahasiswa, $program);
    }

    /**
     * @return array<string, Penyedia>
     */
    private function seedPenyedia(): array
    {
        /** @var array<string, array{jenis: JenisPenyedia, kontak: string, alamat: string}> $daftar */
        $daftar = [
            'Lembaga Dana Pendidikan Nusantara' => ['jenis' => JenisPenyedia::Pemerintah, 'kontak' => '021-5550101', 'alamat' => 'Jl. Merdeka Barat No. 10, Jakarta Pusat'],
            'Dinas Pendidikan Provinsi Nusa Tenggara Timur' => ['jenis' => JenisPenyedia::Pemerintah, 'kontak' => '0380-555021', 'alamat' => 'Jl. El Tari No. 52, Kota Kupang'],
            'Yayasan Cahaya Harapan Bangsa' => ['jenis' => JenisPenyedia::Yayasan, 'kontak' => '081234560011', 'alamat' => 'Jl. Kaliurang Km 5, Sleman, DI Yogyakarta'],
            'PT Sinar Energi Indonesia' => ['jenis' => JenisPenyedia::Swasta, 'kontak' => '021-5550777', 'alamat' => 'Jl. Jend. Sudirman Kav. 21, Jakarta Selatan'],
            'Universitas Nusantara Raya' => ['jenis' => JenisPenyedia::Kampus, 'kontak' => '022-5550303', 'alamat' => 'Jl. Dipatiukur No. 35, Kota Bandung'],
            'Yayasan Peduli Difabel Indonesia' => ['jenis' => JenisPenyedia::Yayasan, 'kontak' => '081298760022', 'alamat' => 'Jl. Raya Darmo No. 8, Kota Surabaya'],
        ];

        $hasil = [];

        foreach ($daftar as $nama => $data) {
            $hasil[$nama] = Penyedia::factory()->create(['nama_penyedia' => $nama, ...$data]);
        }

        return $hasil;
    }

    /**
     * @param  array<string, Penyedia>  $penyedia
     * @return array<string, Program>
     */
    private function seedProgram(array $penyedia, KonfigurasiPenilaian $konfigurasi): array
    {
        $kategori = Kategori::query()->pluck('id', 'nama_kategori');
        $jenjang = Jenjang::query()->pluck('id', 'nama_jenjang');

        /**
         * @var array<string, array{penyedia: string, kategori: string, jenjang: string, kuota: int, status: StatusProgram, buka: int, deadline: int, syarat: list<array{0: JenisPersyaratan, 1: ?string, 2: bool}>}> $daftar
         */
        $daftar = [
            'Beasiswa Afirmasi Pendidikan Daerah 3T 2026' => [
                'penyedia' => 'Lembaga Dana Pendidikan Nusantara', 'kategori' => 'Afirmasi 3T', 'jenjang' => 'S1',
                'kuota' => 150, 'status' => StatusProgram::Dibuka, 'buka' => -14, 'deadline' => 30,
                'syarat' => [
                    [JenisPersyaratan::Wilayah3t, null, true],
                    [JenisPersyaratan::IpkMinimum, '2.75', true],
                    [JenisPersyaratan::PenghasilanMaksimum, '4000000', false],
                    [JenisPersyaratan::Dokumen, 'Kartu Tanda Mahasiswa', true],
                    [JenisPersyaratan::Dokumen, 'Surat Keterangan Domisili', true],
                ],
            ],
            'Beasiswa Lanjutan KIP Kuliah Berprestasi' => [
                'penyedia' => 'Lembaga Dana Pendidikan Nusantara', 'kategori' => 'KIP-K', 'jenjang' => 'S1',
                'kuota' => 200, 'status' => StatusProgram::Dibuka, 'buka' => -7, 'deadline' => 45,
                'syarat' => [
                    [JenisPersyaratan::Kipk, null, true],
                    [JenisPersyaratan::IpkMinimum, '3.00', true],
                    [JenisPersyaratan::SemesterMinimum, '3', true],
                    [JenisPersyaratan::Dokumen, 'Transkrip Nilai', true],
                ],
            ],
            'Beasiswa Peduli Ekonomi Keluarga NTT' => [
                'penyedia' => 'Dinas Pendidikan Provinsi Nusa Tenggara Timur', 'kategori' => 'Ekonomi', 'jenjang' => 'S1',
                'kuota' => 80, 'status' => StatusProgram::Dibuka, 'buka' => -21, 'deadline' => 20,
                'syarat' => [
                    [JenisPersyaratan::PenghasilanMaksimum, '3000000', true],
                    [JenisPersyaratan::Dtsen, '4', true],
                    [JenisPersyaratan::Dokumen, 'SKTM', true],
                    [JenisPersyaratan::Dokumen, 'Kartu Keluarga', true],
                ],
            ],
            'Beasiswa Cahaya Harapan untuk Mahasiswa Berprestasi' => [
                'penyedia' => 'Yayasan Cahaya Harapan Bangsa', 'kategori' => 'Prestasi Akademik', 'jenjang' => 'S1',
                'kuota' => 40, 'status' => StatusProgram::Dibuka, 'buka' => -10, 'deadline' => 25,
                'syarat' => [
                    [JenisPersyaratan::IpkMinimum, '3.70', true],
                    [JenisPersyaratan::SemesterMinimum, '2', false],
                    [JenisPersyaratan::Dokumen, 'Transkrip Nilai', true],
                    [JenisPersyaratan::Dokumen, 'Surat Rekomendasi Dosen', true],
                ],
            ],
            'Beasiswa Vokasi Sinar Energi' => [
                'penyedia' => 'PT Sinar Energi Indonesia', 'kategori' => 'Ekonomi', 'jenjang' => 'D3',
                'kuota' => 30, 'status' => StatusProgram::Dibuka, 'buka' => -5, 'deadline' => 35,
                'syarat' => [
                    [JenisPersyaratan::IpkMinimum, '3.00', true],
                    [JenisPersyaratan::PenghasilanMaksimum, '5000000', true],
                    [JenisPersyaratan::Dokumen, 'SKTM', true],
                ],
            ],
            'Beasiswa Aktivis Kampus Nusantara Raya' => [
                'penyedia' => 'Universitas Nusantara Raya', 'kategori' => 'Organisasi', 'jenjang' => 'S1',
                'kuota' => 25, 'status' => StatusProgram::Dibuka, 'buka' => -3, 'deadline' => 40,
                'syarat' => [
                    [JenisPersyaratan::SemesterMinimum, '3', true],
                    [JenisPersyaratan::IpkMinimum, '3.00', false],
                    [JenisPersyaratan::Dokumen, 'Surat Keterangan Aktif Organisasi', true],
                ],
            ],
            'Beasiswa Inklusi Difabel Mandiri' => [
                'penyedia' => 'Yayasan Peduli Difabel Indonesia', 'kategori' => 'Difabel', 'jenjang' => 'S1',
                'kuota' => 20, 'status' => StatusProgram::Draft, 'buka' => 14, 'deadline' => 60,
                'syarat' => [
                    [JenisPersyaratan::Dokumen, 'Surat Keterangan Disabilitas', true],
                ],
            ],
            'Beasiswa Magister Riset Sinar Energi' => [
                'penyedia' => 'PT Sinar Energi Indonesia', 'kategori' => 'Prestasi Akademik', 'jenjang' => 'S2',
                'kuota' => 10, 'status' => StatusProgram::Dibuka, 'buka' => -10, 'deadline' => 30,
                'syarat' => [
                    [JenisPersyaratan::IpkMinimum, '3.25', true],
                    [JenisPersyaratan::Dokumen, 'Proposal Riset', true],
                ],
            ],
            'Beasiswa Semester Ganjil Nusantara Raya 2026' => [
                'penyedia' => 'Universitas Nusantara Raya', 'kategori' => 'Ekonomi', 'jenjang' => 'S1',
                'kuota' => 50, 'status' => StatusProgram::Ditutup, 'buka' => -75, 'deadline' => -30,
                'syarat' => [
                    [JenisPersyaratan::PenghasilanMaksimum, '3500000', true],
                    [JenisPersyaratan::Dokumen, 'SKTM', true],
                ],
            ],
            'Beasiswa Keagamaan Cahaya Harapan 2025' => [
                'penyedia' => 'Yayasan Cahaya Harapan Bangsa', 'kategori' => 'Keagamaan', 'jenjang' => 'S1',
                'kuota' => 15, 'status' => StatusProgram::Selesai, 'buka' => -300, 'deadline' => -240,
                'syarat' => [
                    [JenisPersyaratan::Dokumen, 'Surat Rekomendasi Tokoh Agama', true],
                ],
            ],
        ];

        $hasil = [];

        foreach ($daftar as $judul => $data) {
            $program = Program::factory()->create([
                'penyedia_id' => $penyedia[$data['penyedia']]->id,
                'kategori_id' => $kategori[$data['kategori']],
                'jenjang_id' => $jenjang[$data['jenjang']],
                'konfigurasi_id' => $konfigurasi->id,
                'judul' => $judul,
                'kuota' => $data['kuota'],
                'tgl_buka' => today()->addDays($data['buka']),
                'deadline' => today()->addDays($data['deadline']),
                'status' => $data['status'],
            ]);

            foreach ($data['syarat'] as [$jenis, $nilai, $wajib]) {
                Persyaratan::factory()->for($program)->create([
                    'jenis' => $jenis,
                    'nilai' => $nilai,
                    'wajib' => $wajib,
                ]);
            }

            $hasil[$judul] = $program;
        }

        return $hasil;
    }

    /**
     * @return array<string, Mahasiswa>
     */
    private function seedMahasiswa(): array
    {
        $wilayah = Wilayah::query()->pluck('id', 'kabupaten');
        $jenjang = Jenjang::query()->pluck('id', 'nama_jenjang');

        /**
         * @var array<string, array{email: ?string, aktif?: bool, wilayah: string, jenjang: string, kampus: string, penghasilan: int, tanggungan: int, kipk: bool, desil: ?int, kondisi: ?string, riwayat: list<array{0: string, 1: int, 2: float}>, prestasi: list<array{0: JenisPrestasi, 1: string, 2: string, 3: bool}>}> $daftar
         */
        $daftar = [
            'Nadia Putri' => [
                'email' => 'mahasiswa@beasiswaku.test', 'wilayah' => 'Kabupaten Sumba Barat Daya', 'jenjang' => 'S1',
                'kampus' => 'Universitas Nusa Cendana', 'penghasilan' => 1_800_000, 'tanggungan' => 5,
                'kipk' => true, 'desil' => 2, 'kondisi' => 'Ayah bekerja sebagai petani penggarap',
                'riwayat' => [['S1', 5, 3.62]],
                'prestasi' => [
                    [JenisPrestasi::Akademik, 'Juara 2 Lomba Karya Tulis Ilmiah Pertanian', 'Provinsi', true],
                    [JenisPrestasi::Organisasi, 'Sekretaris Himpunan Mahasiswa Agroteknologi', 'Kampus', true],
                    [JenisPrestasi::NonAkademik, 'Relawan Literasi Desa Kodi', 'Kabupaten/kota', false],
                ],
            ],
            'Yohanes Lado' => [
                'email' => null, 'wilayah' => 'Kabupaten Sumba Barat Daya', 'jenjang' => 'S1',
                'kampus' => 'Universitas Nusa Cendana', 'penghasilan' => 1_200_000, 'tanggungan' => 6,
                'kipk' => true, 'desil' => 1, 'kondisi' => null,
                'riwayat' => [['S1', 3, 3.21]],
                'prestasi' => [[JenisPrestasi::NonAkademik, 'Juara 1 Lomba Tenun Ikat Mahasiswa', 'Provinsi', true]],
            ],
            'Maria Wenda' => [
                'email' => null, 'wilayah' => 'Kabupaten Lanny Jaya', 'jenjang' => 'S1',
                'kampus' => 'Universitas Cenderawasih', 'penghasilan' => 900_000, 'tanggungan' => 7,
                'kipk' => true, 'desil' => 1, 'kondisi' => 'Yatim, tinggal bersama ibu',
                'riwayat' => [['S1', 5, 3.48]],
                'prestasi' => [[JenisPrestasi::Organisasi, 'Ketua Ikatan Mahasiswa Lanny Jaya', 'Kampus', true]],
            ],
            'Andreas Gwijangge' => [
                'email' => null, 'wilayah' => 'Kabupaten Nduga', 'jenjang' => 'S1',
                'kampus' => 'Universitas Cenderawasih', 'penghasilan' => 1_500_000, 'tanggungan' => 5,
                'kipk' => false, 'desil' => 2, 'kondisi' => null,
                'riwayat' => [['S1', 3, 2.95]],
                'prestasi' => [],
            ],
            'Siti Rahmawati' => [
                'email' => null, 'wilayah' => 'Kabupaten Maluku Barat Daya', 'jenjang' => 'S1',
                'kampus' => 'Universitas Pattimura', 'penghasilan' => 2_100_000, 'tanggungan' => 4,
                'kipk' => true, 'desil' => 3, 'kondisi' => null,
                'riwayat' => [['S1', 7, 3.71]],
                'prestasi' => [
                    [JenisPrestasi::Akademik, 'Finalis Olimpiade Matematika Mahasiswa', 'Nasional', true],
                    [JenisPrestasi::Akademik, 'Asisten Laboratorium Statistika', 'Kampus', false],
                ],
            ],
            'Rizki Saleleubaja' => [
                'email' => null, 'wilayah' => 'Kabupaten Kepulauan Mentawai', 'jenjang' => 'S1',
                'kampus' => 'Universitas Andalas', 'penghasilan' => 2_500_000, 'tanggungan' => 4,
                'kipk' => false, 'desil' => null, 'kondisi' => null,
                'riwayat' => [['S1', 3, 3.05]],
                'prestasi' => [[JenisPrestasi::Organisasi, 'Koordinator UKM Pecinta Alam', 'Kampus', false]],
            ],
            'Dewi Lestari' => [
                'email' => null, 'wilayah' => 'Kota Bandung', 'jenjang' => 'S1',
                'kampus' => 'Universitas Nusantara Raya', 'penghasilan' => 3_200_000, 'tanggungan' => 3,
                'kipk' => false, 'desil' => null, 'kondisi' => null,
                'riwayat' => [['S1', 5, 3.88]],
                'prestasi' => [
                    [JenisPrestasi::Akademik, 'Juara 1 Kompetisi Data Science Mahasiswa', 'Nasional', true],
                    [JenisPrestasi::Organisasi, 'Wakil Ketua BEM Fakultas', 'Kampus', true],
                ],
            ],
            'Budi Santoso' => [
                'email' => null, 'wilayah' => 'Kota Surabaya', 'jenjang' => 'D3',
                'kampus' => 'Politeknik Negeri Surabaya', 'penghasilan' => 2_800_000, 'tanggungan' => 4,
                'kipk' => false, 'desil' => 4, 'kondisi' => null,
                'riwayat' => [['D3', 3, 3.34]],
                'prestasi' => [[JenisPrestasi::NonAkademik, 'Juara 3 Lomba Robotik Vokasi', 'Provinsi', true]],
            ],
            'Fajar Nugroho' => [
                'email' => null, 'wilayah' => 'Kota Yogyakarta', 'jenjang' => 'S2',
                'kampus' => 'Universitas Gadjah Mada', 'penghasilan' => 4_500_000, 'tanggungan' => 2,
                'kipk' => false, 'desil' => null, 'kondisi' => null,
                'riwayat' => [['S2', 2, 3.79], ['S1', 8, 3.55]],
                'prestasi' => [[JenisPrestasi::Akademik, 'Publikasi Jurnal Sinta 2 Energi Terbarukan', 'Nasional', true]],
            ],
            'Putri Ayu Ningsih' => [
                'email' => null, 'wilayah' => 'Kota Kupang', 'jenjang' => 'S1',
                'kampus' => 'Universitas Nusa Cendana', 'penghasilan' => 2_300_000, 'tanggungan' => 5,
                'kipk' => false, 'desil' => 3, 'kondisi' => 'Penyandang disabilitas daksa',
                'riwayat' => [['S1', 3, 3.42]],
                'prestasi' => [],
            ],
            'Ahmad Fauzi' => [
                'email' => null, 'wilayah' => 'Kota Jakarta Selatan', 'jenjang' => 'S1',
                'kampus' => 'Universitas Nusantara Raya', 'penghasilan' => 6_000_000, 'tanggungan' => 3,
                'kipk' => false, 'desil' => null, 'kondisi' => null,
                'riwayat' => [['S1', 1, 3.10]],
                'prestasi' => [],
            ],
            'Kevin Pratama' => [
                'email' => null, 'aktif' => false, 'wilayah' => 'Kota Bandung', 'jenjang' => 'S1',
                'kampus' => 'Universitas Nusantara Raya', 'penghasilan' => 5_000_000, 'tanggungan' => 2,
                'kipk' => false, 'desil' => null, 'kondisi' => null,
                'riwayat' => [['S1', 3, 2.80]],
                'prestasi' => [],
            ],
        ];

        $hasil = [];

        foreach ($daftar as $nama => $data) {
            $user = $data['email'] === null
                ? User::factory()->create([
                    'nama' => $nama,
                    'email' => Str::slug($nama, '.').'@mahasiswa.test',
                    'is_active' => $data['aktif'] ?? true,
                ])
                : User::query()->where('email', $data['email'])->firstOrFail();

            $mahasiswa = Mahasiswa::factory()->for($user)->create([
                'wilayah_id' => $wilayah[$data['wilayah']],
                'jenjang_id' => $jenjang[$data['jenjang']],
                'kampus' => $data['kampus'],
                'penghasilan_ortu' => $data['penghasilan'],
                'jml_tanggungan' => $data['tanggungan'],
                'punya_kipk' => $data['kipk'],
                'terdaftar_dtsen' => $data['desil'] !== null,
                'desil_dtsen' => $data['desil'],
                'kondisi_khusus' => $data['kondisi'],
            ]);

            foreach ($data['riwayat'] as [$namaJenjang, $semester, $ipk]) {
                RiwayatPendidikan::factory()->for($mahasiswa)->create([
                    'jenjang_id' => $jenjang[$namaJenjang],
                    'semester' => $semester,
                    'ipk' => $ipk,
                ]);
            }

            foreach ($data['prestasi'] as [$jenis, $kegiatan, $tingkat, $adaBukti]) {
                Prestasi::factory()->for($mahasiswa)->create([
                    'jenis' => $jenis,
                    'nama_kegiatan' => $kegiatan,
                    'tingkat' => $tingkat,
                    'bukti_path' => $adaBukti ? $this->simpanPdf(Prestasi::FOLDER_BUKTI) : null,
                ]);
            }

            $hasil[$nama] = $mahasiswa;
        }

        return $hasil;
    }

    /**
     * Registrations spread across every status, each with its documents and essay.
     *
     * @param  array<string, Mahasiswa>  $mahasiswa
     * @param  array<string, Program>  $program
     */
    private function seedPendaftaran(array $mahasiswa, array $program): void
    {
        $afirmasi = 'Beasiswa Afirmasi Pendidikan Daerah 3T 2026';
        $kipk = 'Beasiswa Lanjutan KIP Kuliah Berprestasi';
        $ekonomiNtt = 'Beasiswa Peduli Ekonomi Keluarga NTT';
        $prestasi = 'Beasiswa Cahaya Harapan untuk Mahasiswa Berprestasi';
        $vokasi = 'Beasiswa Vokasi Sinar Energi';
        $aktivis = 'Beasiswa Aktivis Kampus Nusantara Raya';
        $magister = 'Beasiswa Magister Riset Sinar Energi';
        $ganjil = 'Beasiswa Semester Ganjil Nusantara Raya 2026';

        /**
         * Each entry: student, program, final status, document verification
         * (null = leave the last mandatory document unuploaded), and whether
         * an essay is written.
         *
         * @var list<array{0: string, 1: string, 2: StatusPendaftaran, 3: ?StatusVerifikasi, 4: bool}> $daftar
         */
        $daftar = [
            ['Nadia Putri', $afirmasi, StatusPendaftaran::Dikirim, StatusVerifikasi::Menunggu, true],
            ['Nadia Putri', $kipk, StatusPendaftaran::Draft, null, true],
            ['Yohanes Lado', $afirmasi, StatusPendaftaran::Verifikasi, StatusVerifikasi::Valid, true],
            ['Yohanes Lado', $ekonomiNtt, StatusPendaftaran::Dikirim, StatusVerifikasi::Menunggu, true],
            ['Maria Wenda', $afirmasi, StatusPendaftaran::Seleksi, StatusVerifikasi::Valid, true],
            ['Maria Wenda', $kipk, StatusPendaftaran::Verifikasi, StatusVerifikasi::TidakValid, true],
            ['Andreas Gwijangge', $afirmasi, StatusPendaftaran::Dikirim, StatusVerifikasi::Menunggu, true],
            ['Siti Rahmawati', $kipk, StatusPendaftaran::Lolos, StatusVerifikasi::Valid, true],
            ['Siti Rahmawati', $prestasi, StatusPendaftaran::Seleksi, StatusVerifikasi::Valid, true],
            ['Rizki Saleleubaja', $afirmasi, StatusPendaftaran::Draft, null, false],
            ['Dewi Lestari', $prestasi, StatusPendaftaran::Dikirim, StatusVerifikasi::Menunggu, true],
            ['Dewi Lestari', $aktivis, StatusPendaftaran::Verifikasi, StatusVerifikasi::Valid, true],
            ['Dewi Lestari', $ganjil, StatusPendaftaran::TidakLolos, StatusVerifikasi::Valid, true],
            ['Budi Santoso', $vokasi, StatusPendaftaran::Dikirim, StatusVerifikasi::Menunggu, true],
            ['Fajar Nugroho', $magister, StatusPendaftaran::Diterima, StatusVerifikasi::Valid, true],
            ['Putri Ayu Ningsih', $ekonomiNtt, StatusPendaftaran::Verifikasi, StatusVerifikasi::Valid, true],
            ['Ahmad Fauzi', $ganjil, StatusPendaftaran::TidakLolos, StatusVerifikasi::TidakValid, false],
        ];

        foreach ($daftar as $urutan => [$namaMahasiswa, $judulProgram, $status, $verifikasi, $adaEsai]) {
            $pendaftaran = Pendaftaran::factory()
                ->for($mahasiswa[$namaMahasiswa])
                ->for($program[$judulProgram])
                ->create();

            $dokumenWajib = $pendaftaran->dokumenWajib();

            if ($verifikasi === null) {
                array_pop($dokumenWajib);
            }

            foreach ($dokumenWajib as $jenisDokumen) {
                Dokumen::factory()->for($pendaftaran)->create([
                    'jenis_dokumen' => $jenisDokumen,
                    'file_path' => $this->simpanPdf(Dokumen::FOLDER),
                    'status_verifikasi' => $verifikasi ?? StatusVerifikasi::Menunggu,
                    'catatan_admin' => $verifikasi === StatusVerifikasi::TidakValid
                        ? 'Dokumen buram, mohon unggah ulang dengan hasil pindaian yang jelas.'
                        : null,
                ]);
            }

            if ($adaEsai) {
                Esai::factory()->for($pendaftaran)->create([
                    'judul' => 'Motivasi saya melanjutkan kuliah',
                    'isi' => $this->isiEsai($namaMahasiswa, $mahasiswa[$namaMahasiswa]->kampus),
                ]);
            }

            if ($status === StatusPendaftaran::Draft) {
                continue;
            }

            $pendaftaran->load('mahasiswa.wilayah', 'mahasiswa.riwayatPendidikan', 'esai');
            $pendaftaran->kirim();
            $pendaftaran->forceFill([
                'status' => $status,
                'tgl_kirim' => now()->subDays(10 - ($urutan % 9)),
            ])->save();

            if ($status !== StatusPendaftaran::Dikirim && $pendaftaran->esai !== null) {
                $pendaftaran->esai->forceFill(['status' => StatusEsai::Dinilai])->save();
            }
        }
    }

    /**
     * Store a small placeholder PDF on the private disk and return its path.
     */
    private function simpanPdf(string $folder): string
    {
        $path = $folder.'/'.Str::uuid().'.pdf';

        Storage::put($path, $this->pdfContoh());

        return $path;
    }

    /**
     * A minimal valid one-page PDF with a placeholder caption.
     */
    private function pdfContoh(): string
    {
        $isi = 'BT /F1 18 Tf 72 720 Td (Dokumen contoh BeasiswaKu - data dummy) Tj ET';

        $objek = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
            '<< /Length '.strlen($isi)." >>\nstream\n".$isi."\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        $pdf = "%PDF-1.4\n";
        $offset = [];

        foreach ($objek as $indeks => $badan) {
            $offset[] = strlen($pdf);
            $pdf .= ($indeks + 1)." 0 obj\n".$badan."\nendobj\n";
        }

        $xref = strlen($pdf);
        $pdf .= 'xref'."\n0 ".(count($objek) + 1)."\n0000000000 65535 f \n";

        foreach ($offset as $posisi) {
            $pdf .= sprintf("%010d 00000 n \n", $posisi);
        }

        return $pdf.'trailer << /Size '.(count($objek) + 1)." /Root 1 0 R >>\nstartxref\n".$xref."\n%%EOF\n";
    }

    /**
     * A motivation essay long enough to pass the minimum length rule.
     */
    private function isiEsai(string $nama, ?string $kampus): string
    {
        return "Nama saya {$nama}, mahasiswa {$kampus}. Saya tumbuh di keluarga sederhana yang selalu menganggap pendidikan sebagai jalan untuk mengubah keadaan. "
            .'Orang tua saya bekerja keras agar saya dapat kuliah, tetapi biaya hidup dan biaya kuliah semakin berat setiap semester.'
            ."\n\n"
            .'Beasiswa ini akan membantu saya fokus belajar tanpa harus mengambil pekerjaan paruh waktu yang menyita waktu kuliah. '
            .'Saya ingin mempertahankan nilai akademik, aktif di organisasi, dan menyelesaikan studi tepat waktu.'
            ."\n\n"
            .'Setelah lulus, saya berencana kembali ke daerah asal untuk berbagi ilmu, membantu adik-adik di kampung agar berani bermimpi melanjutkan pendidikan tinggi, '
            .'dan ikut mengurangi kesenjangan akses pendidikan di daerah saya.';
    }
}
