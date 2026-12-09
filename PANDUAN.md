# Panduan Pasang - UAS Project Akhir 16 (KursusKu)

Struktur folder paket ini SAMA dengan proyek Laravel. Ekstrak lalu salin ke root `kursusku-laravel`.
- `routes/web.php` milikmu TIDAK ditimpa (route baru ada di file terpisah, lihat langkah 0).
- `app/Models/Course.php`, `Participant.php`, `Enrollment.php` akan menimpa file lama. Kalau kamu pernah
  mengubah model itu, jangan timpa; cukup tambahkan `use Auditable;` di dalam class, import
  `App\Models\Concerns\Auditable`, lalu salin 2 method `auditModule()` dan `auditLabel()` dari file di paket ini.

## 0. Integrasi
Route UAS 16 sudah digabung langsung ke `routes/web.php`; tidak perlu menambahkan `require` tambahan.
Model Course, Participant, dan Enrollment sudah memakai trait `Auditable`.

## 1. Pasang
```bash
php artisan migrate                          # tabel audit_logs (foto sudah dimigrasikan sebelumnya)
php artisan storage:link                     # supaya foto peserta tampil
php artisan db:seed --class=StaffSeeder      # opsional: akun operator (operator@kursusku.test / password)
php artisan optimize:clear
php artisan serve
```
Pengaturan `APP_TIMEZONE=Asia/Jakarta` sudah dimasukkan ke `.env` dan `.env.example` agar waktu log sesuai WIB.

## 2. Dashboard Analitik
Halaman mandiri tersedia di `/analytics`. Bagian analitik juga sudah dipasang pada Dashboard utama, sehingga tidak perlu menambahkan `@include` secara manual.

## 3. Daftar fitur & URL
| Fitur | URL | Akses |
|---|---|---|
| Audit Log (filter action/module/user/tanggal) | `/admin/activity-logs` | Admin |
| Laporan + Export CSV/PDF (Enrollment) | `/reports/enrollments` | Admin, Operator |
| Laporan Participant / Course | `/reports/participants`, `/reports/courses` | Admin, Operator |
| Analitik (4 KPI utama + 4 KPI tambahan + 3 grafik) | `/analytics` | Admin, Operator |
| Participant CRUD + foto | `/participants` | Admin, Operator (hapus: Admin) |
| Kelola Enrollment (edit/hapus) | `/enrollment-manage` | Admin, Operator (hapus: Admin) |

Audit log tercatat OTOMATIS lewat trait `Auditable` (model event), jadi semua
tambah/ubah/hapus Course, Participant, Enrollment oleh Admin/Operator langsung masuk log.

Tampilan halaman tambahan memakai layout `layouts/kursusku-addon.blade.php` (Tailwind CDN).
Export PDF menggunakan DomPDF bila tersedia; jika belum, aplikasi memakai generator PDF ringan bawaan sehingga tombol tetap mengunduh file PDF.
Dashboard utama juga sudah memuat `analytics.partial`.

## 4. Checklist pengujian (sesuai tabel di PDF) + urutan video demo (maks 5 menit)
1. Login Admin -> buat Course -> buka Audit Log: CREATE tercatat.
2. Ubah Participant (ganti foto/nama) -> UPDATE tercatat.
3. Hapus data (Participant/Enrollment/Course) -> DELETE tercatat.
4. Login Operator -> buat/ubah data -> login Admin, Audit Log menampilkan nama Operator.
5. Audit Log: pilih filter Action/Module/User/Tanggal -> data sesuai filter.
6. Laporan Enrollment: pilih filter -> Export CSV (buka di Excel) dan Export PDF (buka).
7. Ulangi 6 untuk Participant dan Course; hasil export mengikuti filter.
8. Buka Dashboard/Analitik: KPI & 3 grafik. Tambah enrollment baru -> refresh -> angka & grafik berubah.
9. Push ke GitHub:
```bash
git add . && git commit -m "UAS 16: audit log, export csv/pdf, analytics, foto participant" && git push
```
