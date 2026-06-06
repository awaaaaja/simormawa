# SIM ORMAWA KM Universitas Adzkia

SIM ORMAWA KM Universitas Adzkia adalah aplikasi web untuk mengelola informasi, administrasi, dan dokumentasi organisasi mahasiswa Universitas Adzkia. Sistem ini memiliki website publik untuk mahasiswa umum dan dashboard internal berbasis Filament untuk pengelolaan data, pengajuan dokumen, review, serta laporan.

## Fitur Utama

- Website publik: beranda, profil KM, direktori ORMAWA, detail ORMAWA, berita, kalender, aspirasi, arsip, galeri, dan kontak.
- Dashboard admin: statistik, master data ORMAWA, pengurus, divisi, program unggulan, program kerja, proposal, RAB, LPJ, aspirasi, berita, kalender, dokumen, dan user.
- Manajemen ORMAWA mandiri: admin ORMAWA hanya mengelola profil, divisi, pengurus, dan program milik ORMAWA sendiri.
- Workflow proposal: pengajuan dana, review, revisi, persetujuan, penolakan, dan pencatatan review log.
- Upload dokumen: proposal, RAB, LPJ, bukti pengeluaran, arsip, logo, banner, dan foto pengurus.
- Export laporan: Excel dan PDF untuk kebutuhan administrasi demo.
- Keamanan dasar: role-based access, scope ORMAWA, validasi file, secure file access, rate limit form publik, dan security headers.
- Branding resmi: logo KM Universitas Adzkia, favicon, web manifest, navbar, footer, dan branding admin.

## Stack

- Laravel
- Filament Admin Panel
- MySQL
- Tailwind CSS
- Spatie Laravel Permission
- DomPDF
- PhpSpreadsheet / Laravel Excel
- Laravel Dusk untuk browser testing

## Role Demo

Semua akun demo memakai password:

```text
password
```

| Role | Email | Kewenangan Ringkas |
| --- | --- | --- |
| Super Admin | `superadmin@simormawa.test` | Akses penuh seluruh data dan pengaturan |
| Super Admin Utama | `admin@simormawa.test` | Akses penuh seluruh data dan pengaturan |
| Kemahasiswaan | `kemahasiswaan@simormawa.test` | Review proposal/RAB/LPJ dan monitoring |
| LKPKA | `lkpka@simormawa.test` | Review proposal/RAB/LPJ dan monitoring |
| MPM | `mpm@simormawa.test` | Reviewer/pengawas, dapat melihat dan review sesuai kewenangan |
| BEM | `bem@simormawa.test` | Kelembagaan/koordinasi, tidak otomatis mengelola struktur BEM |
| Admin HIMA Informatika | `hima@simormawa.test` | Mengelola data HIMA Informatika sendiri |
| Admin UKM Seni | `ukm@simormawa.test` | Mengelola data UKM Seni sendiri |
| Admin ORMAWA BEM | `admin_bem_ormawa@simormawa.test` | Mengelola profil/struktur BEM sebagai admin ORMAWA |
| Admin ORMAWA MPM | `admin_mpm_ormawa@simormawa.test` | Mengelola profil/struktur MPM sebagai admin ORMAWA |

## Persiapan Lokal

Pastikan PHP, Composer, Node.js, NPM, Apache, dan MySQL/XAMPP sudah aktif. Database lokal yang digunakan:

```text
DB_DATABASE=simormawa_db
DB_USERNAME=root
DB_PASSWORD=
```

Install dependency:

```bash
composer install
npm install
```

Buat file environment:

```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database pada `.env`, lalu jalankan:

```bash
php artisan storage:link
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

Akses aplikasi:

- Website publik: http://127.0.0.1:8000
- Dashboard admin: http://127.0.0.1:8000/admin

## Cara Demo

1. Jalankan server lokal:

   ```bash
   php artisan serve
   ```

2. Buka website publik:

   ```text
   http://127.0.0.1:8000
   ```

3. Cek halaman publik:

   - Beranda
   - Profil KM
   - ORMAWA
   - Detail ORMAWA
   - Berita
   - Kalender
   - Aspirasi
   - Arsip
   - Galeri
   - Kontak

4. Login dashboard:

   ```text
   http://127.0.0.1:8000/admin
   ```

5. Gunakan akun sesuai skenario:

   - Super Admin untuk cek semua resource.
   - Admin HIMA/UKM untuk cek pembatasan data ORMAWA sendiri.
   - MPM/Kemahasiswaan untuk cek review proposal.
   - BEM untuk cek pembatasan akses pengelolaan struktur.

6. Demo workflow proposal:

   - Login sebagai `hima@simormawa.test`.
   - Buat atau pilih program kerja HIMA.
   - Buat proposal dan ajukan.
   - Login sebagai `mpm@simormawa.test` atau `kemahasiswaan@simormawa.test`.
   - Mulai review, minta revisi, tolak, atau setujui.
   - Cek `review_logs` untuk riwayat perubahan status.

## Reset Data Demo

Jika command demo tersedia:

```bash
php artisan demo:reset
```

Alternatif manual:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan optimize:clear
```

Seeder akan membuat data demo ORMAWA, user, program kerja, proposal, RAB, LPJ, dokumen publik, file dummy, dan review log.

## Testing

Jalankan test backend:

```bash
php artisan test
```

Jalankan browser test:

```bash
php artisan dusk
```

Build asset frontend:

```bash
npm run build
```

Audit dependency:

```bash
composer audit
```

## Struktur Penting

```text
app/Filament/Resources        Resource dashboard admin
app/Models                    Model Eloquent
app/Policies                  Policy authorization
app/Services                  Service workflow/review
database/migrations           Struktur database
database/seeders              Seeder data demo
public/assets/brand/km-adzkia Logo resmi KM Universitas Adzkia
resources/views/public        Halaman publik
resources/views/layouts       Layout publik
tests/Feature                 Feature test
tests/Browser                 Laravel Dusk test
```

## Catatan Keamanan

- Dokumen internal proposal, RAB, LPJ, dan bukti pengeluaran dilindungi route secure file.
- Admin ORMAWA dibatasi berdasarkan `ormawa_id`.
- Reviewer seperti MPM, LKPKA, dan Kemahasiswaan tidak dicampur dengan akun admin pengelola struktur ORMAWA.
- Export proposal diamankan di backend, bukan hanya disembunyikan dari UI.
- Form aspirasi dan kontak memakai rate limit.

## Deployment Singkat

Untuk deployment:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan storage:link
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Pastikan `.env` production berisi konfigurasi database, `APP_KEY`, `APP_URL`, mail, storage, dan permission folder storage/public yang benar.
