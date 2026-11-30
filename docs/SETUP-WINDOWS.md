# GLAM Parfume — Laravel + MySQL (XAMPP / Windows)

1. Nyalakan MySQL di XAMPP, lalu buat database `glam_parfume` lewat phpMyAdmin.
2. Buka PowerShell di folder proyek ini, lalu jalankan:

   ```
   copy .env.example .env
   composer install
   php artisan key:generate
   php artisan migrate
   php artisan db:seed --class=GlamSeeder
   php artisan serve
   ```
3. Buka http://127.0.0.1:8000 — masuk dengan password yang kamu isi di `GLAM_PASSWORD` pada file `.env` (wajib diisi).
