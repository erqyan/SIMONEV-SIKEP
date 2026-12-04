# SIMONEV-SIKEP
### Sistem Monitoring dan Evaluasi SIKEP - Mahkamah Agung Republik Indonesia

Aplikasi internal penjaminan mutu (*data quality assurance*), pemantauan, dan evaluasi data kepegawaian SIKEP di lingkungan Mahkamah Agung Republik Indonesia dan Badan Peradilan di bawahnya.

**Versi**: 3.1.0 | **Environment**: Local Development (Windows + XAMPP) | **Port**: 8098

---

## 🏛️ Fitur Utama Sistem

- **Kamus Monitoring Berstandar (5 Kelompok & 35 Subkelompok)**: Mengacu pada seluruh pilar data kepegawaian (Data Pokok, Riwayat Pekerjaan, Pengembangan Kompetensi, Penilaian Kinerja, dan Lain-Lain).
- **Role-Based Access Control (RBAC)**: Pemisahan peran yang tegas antara:
  - **Administrator**: Manajemen master, kamus parameter, periode, dan akun pengguna.
  - **Petugas Kepegawaian**: Pelaksanaan checklist monitoring, manajemen temuan, pembaruan data, dan upload bukti dukung.
  - **Reviewer / Pimpinan**: Pengawasan capaian, verifikasi/approval perbaikan data, dan pengesahan laporan.
- **Siklus Tindak Lanjut Tertutup**:
  $$\text{Monitoring} \longrightarrow \text{Temuan} \longrightarrow \text{Tindak Lanjut} \longrightarrow \text{Verifikasi Pimpinan} \longrightarrow \text{Laporan Otomatis}$$
- **Audit Trail & Immutability**: Pencatatan histori perubahan data (nilai lama vs baru, tanggal, dasar SK/dokumen, dan petugas).
- **Generator Naskah Dinas Laporan Monev Resmi**: Pratinjau langsung dan ekspor naskah dinas formal format Mahkamah Agung RI (Cover, Bab I s.d Bab V, tabel matriks, serta kolom tanda tangan).

---

## 📦 Modul Detail Pegawai (Implementasi Terbaru)

### Profil Pegawai (`/pegawai/{id}`)
Halaman detail pegawai dengan navigasi tab modular:

| Tab | Modul | Status | Deskripsi |
|-----|-------|--------|-----------|
| **Biodata** | Data Pokok | ✅ Selesai | Foto, identitas, kontak, foto tambahan |
| **Alamat** | Daftar Alamat | ✅ Selesai | CRUD alamat dengan form 2-kolom |
| **Kartu** | Kartu Identitas | ✅ Selesai | KTP, KK, NPWP, BPJS, dll |
| **Pasangan** | Data Pasangan | ✅ Selesai | CRUD pasangan |
| **Anak** | Data Anak | ✅ Selesai | CRUD anak |
| **Orang Tua** | Data Orang Tua | ✅ Selesai | CRUD orang tua |
| **Saudara** | Data Saudara | ✅ Selesai | CRUD saudara |
| **Perubahan NIP** | Riwayat NIP | ✅ Selesai | Tabel + form |
| **Perubahan Nama** | Riwayat Nama | ✅ Selesai | Tabel + form |
| **CPNS** | **Riwayat CPNS** | ✅ **Baru (v3.1.0)** | List/View/Edit/Form + 5 section detail + eDoc viewer |
| **PNS** | **Riwayat PNS** | ✅ **Baru (v3.1.0)** | List/View/Edit/Form + 4 section detail + eDoc viewer |
| **Pangkat** | Riwayat Pangkat | ✅ Selesai | List 14 baris + Edit/Form |
| **Jabatan** | Riwayat Jabatan | ✅ Selesai | View/Detail dual sub-view |
| **PMK** | Penyesuaian Masa Kerja | ✅ Selesai | |
| **KGB** | Kenaikan Gaji Berkala | ✅ Selesai | |
| **Penghargaan** | Riwayat Penghargaan | ✅ Selesai | |
| **Prestasi** | Riwayat Prestasi | ✅ Selesai | |
| **Pengembangan** | Riwayat Pengembangan | ✅ Selesai | |
| **PPN** | Pendidikan & Pelatihan | ✅ Selesai | |
| **Pensiun** | Data Pensiun | ✅ Selesai | |

### CPNS Module (Reference: Screenshots 33-37)
- **List**: `daftar-panel` dengan toolbar Tambah/Refresh/Export, tabel 7 kolom, badge `badge-terverifikasi`
- **View**: 5 section — Informasi Jabatan, Informasi Pangkat (11 field + SK CPNS eDoc + Persetujuan Teknis), Informasi SPMT, Informasi TMT, Informasi Masa Kerja Tambahan
- **Edit**: Prefilled form, toolbar Batal/Simpan Perubahan
- **Form**: Tambah CPNS 2-card layout, breadcrumb `CPNS >> Tambah CPNS`
- **Toolbar View**: Hapus | SKP | Perbarui | Log | Refresh

### PNS Module (Reference: Screenshot 38)
- **List**: Mirip CPNS, TMT = `01 Sep 2016`
- **View**: 4 section — Informasi Jabatan (+ Tanggal Pelantikan), Informasi SK (+ eDoc SK viewer), Informasi SPMT (semua kosong + eDoc kosong), Informasi TMT (Jenis Mutasi, TMT SK, KPPN, Lokasi Taspen)
- **Edit**: Prefilled form
- **Form**: Tambah PNS 2-card layout
- **Toolbar View**: Hapus | SKP | Perbarui | Log | Refresh

---

## 🚀 Panduan Menjalankan Proyek Secara Lokal

### Prasyarat
- PHP 8.2+ (XAMPP Windows PHP 8.2 / Linux Ubuntu PHP 8.5)
- Composer 2.x
- MySQL 8.0+ / MariaDB 10.6+ (Bawaan XAMPP MySQL)

### Langkah Instalasi (Windows CMD / PowerShell / XAMPP)

Buka Command Prompt (CMD) atau PowerShell di folder proyek, lalu jalankan:

```cmd
:: 1. Salin konfigurasi environment
copy .env.example .env

:: 2. Pasang dependensi proyek
composer install

:: 3. Generate Application Key
php artisan key:generate

:: 4. Migrasi Database (Pastikan database simonev_sikep telah dibuat di phpMyAdmin / MySQL)
php artisan migrate

:: 5. Jalankan Local Server
php artisan serve --port=8098
```

> **Untuk pengguna Linux / macOS:** Perintah langkah 1 dapat menggunakan `cp .env.example .env`.

Buka aplikasi di peramban pada alamat: **`http://127.0.0.1:8098`** (atau `http://localhost:8098`).

### Contoh Akses Cepat
```
Profil Pegawai Novita Diastuti (NIP: 198911262015032003):
http://127.0.0.1:8098/pegawai/1

Daftar Pegawai:
http://127.0.0.1:8098/pegawai
```

---

## 🛠️ Development Notes

### Arsitektur Frontend (Blade + Vanilla JS)
- **Single-page tab navigation**: `openModuleView('#tab-xxx')` dispatch ke fungsi spesifik
- **Sub-view pattern**: List/View/Edit/Form per module (contoh: `cpns-list`, `cpns-view`, `cpns-edit`, `cpns-form`)
- **Pencil edit**: Generic `data-edit-col` mapping ke form fields
- **Action modals**: Reusable `openModalPanel()` untuk Log/Lihat/Ubah/Hapus/Ekspor + toast alerts

### CSS Custom (layouts/app.blade.php)
- `.module-detail-panel` — Card teal-header dengan `md-table` sections
- `.daftar-panel` — List table dengan `daftar-head`, `daftar-note`, `dn-actions`
- `.edoc-viewer-placeholder` — Embedded PDF viewer placeholder dengan kontrol rotasi/zoom
- `.crumb-gold` — Breadcrumb emas sticky, `white-space: nowrap`
- Badge: `.badge-terverifikasi` (navy), `.badge-mdp` (done/draft)

### Reference Screenshots
Lokasi: `D:\JOKI\UAD 2\`
- 33-37: CPNS (List, View, Detail, Form, Edit)
- 38-40: PNS (View), Jabatan (View, SPMT, TMT)
- 41-45: Pangkat (List, Form, Edit, Form Tambah)

---

## 📄 Lisensi
SIKEP v.3.1.0. Hak Cipta © 2026 Mahkamah Agung Republik Indonesia
