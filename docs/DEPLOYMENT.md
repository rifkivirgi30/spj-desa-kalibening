# Panduan Deployment Production & Konfigurasi HTTPS

## Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening

Dokumen ini berisi panduan teknis resmi untuk melakukan deployment aplikasi **Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening** pada server environment *production* dengan HTTPS.

---

## 1. System Requirements

Sebelum melakukan deployment, pastikan server memenuhi spesifikasi berikut:

* **Sistem Operasi**: Linux (Ubuntu 22.04 LTS / 24.04 LTS direkomendasikan)
* **PHP Runtime**: **PHP 8.3.x**
* **Ekstensi PHP Wajib**:
  * `pdo_mysql`
  * `mbstring`
  * `openssl`
  * `tokenizer`
  * `xml`
  * `ctype`
  * `json`
  * `fileinfo`
  * `bcmath`
  * `curl`
  * `zip`
* **Batas Upload**: Aplikasi menerima setiap PDF SPJ hingga 20 MB. Foto JPG/JPEG/PNG dibatasi 3 MB per foto dan maksimal 9 foto per permintaan. Atur PHP `upload_max_filesize=20M`, `post_max_size=32M`, `max_file_uploads` minimal `20`, dan batas request Nginx/Apache minimal `32M`. Batas jumlah foto aplikasi lebih rendah daripada batas file PHP agar kiriman yang terlalu banyak dapat ditolak dengan pesan validasi.
* **Batas PDF Gabungan**: Berkas sumber PDF dan foto dibatasi hingga 50 MB total, dengan hasil maksimal 200 halaman. Batas ini menjaga proses penggabungan tetap dalam kapasitas server.
* **Database**: **MySQL 8.0+** atau **MariaDB 10.6+**
* **Web Server**: **Nginx** (Direkomendasikan) atau **Apache 2.4+**
* **Package Manager**:
  * **Composer 2.x**
  * **Node.js 20.x LTS** & **npm 10.x**
* **SSL/TLS**: **Certbot (Let's Encrypt)** atau sertifikat SSL/TLS komersial

---

## 2. Struktur Direktori Web Server & Document Root

> [!CRITICAL]
> **Document Root Web Server WAJIB diarahkan ke folder `/public`**:
> ```text
> DocumentRoot: /var/www/spj-kalibening/public
> ```
> DILARANG mengarahkan root web server langsung ke folder utama `/var/www/spj-kalibening`. Seluruh source code aplikasi Laravel harus berada di luar akses publik langsung.

---

## 3. Langkah-Langkah Deployment Production

### 3.1 Clone Source Code & Install Dependencies
```bash
# 1. Clone repository ke direktori server
cd /var/www
git clone https://github.com/kalibening/kp_spj_desa_kalibening.git spj-kalibening
cd spj-kalibening

# 2. Install PHP dependencies tanpa dev-packages (optimized)
composer install --no-dev --optimize-autoloader

# 3. Install Node.js packages dan kompilasi asset production
npm ci
npm run build
```

### 3.2 Konfigurasi Environment (`.env`)
```bash
# Copy template environment
cp .env.example .env

# Generate Application Encryption Key
php artisan key:generate
```

Sesuaikan variabel `.env` untuk production:
```env
APP_NAME="Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://spj.kalibening.desa.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spj_kalibening_prod
DB_USERNAME=spj_user
DB_PASSWORD="GANTI_DENGAN_SECRET_PRODUCTION"

SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax

CACHE_STORE=file
FILESYSTEM_DISK=local
LOG_CHANNEL=daily
LOG_LEVEL=error
```

Ganti placeholder password dari secret manager atau sumber aman sebelum deployment. Jangan commit `.env` atau menyalin password production ke dokumen/repository.

Konfigurasi file ditujukan untuk satu server aplikasi dan memerlukan direktori `storage/` yang dapat ditulis. Untuk beberapa instance, gunakan Redis bersama untuk session dan cache. Jangan gunakan driver `database` sebelum migration tabel `sessions` dan `cache` tersedia dan diterapkan.

### 3.3 Database Migration & Asset Linking
```bash
# 1. Eksekusi migration database (khusus production gunakan flag --force)
php artisan migrate --force

# 2. Buat symlink storage publik jika diperlukan
php artisan storage:link
```

Migration pada paket saat ini merupakan skema awal bertanggal `2026_10_06`. Petunjuk ini hanya cocok untuk database kosong atau database yang sudah memakai riwayat migration tersebut. Jika database masih memakai migration lama `2026_08_30` atau `2026_09_28`, jangan jalankan perintah di atas sebelum tersedia jalur upgrade yang sesuai.

### 3.4 Optimasi Performance Laravel
```bash
# Cache konfigurasi, routing, dan Blade views
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 4. Keamanan Private Storage & File Permissions

### 4.1 Isolasi Storage Berkas SPJ & Dokumentasi
Berkas sensitif (Dokumen SPJ dan Foto Dokumentasi) tersimpan di direktori private:
```text
/var/www/spj-kalibening/storage/app/private/
```
* Berkas di direktori ini tidak dapat diakses langsung dari publik dan tidak terikat dengan symlink `public/storage`.
* Berkas disajikan melalui route terautentikasi yang ditangani `TahapSpjController`; controller memeriksa role serta hubungan berkas dengan kegiatan dan tahap sebelum menampilkan atau mengunduh file.

### 4.2 File & Directory Permissions
Atur kepemilikan direktori kepada user web server (misal: `www-data`):
```bash
sudo chown -R www-data:www-data /var/www/spj-kalibening
sudo find /var/www/spj-kalibening -type f -exec chmod 644 {} \;
sudo find /var/www/spj-kalibening -type d -exec chmod 755 {} \;

# Berikan izin tulis khusus untuk storage dan bootstrap/cache
sudo chmod -R 775 /var/www/spj-kalibening/storage
sudo chmod -R 775 /var/www/spj-kalibening/bootstrap/cache
```

---

## 5. Konfigurasi Web Server Nginx & HTTPS

### 5.1 Template Konfigurasi Nginx Server Block
Buat berkas `/etc/nginx/sites-available/spj-kalibening.conf`:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name spj.kalibening.desa.id;

    # Automatic HTTP to HTTPS Redirect
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name spj.kalibening.desa.id;
    client_max_body_size 32M;

    root /var/www/spj-kalibening/public;
    index index.php;

    charset utf-8;

    # SSL Certificates (Let's Encrypt)
    ssl_certificate /etc/letsencrypt/live/spj.kalibening.desa.id/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/spj.kalibening.desa.id/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    # Security Headers (Diselaraskan dengan SecurityHeaders Middleware)
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Blokir akses ke hidden files (.env, .git, dll)
    location ~ /\. {
        deny all;
    }
}
```

### 5.2 Aktivasi Site & Certbot SSL Let's Encrypt
```bash
# Link konfigurasi ke sites-enabled
sudo ln -s /etc/nginx/sites-available/spj-kalibening.conf /etc/nginx/sites-enabled/

# Test syntax Nginx
sudo nginx -t

# Obtain SSL Certificate via Certbot
sudo certbot --nginx -d spj.kalibening.desa.id

# Reload Nginx
sudo systemctl reload nginx
```

---

## 6. Checklist Production Smoke Testing

Setiap kali melakukan deployment ke production, jalankan checklist verifikasi berikut:

- [ ] **Otentikasi**:
  - Halaman login dapat diakses (`/login`)
  - Login berhasil dengan kredensial sah & sesi diregenerasi
  - Attempt login salah ditolak dengan aman
  - Access route terproteksi tanpa login dialihkan ke `/login`
  - Logout berhasil dan membatalkan sesi
- [ ] **Akun dan akses role**:
  - Login, pengaturan kata sandi dan kode pemulihan, serta pemulihan kata sandi berfungsi
  - Perangkat Desa, Sekretaris Desa, dan Kepala Desa hanya dapat menjalankan fungsi sesuai rolenya
  - Pengelola Akun dapat mengelola akun tanpa mengubah role pengguna
- [ ] **Kegiatan dan tahap**:
  - Membuat dan mengubah kegiatan serta tahap berfungsi; nama kegiatan yang sama pada tahun yang sama ditolak
  - Jenis belanja dan nominal realisasi dapat disimpan; nominal harus lebih dari Rp0 dan totalnya tidak melebihi anggaran awal
- [ ] **Dokumen dan pemeriksaan SPJ**:
  - PDF Dokumen Umum serta PDF jenis belanja dapat diunggah atau diganti (maksimal 20 MB per file)
  - Sekretaris Desa dapat meloloskan atau mengembalikan PDF dengan catatan wajib saat meminta perbaikan
  - Status lolos verifikasi dapat dibatalkan sebelum keputusan Kepala Desa
- [ ] **Foto dan keputusan tahap**:
  - Foto dapat diunggah, dilihat, diganti, dan dihapus (maksimal 3 MB per foto dan 9 foto per kiriman)
  - Kepala Desa dapat melihat PDF Gabungan dan memutuskan tahap yang siap
  - Perbaikan PDF/nominal kembali ke pemeriksaan Sekretaris Desa; perubahan foto saja kembali ke peninjauan Kepala Desa
- [ ] **Dashboard, laporan, dan arsip**:
  - Angka realisasi hanya menghitung tahap yang lolos Sekretaris Desa dan disetujui Kepala Desa
  - Laporan kegiatan, bulanan, dan tahunan dapat dilihat serta diunduh
  - Semua role dapat melihat arsip; hanya Perangkat Desa yang dapat mengarsipkan atau membuka kembali kegiatan
- [ ] **Keamanan Production**:
  - HTTPS aktif tanpa mixed-content warning
  - Redirect HTTP ke HTTPS berjalan otomatis
  - Header keamanan (`nosniff`, `SAMEORIGIN`, `strict-origin-when-cross-origin`) aktif
  - `APP_DEBUG=false` sehingga error 500 tidak membocorkan stack trace / path server.
