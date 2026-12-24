# CMS Klinik Pratama UNIMUS

Sistem Informasi **Content Management System (CMS)** berbasis web yang dirancang untuk membantu tim Humas **Klinik Pratama UNIMUS** merencanakan, memproduksi, memantau jadwal publikasi, dan mengaudit konten media sosial secara terpusat.

---

## Fitur Utama

- **Dasbor Operasional**
  Menampilkan ringkasan jumlah konten berdasarkan status produksi serta daftar prioritas yang memerlukan perhatian (konten menunggu *review*, tenggat desain hari ini, dan konten yang melewati jadwal posting).
- **Manajemen Konten & Workflow**
  CRUD konten lengkap dengan unggah thumbnail, tautan publikasi opsional (`post_url`), modal konfirmasi hapus yang aman, serta validasi transisi status berbasis *state machine* (`Idea` → `Draft` → `Design` → `Review` → `Revision` → `Ready Upload` → `Scheduled` → `Published`) yang tetap fleksibel mundur untuk revisi.
- **Kalender Konten Interaktif**
  Integrasi **FullCalendar 7** dengan pengkodean warna per status workflow, sidebar ringkasan jadwal, serta filter (platform, status workflow, dan PIC) yang sinkron dengan halaman Manajemen Konten.
- **Notifikasi & Pengingat Otomatis**
  Notifikasi perubahan status workflow secara *real-time* serta perintah terjadwal (`notifications:generate-content-reminders`) untuk pengingat jadwal posting H-1, tenggat desain hari ini, dan konten yang melewati jadwal.
- **Audit Trail / Activity Logs**
  Pencatatan otomatis setiap aktivitas pembuatan, pembaruan status/desain/upload, hingga penghapusan konten—termasuk menyimpan *snapshot* atribut penting (`old_values`) saat konten dihapus.
- **Keamanan & Manajemen Pengguna**
  Pendaftaran publik (`/register`) dinonaktifkan demi keamanan sistem internal. Pengelolaan akun staf Humas hanya dapat diakses oleh **Admin Utama** dan **Admin Backup** (yang ditunjuk oleh Admin Utama dan disimpan secara *zero-migration* pada `storage/app/admin_backups.json`).
- **Antarmuka Bahasa Indonesia**
  Seluruh tampilan antarmuka dirancang konsisten dalam bahasa Indonesia yang rapi dan responsif menggunakan Tailwind CSS 3 dan Alpine.js.

---

## Teknologi (Tech Stack)

- **Backend:** Laravel 12, PHP 8.2+
- **Database:** MariaDB / MySQL
- **Frontend:** Blade Templates, Tailwind CSS 3, Alpine.js, Vite
- **Kalender:** FullCalendar 7
- **Autentikasi:** Laravel Breeze

---

## Panduan Instalasi Lokal

1. **Clone repositori**
   ```bash
   git clone <url-repositori-anda>
   cd cms-klinik-pratama
   ```

2. **Instal dependensi PHP dan Node.js**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan pengaturan koneksi database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) pada file `.env`.

4. **Jalankan migrasi dan storage link**
   ```bash
   php artisan migrate
   php artisan storage:link
   ```

5. **Jalankan server lokal**
   ```bash
   php artisan serve
   npm run dev
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

---

## Menjalankan Scheduler di Windows / XAMPP

Aplikasi ini menggunakan Laravel Scheduler (`routes/console.php`) untuk menghasilkan pengingat konten otomatis setiap jam. Panduan lengkap menjalankan scheduler pada lingkungan Windows/XAMPP (baik melalui `php artisan schedule:work` maupun **Windows Task Scheduler**) tersedia di:

- [Panduan Scheduler Windows / XAMPP](docs/SCHEDULER_WINDOWS.md)

---

## Tangkapan Layar (Screenshot)

> *Letakkan gambar tangkapan layar aplikasi pada folder `docs/screenshots/` lalu sesuaikan path di bawah ini.*

| Halaman | Pratinjau |
| :--- | :--- |
| **Dasbor Operasional** | ![Dasbor Operasional](docs/screenshots/dashboard.png) |
| **Kalender Konten** | ![Kalender Konten](docs/screenshots/calendar.png) |
| **Manajemen Konten** | ![Manajemen Konten](docs/screenshots/contents.png) |
| **Manajemen Pengguna** | ![Manajemen Pengguna](docs/screenshots/users.png) |
