# PANDUAN DEPLOYMENT PRODUCTION

## Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening

Dokumen ini berisi panduan resmi langkah demi langkah untuk melakukan deployment aplikasi **Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening** ke lingkungan server *production*.

---

## 1. Overview

* **Nama Aplikasi:** Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening
* **Tujuan Aplikasi:** Pengelolaan arsip digital, checklist kelengkapan dokumen SPJ, foto dokumentasi kegiatan, dan monitoring progress kegiatan desa berdasarkan regulasi Permendagri 20/2018.
* **Stack Teknologi:**
  * Framework: Laravel 12.68.0
  * Runtime PHP: PHP 8.3 (Lokal) / PHP 8.2 - 8.3 (Server Production)
  * Database: MySQL 8.0+ / MariaDB 10.5+
  * Frontend: Vite v6 + Tailwind CSS v4
* **Repository Git:** `https://github.com/rifkivirgi30/spj-desa-kalibening.git`
* **Branch Utama:** `main`
* **Keamanan & Privasi Data:**
  * Seluruh modul pengelolaan membutuhkan **Autentikasi Pengguna**.
  * Dokumen SPJ dan foto dokumentasi kegiatan bersifat **PRIVATE** (tersimpan di `storage/app/private/` dan hanya dapat diakses melalui controller ter-autentikasi dengan proteksi IDOR).

---

## 2. Production Server Requirements

### Tabel Spesifikasi Server

| Komponen | Requirement Minimum |
| :--- | :--- |
| **OS** | Ubuntu 22.04 LTS / 24.04 LTS atau Linux server equivalent |
| **Web Server** | Nginx 1.18+ (Direkomendasikan) atau Apache 2.4+ |
| **PHP** | PHP 8.2 atau PHP 8.3 CLI & FPM |
| **Database** | MySQL 8.0+ atau MariaDB 10.5+ |
| **Composer** | Composer 2.x (Kompatibel dengan Laravel 12) |
| **Node.js** | Node.js 20.x LTS & npm 10.x (Jika build asset dilakukan di server) |
| **SSL** | HTTPS (Let's Encrypt / Certbot SSL) |
| **Storage** | Kapasitas disk mencukupi untuk dokumen SPJ & foto dokumentasi |
| **RAM** | Minimal 1–2 GB RAM (Sesuai kebutuhan VPS / Dedicated Server) |
| **Disk Space** | Minimal 10–20 GB direkomendasikan |

### Ekstensi PHP Wajib

Server production **WAJIB** mengaktifkan ekstensi PHP berikut:
* `pdo_mysql`
* `mbstring`
* `openssl`
* `fileinfo`
* `json`
* `tokenizer`
* `xml`
* `ctype`
* `curl`
* `zip`
* `gd` (atau `imagick` untuk penanganan file gambar)

---

## 3. Before Deployment

Sebelum memulai proses deployment di server production, pastikan hal-hal berikut telah terpenuhi:

1. **Repository Git:** Seluruh perubahan kode terbaru sudah di-commit dan di-push ke repository GitHub branch `main`.
2. **Working Tree Clean:** Dipastikan tidak ada uncommitted changes pada environment lokal.
3. **Backup Source Code & Database Local:** Backup lokal telah tersimpan dengan aman.
4. **Akses Server:** Siapkan akses SSH dengan hak akses `sudo` pada server target.
5. **Database Server:** Database kosong untuk production sudah dibuat di MySQL/MariaDB server.
6. **Domain & DNS:** Domain/subdomain (misal: `spj.kalibening.desa.id`) telah diarahkan (A Record) ke IP Publik server.
7. **Credential Production:** Siapkan username, password database, dan sertifikat SSL.

> [!WARNING]
> **DILARANG MENGGUNAKAN FILE `.env` LOKAL DI SERVER PRODUCTION.**  
> File `.env` lokal berisi konfigurasi environment `local` dan `APP_DEBUG=true`. File `.env` production harus dibuat secara independen langsung di server.

---

## 4. Clone Repository

Jalankan perintah berikut pada terminal server untuk mengunduh kode program dari GitHub:

```bash
# Masuk ke direktori web server
cd /var/www

# Clone repository dari GitHub
git clone https://github.com/rifkivirgi30/spj-desa-kalibening.git spj-kalibening

# Masuk ke direktori project
cd spj-kalibening

# Pastikan berada pada branch main
git checkout main
```

*(Catatan: Sesuaikan URL repository dan folder tujuan jika lokasi repositori berpindah).*

---

## 5. Install PHP Dependencies

Install dependensi PHP menggunakan Composer dengan perintah berikut:

```bash
composer install --no-dev --optimize-autoloader
```

### Mengapa Menggunakan `--no-dev`?
* Mengabaikan paket-paket khusus development (seperti PHPUnit, Faker, Pail, Sail, Pint, Collision) yang tidak diperlukan di lingkungan production.
* Memperkecil ukuran direktori `vendor/` dan meningkatkan keamanan server.
* `--optimize-autoloader` memetakan autoloader PHP secara mendalam untuk performa eksekusi aplikasi yang lebih cepat.

> [!CAUTION]
> **JANGAN JALANKAN `composer update` SAAT DEPLOYMENT NORMAL.**  
> Perintah `composer update` akan memperbarui versi library dan dapat menyebabkan *breaking changes*. Selalu gunakan `composer install` agar versi dependensi sesuai persis dengan file `composer.lock`.

---

## 6. Environment Configuration

Buat file `.env` baru pada server production:

```bash
cp .env.example .env
```

Buka dan sesuaikan isi file `.env` dengan konfigurasi production:

```env
APP_NAME="Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://spj.kalibening.desa.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spj_kalibening_prod
DB_USERNAME=user_spj_prod
DB_PASSWORD="PasswordDatabaseMySQLProductionYangKuatDanUnik123!"

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax

CACHE_STORE=database
FILESYSTEM_DISK=local
LOG_CHANNEL=daily
LOG_LEVEL=error
```

### Aturan Keamanan Environment:
1. File `.env` **TIDAK BOLEH** di-commit ke Git.
2. `APP_DEBUG` wajib bernilai `false` untuk mencegah kebocoran stack trace dan kredensial saat terjadi error.
3. `APP_URL` wajib menggunakan protokol HTTPS.
4. Kredensial database wajib menggunakan akun database terpisah dengan password yang kuat.

---

## 7. Application Key

Generate Application Key khusus untuk lingkungan production:

```bash
php artisan key:generate
```

### Ketentuan Penting `APP_KEY`:
* Eksekusi dilakukan di server production setelah file `.env` dibuat.
* **JANGAN PERNAH** mengganti `APP_KEY` secara sembarangan setelah aplikasi berjalan dan memiliki data terenkripsi di database/session, karena akan menyebabkan data yang terenkripsi tidak dapat didekripsi kembali.
* **JANGAN PERNAH** membagikan `APP_KEY` kepada pihak yang tidak berwenang.

---

## 8. Database Migration

Jalankan skema migration untuk membentuk tabel-tabel di database production:

```bash
php artisan migrate --force
```

### Mengapa Menggunakan Flag `--force`?
Dalam environment `APP_ENV=production`, Laravel secara otomatis memblokir eksekusi perintah migration interaktif. Flag `--force` mengonfirmasi bahwa migration memang aman dijalankan di production.

> [!WARNING]
> **DILARANG MENGGUNAKAN `php artisan migrate:fresh` ATAU `migrate:refresh` DI PRODUCTION.**  
> Perintah tersebut akan **MENGHAPUS SELURUH TABEL DAN DATA OPERASIONAL PRODUCTION** yang ada di database!

---

## 9. Production Seeder

Aplikasi menyediakan seeder awal untuk mengisi master data regulasi desa:

* `UserSeeder`: Membuat akun awal Kaur Keuangan (`perangkat.kalibening@gmail.com`).
* `BidangSeeder`: Mengisi 5 bidang standar Permendagri 20/2018.
* `JenisBelanjaSeeder`: Mengisi jenis belanja & template kelengkapan dokumen SPJ.

Jalankan seeder dengan perintah:

```bash
php artisan db:seed --force
```

### PERINGATAN PENTING SEEDER:
1. Setelah seeder selesai dieksekusi, **SEGERA LOGIN** menggunakan akun awal (`perangkat.kalibening@gmail.com`).
2. **SEGERA GANTI PASSWORD DEFAULT** (`password`) melalui modul aplikasi atau update password langsung dengan enkripsi `Hash::make()`.
3. **DILARANG MEMPERTAHANKAN PASSWORD DEFAULT DI PRODUCTION.**
4. Seeder diatur idempotensial (`firstOrCreate`), namun jika dijalankan ulang di kemudian hari, pastikan ditinjau agar tidak menimpa data yang telah diubah pengguna.

---

## 10. Web Server Document Root

> [!CRITICAL]
> **DOCUMENT ROOT WEB SERVER WAJIB MENUNJUK KE FOLDER `/public`:**
> ```text
> DocumentRoot: /var/www/spj-kalibening/public
> ```
> **BUKAN** ke folder utama `/var/www/spj-kalibening`.

### Alasan Keamanan Document Root:
* Hanya isi folder `public/` (seperti `index.php`, asset CSS/JS terkompilasi, favicon) yang boleh diakses publik lewat web browser.
* File `.env`, folder `storage/`, `vendor/`, `database/`, `app/`, dan source code PHP aplikasi berada di luar web root sehingga terlindungi dari akses publik langsung.

### Contoh Konfigurasi Nginx Server Block:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name spj.kalibening.desa.id;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name spj.kalibening.desa.id;

    root /var/www/spj-kalibening/public;
    index index.php;

    charset utf-8;

    # SSL Certificates
    ssl_certificate /etc/letsencrypt/live/spj.kalibening.desa.id/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/spj.kalibening.desa.id/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;

    # Security Headers
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\. {
        deny all;
    }
}
```

---

## 11. Private Storage — CRITICAL

Arsitektur penyimpanan file aplikasi dirancang dengan tingkat keamanan tinggi:

```text
storage/app/private/
├── dokumen-spj/
└── foto-dokumentasi/
```

### Ketentuan Keamanan Berkas:
1. Seluruh dokumen SPJ dan foto dokumentasi kegiatan disimpan dalam direktori privat `storage/app/private/`.
2. Berkas di direktori ini **TIDAK BOLEH** dipindahkan ke folder `public/` atau `storage/app/public/`.
3. Berkas **TIDAK BISA** dan **TIDAK BOLEH** diakses langsung melalui URL browser (misal: `https://domain/storage/dokumen-spj/abc.pdf` harus menghasilkan HTTP 404/403).
4. Akses melihat (*inline stream*) dan mengunduh (*download*) berkas dilakukan murni melalui Controller aplikasi (`DokumenSpjController` dan `FotoDokumentasiController`) yang memverifikasi:
   * **Autentikasi Session** (User harus login).
   * **Otorisasi Kepemilikan / IDOR Protection** (Dokumen/Foto harus terbukti milik ID kegiatan yang bersangkutan).

---

## 12. IMPORTANT — storage:link

### Penjelasan Mengenai `php artisan storage:link`:
* Perintah `php artisan storage:link` hanya membuat *symbolic link* dari `public/storage` ke `storage/app/public/`.
* Dokumen SPJ privat dan foto dokumentasi tersimpan di `storage/app/private/`, sehingga **TIDAK TERDAMPARKAN** dan **TIDAK BOLEH** dipublikasikan via symlink ini.
* Oleh karena itu, perintah `storage:link` **TIDAK WAJIB** untuk fungsi penyimpanan dokumen privat SPJ.
* Jika di masa mendatang terdapat asset publik umum yang membutuhkan symlink, jalankan `php artisan storage:link` dan pastikan targetnya hanya mengarah ke `storage/app/public/`.

---

## 13. Storage & Permission

Atur hak akses direktori agar web server (misal: `www-data`) dapat menulis log, session, cache, dan menyimpan berkas upload:

```bash
# Ubah ownership folder ke user web server
sudo chown -R www-data:www-data /var/www/spj-kalibening

# Atur permission standar file dan folder
sudo find /var/www/spj-kalibening -type f -exec chmod 644 {} \;
sudo find /var/www/spj-kalibening -type d -exec chmod 755 {} \;

# Berikan hak akses tulis khusus untuk storage dan bootstrap/cache
sudo chmod -R 775 /var/www/spj-kalibening/storage
sudo chmod -R 775 /var/www/spj-kalibening/bootstrap/cache
```

> [!WARNING]
> **DILARANG MENGGUNAKAN PERMISSION `777`.**  
> Permission `777` membuka celah keamanan berbahaya di mana skrip dari pengguna lain di server dapat mengubah file aplikasi. Gunakan permission `775` dengan ownership user/group web server yang sesuai (`www-data`, `nginx`, atau `apache`).

---

## 14. Frontend Assets

Aplikasi menggunakan Vite dan Tailwind CSS v4. Terdapat dua opsi strategi build asset:

### Option A — Build di Server Production (Direkomendasikan jika server memiliki Node.js):
```bash
npm ci
npm run build
```

### Option B — Build Sebelum Deployment (Kompilasi Lokal / CI Pipeline):
Jika `public/build` di-generate sebelum deployment, unggah folder `public/build` hasil kompilasi ke server.

### Catatan Audit Repository:
Berdasarkan audit repositori, direktori `public/build` di-ignore oleh file `.gitignore`. Jika memilih Option A, pastikan Node.js (v20.x) dan npm terinstall di server. Jika memilih Option B, proses upload `public/build` dilakukan lewat deployment script tanpa mengubah file `.gitignore`.

---

## 15. Laravel Production Optimization

Jalankan perintah optimasi cache Laravel di server production untuk meningkatkan performa respon aplikasi:

```bash
# 1. Cache konfigurasi
php artisan config:cache

# 2. Cache routing
php artisan route:cache

# 3. Cache Blade views
php artisan view:cache

# 4. Optimasi kompilasi Laravel 12
php artisan optimize
```

### Fungsi Masing-Masing Perintah:
* `config:cache`: Menggabungkan seluruh berkas konfigurasi menjadi 1 file tunggal agar tidak membaca ulang file `.env` dan `config/*.php` pada setiap HTTP request.
* `route:cache`: Mengkompilasi seluruh pendaftaran route menjadi array cepat.
* `view:cache`: Mempra-kompilasi seluruh berkas Blade view menjadi file PHP mentah.
* `optimize`: Menjalankan optimasi autoloader dan cache framework secara menyeluruh.

---

## 16. HTTPS / SSL

1. Production **WAJIB** menggunakan SSL Certificate valid (HTTPS).
2. Manfaatkan Certbot untuk Let's Encrypt gratis pada Linux Nginx:
   ```bash
   sudo certbot --nginx -d spj.kalibening.desa.id
   ```
3. Pastikan Nginx/Apache melakukan redirect 301 dari HTTP (Port 80) ke HTTPS (Port 443).
4. Pastikan `SESSION_SECURE_COOKIE=true` aktif di file `.env` setelah SSL terpasang.

---

## 17. Cron / Scheduler

> **Status Aplikasi:** Tidak ada scheduled task / cron job yang dibutuhkan oleh aplikasi saat ini.

Seluruh proses perhitungan progress SPJ, pengarsipan, validasi checklist, dan penghapusan file lama dilakukan secara langsung (*real-time synchronous*) melalui controller aplikasi.

---

## 18. Production Security Checklist

Lakukan verifikasi centang keamanan berikut sebelum menyatakan aplikasi *Live*:

- [ ] `APP_ENV=production` terpasang di `.env`
- [ ] `APP_DEBUG=false` terpasang di `.env`
- [ ] Sertifikat HTTPS/SSL aktif tanpa peringatan mixed content
- [ ] File `.env` tidak dapat diakses langsung via browser
- [ ] DocumentRoot web server menunjuk tepat ke folder `/public`
- [ ] Private storage (`storage/app/private/`) tidak dapat diakses langsung publik
- [ ] Kredensial database production aman dan menggunakan user non-root
- [ ] Password default user Kaur Keuangan langsung diganti setelah seeder
- [ ] Directory permission `storage/` dan `bootstrap/cache/` di-set `775` (bukan `777`)
- [ ] Autentikasi middleware terpasang pada seluruh route manajemen internal
- [ ] Otorisasi IDOR validation aktif pada controller dokumen, foto, dan checklist
- [ ] CSRF protection aktif pada seluruh form POST/PUT/PATCH/DELETE
- [ ] Validasi upload (MIME pdf/jpg/png, max 10MB, UUID filename) aktif
- [ ] Security headers (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `HSTS`) aktif

---

## 19. Post-Deployment Smoke Test

Jalankan pengujian fungsi secara manual di lingkungan production setelah deployment:

### Authentication
- [ ] Halaman `/login` dapat dibuka.
- [ ] Login dengan kredensial sah berhasil dan meregenerasi session.
- [ ] Login dengan password salah ditolak dengan pesan yang aman.
- [ ] Percobaan login berulang diuji Rate Limiter (maksimal 5 attempt/menit).
- [ ] Logout berhasil dan membatalkan session.

### Dashboard
- [ ] Dashboard dapat dibuka setelah login.
- [ ] Ringkasan statistik (Total Kegiatan, Anggaran, Progress SPJ, Dokumen, Foto) tampil tepat.
- [ ] Fitur Priority Monitoring menampilkan kegiatan yang butuh perhatian.

### Master Data
- [ ] Modul Bidang: Tambah, Edit, Hapus (Bidang terpakai tidak bisa dihapus).
- [ ] Modul Jenis Belanja: Tambah, Edit, Hapus.
- [ ] Modul Template Kelengkapan: Tambah, Edit, Hapus.

### Kegiatan
- [ ] Tambah kegiatan baru, Edit data kegiatan, Detail kegiatan.
- [ ] Fitur Archive / Unarchive kegiatan.
- [ ] Pencarian (Search) dan Penyaringan Multi-kriteria (Filter).

### Jenis Belanja & Checklist
- [ ] Alokasi jenis belanja ke kegiatan memicu pembuatan snapshot checklist otomatis.
- [ ] Centang / uncheck status kelengkapan dokumen SPJ (`is_lengkap`).
- [ ] Persentase progress SPJ berecalculasi secara akurat (0% - 100%).

### Dokumen SPJ
- [ ] Upload dokumen SPJ (PDF/Gambar <= 10MB) berhasil.
- [ ] View (inline stream) dan Download dokumen berhasil.
- [ ] Hapus dokumen SPJ (file fisik di private storage ikut terhapus).
- [ ] Uji IDOR: Akses dokumen milik kegiatan lain ditolak (403 Forbidden).

### Foto Dokumentasi
- [ ] Upload foto dokumentasi kegiatan berhasil.
- [ ] Tampilan galeri foto, view/download foto berjalan lancar.
- [ ] Hapus foto dokumentasi berhasil.

### Keamanan
- [ ] Akses halaman internal tanpa login langsung dialihkan ke `/login`.
- [ ] Akses langsung URL file privat (misal `/storage/app/private/...`) ditolak (404/403).
- [ ] Request GET ke `/logout` ditolak (405 Method Not Allowed).

---

## 20. Backup

Rencana backup operasional production mencakup dua komponen utama:

1. **Database Backup:** Dump database MySQL (`mysqldump`) berisi seluruh master data, kegiatan, alokasi, checklist, dan metadata dokumen.
2. **Private Storage Backup:** Backup seluruh isi folder `storage/app/private/` tempat berkas fisik dokumen SPJ dan foto tersimpan.

> [!NOTE]
> Backup database belum perlu dilakukan saat ini karena environment lokal belum berisi data operasional production. Setelah aplikasi **LIVE** dan mulai digunakan oleh perangkat desa, buat jadwal backup otomatis berkala (misal: harian atau mingguan).

---

## 21. Rollback / Recovery

Jika terjadi insiden fatal saat deployment atau pembaruan kode di kemudian hari, lakukan langkah pemulihan berikut:

1. **Restore Database:** Kembalikan database dari file backup dump terakhir:
   ```bash
   mysql -u user_spj_prod -p spj_kalibening_prod < backup_terakhir.sql
   ```
2. **Restore Private Storage:** Kembalikan isi folder `storage/app/private/` dari arsip backup.
3. **Rollback Source Code:** Checkout ke commit Git atau tag rilis yang stabil sebelumnya:
   ```bash
   git checkout <commit-hash-stabil>
   ```
4. **Re-build & Clear Cache:**
   ```bash
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   php artisan config:cache
   php artisan route:cache
   ```
5. **Jalankan Smoke Test:** Pastikan aplikasi kembali berjalan dengan normal.

---

## 22. Final Deployment Checklist

Urutan eksekusi deployment dari awal sampai *Live*:

- [ ] 1. Siapkan server Ubuntu/Linux, Nginx, PHP 8.3, dan MySQL production.
- [ ] 2. Clone repository Git branch `main` ke `/var/www/spj-kalibening`.
- [ ] 3. Eksekusi `composer install --no-dev --optimize-autoloader`.
- [ ] 4. Buat file `.env` production (`APP_ENV=production`, `APP_DEBUG=false`, kredensial DB).
- [ ] 5. Eksekusi `php artisan key:generate`.
- [ ] 6. Eksekusi `php artisan migrate --force`.
- [ ] 7. Eksekusi `php artisan db:seed --force`.
- [ ] 8. Set hak akses direktori `storage/` dan `bootstrap/cache/` ke `775` (owner `www-data`).
- [ ] 9. Jalankan kompilasi frontend asset (`npm ci` && `npm run build`).
- [ ] 10. Konfigurasi Document Root Nginx mengarah ke `/var/www/spj-kalibening/public`.
- [ ] 11. Pasang Sertifikat SSL Let's Encrypt (HTTPS).
- [ ] 12. Eksekusi `php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`.
- [ ] 13. Login ke aplikasi dengan `perangkat.kalibening@gmail.com` dan **SEGERA GANTI PASSWORD**.
- [ ] 14. Jalankan **Post-Deployment Smoke Test** hingga seluruh fungsi terverifikasi 100%.

---

## 23. Important Notes

> [!IMPORTANT]
> **ONLINE TIDAK BERARTI PUBLIC.**  
> 
> Aplikasi **Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening** dirancang khusus sebagai sistem internal perangkat Desa Kalibening. Dokumen SPJ dan foto dokumentasi kegiatan bersifat **PRIVATE** dan **HANYA** dapat diakses oleh pengguna yang terautentikasi dan terotorisasi.  
> 
> Jangan pernah membuka folder `storage/app/private/` ke domain publik web server atau membuat symbolic link publik yang mengekspos berkas SPJ secara bebas.
