<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ProgressSprintController extends Controller
{
    /**
     * Display the Sprint 1 progress summary.
     */
    public function __invoke(): View
    {
        $pbiList = $this->sprintOnePbi();

        return view('admin.progress-sprint', [
            'pbiList' => $pbiList,
            'anggota' => collect($pbiList)->pluck('pic')->unique()->values(),
        ]);
    }

    /**
     * Product backlog items delivered in Sprint 1.
     *
     * @return list<array{kode: string, judul: string, pic: string, ringkasan: string, fitur: list<string>, route: ?string}>
     */
    private function sprintOnePbi(): array
    {
        return [
            [
                'kode' => 'PBI-22',
                'judul' => 'Autentikasi dan Pembatasan Akses',
                'pic' => 'Galang',
                'ringkasan' => 'Fondasi login dan hak akses untuk admin dan mahasiswa.',
                'fitur' => [
                    'Registrasi, login, logout, dan reset kata sandi',
                    'Pembatasan halaman berdasarkan peran (admin / mahasiswa)',
                    'Pemblokiran akun yang dinonaktifkan',
                ],
                'route' => null,
            ],
            [
                'kode' => 'PBI-01',
                'judul' => 'Master Kategori Beasiswa',
                'pic' => 'Galang',
                'ringkasan' => 'Data referensi kategori yang dipakai program beasiswa.',
                'fitur' => ['Tambah, ubah, hapus, dan cari kategori', 'Detail kategori beserta program terkait'],
                'route' => 'admin.kategori.index',
            ],
            [
                'kode' => 'PBI-02',
                'judul' => 'Master Jenjang Pendidikan',
                'pic' => 'Galang',
                'ringkasan' => 'Data referensi jenjang (D3, S1, S2, dst.).',
                'fitur' => ['Tambah, ubah, hapus, dan cari jenjang', 'Jumlah program dan profil per jenjang'],
                'route' => 'admin.jenjang.index',
            ],
            [
                'kode' => 'PBI-03',
                'judul' => 'Master Wilayah',
                'pic' => 'Galang',
                'ringkasan' => 'Data referensi wilayah asal mahasiswa.',
                'fitur' => ['Tambah, ubah, hapus, dan cari wilayah', 'Penanda wilayah 3T'],
                'route' => 'admin.wilayah.index',
            ],
            [
                'kode' => 'PBI-04',
                'judul' => 'Profil Mahasiswa',
                'pic' => 'Aufa',
                'ringkasan' => 'Mahasiswa melengkapi data diri dan kondisi ekonomi.',
                'fitur' => ['Isi dan ubah profil oleh mahasiswa', 'Admin melihat daftar profil dan menonaktifkan akun'],
                'route' => 'admin.profil.index',
            ],
            [
                'kode' => 'PBI-05',
                'judul' => 'Riwayat Pendidikan/Nilai',
                'pic' => 'Aufa',
                'ringkasan' => 'Riwayat sekolah/kampus dan nilai akademik mahasiswa.',
                'fitur' => ['Tambah, ubah, hapus riwayat pendidikan', 'Ditampilkan di detail profil untuk admin'],
                'route' => null,
            ],
            [
                'kode' => 'PBI-06',
                'judul' => 'Prestasi/Organisasi',
                'pic' => 'Aufa',
                'ringkasan' => 'Catatan prestasi dan pengalaman organisasi.',
                'fitur' => ['Tambah, ubah, hapus prestasi beserta file bukti', 'Unduh bukti prestasi'],
                'route' => null,
            ],
            [
                'kode' => 'PBI-07',
                'judul' => 'Penyedia Beasiswa',
                'pic' => 'Caesya',
                'ringkasan' => 'Data lembaga atau instansi pemberi beasiswa.',
                'fitur' => ['Tambah, ubah, hapus, dan cari penyedia', 'Detail penyedia beserta programnya'],
                'route' => 'admin.penyedia.index',
            ],
            [
                'kode' => 'PBI-08',
                'judul' => 'Program Beasiswa',
                'pic' => 'Caesya',
                'ringkasan' => 'Program beasiswa yang dibuka untuk mahasiswa.',
                'fitur' => ['Kelola program, kuota, dan periode pendaftaran', 'Buka/tutup status program', 'Mahasiswa menjelajah daftar beasiswa'],
                'route' => 'admin.program.index',
            ],
            [
                'kode' => 'PBI-09',
                'judul' => 'Persyaratan Beasiswa',
                'pic' => 'Caesya',
                'ringkasan' => 'Syarat tiap program dan pencocokan dengan profil mahasiswa.',
                'fitur' => ['Kelola persyaratan per program', 'Pencocokan beasiswa yang sesuai profil mahasiswa'],
                'route' => null,
            ],
            [
                'kode' => 'PBI-10',
                'judul' => 'Pendaftaran Beasiswa',
                'pic' => 'Gina',
                'ringkasan' => 'Mahasiswa mendaftar ke program dan admin memprosesnya.',
                'fitur' => ['Buat, kirim, dan batalkan pendaftaran', 'Admin melihat pendaftar dan mengubah status'],
                'route' => 'admin.pendaftaran.index',
            ],
            [
                'kode' => 'PBI-11',
                'judul' => 'Dokumen Persyaratan',
                'pic' => 'Gina',
                'ringkasan' => 'Unggah dokumen pendukung pendaftaran.',
                'fitur' => ['Unggah, ganti, dan hapus dokumen', 'Admin memverifikasi dan mengunduh dokumen'],
                'route' => null,
            ],
            [
                'kode' => 'PBI-12',
                'judul' => 'Esai/Motivasi',
                'pic' => 'Gina',
                'ringkasan' => 'Esai motivasi sebagai bagian dari pendaftaran.',
                'fitur' => ['Tulis, ubah, dan hapus esai', 'Admin membaca esai pendaftar'],
                'route' => null,
            ],
        ];
    }
}
