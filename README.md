# BeasiswaKu

Aplikasi web untuk mencari, mendaftar, dan menyeleksi beasiswa bagi mahasiswa yang kurang mampu. Seleksi memakai skor kebutuhan ekonomi yang rinciannya dapat dilihat pendaftar. Proyek mata kuliah PPL, Telkom University, kelompok 4804_B-A.

## Fitur

| Modul | Mahasiswa | Admin |
| --- | --- | --- |
| Akun | Daftar, masuk, atur ulang kata sandi | Nonaktifkan akun, lihat log aktivitas |
| Profil | Data diri, riwayat IPK, prestasi dan buktinya | Lihat profil dan bukti |
| Beasiswa | Katalog, pencocokan syarat | Penyedia, kategori, jenjang, wilayah, program, persyaratan |
| Pendaftaran | Unggah dokumen, tulis esai, kirim | Verifikasi dokumen, ubah status |
| Seleksi | Jadwal wawancara, hasil dan rincian nilai | Tahap, penilaian, peringkat, konfigurasi bobot |
| Penerima | Pencairan, laporan studi, testimoni | Penetapan, pencairan, tinjauan laporan, moderasi |
| Informasi | Pengumuman dan artikel | Dashboard dan analisis kesenjangan |

Langkah pemakaian tiap peran ada di [docs/panduan-penggunaan.md](docs/panduan-penggunaan.md).

## Teknologi

Laravel 13, PHP 8.3 atau lebih baru, Blade, Tailwind CSS 4, Vite, dan SQLite. Pengujian memakai PHPUnit dan Laravel Dusk.

## Menjalankan di komputer sendiri

```bash
git clone https://github.com/beasiswaku-project/beasiswaku.git
cd beasiswaku
touch database/database.sqlite
composer run setup
php artisan db:seed
composer run dev
```

Buka <http://localhost:8000>. Seeder membuat akun demo `admin@beasiswaku.test` dan `mahasiswa@beasiswaku.test`. Kata sandinya adalah nilai bawaan di `database/factories/UserFactory.php`. Akun ini hanya untuk pengembangan.

Untuk mengulang data demo dari awal, jalankan `php artisan migrate:fresh --seed`. Perintah ini menghapus semua data lokal.

### Zona waktu

Aplikasi memakai WIB (`APP_TIMEZONE=Asia/Jakarta`). Data yang dibuat sebelum pengaturan ini tersimpan dalam UTC, sehingga jam lamanya tampil 7 jam lebih awal.

## Pengujian

```bash
vendor/bin/pint --test     # gaya kode
php artisan test           # unit dan feature
php artisan dusk           # browser, butuh server yang berjalan
```

Persiapan Dusk dijelaskan di bagian atas `.env.dusk.example`. GitHub Actions menjalankan ketiganya pada setiap pull request dan setiap push ke `develop` atau `main`.

## Dokumen

- [Panduan penggunaan](docs/panduan-penggunaan.md)
- [Hasil pengujian nonfungsional](docs/pengujian-nonfungsional.md)
- [Skenario demo Sprint 2](docs/demo-sprint-2.md)
- [Panduan commit per PBI](docs/panduan-commit-pbi.md)
