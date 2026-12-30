# Rancangan Database SIKEP v3.1.0

## Users & Access Control
- `users`: id, username, password, role, satuan_kerja_id, created_at, updated_at
- `satuan_kerja`: id, nama, kode_satker

## Master Data Pegawai
- `pegawai`: id, nip, nama, gelar_depan, gelar_belakang, satuan_kerja_id, status_pns, created_at, updated_at
- `riwayat_cpns`: id, pegawai_id, no_sk, tmt, e_doc_sk, created_at, updated_at
- `riwayat_pns`: id, pegawai_id, no_sk, tmt, jenis_mutasi, e_doc_sk, spmt, created_at, updated_at
- `riwayat_pangkat`: id, pegawai_id, pangkat_golongan, no_sk, tmt, e_doc_sk, created_at, updated_at
- `riwayat_jabatan`: id, pegawai_id, nama_jabatan, eselon, no_sk, tmt, e_doc_sk, created_at, updated_at

## Kamus & Monitoring
- `kamus_monitoring`: id, kode_kelompok, nama_kelompok, kode_sub, nama_sub
- `monitoring_checklist`: id, pegawai_id, kamus_id, status_validasi, catatan, reviewer_id, tanggal_verifikasi, created_at, updated_at

## Temuan & Tindak Lanjut
- `temuan`: id, monitoring_id, deskripsi, tingkat_resiko, status_penyelesaian, created_at, updated_at
- `tindak_lanjut`: id, temuan_id, deskripsi, e_doc_bukti, status_approval, tanggal_approval, created_at, updated_at

## Audit & System
- `audit_trail`: id, user_id, aksi, model_type, model_id, data_lama, data_baru, ip_address, created_at
