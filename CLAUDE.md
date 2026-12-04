# CLAUDE.md — SIMONEV-SIKEP Development Context

## Project
**SIKEP v3.1.0** — Sistem Informasi Kepegawaian Mahkamah Agung RI
Laravel 10+ | PHP 8.2+ | Windows + XAMPP | Port 8098

## Current Environment
- **Server**: `php artisan serve --port=8098` → `http://127.0.0.1:8098`
- **Database**: MySQL/MariaDB (XAMPP) — `simonev_sikep`
- **Reference screenshots**: `D:\JOKI\UAD 2\` (33-45.png)
- **Sample data**: Novita Diastuti, NIP 198911262015032003

## Key Files
| File | Purpose |
|------|---------|
| `resources/views/pegawai/show.blade.php` | Main detail page — all tab modules + JS |
| `resources/views/layouts/app.blade.php` | Global CSS (module-detail-panel, daftar-panel, breadcrumb, badges) |
| `routes/web.php` | Route definitions |

## Recent Implementation (v3.1.0)
### CPNS Module (screenshots 33-37)
- List: `daftar-panel` with 7-col table, badge-terverifikasi
- View: 5 sections (Jabatan, Pangkat+SK+eDoc, SPMT, TMT, Masa Kerja Tambahan)
- Edit: Prefilled form, Batal/Simpan
- Form: 2-card layout, breadcrumb "CPNS >> Tambah CPNS"
- Toolbar: Hapus | SKP | Perbarui | Log | Refresh

### PNS Module (screenshot 38)
- List: Same pattern, TMT = 01 Sep 2016
- View: 4 sections (Jabatan+Pelantikan, SK+eDoc, SPMT kosong, TMT+Jenis Mutasi)
- Edit/Form: Same pattern as CPNS
- Toolbar: Hapus | SKP | Perbarui | Log | Refresh

### Shared Patterns
- `openModuleView` dispatch: `tab-cpns`→`showCpnsList`, `tab-pns`→`showPnsList`
- Sub-view pattern: `#xxx-list`, `#xxx-view`, `#xxx-edit`, `#xxx-form`
- Breadcrumb: List="Riwayat X", View="Detail X", Form="X >> Tambah X"
- CSS: `.edoc-viewer-placeholder`, `.edoc-controls`, `.crumb-gold .cg-text {white-space:nowrap}`

## Test Commands
```bash
php artisan serve --port=8098
php artisan view:clear
php -l resources/views/pegawai/show.blade.php
php -r "echo file_get_contents('http://127.0.0.1:8098/pegawai/1') ? 'OK' : 'FAIL';"
```
