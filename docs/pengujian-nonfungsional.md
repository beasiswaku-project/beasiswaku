# Pengujian Nonfungsional (BEAS-29)

Tanggal 27 Desember 2026. Kode: `develop` f060068 ditambah perbaikan BEAS-40, 41, dan 42. Pengujian dijalankan di satu Mac dengan PHP 8.5 dan server bawaan PHP, dibantu Claude Code. Angka kinerja tidak mewakili server produksi.

## Kinerja

Data: 1.012 mahasiswa dan 1.017 pendaftaran. Setiap halaman diminta 20 kali secara berurutan.

| Halaman | Median | Persentil 95 |
| --- | --- | --- |
| Beranda | 8 ms | 9 ms |
| Katalog beasiswa | 9 ms | 10 ms |
| Pencocokan | 9 ms | 10 ms |
| Dashboard mahasiswa | 12 ms | 12 ms |
| Dashboard admin | 9 ms | 9 ms |
| Dashboard kesenjangan | 10 ms | 11 ms |
| Daftar pendaftaran admin | 9 ms | 10 ms |
| Daftar program admin | 11 ms | 12 ms |
| Peringkat program | 9 ms | 9 ms |

Beranda dengan 20 permintaan bersamaan (total 200) menghasilkan 200 respons berhasil, median 61 ms, persentil 95 88 ms. Waktu ini hanya waktu respons server, belum termasuk pemuatan gambar dan skrip di browser.

## Keamanan dasar

| Skenario | Hasil |
| --- | --- |
| Form dikirim tanpa token CSRF | Ditolak, 419 |
| Tamu membuka halaman admin | Diarahkan ke halaman masuk |
| Mahasiswa membuka 3 halaman admin | Ditolak, 403 |
| Mahasiswa membuka 15 pendaftaran milik orang lain | Semua ditolak, 403 |
| Mahasiswa mengunduh 5 dokumen milik orang lain | Semua ditolak, 403 |
| Salah kata sandi berulang | Terkunci sementara setelah 5 kali |
| Input SQL dan skrip di kotak pencarian | Tidak ada galat dan skrip tidak lolos ke halaman |
| Membuka `.env`, `.git`, dan log lewat URL | 403 atau 404 |
| Cookie sesi | `HttpOnly` dan `SameSite=Lax` |
| Header keamanan | Awalnya tidak ada, kini `X-Frame-Options`, `X-Content-Type-Options`, dan `Referrer-Policy` terpasang |
| Celah pada dependensi | Ditemukan, lihat temuan NF-02 |

## Kegunaan dan tampilan

Tiga puluh halaman dibuka pada lebar 375, 768, dan 1366 piksel dengan mesin Chromium.

- 89 dari 90 kombinasi tampil tanpa geser mendatar. Detail program admin meluber di ponsel dan sudah diperbaiki.
- Pada 11 halaman yang diperiksa, semua gambar memiliki teks alternatif dan setiap isian memiliki label.

## Kompatibilitas browser

Chrome 159 diuji lewat Laravel Dusk. **Safari, Firefox, dan ponsel fisik belum diuji.**

## Temuan

| ID | Temuan | Status |
| --- | --- | --- |
| NF-01 | Header keamanan dasar belum dikirim | Diperbaiki, ada test otomatis |
| NF-02 | `composer audit` melaporkan celah pada Laravel, Symfony, Guzzle, dan beberapa paket lain | Diperbaiki di BEAS-45 (branch `Galang`, menunggu merge): `composer audit` turun dari 85 peringatan menjadi 0. Celah npm `ws` dan `es-toolkit` juga ditutup. Satu celah kritis pada server pengembangan Vite 8.3.5 (GHSA-p4f5-76q4-ffq7) masih terbuka; jangan jalankan `npm run dev` dengan opsi `--host` |
| NF-03 | Detail program admin meluber di layar ponsel | Diperbaiki |
| NF-04 | CSP dan HSTS belum dipasang | Terbuka, diatur saat aplikasi dipasang di server HTTPS |
