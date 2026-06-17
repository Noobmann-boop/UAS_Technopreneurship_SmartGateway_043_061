# Smart Gateway - Sistem Antrean Puskesmas

Folder ini berisi prototype sederhana untuk:

- Backend PHP + MySQL
- Halaman scanner QR pada HP
- Halaman status antrean pasien
- Admin dashboard antrean otomatis update
- QR Code generator untuk membuat data antrean

## Isi folder

- `config.php` - konfigurasi koneksi database
- `process_checkin.php` - endpoint backend untuk menerima check-in pasien
- `antrean_pasien.php` - halaman status antrean pasien setelah scan
- `admin.php` - halaman admin dengan tabel antrean yang update otomatis
- `scanner.html` - halaman scanner QR untuk kamera HP
- `qrcode.html` - halaman generator QR Code
- `db_init.sql` - skrip SQL untuk membuat database dan tabel

## Setup di XAMPP

1. Salin folder `smart-gateway` ke `C:\xampp\htdocs\smart-gateway`.
2. Buka `http://localhost/phpmyadmin`.
3. Jalankan file `db_init.sql` di tab SQL.
4. Pastikan database `smart_gateway` dan tabel `antrean` telah dibuat.

## Mengakses aplikasi

- Scanner QR: `http://localhost/smart-gateway/scanner.html`
- Status antrean pasien: `http://localhost/smart-gateway/antrean_pasien.php?id_pasien=[ID]`
- Admin Dashboard: `http://localhost/smart-gateway/admin.php`
- QR Code Generator: `http://localhost/smart-gateway/qrcode.html`

## Contoh format QR

Gunakan JSON berikut sebagai isi QR Code:

```json
{ "nama": "Aji", "poli": "Gigi", "bpjs": true }
```

## Catatan

- `scanner.html` akan mengirim data ke `process_checkin.php` dan langsung mengarahkan ke `antrean_pasien.php?id_pasien=[ID]`.
- `antrean_pasien.php` menghitung posisi antrean berdasarkan `waktu_checkin` hari ini di poli yang sama.
- Estimasi tunggu dihitung dengan rumus: jumlah orang di depan × 10 menit.
- `config.php` menggunakan user `root` tanpa password.
- Jika XAMPP Anda menggunakan password MySQL, ubah variabel di `config.php`.
- Jika Anda pernah membuat tabel `antrean` dengan skrip lama, hapus dulu tabel tersebut di phpMyAdmin lalu jalankan `db_init.sql` ulang.
- `admin.php` memuat data baru setiap 3 detik.
