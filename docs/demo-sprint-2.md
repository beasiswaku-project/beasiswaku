# Skenario Demo Sprint 2

Perkiraan durasi 12 menit. Jalankan dari branch `develop`.

## Persiapan

```bash
git switch develop && git pull
composer install && npm ci && npm run build
php artisan migrate:fresh --seed
php artisan serve
```

`migrate:fresh` menghapus data lokal. Siapkan dua jendela browser, satu untuk admin dan satu untuk mahasiswa.

## Alur

| Menit | Peran | Yang ditunjukkan | PBI |
| --- | --- | --- | --- |
| 0–1 | Pengunjung | Halaman utama, pengumuman, artikel | 19, 20 |
| 1–3 | Mahasiswa | Dashboard, pencocokan, status pendaftaran | 09, 23 |
| 3–5 | Admin | Verifikasi dokumen dan tambah tahap, lalu ubah tahap ke Aktif | 11, 13 |
| 5–7 | Admin | Isi nilai, tunjukkan penolakan nilai 150, lalu buka peringkat | 14 |
| 7–8 | Admin | Jadwalkan wawancara, lalu cek di akun mahasiswa | 15 |
| 8–10 | Admin | Tetapkan penerima dan catat pencairan, lalu cek di akun mahasiswa | 16, 17 |
| 10–11 | Admin | Terbitkan pengumuman hari ini dan cek halaman publik | 19 |
| 11–12 | Admin | Dashboard kesenjangan dan log aktivitas | 22, 24 |

## Status pengujian

- UAT pertama pada 19 Desember 2026: 34 dari 36 skenario lulus dan 3 bug tercatat.
- BEAS-40, BEAS-41, dan BEAS-42 sudah diperbaiki. Uji ulang UAT-011, 013, 024, 026, 033, dan 034 pada 27 Desember 2026 lulus.
- Rincian ada di [tracker UAT](https://docs.google.com/spreadsheets/d/17FXUsFfH-YPfJnW6MaPLj3M-oHhCo_gIWrnRaGBhFxg/edit).
- Batasan yang masih terbuka ada di [hasil pengujian nonfungsional](pengujian-nonfungsional.md).
