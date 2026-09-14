# PANDUAN BACKUP & RESTORE PRODUCTION

## Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening

Dokumen ini berisi panduan resmi dan prosedur teknis untuk melakukan **Backup** dan **Restore** data pada lingkungan server *production* untuk aplikasi **Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening**.

---

## 1. Overview

### Tujuan Dokumen
Dokumen ini berfungsi sebagai panduan operasional standar (*Standard Operating Procedure / SOP*) bagi administrator sistem dan pengelola TI Desa Kalibening dalam mengamankan data aplikasi serta melakukan pemulihan bencana (*disaster recovery*).

### Tujuan Backup & Restore
* **Tujuan Backup:** Membuat salinan cadangan berkala dari seluruh data operasional production agar siap digunakan kapan saja terjadi insiden yang merugikan.
* **Tujuan Restore:** Memulihkan kondisi aplikasi dan data berdasarkan salinan file backup (snapshot database dan private storage) terakhir yang tersedia setelah terjadi insiden kegagalan sistem.

### Data yang Harus Dilindungi
Aplikasi ini mengelola data administrasi keuangan dan arsip pertanggungjawaban kegiatan desa. Data yang wajib dilindungi mencakup:
1. **Metadata & Riwayat Transaksi Database:** Master data bidang, kegiatan, jenis belanja, alokasi anggaran, checklist kelengkapan, serta log metadata dokumen/foto.
2. **Berkas Fisik Privat:** Berkas dokumen SPJ (PDF/Gambar) dan foto dokumentasi fisik kegiatan desa.

### Skenario Kebutuhan Recovery
Backup sangat diperlukan untuk menangani situasi seperti:
* **Server Failure / Hardware Crash:** Kerusakan fisik pada server VPS / dedicated hosting.
* **Database Corruption:** Kerusakan tabel atau struktur database akibat mati listrik tiba-tiba atau insiden storage.
* **Human Error / Accidental Deletion:** Kesalahan tidak sengaja dari pengguna (penghapusan data/berkas penting).
* **Deployment Failure:** Kegagalan fatal saat memperbarui aplikasi ke versi baru.
* **Kehilangan Private Storage:** Kerusakan atau terhapusnya direktori berkas fisik `storage/app/private/`.

> [!IMPORTANT]
> **DUA KOMPONEN UTAMA BACKUP:**  
> Backup aplikasi ini **WAJIB** mencakup **dua komponen utama yang tak terpisahkan**:
> 1. **Database MySQL Production**
> 2. **Direktori Privat (`storage/app/private/`)**

---

## 2. Backup Scope

Tabel berikut menjelaskan cakupan komponen yang wajib dan tidak wajib di-backup:

| Data / Komponen | Lokasi / Path | Wajib Backup | Keterangan |
| :--- | :--- | :--- | :--- |
| **Database MySQL** | Database Server Production | **YA** | Berisi seluruh data transaksi, kegiatan, alokasi, checklist, dan metadata. |
| **Dokumen SPJ Privat** | `storage/app/private/dokumen-spj/` | **YA** | Berkas fisik dokumen SPJ (PDF/JPG/PNG). |
| **Foto Dokumentasi Privat** | `storage/app/private/foto-dokumentasi/` | **YA** | Berkas fisik foto kegiatan desa per tahap dokumentasi. |
| **Environment File (`.env`)** | Server Production | **TIDAK** (sebagai backup publik) | Disimpan terpisah secara rahasia sebagai catatan kredensial server. **Dilarang simpan di Git**. |
| **Folder `vendor/`** | Root Project | **TIDAK** | Dapat dibuat ulang secara identik menggunakan perintah `composer install`. |
| **Folder `node_modules/`** | Root Project | **TIDAK** | Paket Node.js development, dapat di-install ulang via `npm ci`. |
| **Folder `public/build/`** | Root Project | **TIDAK** | Asset frontend terkompilasi, dapat dibuild ulang lewat `npm run build`. |
| **Source Code Aplikasi** | Repositori Git (`main` branch) | **YA** (via Git) | GitHub repository menjadi sumber utama cadangan kode program. |

---

## 3. Backup Strategy

Strategi pencadangan data production menggunakan pendekatan multi-layer:

```text
                  ┌─────────────────────────────────────────┐
                  │    TOTAL PRODUCTION BACKUP STRATEGY     │
                  └────────────────────┬────────────────────┘
                                       │
        ┌──────────────────────────────┼──────────────────────────────┐
        ▼                              ▼                              ▼
┌───────────────┐              ┌───────────────┐              ┌───────────────┐
│   DATABASE    │              │PRIVATE STORAGE│              │  SOURCE CODE  │
│  (MySQL Dump) │              │ (Tar Archive) │              │(Git Repository│
└───────┬───────┘              └───────┬───────┘              └───────┬───────┘
        │                              │                              │
        ▼                              ▼                              ▼
database-backup.sql            private-storage.tar.gz          github.com/...
```

1. **Database Backup:** Menggunakan utilitas `mysqldump` untuk menghasilkan skrip SQL dump yang berisi struktur dan seluruh baris data.
2. **Private Storage Backup:** Mengompresi seluruh isi folder `storage/app/private/` (termasuk subfolder `dokumen-spj/` dan `foto-dokumentasi/`) ke dalam arsip terkompresi (`.tar.gz`).
3. **Source Code:** Terkelola secara penuh melalui repositori Git (`https://github.com/rifkivirgi30/spj-desa-kalibening.git`).

> [!WARNING]
> **Repositori Git TIDAK MENGGANTIKAN backup database dan private storage.**  
> Git hanya menyimpan kode program, bukan data operasional transaksi atau berkas SPJ yang diunggah pengguna.

---

## 4. Database Backup

Pencadangan database dilakukan menggunakan utilitas bawaan MySQL `mysqldump`.

### Perintah Standar Backup Database:
```bash
mysqldump -u USERNAME_DB -p NAMA_DATABASE > database-backup.sql
```

### Perintah Backup dengan Timestamp (Rekomendasi Production):
```bash
mysqldump -u USERNAME_DB -p NAMA_DATABASE > database-backup-$(date +%Y-%m-%d-%H%M).sql
```

### Perintah Backup Tingkat Lanjut (Recommended for Consistent InnoDB Dump):
```bash
mysqldump --single-transaction --quick --routines --triggers -u USERNAME_DB -p NAMA_DATABASE > database-backup-$(date +%Y-%m-%d-%H%M).sql
```

### Ketentuan Keamanan Perintah Database Backup:
* Ganti `USERNAME_DB` dan `NAMA_DATABASE` sesuai kredensial production yang terpasang di `.env`.
* Masukkan password saat diminta oleh terminal interaktif. **DILARANG** menuliskan password secara langsung dalam skrip publik/repositori.
* Flag `--single-transaction` memastikan proses dump tidak mengunci tabel InnoDB saat aplikasi sedang diakses pengguna.
* Berkas `.sql` hasil backup **WAJIB** disimpan di luar folder web root (`public/`) dan **DILARANG** di-commit ke Git.

---

## 5. Private Storage Backup

Pencadangan berkas fisik private storage mencakup seluruh isi direktori:

```text
storage/app/private/
├── dokumen-spj/
└── foto-dokumentasi/
```

### Perintah Kompresi Storage (Linux `tar`):
```bash
tar -czf private-storage-backup-$(date +%Y-%m-%d-%H%M).tar.gz -C /var/www/spj-kalibening/storage/app private
```

### Ketentuan Private Storage Backup:
1. Arsip kompresi mencakup folder `dokumen-spj/` dan `foto-dokumentasi/`.
2. Struktur hirarki subfolder di dalam `storage/app/private/` harus dipertahankan secara utuh.
3. Berkas arsip `.tar.gz` **HARUS** disimpan di lokasi privat yang aman di luar web root.
4. **DILARANG** menggunakan perintah `storage:link` untuk mencoba mengakses atau mem-backup file privat.

---

## 6. Full Production Backup

Urutan langkah komprehensif saat melakukan backup penuh di server production:

1. **Jalankan Database Backup:** Buat file dump SQL database terkini.
2. **Jalankan Private Storage Backup:** Buat arsip terkompresi `.tar.gz` dari `storage/app/private/`.
3. **Verifikasi Integritas File:** Pastikan ukuran file backup masuk akal dan file tidak kosong/corrupt.
4. **Salin ke Lokasi Terpisah (Off-site Backup):** Transfer file backup ke storage terpisah (misal: Cloud Storage privat, Remote Backup Server, atau Secure NAS Off-site).
5. **Kunci Hak Akses:** Pastikan file backup hanya dapat dibaca oleh user administrator server (`chmod 600`).
6. **Pencatatan Log:** Catat tanggal, waktu, ukuran file, dan versi rilis aplikasi dalam log audit backup.

> [!WARNING]
> **PRINSIP UTAMA KEAMANAN BACKUP:**  
> Backup yang hanya disimpan di server production yang sama **BUKAN** merupakan perlindungan penuh. Jika server mati total atau disk rusak, file backup di server tersebut ikut hilang. Selalu salin backup ke lokasi terpisah (*off-site storage*).

---

## 7. Backup Naming Convention

Format standar penamaan file backup production yang konsisten:

### Format Naming Database Backup:
```text
database-backup-YYYY-MM-DD-HHMM.sql
Contoh: database-backup-2026-09-14-0200.sql
```

### Format Naming Private Storage Backup:
```text
private-storage-backup-YYYY-MM-DD-HHMM.tar.gz
Contoh: private-storage-backup-2026-09-14-0200.tar.gz
```

### Format Naming Combined Archive (Jika Diarsipkan Bersama):
```text
full-backup-kalibening-2026-09-14-0200.tar
```

---

## 8. Backup Retention

Rekomendasi kebijakan masa simpan (*retention policy*) untuk lingkungan production:

* **Daily Backups (Harian):** Disimpan selama **7 hari** terakhir.
* **Weekly Backups (Mingguan):** Disimpan selama **4 minggu** (1 bulan) terakhir.
* **Monthly Backups (Bulanan):** Disimpan selama **12 bulan** (1 tahun) untuk arsip audit keuangan desa tahunan.

### Implementasi Automasi:
Penerapan eksekusi berkala dapat dikonfigurasi melalui:
* Server Cron Job (`/etc/cron.daily` pada Linux production).
* Panel Kontrol Hosting / VPS (seperti cPanel Backup, ServerPilot, RunCloud, atau AWS Backup).
* External Cloud Backup Service (S3 Glacier / Google Cloud Storage dengan Lifecycle Rules).

---

## 9. Backup Security

File backup berisi salinan utuh data keuangan dan dokumen rahasia desa. Oleh karena itu, aturan keamanan berikut **WAJIB** dipatuhi:

1. **Sensitivitas Data:** Salinan dump database memuat informasi pengguna, hash password, dan seluruh catatan anggaran. File private storage memuat dokumen fisik SPJ dan kwitansi.
2. **Dilarang Simpan di Web Root:** Jangan pernah meletakkan file backup di dalam folder `public/` atau direktori web yang dapat diakses publik.
3. **Dilarang Upload ke Git:** File `.sql` dan `.tar.gz` harus masuk dalam daftar `.gitignore` atau disimpan di luar repositori.
4. **Enkripsi File Backup:** Jika memungkinkan, enkripsi file backup sebelum ditransfer ke penyimpanan cloud (misal: menggunakan `gpg` atau `openssl enc`).
5. **Akses Terbatas:** Batasi akses ke file backup hanya untuk Administrator Sistem dan Kaur Keuangan Desa.

> [!CAUTION]
> Membocorkan file backup production ke publik memiliki dampak hukum dan keamanan yang sama beratnya dengan membocorkan database live production.

---

## 10. Restore Overview

### Kapan Restore Harus Dilakukan?
Prosedur pemulihan (*restore*) dieksekusi saat terjadi kondisi darurat:
* Database rusak, tidak bisa di-start, atau mengalami kontaminasi data.
* Terjadi penghapusan data atau dokumen SPJ secara tidak sengaja.
* Server production harus dimigrasikan ke server/VPS baru.
* Deployment versi baru mengalami kegagalan fatal yang tidak bisa di-fix dengan cepat.

> [!WARNING]
> Prosedur restore bersifat **DESTRUKTIF** terhadap data saat ini karena akan menimpa/mengganti kondisi database dan file storage dengan data dari file backup.

---

## 11. Database Restore

Prosedur mengembalikan skema dan data database dari file dump SQL.

### Perintah Standar Restore Database:
```bash
mysql -u USERNAME_DB -p NAMA_DATABASE < database-backup-2026-09-14-0200.sql
```

### Langkah-Langkah Aman Sebelum Restore:
1. Pastikan nama `NAMA_DATABASE` target sudah benar (jangan sampai menimpa database lain).
2. Verifikasi isi dan tanggal pembuatan file `database-backup.sql`.
3. **Lakukan backup darurat** terhadap kondisi database saat ini terlebih dahulu (jika database masih bisa diakses) sebelum menimpanya dengan file restore.

> [!CAUTION]
> **⚠️ CRITICAL WARNING FOR DATABASE RESTORE**  
> Perintah restore akan **MENIMPA DAN MENGHAPUS** seluruh data yang ada di database target saat ini. Pastikan Anda telah mengonfirmasi bahwa file backup yang digunakan adalah file yang tepat dan sah.

---

## 12. Private Storage Restore

Prosedur memulihkan file fisik dokumen SPJ dan foto dokumentasi.

### Perintah Ekstraksi Archive (Linux `tar`):
```bash
tar -xzf private-storage-backup-2026-09-14-0200.tar.gz -C /var/www/spj-kalibening/storage/app/
```

### Verifikasi Hasil Ekstraksi:
Pastikan struktur folder setelah ekstraksi kembali menjadi:
```text
storage/app/private/
├── dokumen-spj/
│   ├── uuid-file-1.pdf
│   └── uuid-file-2.jpg
└── foto-dokumentasi/
    ├── uuid-foto-1.jpg
    └── uuid-foto-2.webp
```

* Berkas **HARUS** tetap berada di `storage/app/private/` dan **TIDAK BOLEH** dipindahkan ke folder `public/`.

---

## 13. Restore Permissions

Setelah melakukan restore file database dan private storage pada server Linux production, periksa dan perbarui hak akses direktori (*file permissions*):

```bash
# Sesuaikan owner ke user web server (misal: www-data)
sudo chown -R www-data:www-data /var/www/spj-kalibening/storage
sudo chown -R www-data:www-data /var/www/spj-kalibening/bootstrap/cache

# Atur hak akses direktori storage dan cache ke 775
sudo chmod -R 775 /var/www/spj-kalibening/storage
sudo chmod -R 775 /var/www/spj-kalibening/bootstrap/cache
```

> [!WARNING]
> Ganti `www-data` sesuai user/group yang digunakan oleh web server (Nginx/Apache). Dilarang menggunakan permission `777`.

---

## 14. Restore Application

Setelah database dan private storage selesai dipulihkan, jalankan pembersihan dan kompilasi ulang cache aplikasi Laravel di server production:

```bash
# 1. Bersihkan cache lama
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# 2. Rekonstruksi cache production baru
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

---

## 15. Post-Restore Verification

Lakukan pengujian menyeluruh (*smoke test*) setelah proses restore selesai untuk memastikan aplikasi berfungsi kembali 100%:

### Authentication
- [ ] Login menggunakan akun perangkat desa berhasil.
- [ ] Session berhasil dibuat dan diregenerasi.
- [ ] Logout berfungsi normal.

### Dashboard
- [ ] Halaman dashboard dapat dibuka tanpa error 500.
- [ ] Angka statistik kegiatan, anggaran, progress SPJ, dan dokumen sesuai dengan data restore.

### Kegiatan & Master Data
- [ ] Daftar kegiatan desa tampil lengkap.
- [ ] Detail kegiatan dan alokasi jenis belanja dapat dibuka.
- [ ] Fitur pencarian dan filter berfungsi.

### Checklist & Progress SPJ
- [ ] Data checklist status kelengkapan dokumen sesuai kondisi sebelum bencana.
- [ ] Persentase progress SPJ terhitung dengan tepat.

### Dokumen SPJ Privat
- [ ] Dokumen SPJ lama yang direstore dapat di-view (inline stream).
- [ ] Dokumen SPJ dapat di-download.
- [ ] Otorisasi IDOR tetap berfungsi (mencoba buka dokumen kegiatan lain ditolak 403).

### Foto Dokumentasi Privat
- [ ] Foto kegiatan lama dapat ditampilkan di galeri.
- [ ] View dan download foto dokumentasi berfungsi.

### Security
- [ ] Akses berkas privat via URL langsung browser tetap ditolak (HTTP 404/403).
- [ ] Seluruh route terproteksi autentikasi dengan ketat.

---

## 16. Disaster Recovery Scenario

### Skenario A — Database Rusak / Terhapus (Private Files Utuh)
```text
1. Identifikasi file backup database SQL terbaru (.sql).
2. Buat/pastikan database MySQL target siap di server.
3. Jalankan restore database: mysql -u USER -p DATABASE < backup.sql
4. Jalankan php artisan config:clear && php artisan cache:clear.
5. Verifikasi data kegiatan & checklist di dashboard.
```

### Skenario B — Private Files Hilang / Terhapus (Database Utuh)
```text
1. Identifikasi file backup storage terbaru (.tar.gz).
2. Ekstrak archive ke folder storage: tar -xzf backup.tar.gz -C storage/app/
3. Perbarui permission folder: chown -R www-data:www-data storage && chmod -R 775 storage
4. Verifikasi pembukaan dokumen SPJ & galeri foto di aplikasi.
```

### Skenario C — Total Server Loss (Server Baru / Migrasi Total)
```text
1. Siapkan VPS/Server Linux baru & pasang PHP 8.3, Nginx, MySQL.
2. Clone repository Git main branch ke /var/www/spj-kalibening.
3. Jalankan composer install --no-dev --optimize-autoloader.
4. Pulihkan file .env production yang sesuai (menggunakan kembali APP_KEY production lama).
5. Restore Database MySQL dari file backup SQL.
6. Restore Private Storage dari file archive tar.gz.
7. Pasang permission 775 pada storage/ dan bootstrap/cache/.
8. Konfigurasi Nginx Document Root ke /public & Pasang SSL Let's Encrypt.
9. Jalankan php artisan config:cache && route:cache && view:cache.
10. Eksekusi Post-Restore Verification (Smoke Test).
```

> [!WARNING]
> **PENTING UNTUK RECOVERY PRODUCTION:**  
> Pada pemulihan *Total Server Loss*, **DILARANG** melakukan `php artisan key:generate` (membuat `APP_KEY` baru). `APP_KEY` production yang lama dari file `.env` sebelumnya **WAJIB** digunakan kembali agar data terenkripsi atau cookie/session yang tersimpan di database backup tetap dapat didekripsi. Pembuatan `APP_KEY` baru hanya dilakukan untuk instalasi production baru yang belum memiliki data terenkripsi.

---

## 17. Backup Verification

Membuat backup saja tidak menjamin data aman jika file backup corrupt. Lakukan prosedur verifikasi backup berikut:

- [ ] File backup database `.sql` berhasil terbentuk dan ukurannya sesuai (bukan 0 bytes).
- [ ] File backup database dapat dibuka dan memuat instruksi SQL (`CREATE TABLE`, `INSERT INTO`).
- [ ] File archive `.tar.gz` storage dapat diekstrak tanpa error kompresi.
- [ ] Berkas sampel dokumen SPJ dan foto dapat dibuka setelah ekstraksi percoban.
- [ ] File backup tersimpan di direktori privat / luar web root.

> [!TIP]
> **Periodic Restore Test:** Lakukan pengujian restore berkala pada environment staging/testing setiap 3 atau 6 bulan sekali untuk memverifikasi bahwa file backup benar-benar dapat dipulihkan 100%.

---

## 18. Current Development Environment

Status lingkungan pengembangan saat ini:

```text
Development Environment:
- OS: Windows
- Web Server: Laragon / Local CLI
- PHP Runtime: PHP 8.3.30
- Database: MySQL Local
- Status Data: Seed & Testing Data (Belum memuat data operasional riil)
```

> [!NOTE]
> **KONDISI SAAT INI:**  
> Backup production **BELUM PERLU DILAKUKAN SEKARANG** pada tahap pengembangan lokal, karena aplikasi belum di-deploy secara *Live* dan database lokal belum memuat data operasional SPJ kegiatan Desa Kalibening yang sebenarnya.  
> 
> Prosedur dalam dokumen ini disiapkan sebagai **standar operasional resmi** yang wajib dijalankan begitu aplikasi dipasang dan berjalan di server production.

---

## 19. Production Backup Checklist

Daftar periksa rutin untuk Administrator Server Production:

- [ ] Database production telah memiliki skedul backup harian.
- [ ] Private storage (`storage/app/private/`) telah memiliki skedul backup harian.
- [ ] Integritas file backup `.sql` dan `.tar.gz` terverifikasi.
- [ ] File backup telah disalin ke lokasi penyimpanan terpisah (*off-site cloud storage*).
- [ ] File backup tidak berada di folder public web server.
- [ ] File backup diabaikan oleh Git (`.gitignore`).
- [ ] File backup memiliki format timestamp penamaan yang jelas.
- [ ] Masa simpan file backup (*retention policy*) berjalan otomatis.
- [ ] Prosedur restore telah dipahami oleh tim teknis.

---

## 20. Important Security Notes

> [!IMPORTANT]
> **FILE BACKUP ADALAH SALINAN UTUH DATA PRODUCTION.**

Jika data aplikasi bersifat privat dan rahasia, maka file backup memiliki tingkat kerahasiaan yang sama tinggi.

### Aturan Keamanan Backup:
1. **DILARANG** mengunggah file backup `.sql` atau `.tar.gz` ke repositori GitHub public/private.
2. **DILARANG** menyimpan file backup di folder `public/` web server.
3. **DILARANG** membagikan dump database atau berkas SPJ backup melalui saluran komunikasi tidak terenkripsi (misal: chat publik).
4. Akses ke file backup hanya diberikan kepada pihak terotorisasi (Kaur Keuangan & System Administrator).
5. Gunakan penyimpanan cloud yang mendukung enkripsi server-side (*server-side encryption*).

---

## 21. Final Backup & Recovery Checklist

Ringkasan alur kerja Backup dan Recovery:

```text
PROSEDUR BACKUP
├── 1. Dump Database MySQL  ──> database-backup-YYYY-MM-DD-HHMM.sql
├── 2. Archiving Storage    ──> private-storage-backup-YYYY-MM-DD-HHMM.tar.gz
├── 3. Verifikasi Ukuran & Integrity File
├── 4. Simpan ke Off-site Cloud Backup (Privat)
└── 5. Terapkan Retention Policy (Daily/Weekly/Monthly)

PROSEDUR RECOVERY / RESTORE
├── 1. Verifikasi File Backup & Backup Kondisi Saat Ini (Jika Ada)
├── 2. Restore Database     ──> mysql -u USER -p DB < database-backup.sql
├── 3. Restore Storage      ──> tar -xzf private-storage.tar.gz -C storage/app/
├── 4. Set Permissions      ──> chown -R www-data:www-data storage && chmod -R 775 storage
├── 5. Re-build Cache       ──> php artisan config:cache && route:cache && view:cache
└── 6. Smoke Test           ──> Verifikasi Auth, Dashboard, Dokumen, Foto, & IDOR
```

---

## 22. Relationship with DEPLOYMENT.md

Dokumen [BACKUP-RESTORE.md](file:///d:/RIFKI/KP_SPJ_DESA_KALIBENING/BACKUP-RESTORE.md) dan [DEPLOYMENT.md](file:///d:/RIFKI/KP_SPJ_DESA_KALIBENING/DEPLOYMENT.md) saling melengkapi:

* [DEPLOYMENT.md](file:///d:/RIFKI/KP_SPJ_DESA_KALIBENING/DEPLOYMENT.md) digunakan untuk **Panduan Awal Rilis Aplikasi**, alur instalasi server, konfigurasi Nginx/HTTPS, dan optimasi bawaan Laravel.
* [BACKUP-RESTORE.md](file:///d:/RIFKI/KP_SPJ_DESA_KALIBENING/BACKUP-RESTORE.md) digunakan untuk **Pemeliharaan Berkelanjutan & Pemulihan Bencana**, pengamanan salinan data, dan pemulihan sistem pasca-rilis.

Keduanya wajib digunakan secara berdampingan dalam pengelolaan server operasional Desa Kalibening.

---

## 23. Important Notes

> [!CRITICAL]
> **BACKUP DATABASE SAJA TIDAK CUKUP.**  
> 
> Untuk aplikasi **Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening**, file fisik privat di `storage/app/private/` merupakan aset utama karena berisi seluruh **Dokumen Fisik SPJ** dan **Foto Dokumentasi Kegiatan Desa**.  
> Pemulihan bencana yang sukses **WAJIB** memulihkan **Database + Private Storage** secara bersamaan.

> [!IMPORTANT]
> **ONLINE TIDAK BERARTI PUBLIC.**  
> Dokumen hasil backup database dan private storage harus tetap diperlakukan sebagai data privat dan dilindungi dengan standar keamanan tinggi.
