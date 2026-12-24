# Panduan Menjalankan Laravel Scheduler di Windows / XAMPP

CMS Klinik Pratama UNIMUS memiliki jadwal otomatis di `routes/console.php` untuk menjalankan command:

```bash
php artisan notifications:generate-content-reminders
```

Command ini berjalan **setiap jam** (zona waktu `Asia/Jakarta`) untuk membuat notifikasi pengingat jadwal posting besok, tenggat desain hari ini, dan konten yang melewati jadwal.

---

## 1. Mode Development (Menjalankan Secara Langsung)

Saat sedang mengembangkan atau menguji aplikasi di laptop lokal, buka terminal (PowerShell / Command Prompt) di folder proyek, lalu jalankan:

```powershell
cd C:\xampp\htdocs\cms-klinik-pratama
C:\xampp\php\php.exe artisan schedule:work
```

- Biarkan jendela terminal tetap terbuka selama Anda ingin scheduler berjalan.
- Tekan `Ctrl + C` untuk menghentikannya.

Untuk menguji pemicu notifikasi secara manual **tanpa menunggu jadwal 1 jam**:

```powershell
C:\xampp\php\php.exe artisan notifications:generate-content-reminders
```

---

## 2. Mode Produksi / Background (Windows Task Scheduler)

Agar scheduler tetap berjalan otomatis di server Windows/XAMPP tanpa perlu membuka terminal terus-menerus:

1. Buka **Task Scheduler** (tekan tombol Windows, ketik `Task Scheduler`).
2. Di panel kanan, klik **Create Task...** (bukan *Create Basic Task*).
3. Pada tab **General**:
   - **Name**: `Laravel Scheduler - CMS Klinik Pratama`
   - Pilih **Run whether user is logged on or not** (atau *Run only when user is logged on* jika tidak ingin memasukkan password Windows).
4. Pada tab **Triggers**, klik **New...**:
   - **Begin the task**: `On a schedule`
   - **Settings**: `Daily`, recur every `1` days
   - Centang **Repeat task every:** `1 minute` (atau `5 minutes`), **for a duration of:** `Indefinitely`.
   - Pastikan **Enabled** dicentang, lalu klik **OK**.
5. Pada tab **Actions**, klik **New...**:
   - **Action**: `Start a program`
   - **Program/script**: `C:\xampp\php\php.exe`
   - **Add arguments (optional)**: `artisan schedule:run`
   - **Start in (optional)**: `C:\xampp\htdocs\cms-klinik-pratama`
   - Klik **OK**.
6. Klik **OK** untuk menyimpan task.

---

## 3. Verifikasi

Untuk memastikan jadwal terdaftar dengan benar di Laravel:

```powershell
C:\xampp\php\php.exe artisan schedule:list
```

Anda akan melihat `notifications:generate-content-reminders` dengan interval `0 * * * *` dan zona waktu `Asia/Jakarta`.
