# Estimasi Biaya Servis Laptop

Aplikasi Laravel untuk memperkirakan biaya servis laptop menggunakan Fuzzy Mamdani. Perhitungan fuzzy dan grafik keanggotaan dijalankan langsung oleh aplikasi PHP/JavaScript; aplikasi tidak memerlukan Flask atau server Python.

## Menjalankan aplikasi

1. Salin `.env.example` menjadi `.env`:

   ```bash
   cp .env.example .env
   ```

2. Buat application key dan jalankan migrasi:

   ```bash
   php artisan key:generate
   php artisan migrate
   ```

   Konfigurasi awal menggunakan SQLite di `database/database.sqlite`; jika ingin memakai PostgreSQL, sesuaikan koneksi database di `.env`.
3. Jalankan `php artisan serve`, lalu buka `http://127.0.0.1:8000` atau URL lokal Laragon.

## Alur pengguna

- Pelanggan membuat akun melalui halaman **Daftar**, lalu masuk.
- Pelanggan memilih frekuensi keluhan dan dampaknya pada penggunaan, lalu mengisi usia laptop. Mereka tidak perlu mendiagnosis tingkat kerusakan atau kesulitan servis.
- Pilihan frekuensi dan dampak dipetakan menjadi nilai crisp 2, 5, atau 8 pada skala 0–10; pemetaan tersebut ditampilkan bersama hasil agar dapat diperiksa.
- Laravel memproses fuzzifikasi, inferensi MIN-MAX, agregasi, serta defuzzifikasi centroid menggunakan 27 aturan.
- Hasil estimasi, derajat keanggotaan, aturan IF–THEN yang aktif, grafik fungsi keanggotaan, dan riwayat ditampilkan di aplikasi.
- Admin memiliki panel untuk melihat pengguna dan ringkasan seluruh estimasi.
- Admin dapat membuka halaman **Model Fuzzy** untuk meninjau variabel, fungsi keanggotaan, pemetaan pilihan, kategori biaya, dan basis aturan tanpa mengubah parameter atau membuat estimasi.

## Akun demo lokal

Seeder menyediakan akun berikut untuk demonstrasi lokal:

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@unila.ac.id` | `password` |
| Pelanggan | `pengguna@example.com` | `password` |

Buat/segarkan akun demo dengan `php artisan db:seed`. Jangan gunakan kredensial demo di lingkungan produksi.

## Struktur perhitungan

- `app/Services/FuzzyEstimationService.php`: fuzzifikasi, aturan Mamdani, agregasi MAX, dan centroid.
- `config/fuzzy_params.json`: semesta variabel, himpunan fuzzy, serta 27 aturan.
- `resources/views/admin/`: panel monitoring dan dokumentasi model fuzzy untuk admin.
- `resources/views/pengguna/`: dashboard dan halaman alur estimasi pelanggan.
- `resources/views/shared/fuzzy/`: grafik dan rincian fuzzy yang dipakai halaman hasil maupun riwayat.
- `resources/views/admin/profile/` dan `resources/views/pengguna/profile/`: entry halaman profil sesuai role.
- `resources/views/shared/profile/`: form profil bersama agar markup tidak diduplikasi.
- `resources/views/riwayat/`: riwayat yang digunakan kedua role.
- `resources/views/layouts/` dan `resources/views/auth/`: layout bersama serta autentikasi.

Pengujian dapat dijalankan dengan `php artisan test`.

## Pengujian 10 skenario dan validasi manual

Sepuluh skenario berikut menguji nilai crisp pada `tests/Unit/FuzzyEstimationServiceTest.php`. Pelanggan memilih nilai frekuensi dan dampak melalui dropdown (dipetakan ke 2, 5, atau 8); usia laptop bernilai 0–10 tahun.

| Skenario | Frekuensi crisp | Usia | Dampak crisp | Hasil aplikasi | Kategori |
| --- | ---: | ---: | ---: | ---: | --- |
| Ekstrem bawah | 2 | 0 | 2 | Rp321.000 | Murah |
| Batas bawah | 2 | 1 | 2 | Rp321.000 | Murah |
| Transisi bawah | 2 | 4 | 5 | Rp899.000 | Sedang |
| Kondisi normal | 5 | 5 | 5 | Rp1.025.000 | Sedang |
| Frekuensi tinggi, usia transisi | 8 | 6 | 5 | Rp1.701.000 | Mahal |
| Frekuensi rendah, dampak berat | 2 | 5 | 8 | Rp1.025.000 | Sedang |
| Keluhan sedang, laptop tidak bisa dipakai | 5 | 6 | 8 | Rp1.701.000 | Mahal |
| Batas atas | 8 | 8 | 8 | Rp1.729.000 | Mahal |
| Kondisi tinggi | 8 | 9 | 8 | Rp1.729.000 | Mahal |
| Ekstrem atas | 8 | 10 | 8 | Rp1.729.000 | Mahal |

Dua skenario validasi centroid manual:

1. **Pilihan (Beberapa kali sehari, usia 5 tahun, sebagian fungsi terganggu):** dipetakan menjadi crisp `(5, 5, 5)`. Ketiga input memiliki keanggotaan Sedang sebesar 1, sehingga aturan 14 aktif dengan α = 1 dan output Sedang berupa segitiga `[Rp300.000, Rp1.025.000, Rp1.750.000]`. Centroidnya Rp1.025.000. Hasil aplikasi Rp1.025.000; galat **0%**.
2. **Pilihan (Hampir terus-menerus, usia 10 tahun, laptop tidak bisa dipakai):** dipetakan menjadi crisp `(8, 10, 8)`. Keanggotaan frekuensi tinggi, usia tua, dan dampak berat masing-masing 1, sehingga aturan 27 aktif dengan α = 1 dan output Mahal berupa trapesium `[Rp1.250.000, Rp1.750.000, Rp2.000.000, Rp2.000.000]`. Centroid gabungan segitiga dan persegi panjang adalah Rp1.729.166,67. Hasil aplikasi Rp1.729.000; galat **0,0097%**.

Jalankan pengujian dengan `php artisan test`.
