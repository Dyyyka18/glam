# GLAM Parfume — Versi Laravel + MySQL

Struktur zip ini mengikuti struktur folder Laravel. Cukup salin ke proyek Laravel baru.

## Langkah (macOS, Terminal)

1. Pasang kebutuhan (sekali saja):
   ```
   brew install php composer mysql
   brew services start mysql
   mysql -u root -e "CREATE DATABASE glam_parfume"
   ```
2. Buat proyek Laravel baru:
   ```
   composer create-project laravel/laravel glam-parfume
   cd glam-parfume
   ```
3. Salin isi zip ini ke dalam folder `glam-parfume` (gabungkan folder, timpa `routes/web.php` jika ditanya):
   `app/`, `config/glam.php`, `database/`, `public/`, `resources/`, `routes/`
4. Buka `.env`, ubah bagian database lalu tambah password aplikasi:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=glam_parfume
   DB_USERNAME=root
   DB_PASSWORD=

   GLAM_PASSWORD=isi-password-sendiri
   ```
5. Buat tabel dan isi kategori awal, lalu jalankan:
   ```
   php artisan migrate
   php artisan db:seed --class=GlamSeeder
   php artisan serve
   ```
6. Buka http://127.0.0.1:8000 dan masuk dengan password dari `GLAM_PASSWORD`.

## Catatan
- Supabase tidak dipakai lagi; data disimpan di MySQL.
- Tanpa auto increment: ID dibuat aplikasi — `KTG-01`, `BRG-001`, `MSK-0001`, `KLR-0001`.
- Stok keluar yang melebihi stok ditolak server, dan stok diperbarui dalam satu transaksi.
- Ubah password lewat `GLAM_PASSWORD` di `.env`.
