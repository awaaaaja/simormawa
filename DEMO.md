# Demo Local SIM ORMAWA

## URL Akses

- Website public: http://127.0.0.1:8000
- Dashboard admin: http://127.0.0.1:8000/admin

## Akun Demo

Semua akun memakai password: `password`

| Role | Email |
| --- | --- |
| Super Admin | `superadmin@simormawa.test` |
| Kemahasiswaan / LKPKA | `kemahasiswaan@simormawa.test` |
| MPM | `mpm@simormawa.test` |
| BEM | `bem@simormawa.test` |
| Admin ORMAWA HIMA Informatika | `hima@simormawa.test` |
| Admin ORMAWA UKM Seni | `ukm@simormawa.test` |

## Fitur yang Bisa Didemonstrasikan

- Website public: beranda, profil KM, data ORMAWA, detail ORMAWA, berita, kalender, aspirasi, arsip, galeri, kontak.
- Dashboard Filament: statistik dashboard, ORMAWA, pengurus, program kerja, proposal, RAB, LPJ, aspirasi, berita, kalender, dokumen, user.
- Workflow proposal: admin ORMAWA mengajukan proposal dengan dana, reviewer kemahasiswaan/MPM meminta revisi atau menyetujui, review log tercatat.
- Validasi upload: file proposal hanya PDF/DOC/DOCX, RAB hanya PDF/XLS/XLSX, LPJ hanya PDF/DOC/DOCX.
- Export demo: ORMAWA Excel, Program Kerja PDF, Rekap Excel multi-sheet, Proposal Excel/PDF.

## Cara Reset Data Demo

Jalankan:

```bash
php artisan demo:reset
```

Command tersebut menjalankan `migrate:fresh --seed`, `storage:link`, dan `optimize:clear`.

## Menjalankan Demo

```bash
npm run build
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan serve
```

Lalu buka http://127.0.0.1:8000.
