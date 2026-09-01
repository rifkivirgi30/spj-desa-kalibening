# Manual Operasional, Backup, Pemeliharaan & Disaster Recovery

## Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening

Dokumen ini merupakan **Manual Operasional Resmi** untuk pengelola, administrator teknis, dan perangkat Desa Kalibening dalam menjalankan, memelihara, mengamankan, melakukan backup, serta menangani gangguan (*troubleshooting & disaster recovery*) pada **Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening**.

---

## 1. Pendahuluan & Peran Pengguna

Sistem ini dirancang untuk mempermudah tata kelola administrasi Surat Pertanggungjawaban (SPJ) kegiatan desa, pemantauan progress kelengkapan dokumen, penyimpanan berkas digital secara aman, serta transparansi monitoring kegiatan desa.

### Pembagian Peran Pengguna:

* **Operator / Perangkat Desa (Pengguna Operasional)**:
  * Menginput master data (Bidang, Jenis Belanja, Template Kelengkapan).
  * Mengelola data kegiatan desa (Tambah, Edit, Detail, Arsip).
  * Melakukan alokasi jenis belanja pada kegiatan.
  * Menandai kelengkapan checklist SPJ.
  * Mengunggah dokumen SPJ (PDF/Gambar <= 10MB).
  * Mengunggah foto dokumentasi kegiatan.
  * Memantau dashboard monitoring dan melakukan pencarian/penyaringan data.

* **Administrator Sistem / Tim IT (Pengelola Teknis)**:
  * Memantau ketersediaan server dan kesehatan aplikasi.
  * Mengelola jadwal backup otomatis (database & private storage).
  * Melakukan uji coba restore data secara berkala.
  * Memantau log kesalahan (*error logs*) dan penggunaan ruang simpan (*disk space*).
  * Memperbarui dependensi dan sertifikat SSL/TLS.
  * Menjalankan prosedur pemulihan bencana (*disaster recovery*).

---

## 2. Panduan Operasional Pengguna (Operator / Perangkat Desa)

### 2.1 Otentikasi & Login
1. Buka browser dan akses alamat aplikasi (misal: `https://spj.kalibening.desa.id/login`).
2. Masukkan **Email** dan **Password** yang terdaftar.
3. Klik tombol **Login**.
4. Setelah berhasil otentikasi, sistem akan mengarahkan ke **Dashboard Monitoring**.
5. Untuk mengakhiri sesi, klik tombol **Logout** di sudut kanan atas menu navigasi.

### 2.2 Pengelolaan Master Data
* **Bidang**: Akses menu **Master Data -> Bidang** untuk menambah, mengubah, atau melihat daftar bidang pembangunan/pemerintahan desa.
* **Jenis Belanja**: Akses menu **Master Data -> Jenis Belanja** untuk mengelola kategori belanja kegiatan.
* **Template Kelengkapan**: Akses menu **Master Data -> Template Kelengkapan** untuk mengelola daftar standar dokumen SPJ per jenis belanja.

### 2.3 Manajemen Kegiatan Desa
1. **Tambah Kegiatan**: Akses menu **Kegiatan -> Tambah Kegiatan**, isi nama kegiatan, bidang, deskripsi, tahun anggaran, besaran anggaran (Rp), dan pilih status (`Direncanakan`, `Berlangsung`, `Selesai`).
2. **Edit Kegiatan**: Pilih kegiatan pada tabel lalu klik **Edit** untuk mengemas kini informasi.
3. **Pengarsipan**: Kegiatan yang telah selesai dapat diarsipkan melalui tombol **Arsipkan**. Kegiatan terarsip dapat dibuka kembali melalui tombol **Buka Arsip**.

### 2.4 Alokasi Jenis Belanja & Snapshot Auto-Checklist
1. Masuk ke halaman **Detail Kegiatan**.
2. Pilih tab/section **Jenis Belanja & Alokasi**.
3. Tambahkan jenis belanja yang dialokasikan untuk kegiatan tersebut.
4. **Otomatisasi**: Sistem akan merilis *snapshot* item checklist kelengkapan SPJ berdasarkan template master yang berlaku pada saat alokasi.

### 2.5 Checklist SPJ & Rekalkulasi Progress Otomatis
1. Masuk ke halaman **Checklist SPJ Kegiatan**.
2. Tandai item dokumen yang sudah terpenuhi (`Lengkap`).
3. Sistem secara otomatis menghitung persentase progress kelengkapan SPJ (0% hingga 100%) dan memperbarui indikator warna visual (*Progress Bar*).

### 2.6 Manajemen Upload Dokumen SPJ
1. Pada item checklist yang bersangkutan, klik **Upload Dokumen**.
2. Pilih file (Format: **PDF, JPG, JPEG, PNG**; Ukuran Maksimal: **10 MB**).
3. Berkas akan tersimpan secara aman di *private storage* dengan nama unik UUID.
4. Klik **View** untuk menampilkan berkas secara inline (streamed view) atau **Download** untuk mengunduh. Akses berkas dilindungi oleh otentikasi dan pengecekan otorisasi (*IDOR protection*).

### 2.7 Dokumentasi Foto Kegiatan
1. Masuk ke tab **Foto Dokumentasi**.
2. Pilih **Tahap Kegiatan** (misal: *Tahap Persiapan 0%*, *Tahap Pelaksanaan 50%*, *Tahap Penyelesaian 100%*).
3. Unggah foto kegiatan (Format: **JPG, JPEG, PNG**; Maksimal: **10 MB**).
4. Galeri foto dapat dilihat, diunduh, atau dihapus oleh petugas yang berwenang.

### 2.8 Dashboard Monitoring & Search/Filter
* **Dashboard**: Menampilkan KPI ringkasan (Total Kegiatan, Total Anggaran, Progress SPJ Rata-rata, Dokumen Upload, Foto Upload) serta tabel **Kegiatan Prioritas** (kegiatan berstatus `Berlangsung` dengan SPJ belum 100%).
* **Search & Advanced Filter**: Gunakan kotak pencarian kata kunci (*keyword search*) dan panel penyaring (Filter Status, Filter Bidang, Filter Jenis Belanja, Filter Progress, Range Anggaran, Range Tanggal) untuk menemukan data secara cepat.

---

## 3. Strategi & Prosedur Backup Data (Administrator)

> [!IMPORTANT]
> Prosedur backup berikut wajib dijalankan secara berkala pada lingkungan server *production* asli.

### 3.1 Backup Database (MySQL / MariaDB)
Gunakan utilitas `mysqldump` dengan kompresi `gzip` dan format penamaan berstempel waktu (*timestamp*):

```bash
# Direktori penyimpanan backup
mkdir -p /var/backups/spj-kalibening/database

# Eksekusi Backup Database MySQL
TIMESTAMP=$(date +"%Y-%m-%d_%H%M%S")
mysqldump -u spj_user -p'PasswordKuatMySQLProduction123!' spj_kalibening_prod | gzip > /var/backups/spj-kalibening/database/db_spj_kalibening_${TIMESTAMP}.sql.gz

# Atur izin akses berkas backup (khusus root/admin)
chmod 600 /var/backups/spj-kalibening/database/db_spj_kalibening_${TIMESTAMP}.sql.gz
```

### 3.2 Backup Private Storage Berkas (Dokumen SPJ & Foto)
Seluruh berkas upload publik tersimpan di folder private `storage/app/private/`. Lakukan arsip berkas menggunakan `tar`:

```bash
# Direktori penyimpanan backup storage
mkdir -p /var/backups/spj-kalibening/storage

# Eksekusi Backup Storage Private
TIMESTAMP=$(date +"%Y-%m-%d_%H%M%S")
tar -czf /var/backups/spj-kalibening/storage/storage_private_${TIMESTAMP}.tar.gz -C /var/www/spj-kalibening storage/app/private/

# Atur izin akses berkas backup
chmod 600 /var/backups/spj-kalibening/storage/storage_private_${TIMESTAMP}.tar.gz
```

### 3.3 Rekomendasi Backup 3-2-1 (Rekomendasi Operasional)
* **3 Salinan Data**: 1 data live di server, 1 backup di lokal server, 1 backup eksternal.
* **2 Media Berbeda**: Penyimpanan SSD Server dan Cloud/External Server Storage.
* **1 Lokasi Off-site**: Memindahkan salinan backup harian ke penyimpanan terpisah (misal: AWS S3, Google Cloud Storage, atau Server Cadangan Kantor Kecamatan/Desa).

### 3.4 Prosedur Verifikasi Integritas Backup
Setiap berkas backup yang dibuat harus diverifikasi:
1. Pastikan ukuran berkas backup > 0 byte (`ls -lh /var/backups/...`).
2. Buat nilai hash checksum untuk memastikan integritas:
   ```bash
   sha256sum /var/backups/spj-kalibening/database/db_spj_kalibening_${TIMESTAMP}.sql.gz > /var/backups/spj-kalibening/database/db_spj_kalibening_${TIMESTAMP}.sql.gz.sha256
   ```
3. Lakukan uji coba pemulihan (*restore test*) secara berkala di server *staging/development* terpisah.

---

## 4. Prosedur Pemulihan Data (Restore Strategy)

### 4.1 Restorasi Database
> [!CAUTION]
> Proses pemulihan database akan menimpa data yang ada saat ini. Pastikan untuk membuat snapshot/backup data saat ini sebelum melakukan restore.

```bash
# 1. Hentikan akses web sementara (opsional: maintenance mode)
cd /var/www/spj-kalibening
php artisan down --secret="MaintenanceSecret123"

# 2. Decompress dan restore database dari file sql.gz
gunzip < /var/backups/spj-kalibening/database/db_spj_kalibening_2026-08-31_120000.sql.gz | mysql -u spj_user -p'PasswordKuatMySQLProduction123!' spj_kalibening_prod

# 3. Jalankan pengecekan status migration
php artisan migrate:status

# 4. Clear cache konfigurasi dan routing
php artisan config:clear
php artisan route:clear
php artisan view:clear

# 5. Aktifkan kembali aplikasi dari maintenance mode
php artisan up
```

### 4.2 Restorasi Private Storage Berkas
```bash
# 1. Ekstrak berkas backup private storage ke direktori aplikasi
tar -xzf /var/backups/spj-kalibening/storage/storage_private_2026-08-31_120000.tar.gz -C /var/www/spj-kalibening/

# 2. Atur ulang kepemilikan dan izin akses direktori
sudo chown -R www-data:www-data /var/www/spj-kalibening/storage/app/private
sudo chmod -R 775 /var/www/spj-kalibening/storage/app/private

# 3. Verifikasi ketersediaan berkas pada controller streaming
```

---

## 5. Jadwal Pemeliharaan Sistem (Maintenance Schedule)

| Frekuensi | Tugas Pemeliharaan | Pelaksana |
| :--- | :--- | :--- |
| **Harian (Daily)** | - Verifikasi ketersediaan aplikasi via browser.<br>- Periksa log kesalahan (`storage/logs/laravel.log`).<br>- Pastikan eksekusi backup otomatis harian berhasil.<br>- Monitor penggunaan disk storage (`df -h`). | Administrator |
| **Mingguan (Weekly)** | - Verifikasi nilai checksum berkas backup.<br>- Tinjau tren pola error log.<br>- Bersihkan file log lama yang melebihi batas simpan. | Administrator |
| **Bulanan (Monthly)** | - Uji coba pemulihan data (*restore test*) pada server terpisah.<br>- Audit rekomendasi keamanan & versi dependensi Composer (`composer audit`).<br>- Periksa tanggal kedaluwarsa sertifikat SSL/TLS HTTPS.<br>- Tinjau pembaruan keamanan OS server. | Administrator |
| **Triwulanan (Quarterly)** | - Simulasi tanggap darurat (*Disaster Recovery Drill*).<br>- Audit hak akses akun pengguna/operator.<br>- Review ulang dokumentasi operasional & prosedur pemeliharaan. | Tim IT & Kades |

---

## 6. Manajemen Log & Monitoring Kapasitas Disk

### 6.1 Manajemen Log Aplikasi
* **Lokasi Log**: `/var/www/spj-kalibening/storage/logs/laravel.log`.
* **Konfigurasi Logging**: Menggunakan channel `daily` (rentang simpan 14 hari).
* **Aturan Keamanan Log**: DILARANG mencatat password pengguna, `APP_KEY`, kredensial database, atau isi dokumen private ke dalam log.

### 6.2 Threshold Monitoring Kapasitas Disk Storage
Batas toleransi kapasitas ruang penyimpanan server (`df -h /`):
* `< 70%` : **Kondisi Normal** (Operasional lancar).
* `70% – 80%` : **Kondisi Perhatian** (Lakukan pembersihan log & file temporary).
* `80% – 90%` : **Kondisi Peringatan (Warning)** (Pindahkan backup lama ke off-site storage).
* `> 90%` : **Kondisi Kritis (Critical)** (Segera tambah kapasitas disk server).

---

## 7. Prosedur Perbaruan Aplikasi (Application Update & Rollback)

### 7.1 Prosedur Pembaruan Aplikasi (Deployment Update)
```bash
cd /var/www/spj-kalibening

# 1. Aktifkan maintenance mode
php artisan down

# 2. Ambil perubahan source code dari repository git
git pull origin main

# 3. Update dependensi PHP tanpa dev-packages
composer install --no-dev --optimize-autoloader

# 4. Kompilasi ulang asset frontend Vite
npm ci
npm run build

# 5. Jalankan migration database (HANYA jika ada file migration baru)
php artisan migrate --force

# 6. Re-cache konfigurasi dan routing
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 7. Matikan maintenance mode
php artisan up
```

### 7.2 Prosedur Rollback Sederhana
> [!WARNING]
> DILARANG menjalankan `migrate:fresh`, `db:wipe`, `DROP`, atau `TRUNCATE` sebagai langkah rollback production!

1. Kembali ke commit release sebelumnya via Git: `git checkout <previous-commit-hash>`.
2. Re-install dependensi & kompilasi ulang asset: `composer install --no-dev --optimize-autoloader && npm run build`.
3. Jika terdapat kendala schema database, lakukan pemulihan database dari berkas backup terakhir yang valid (`mysql < db_backup.sql`).
4. Re-cache optimasi Laravel: `php artisan config:cache && php artisan route:cache`.

---

## 8. Rencana Penanganan Bencana (Disaster Recovery Plan)

* **Skenario A — Kegagalan Aplikasi / Web Server Crashed**:
  1. Periksa status layanan web server: `sudo systemctl status nginx` dan `sudo systemctl status php8.3-fpm`.
  2. Tinjau log kesalahan Nginx (`/var/log/nginx/error.log`) dan Laravel (`storage/logs/laravel.log`).
  3. Restart layanan web server: `sudo systemctl restart nginx php8.3-fpm`.

* **Skenario B — Kerusakan Database MySQL**:
  1. Hentikan lalu lintas aplikasi: `php artisan down`.
  2. Periksa log MySQL: `tail -n 100 /var/log/mysql/error.log`.
  3. Jika database rusak tidak dapat diperbaiki, lakukan **Restorasi Database** dari berkas backup `sql.gz` harian terakhir.
  4. Verifikasi koneksi dan jalankan smoke test aplikasi sebelum mengaktifkan kembali `php artisan up`.

* **Skenario C — Kerusakan Berkas Storage Private**:
  1. Lakukan **Restorasi Private Storage** dari berkas backup `storage_private_*.tar.gz` terakhir.
  2. Atur ulang kepemilikan direktori `chown -R www-data:www-data storage/app/private`.
  3. Uji coba pengaliran berkas (*file streaming*) via controller.

* **Skenario D — Kegagalan Total Server / Hardware Failure**:
  1. Siapkan virtual machine / server replacement baru dengan OS Linux Ubuntu 22.04 LTS.
  2. Install paket web stack (PHP 8.3, Nginx, MySQL 8.0, Composer, Node.js).
  3. Clone source code aplikasi dari repository Git.
  4. Konfigurasi berkas `.env` production.
  5. Restore database dari backup off-site terakhir.
  6. Restore private storage dari backup off-site terakhir.
  7. Konfigurasi Nginx & Sertifikat SSL Let's Encrypt HTTPS.
  8. Uji coba penuh checklist smoke test sebelum mengarahkan kembali DNS domain.

---

## 9. Matriks Penanganan Masalah (Troubleshooting Guide)

| Gejala Masalah | Kemungkinan Penyebab | Langkah Solusi Penanganan |
| :--- | :--- | :--- |
| **Tidak dapat login (Status 419 / Expired)** | Token CSRF kedaluwarsa / Session domain bermasalah. | Refresh halaman login, bersihkan cookie browser, pastikan `SESSION_DRIVER=database` berjalan normal. |
| **Halaman Error 500 (Internal Server Error)** | Izin akses folder / Error syntax / Konfigurasi cache korup. | Periksa `storage/logs/laravel.log`, jalankan `php artisan config:clear`, dan atur permission `chmod -R 775 storage bootstrap/cache`. |
| **Upload dokumen / foto gagal** | Ukuran berkas > 10MB / Ekstensi tidak sesuai / Memory limit PHP. | Pastikan format PDF/JPG/PNG <= 10MB, periksa `upload_max_filesize` & `post_max_size` pada `php.ini`. |
| **Dokumen / foto tidak dapat dibuka (404/403)** | Berkas fisik hilang / IDOR violation / Unauthenticated. | Pastikan user terotentikasi, verifikasi berkas fisik di `storage/app/private/`, pastikan dokumen milik kegiatan yang tepat. |
| **Dashboard angka total bernilai 0** | Data kegiatan/master belum diinput atau query error. | Periksa isi tabel database `kegiatans` dan pastikan data tidak terhapus. |
| **Pencarian / Search tidak menemukan data** | Kata kunci tidak cocok / Filter terpasang secara ketat. | Klik tombol **Reset Filter** untuk mengembalikan pencarian ke kondisi default. |
| **Peringatan SSL / HTTPS bermasalah** | Sertifikat SSL Let's Encrypt kedaluwarsa. | Jalankan `sudo certbot renew` lalu reload Nginx (`sudo systemctl reload nginx`). |
| **Kapasitas disk penuh (Disk Full 100%)** | Berkas log menumpuk / Backup lama tidak dibersihkan. | Hapus log lama pada `storage/logs/` dan pindahkan berkas backup lama ke penyimpanan eksternal. |

---

## 10. Checklist Keamanan & Kesiapan Production

### 10.1 Checklist Keamanan (Security Maintenance Checklist)
- [ ] `APP_DEBUG=false` pada berkas `.env` production.
- [ ] Berkas `.env` tidak masuk ke dalam repository Git.
- [ ] Encryption `APP_KEY` telah di-generate secara acak.
- [ ] Password database MySQL menggunakan password kuat.
- [ ] HTTPS aktif dan memaksa redirect dari HTTP (Port 80 -> 443).
- [ ] Header keamanan `SecurityHeaders` (`nosniff`, `SAMEORIGIN`, `strict-origin-when-cross-origin`) aktif.
- [ ] Storage private `storage/app/private/` terisolasi dan tidak terikat symlink publik.
- [ ] Otentikasi dan pengecekan IDOR aktif pada seluruh controller pengunduhan dokumen/foto.
- [ ] `composer audit` bersih dari kerentanan paket dependensi.
- [ ] Hak akses file dan direktori diatur secara ketat (`755` folder, `644` file).

### 10.2 Checklist Kesiapan Operasional Production
- [ ] Seluruh 51 application routes terverifikasi dan aktif.
- [ ] Skrip backup otomatis harian database dan private storage terkonfigurasi di Cronjob server.
- [ ] Prosedur restore database dan private storage telah diuji coba.
- [ ] Dokumentasi deployment (`DEPLOYMENT.md`) dan operasional (`OPERATIONS.md`) tersedia lengkap.
- [ ] Pengujian regresi otomatis (245 PHPUnit tests) berstatus **100% PASS**.

---

## 11. Informasi Kontak Penanggung Jawab Sistem (Incident Response Contact)

Bila terjadi kendala teknis darurat yang tidak dapat diselesaikan melalui panduan troubleshooting ini, hubungi tim teknis penanggung jawab:

* **Nama Administrator Teknis**: `[NAMA ADMIN TEKNIS DESA]`
* **Nomor Kontak / WhatsApp**: `[NOMOR KONTAK TEKNIS]`
* **Email Dukungan**: `[EMAIL DUKUNGAN DESA]`
* **Penyedia Hosting / Server**: `[NAMA PENYEDIA SERVER / VPS]`
* **Domain Resmi Sistem**: `https://[DOMAIN-DESA-KALIBENING].desa.id`
