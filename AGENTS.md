# AGENTS.md — SIMONEV-SIKEP Development Guidelines

## Project Overview
**SIKEP v3.1.0** — Sistem Informasi Kepegawaian Mahkamah Agung RI
- Laravel 10+ application (PHP 8.2+)
- Internal DQA/monitoring/evaluasi data kepegawaian
- RBAC: Administrator / Petugas Kepegawaian / Reviewer

## Environment (Current)
- **OS**: Windows 10/11 + XAMPP
- **PHP**: 8.2+ (XAMPP built-in)
- **Server**: `php artisan serve --port=8098` → `http://127.0.0.1:8098`
- **Database**: MySQL/MariaDB (XAMPP) — `simonev_sikep`
- **Reference screenshots**: `D:\JOKI\UAD 2\` (33-45.png)

## Quick Commands
```bash
# Start dev server
php artisan serve --port=8098

# Clear caches
php artisan view:clear
php artisan config:clear
php artisan route:clear

# Check syntax
php -l resources/views/pegawai/show.blade.php

# Test page load
php -r "echo file_get_contents('http://127.0.0.1:8098/pegawai/1') ? 'OK' : 'FAIL';"
```

## Key Files
| File | Purpose |
|------|---------|
| `resources/views/pegawai/show.blade.php` | Main detail page — all tab modules + JS |
| `resources/views/layouts/app.blade.php` | Global CSS (module-detail-panel, daftar-panel, breadcrumb, badges) |
| `routes/web.php` | Route definitions |
| `app/Models/Pegawai.php` | Employee model |

## Module Patterns (Frontend Only)

### Tab Structure
Each tab = `module-view` with sub-views:
```
#tab-xxx
  #xxx-list     → daftar-panel (table + toolbar)
  #xxx-view     → module-detail-panel (md-table sections + eDoc)
  #xxx-edit     → module-detail-panel (prefilled form)
  #xxx-form     → module-detail-panel (2-card alamat-form-cols)
```

### Navigation Dispatch
```js
openModuleView('#tab-cpns') → showCpnsList(true)
openModuleView('#tab-pns')  → showPnsList(true)
openModuleView('#tab-pangkat') → showPangkatList(true)
openModuleView('#tab-jabatan') → show jabatan-view (default)
```

### Breadcrumb Format
```
List:    "Riwayat CPNS" / "Riwayat PNS"
View:    "Detail CPNS" / "Detail PNS"
Form:    "CPNS >> Tambah CPNS" / "PNS >> Tambah PNS"
```

### CSS Classes
- `.badge-terverifikasi` — Dark navy (status Tervalidasi/Selesai)
- `.badge-mdp.done` — Green (legacy)
- `.edoc-viewer-placeholder` — PDF viewer dengan rotasi/zoom buttons
- `.crumb-gold .cg-text` — `white-space: nowrap`

## Recent Changes (v3.1.0)
- **CPNS rebuilt** per screenshots 33-37: 5-section view, eDoc viewers, proper toolbar
- **PNS rebuilt** per screenshot 38: 4-section view, SK eDoc, SPMT kosong, TMT dengan Jenis Mutasi
- Both use `daftar-panel` list pattern (matching Pangkat)
- JS functions: `showCpnsList/View/Edit/Form`, `showPnsList/View/Edit/Form`, `simpanCpns/Edit`, `simpanPns/Edit`

## Testing Checklist
- [ ] Page loads HTTP 200 at `/pegawai/1`
- [ ] Tab CPNS: List → klik 👁 → View (5 sections) → Edit → Form
- [ ] Tab PNS: List → klik 👁 → View (4 sections) → Edit → Form
- [ ] Breadcrumb updates correctly per sub-view
- [ ] PHP syntax clean (`php -l`)
