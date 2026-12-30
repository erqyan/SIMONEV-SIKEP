@extends('layouts.app')

@section('title', 'Profil Pegawai')

@section('content')
<div class="container-fluid px-0">

    <!-- Big Navy Profile Banner -->
    <div class="profile-banner">
        <div class="pb-wrap" id="pegawai-banner-wrap">
            <div class="pb-photo">
                <div id="pegawai-banner-photo">ND</div>
                <span class="pb-badge">2</span>
            </div>
            <div style="min-width:0;">
                <h1 class="pb-name" id="pegawai-banner-name">Belum ada user terpilih</h1>
                <div class="pb-detail" id="pegawai-banner-detail">
                    Silahkan pilih user di tab Biodata.
                </div>
            </div>
            <div class="pb-right" id="pegawai-banner-right">
                <div style="color:#dbe7f3;font-size:13px;">Belum ada user terpilih</div>
            </div>
        </div>
    </div>

    <!-- Gold Breadcrumb + Kembali -->
    <div class="crumb-gold">
        <span class="cg-text">
            <span class="cg-seg">Daftar Hakim/Pegawai</span>
            &nbsp;&gt;&gt;&nbsp;
            <span class="cg-seg-strong">Data Pegawai</span>
            <span id="crumb-detail">
            </span>
        </span>
        <a href="{{ route('pegawai.index') }}" class="cg-back" id="cg-back">
            &laquo; Kembali
        </a>
    </div>

    <!-- Data Pokok -->
    <div class="section-module" id="module-data-pokok">
        <h2>Data Pokok</h2>
        <div class="module-grid">
            <a class="module-item" href="#tab-biodata">
                <div class="mi-icon"><i class="bi bi-file-earmark-person"></i><span class="mi-badge">2</span></div>
                <div class="mi-label">Biodata</div>
            </a>
            <a class="module-item" href="#tab-alamat">
                <div class="mi-icon"><i class="bi bi-house-heart"></i></div>
                <div class="mi-label">Alamat</div>
            </a>
            <a class="module-item" href="#tab-kartu">
                <div class="mi-icon"><i class="bi bi-clipboard2-pulse"></i></div>
                <div class="mi-label">Kartu</div>
            </a>
            <a class="module-item" href="#tab-pasangan">
                <div class="mi-icon"><i class="bi bi-people-fill"></i></div>
                <div class="mi-label">Pasangan</div>
            </a>
            <a class="module-item" href="#tab-anak">
                <div class="mi-icon"><i class="bi bi-people"></i></div>
                <div class="mi-label">Anak</div>
            </a>
            <a class="module-item" href="#tab-orangtua">
                <div class="mi-icon"><i class="bi bi-person-lines-fill"></i></div>
                <div class="mi-label">Orang Tua</div>
            </a>
            <a class="module-item" href="#tab-saudara">
                <div class="mi-icon"><i class="bi bi-diagram-3-fill"></i></div>
                <div class="mi-label">Saudara</div>
            </a>
            <a class="module-item" href="#tab-perubahan-nip">
                <div class="mi-icon"><i class="bi bi-credit-card-2-front"></i></div>
                <div class="mi-label">Perubahan NIP</div>
            </a>
            <a class="module-item" href="#tab-perubahan-nama">
                <div class="mi-icon"><i class="bi bi-person-badge"></i></div>
                <div class="mi-label">Perubahan Nama</div>
            </a>
        </div>
    </div>

    <!-- Riwayat Pekerjaan -->
    <div class="section-module" id="module-riwayat">
        <h2>Riwayat Pekerjaan</h2>
        <div class="module-grid">
            <a class="module-item" href="#tab-cpns">
                <div class="mi-icon"><i class="bi bi-person-vcard"></i></div>
                <div class="mi-label">CPNS</div>
            </a>
            <a class="module-item" href="#tab-pns">
                <div class="mi-icon"><i class="bi bi-person-check"></i></div>
                <div class="mi-label">PNS</div>
            </a>
            <a class="module-item" href="#tab-pangkat">
                <div class="mi-icon"><i class="bi bi-person-bounding-box"></i></div>
                <div class="mi-label">Pangkat</div>
            </a>
            <a class="module-item" href="#tab-jabatan">
                <div class="mi-icon"><i class="bi bi-person-lines-fill" style="position:relative;"><span class="mi-badge" style="position:absolute;top:-8px;left:100%;margin-left:-4px;">2</span></i></div>
                <div class="mi-label">Jabatan</div>
            </a>
            <a class="module-item" href="#tab-kgb">
                <div class="mi-icon"><i class="bi bi-cash-stack"></i></div>
                <div class="mi-label">KGB</div>
            </a>
            <a class="module-item" href="#tab-ppn">
                <div class="mi-icon"><i class="bi bi-clipboard2-check"></i></div>
                <div class="mi-label">Persetujuan Menjadi Tenaga Teknis</div>
            </a>
            <a class="module-item" href="#tab-pensiun">
                <div class="mi-icon"><i class="bi bi-person-walking"></i></div>
                <div class="mi-label">Pensiun/Berhenti</div>
            </a>
        </div>
    </div>

    <div class="section-module" id="module-pengembangan">
        <h2>Pengembangan Kompetensi</h2>
        <div class="module-grid">
            <a class="module-item" href="#tab-riwayat-pengembangan">
                <div class="mi-icon"><i class="bi bi-graph-up-arrow"></i></div>
                <div class="mi-label">Pengembangan Kompetensi</div>
            </a>
            <a class="module-item" href="#tab-riwayat-pendidikan">
                <div class="mi-icon"><i class="bi bi-book-fill"></i></div>
                <div class="mi-label">Pendidikan</div>
            </a>
            <a class="module-item" href="#tab-riwayat-tugas-belajar">
                <div class="mi-icon"><i class="bi bi-mortarboard-fill"></i></div>
                <div class="mi-label">Tugas Belajar</div>
            </a>
            <a class="module-item" href="#tab-riwayat-pelatihan">
                <div class="mi-icon"><i class="bi bi-calendar-event"></i></div>
                <div class="mi-label">Pelatihan</div>
            </a>
            <a class="module-item" href="#tab-riwayat-sertifikasi">
                <div class="mi-icon"><i class="bi bi-badge-tm-fill"></i></div>
                <div class="mi-label">Sertifikasi</div>
            </a>
        </div>
    </div>

    <!-- Penilaian -->
    <div class="section-module" id="module-penilaian">
        <h2>Penilaian</h2>
        <div class="module-grid">
            <a class="module-item" href="#tab-riwayat-skp">
                <div class="mi-icon"><i class="bi bi-bar-chart-line-fill"></i></div>
                <div class="mi-label">SKP</div>
            </a>
            <a class="module-item" href="#tab-riwayat-penghargaan">
                <div class="mi-icon"><i class="bi bi-trophy-fill"></i></div>
                <div class="mi-label">Penghargaan</div>
            </a>
        </div>
    </div>

    <!-- Lain-lain -->
    <div class="section-module" id="module-lain-lain">
        <h2>Lain-lain</h2>
        <div class="module-grid">
            <a class="module-item" href="#tab-ihkp">
                <div class="mi-icon"><i class="bi bi-shield-exclamation"></i></div>
                <div class="mi-label">LHKP</div>
            </a>
            <a class="module-item" href="#tab-cuti-ijin">
                <div class="mi-icon"><i class="bi bi-calendar-x-fill"></i></div>
                <div class="mi-label">Cuti/Ijin</div>
            </a>
        </div>
    </div>

    <!-- Sub-panels: shown by clicking module-item. Default hidden. -->
    <div id="tab-biodata" class="module-view d-none">
        <div class="module-detail-panel mb-3" id="pegawai-user-panel">
            <div class="mdp-toolbar">
                <div class="mdp-title"><i class="bi bi-people"></i> Daftar User / Pegawai</div>
                <div style="margin-left:auto;font-size:12px;color:#fff;">Pegawai aktif: <strong id="active-pegawai-label">-</strong></div>
            </div>
            <div style="padding:12px 14px;">
                <div style="margin-bottom:10px;">
                    <div style="font-size:12px;color:#6b7280;line-height:1.6;margin-bottom:10px;">Tambah user/pegawai dulu, lalu pilih pegawai untuk mengisi data modul (Alamat, Kartu, Pasangan, Anak, Orang Tua, Saudara, Perubahan NIP/Nama, CPNS, PNS, Pangkat, Jabatan, KGB, PPN, Pensiun/Berhenti, Pengembangan Kompetensi, Pendidikan, Tugas Belajar, Pelatihan, Sertifikasi, SKP, Penghargaan, LHKP, Cuti/Ijin).</div>
                    <div style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;align-items:center;">
                        <span style="font-size:11px;color:#6b7280;margin-right:auto;">Centang beberapa user untuk mode broadcast (simpan 1 data ke banyak user).</span>
                        <button type="button" class="daftar-btn" title="Pilih Semua" onclick="selectAllPegawaiUsers()"><i class="bi bi-check2-square"></i> Pilih Semua</button>
                        <button type="button" class="daftar-btn" title="Bersihkan Pilihan" onclick="clearBroadcastSelection()"><i class="bi bi-x-circle"></i> Batal Pilih Semua</button>
                        <button type="button" class="daftar-btn primary" title="Tambah User" onclick="resetPegawaiUserForm();showPegawaiUserForm()"><i class="bi bi-plus"></i> Tambah User</button>
                        <button type="button" class="daftar-btn" title="Refresh" onclick="loadPegawaiUserList()"><i class="bi bi-arrow-repeat"></i></button>
                    </div>
                </div>

                <div id="pegawai-user-form" class="d-none" style="border:1px solid #e5e7eb;border-radius:8px;padding:12px;margin-bottom:12px;background:#fafafa;">
                    <input type="hidden" id="pegawai_user_id_hidden" value="">
                    <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;">
                        <div class="pf-field"><label>NIP <span class="required">*</span></label><input type="text" id="pegawai_user_nip" class="pengembangan-field" placeholder="NIP"></div>
                        <div class="pf-field"><label>Nama <span class="required">*</span></label><input type="text" id="pegawai_user_nama" class="pengembangan-field" placeholder="Nama lengkap"></div>
                        <div class="pf-field"><label>Gelar Depan</label><input type="text" id="pegawai_user_gelar_depan" class="pengembangan-field" placeholder="Gelar depan"></div>
                        <div class="pf-field"><label>Gelar Belakang</label><input type="text" id="pegawai_user_gelar_belakang" class="pengembangan-field" placeholder="Gelar belakang"></div>
                        <div class="pf-field"><label>Status <span class="required">*</span></label>
                            <select id="pegawai_user_status" class="pengembangan-field"><option value="PNS">PNS</option><option value="PPPK">PPPK</option><option value="CPNS">CPNS</option><option value="NON ASN">NON ASN</option></select>
                        </div>
                        <div class="pf-field"><label>Email</label><input type="email" id="pegawai_user_email" class="pengembangan-field" placeholder="Email"></div>
                        <div class="pf-field"><label>No. Telp</label><input type="text" id="pegawai_user_no_telp" class="pengembangan-field" placeholder="No. telepon"></div>
                        <div class="pf-field"><label>Tempat Lahir</label><input type="text" id="pegawai_user_tempat_lahir" class="pengembangan-field" placeholder="Tempat lahir"></div>
                        <div class="pf-field"><label>Tanggal Lahir</label><input type="date" id="pegawai_user_tanggal_lahir" class="pengembangan-field"></div>
                    </div>
                    <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:10px;">
                        <button type="button" class="daftar-btn" onclick="hidePegawaiUserForm()">Batal</button>
                        <button type="button" class="btn-simpan-green" onclick="simpanPegawaiUser()"><i class="bi bi-save"></i> Simpan User</button>
                    </div>
                </div>

                <div class="md-table-wrap">
                    <table class="md-table">
                        <thead>
                            <tr>
                                <th style="width:70px;">PILIH</th>
                                <th>NIP</th>
                                <th>NAMA</th>
                                <th style="width:120px;">STATUS</th>
                                <th style="width:170px;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="pegawai-user-body">
                            <tr><td colspan="5" style="text-align:center;color:#888;">Memuat data...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <div id="biodata-detail" class="d-none">
            <div class="biodata-detail-edit">
                <div class="bde-topbar">
                    <div class="bde-title">
                        <i class="bi bi-pencil-square"></i> Perbarui Biodata
                        <span class="bde-sub">Ubah nilai di kolom kanan lalu simpan</span>
                    </div>
                    <button type="button" class="btn-simpan-green" onclick="simpanBiodataEdit()">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>

                <div class="biodata-detail-cols">
                    <div class="biodata-card">
                        <div class="edoc-row"><i class="bi bi-file-earmark-text"></i><span>(Tidak ada edoc)</span></div>
                        <table class="biodata-table">
                            <tbody>
                                <tr><td class="bd-label">NIP/NRP</td><td class="bd-value"><input type="text" name="nip_nrp" value="198911262015032003" class="bd-input" data-field="NIP/NRP"></td></tr>
                                <tr><td class="bd-label">Nama Lengkap</td><td class="bd-value"><input type="text" name="nama_lengkap" value="NOVITA DIASTUTI, S.Kom" class="bd-input" data-field="Nama Lengkap"></td></tr>
                                <tr><td class="bd-label">Tempat Tanggal Lahir</td><td class="bd-value">
                                    <div class="bd-split-inputs">
                                        <input type="text" name="tempat_lahir" value="Kab. Solok" class="bd-input bd-split-input" data-field="Tempat Lahir" aria-label="Tempat Lahir" placeholder="Tempat">
                                        <span class="bd-split-sep">,</span>
                                        <input type="date" name="tanggal_lahir" value="1989-11-26" class="bd-input bd-split-input bd-date-input" data-field="Tanggal Lahir" aria-label="Tanggal Lahir">
                                    </div>
                                    <div class="bd-split-preview" id="preview-ttl">Kab. Solok, 26 November 1989</div>
                                </td></tr>
                                <tr><td class="bd-label">NIK</td><td class="bd-value"><input type="text" name="nik" value="3402136611890002" class="bd-input" style="width: calc(100% - 170px);" data-field="NIK"><span class="badge-valid" style="float:right; vertical-align:middle;"><i class="bi bi-check-circle"></i> Sudah Terverifikasi</span></td></tr>
                                <tr><td class="bd-label">Jenis Pegawai</td><td class="bd-value"><select name="jenis_pegawai" class="bd-input bd-select" data-field="Jenis Pegawai"><option>PNS</option><option>PPPK</option><option>Honorer</option></select></td></tr>
                                <tr><td class="bd-label">Gol. Ruang</td><td class="bd-value"><input type="text" name="gol_ruang" value="Penata Muda Tingkat I (III/b)" class="bd-input" data-field="Gol. Ruang"></td></tr>
                                <tr><td class="bd-label">Nomor Handphone</td><td class="bd-value"><input type="text" name="no_hp" value="081325151283" class="bd-input" data-field="Nomor Handphone"></td></tr>
                                <tr><td class="bd-label">Nomor Telepon</td><td class="bd-value"><input type="text" name="no_telepon" value="" class="bd-input" placeholder="(kosong)" data-field="Nomor Telepon"></td></tr>
                                <tr><td class="bd-label">Email Pribadi</td><td class="bd-value"><input type="email" name="email_pribadi" value="novita895@gmail.com" class="bd-input" data-field="Email Pribadi"></td></tr>
                                <tr><td class="bd-label">Email Domain MA</td><td class="bd-value"><input type="email" name="email_domain_ma" value="novita.diastuti@mahkamahagung.go.id" class="bd-input" data-field="Email Domain MA"></td></tr>
                                <tr class="bd-section"><td colspan="2">INFORMASI BANK</td></tr>
                                <tr><td class="bd-label">Bank</td><td class="bd-value"><select name="bank" class="bd-input bd-select" data-field="Bank">
                                    <option selected>Bank BRI</option>
                                    <option>Bank BCA</option>
                                    <option>Bank BNI</option>
                                    <option>Bank Mandiri</option>
                                    <option>Bank CIMB Niaga</option>
                                    <option>Bank Danamon</option>
                                    <option>Bank Permata</option>
                                    <option>Bank Maybank Indonesia</option>
                                    <option>Bank Panin</option>
                                    <option>Bank OCBC NISP</option>
                                    <option>Bank BTPN</option>
                                    <option>Bank MUAMALAT</option>
                                    <option>Bank BSI</option>
                                    <option>Bank BRI (Syariah)</option>
                                    <option>Bank Tabungan Negara (BTN)</option>
                                    <option>Bank Negara Indonesia (BNI Syariah)</option>
                                </select></td></tr>
                                <tr><td class="bd-label">Cabang</td><td class="bd-value"><input type="text" name="cabang_bank" value="WUKIR SARI" class="bd-input" data-field="Cabang"></td></tr>
                                <tr><td class="bd-label">Nama Rekening</td><td class="bd-value"><input type="text" name="nama_rekening" value="NOVITA DIASTUTI" class="bd-input" data-field="Nama Rekening"></td></tr>
                                <tr><td class="bd-label">Nomor Rekening</td><td class="bd-value"><input type="text" name="no_rekening" value="744601000367536" class="bd-input" data-field="Nomor Rekening"></td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="biodata-card">
                        <div class="edoc-row"><i class="bi bi-file-earmark-text"></i><span>(Tidak ada edoc)</span></div>
                        <table class="biodata-table">
                            <tbody>
                                <tr><td class="bd-label">Jenis Kelamin</td><td class="bd-value"><select name="jenis_kelamin" class="bd-input bd-select" data-field="Jenis Kelamin"><option>Wanita</option><option>Laki-Laki</option></select></td></tr>
                                <tr><td class="bd-label">Agama</td><td class="bd-value"><select name="agama" class="bd-input bd-select" data-field="Agama"><option>Islam</option><option>Kristen</option><option>Katolik</option><option>Hindu</option><option>Buddha</option><option>Konghucu</option></select></td></tr>
                                <tr><td class="bd-label">Suku Bangsa</td><td class="bd-value"><input type="text" name="suku_bangsa" value="Suku Jawa" class="bd-input" data-field="Suku Bangsa"></td></tr>
                                <tr><td class="bd-label">Status Perkawinan</td><td class="bd-value"><select name="status_perkawinan" class="bd-input bd-select" data-field="Status Perkawinan"><option>Kawin</option><option>Belum Kawin</option><option>Cerai</option><option>Meninggal</option></select></td></tr>
                                <tr><td class="bd-label">Hobi</td><td class="bd-value"><input type="text" name="hobi" value="Traveling, shoping, kuliner" class="bd-input" data-field="Hobi"></td></tr>
                                <tr><td class="bd-label">Tinggi/Berat Badan</td><td class="bd-value">
                                    <div class="bd-split-inputs">
                                        <input type="number" name="tinggi_badan" value="168" min="0" max="300" class="bd-input bd-split-input" data-field="Tinggi Badan" aria-label="Tinggi Badan" placeholder="Tinggi (Cm)">
                                        <span class="bd-split-sep">/</span>
                                        <input type="number" name="berat_badan" value="65" min="0" max="400" class="bd-input bd-split-input" data-field="Berat Badan" aria-label="Berat Badan" placeholder="Berat (Kg)">
                                    </div>
                                    <div class="bd-split-preview" id="preview-tinggi-berat">168 Cm / 65 Kg</div>
                                </td></tr>
                                <tr><td class="bd-label">Golongan Darah</td><td class="bd-value"><select name="gol_darah" class="bd-input bd-select" data-field="Golongan Darah"><option value="">-</option><option>A</option><option selected>B</option><option>AB</option><option>O</option></select></td></tr>
                                <tr><td class="bd-label">Warna Kulit</td><td class="bd-value"><input type="text" name="warna_kulit" value="Kuning Langsat" class="bd-input" data-field="Warna Kulit"></td></tr>
                                <tr class="bd-grey"><td class="bd-label">Bentuk Muka</td><td class="bd-value"><input type="text" name="bentuk_muka" value="Oval" class="bd-input" data-field="Bentuk Muka"></td></tr>
                                <tr><td class="bd-label">Rambut</td><td class="bd-value"><input type="text" name="rambut" value="" class="bd-input" placeholder="(tidak diset)" data-field="Rambut"></td></tr>
                                <tr><td class="bd-label">Ciri Khusus</td><td class="bd-value"><textarea name="ciri_khusus" rows="2" class="bd-input bd-textarea" data-field="Ciri Khusus"></textarea></td></tr>
                                <tr><td class="bd-label">Cacat Tubuh</td><td class="bd-value"><textarea name="cacat_tubuh" rows="2" class="bd-input bd-textarea" data-field="Cacat Tubuh"></textarea></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="tab-alamat" class="module-view d-none">
        <div id="alamat-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> DAFTAR</div>
                <div class="dh-right">SHOWING <strong>1-1</strong> OF <strong>1</strong> ITEM.</div>
            </div>
            <div class="daftar-note">
                <span>* Setiap pegawai hanya memiliki satu alamat homebase</span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="showAlamatForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th style="width:48px;">NO</th>
                            <th>HOME BASE <i class="bi bi-arrow-down-up" style="font-size:0.7rem; margin-left:4px;"></i></th>
                            <th>JENIS ALAMAT</th>
                            <th>ALAMAT</th>
                            <th>KABUPATEN</th>
                            <th>KECAMATAN</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="alamat-body">
                        <!-- Data dari database via JS -->
                    </tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#alamat-list -->

        <div id="alamat-form" class="d-none">
            <div class="alamat-form-cols">
                <div class="alamat-card">
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Home Base <span class="required">*</span></label>
                            <div class="af-homebase">
                                <input type="hidden" name="is_homebase" id="is_homebase_input" value="0">
                                <input type="hidden" id="alamat_id_hidden" value="">
                                <label class="switch-container">
                                    <input type="checkbox" id="is_homebase_toggle" onchange="updateHomebaseValue(this)">
                                    <span class="slider">
                                        <span class="label-ya">YA</span>
                                        <span></span>
                                        <span class="label-bukan">TIDAK</span>
                                    </span>
                                </label>
                            </div>
                        </div>
                        <div class="af-field">
                            <label>Jenis Alamat <span class="required">*</span></label>
                            <select required data-edit-col="2" style="text-align: left;">
                                <option value="" selected>Pilih Jenis Alamat</option>
                                <option>Milik Pribadi yang Bersangkutan</option>
                                <option>Keluarga</option>
                                <option>Lainnya</option>
                            </select>
                        </div>
                    </div>
                        <div class="af-field">
                            <label>Propinsi</label>
                            <select id="provinsi" onchange="loadKabupaten(this.value)">
                                <option value="" selected>Pilih Propinsi</option>
                                <option value="DIY">DI Yogyakarta</option>
                            </select>
                        </div>
                        <div class="af-field">
                            <label>Kabupaten</label>
                            <select id="kabupaten" onchange="loadKecamatan(this.value)" disabled>
                                <option value="" selected>Pilih Kabupaten</option>
                            </select>
                        </div>
                        <div class="af-field">
                            <label>Kecamatan</label>
                            <select id="kecamatan" disabled>
                                <option value="" selected>Pilih Kecamatan</option>
                            </select>
                        </div>
                </div>
                <div class="alamat-card">
                    <div class="af-grid cols-3">
                        <div class="af-field"><label>RT</label><input type="text"></div>
                        <div class="af-field"><label>RW</label><input type="text"></div>
                        <div class="af-field"><label>Nomor Telepon</label><input type="text"></div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field"><label>Kelurahan</label><input type="text"></div>
                        <div class="af-field"><label>Kode Pos</label><input type="text"></div>
                    </div>
                    <div class="af-field">
                        <label>Alamat <span class="required">*</span></label>
                        <textarea rows="1" placeholder="Ketikkan keterangan" data-edit-col="3"></textarea>
                    </div>
                </div>
            </div>
            <button type="button" class="btn-simpan-green" onclick="simpanAlamat()"><i class="bi bi-save"></i> Simpan</button>
        </div>

        <div id="alamat-detail" class="d-none">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> DETAIL ALAMAT</div>
                <div class="dh-right"></div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <tbody>
                        <tr><td style="width:38%;"><strong>Home Base</strong></td><td>Bukan</td></tr>
                        <tr><td><strong>Jenis Alamat</strong></td><td>Milik Pribadi yang Bersangkutan</td></tr>
                        <tr class="da-row-gray"><td><strong>Alamat</strong></td><td>KARANGANOM</td></tr>
                        <tr><td><strong>RT/RW</strong></td><td>00/0</td></tr>
                        <tr><td><strong>Kelurahan</strong></td><td>WONOKROMO</td></tr>
                        <tr><td><strong>Kecamatan</strong></td><td>Pleret</td></tr>
                        <tr><td><strong>Kabupaten</strong></td><td>Bantul (Bantul)</td></tr>
                        <tr><td><strong>Propinsi</strong></td><td>DI Yogyakarta</td></tr>
                        <tr><td><strong>Kode Pos</strong></td><td>55791</td></tr>
                        <tr><td><strong>Nomor Telepon</strong></td><td><span class="not-set">(tidak diset)</span></td></tr>
                    </tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#alamat-detail -->
    </div>

    <div id="tab-kartu" class="module-view d-none">
        <div id="kartu-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> KARTU</div>
                <div class="dh-right" id="kartu-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="document.getElementById('kartu_id_hidden').value='';document.getElementById('kartu_jenis').value='';document.getElementById('kartu_no').value='';document.getElementById('kartu_keterangan').value='';document.getElementById('kartu_file_input').value='';document.getElementById('kartu_file_label').textContent='(Tidak ada edoc)';showKartuForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showKartuList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th style="width:48px;">NO</th>
                            <th>JENIS KARTU <i class="bi bi-arrow-down-up" style="font-size:0.7rem; margin-left:4px;"></i></th>
                            <th>NO. KARTU</th>
                            <th>KETERANGAN</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="kartu-body"></tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#kartu-list -->

        <div id="kartu-form" class="d-none">
            <div class="kartu-form-wrap">
                <div class="alamat-card">
                    <input type="hidden" id="kartu_id_hidden" value="">
                    <div class="af-field">
                        <label>Jenis Kartu <span class="required">*</span></label>
                        <select id="kartu_jenis" required data-edit-col="1" style="border:1px solid #D1D5DB; border-bottom:1px solid #D1D5DB; border-radius:3px; padding:0.45rem 2rem 0.45rem 0.6rem;">
                            <option value="" selected>Pilih Jenis Kartu</option>
                            <option>ASKES/BPJS Kesehatan</option>
                            <option>NPWP</option>
                            <option>KTP</option>
                            <option>KORPRI</option>
                            <option>TASPEN</option>
                            <option>Kartu Istri/Suami</option>
                            <option>Kartu Pegawai</option>
                        </select>
                    </div>
                    <div class="af-field">
                        <label>No. Kartu <span class="required">*</span></label>
                        <input type="text" id="kartu_no" data-edit-col="2">
                    </div>
                    <div class="af-field">
                        <label>Keterangan</label>
                        <textarea rows="1" id="kartu_keterangan" placeholder="Ketikkan keterangan" data-edit-col="3"></textarea>
                    </div>
                    <div class="af-field" style="margin-bottom:0;">
                        <label>File Kartu</label>
                        <div class="file-edoc-box">
                            <span class="edoc-empty" id="kartu_file_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <input type="file" id="kartu_file_input" style="display:none" onchange="document.getElementById('kartu_file_label').textContent = this.files[0] ? this.files[0].name : '(Tidak ada edoc)'">
                            <button type="button" class="edoc-upload" title="Unggah" onclick="document.getElementById('kartu_file_input').click()"><i class="bi bi-upload"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" class="btn-simpan-green" onclick="simpanKartu()"><i class="bi bi-save"></i> Simpan</button>
        </div>
    </div>

    <div id="tab-pasangan" class="module-view d-none">
        <div id="pasangan-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> PASANGAN</div>
                <div class="dh-right" id="pasangan-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="resetPasanganForm();showPasanganForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showPasanganList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th style="width:48px;">NO</th>
                            <th>NAMA PASANGAN <i class="bi bi-arrow-down-up" style="font-size:0.7rem; margin-left:4px;"></i></th>
                            <th>TEMPAT LAHIR</th>
                            <th>TANGGAL LAHIR <i class="bi bi-arrow-down-up" style="font-size:0.7rem; margin-left:4px;"></i></th>
                            <th>PEKERJAAN</th>
                            <th>JABATAN</th>
                            <th>INSTANSI</th>
                            <th>ALAMAT KANTOR</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="pasangan-body"></tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#pasangan-list -->

        <div id="pasangan-form" class="d-none">
            <div class="alamat-form-cols">
                <div class="alamat-card">
                    <input type="hidden" id="pasangan_id_hidden" value="">
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Tanggal Menikah</label>
                            <input type="date" id="pasangan_tanggal_menikah" placeholder="Pilih Tanggal">
                        </div>
                        <div class="af-field">
                            <label>Pekerjaan</label>
                            <select id="pasangan_pekerjaan" data-edit-col="4">
                                <option>Bapak/Ibu Rumah Tangga</option>
                                <option>ASN Instansi Luar</option>
                                <option>PNS</option>
                                <option>TNI</option>
                                <option>Polri</option>
                                <option>Pegawai Swasta</option>
                                <option>Pedagang</option>
                                <option>Lainnya</option>
                            </select>
                        </div>
                    </div>
                    <div class="af-grid cols-3">
                        <div class="af-field">
                            <label>Jabatan</label>
                            <input type="text" id="pasangan_jabatan" placeholder="Posisi / Jabatan">
                        </div>
                        <div class="af-field">
                            <label>Instansi</label>
                            <input type="text" id="pasangan_instansi" placeholder="Instansi / Organisasi">
                        </div>
                        <div class="af-field">
                            <label>Alamat Kantor</label>
                            <input type="text" id="pasangan_alamat_kantor" placeholder="Alamat tempat kerja">
                        </div>
                    </div>
                    <div class="af-field">
                        <label>Nama <span class="required">*</span></label>
                        <input type="text" id="pasangan_nama" data-edit-col="1">
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Nomor Kartu Suami</label>
                            <input type="text" id="pasangan_nomor_kartu_suami">
                        </div>
                        <div class="af-field">
                            <label>Pasangan Ke</label>
                            <input type="text" id="pasangan_ke">
                        </div>
                    </div>
                    <div class="af-grid cols-3">
                        <div class="af-field">
                            <label>Status Perkawinan <span class="required">*</span></label>
                            <select id="pasangan_status_perkawinan" required><option selected>Kawin</option><option>Belum Kawin</option><option>Cerai</option><option>Meninggal</option></select>
                        </div>
                        <div class="af-field">
                            <label>Masih Hidup <span class="required">*</span></label>
                            <select id="pasangan_masih_hidup" required><option selected>Ya</option><option>Tidak</option></select>
                        </div>
                        <div class="af-field">
                            <label>Berhak Tunjangan <span class="required">*</span></label>
                            <select id="pasangan_berhak_tunjangan" required><option selected>Ya</option><option>Tidak</option></select>
                        </div>
                    </div>
                    <div class="af-field" style="margin-bottom:0;">
                        <label>Buku Nikah</label>
                        <div class="file-edoc-box">
                            <span class="edoc-empty" id="pasangan_buku_nikah_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <input type="file" id="pasangan_buku_nikah" style="display:none" onchange="document.getElementById('pasangan_buku_nikah_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'">
                            <button type="button" class="edoc-upload" title="Unggah" onclick="document.getElementById('pasangan_buku_nikah').click()"><i class="bi bi-upload"></i></button>
                        </div>
                    </div>
                </div>
                <div class="alamat-card">
                    <div class="af-field">
                        <label>KTP Pasangan</label>
                        <div class="file-edoc-box" style="margin-bottom:1rem;">
                            <span class="edoc-empty" id="pasangan_ktp_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <input type="file" id="pasangan_ktp_pasangan" style="display:none" onchange="document.getElementById('pasangan_ktp_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'">
                            <button type="button" class="edoc-upload" title="Unggah" onclick="document.getElementById('pasangan_ktp_pasangan').click()"><i class="bi bi-upload"></i></button>
                        </div>
                    </div>
                    <div class="af-field">
                        <label>Foto Pasangan</label>
                        <div class="file-edoc-box" style="margin-bottom:1rem;">
                            <span class="edoc-empty" id="pasangan_foto_label"><i class="bi bi-file-earmark-person"></i>(Belum ada foto)</span>
                            <input type="file" id="pasangan_foto_pasangan" accept="image/*" style="display:none" onchange="document.getElementById('pasangan_foto_label').textContent=this.files[0]?this.files[0].name:'(Belum ada foto)'">
                            <button type="button" class="edoc-upload" title="Unggah" onclick="document.getElementById('pasangan_foto_pasangan').click()"><i class="bi bi-upload"></i></button>
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Tempat Lahir</label>
                            <input type="text" id="pasangan_tempat_lahir" placeholder="Ketik Tempat" data-edit-col="2">
                        </div>
                        <div class="af-field">
                            <label>Tanggal Lahir</label>
                            <input type="date" id="pasangan_tanggal_lahir" placeholder="Pilih Tanggal" data-edit-col="3">
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>No HP</label>
                            <input type="text" id="pasangan_no_hp">
                        </div>
                        <div class="af-field">
                            <label>NIK</label>
                            <input type="text" id="pasangan_nik">
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Agama</label>
                            <select id="pasangan_agama"><option value="" selected>Pilih Agama</option><option>Islam</option><option>Kristen</option><option>Katolik</option><option>Hindu</option><option>Buddha</option><option>Konghucu</option></select>
                        </div>
                        <div class="af-field">
                            <label>Pendidikan Terakhir</label>
                            <select id="pasangan_pendidikan_terakhir"><option value="" selected>Pilih Pendidikan Terakhir</option><option>SD</option><option>SMP</option><option>SMA</option><option>D3</option><option>S1</option><option>S2</option><option>S3</option></select>
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" class="btn-simpan-green" onclick="simpanPasangan()"><i class="bi bi-save"></i> Simpan</button>
        </div>
    </div>

    <div id="tab-anak" class="module-view d-none">
        <div id="anak-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-people"></i> ANAK</div>
                <div class="dh-right" id="anak-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="resetAnakForm();showAnakForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showAnakList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th style="width:48px;">NO</th>
                            <th>NAMA ANAK</th>
                            <th>TEMPAT LAHIR</th>
                            <th>TANGGAL LAHIR</th>
                            <th>PEKERJAAN</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="anak-body"></tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#anak-list -->

        <div id="anak-form" class="d-none">
            <div class="alamat-form-cols">
                <div class="alamat-card">
                    <input type="hidden" id="anak_id_hidden" value="">
                    <div class="af-field">
                        <label>Hubungan Keluarga <span class="required">*</span></label>
                        <select id="anak_hubungan_keluarga" required><option selected>Anak Kandung</option><option>Anak Sambung</option><option>Anak Angkat</option><option>Anak Tiri</option></select>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Anak Ke</label>
                            <input type="text" id="anak_ke">
                        </div>
                        <div class="af-field">
                            <label>Pekerjaan</label>
                            <select id="anak_pekerjaan" data-edit-col="4">
                                <option selected>Belum Bekerja</option>
                                <option>ASN MA</option>
                                <option>ASN Instansi Luar</option>
                                <option>Pegawai Swasta</option>
                                <option>Bapak/Ibu Rumah Tangga</option>
                                <option>Pelajar/Mahasiswa</option>
                                <option>Calon ASN</option>
                                <option>TNI/POLRI</option>
                                <option>Pensiunan</option>
                                <option>Honorer</option>
                                <option>Wiraswasta</option>
                                <option>Lain-lain</option>
                            </select>
                        </div>
                    </div>
                    <div class="af-field">
                        <label>Nama <span class="required">*</span></label>
                        <input type="text" id="anak_nama" data-edit-col="1">
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Berhak Tunjangan <span class="required">*</span></label>
                            <select id="anak_berhak_tunjangan" required><option selected>Ya</option><option>Tidak</option></select>
                        </div>
                        <div class="af-field">
                            <label>Status Perkawinan <span class="required">*</span></label>
                            <select id="anak_status_perkawinan" required><option selected>Belum Kawin</option><option>Kawin</option><option>Cerai</option><option>Meninggal</option></select>
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Masih Hidup <span class="required">*</span></label>
                            <select id="anak_masih_hidup" required><option selected>Ya</option><option>Tidak</option></select>
                        </div>
                        <div class="af-field" style="margin-bottom:0;">
                            <label>Akta Lahir</label>
                            <div style="border:1px solid #D1D5DB; border-top:1px solid #1B2F4B; min-height:110px; background:#fff;"></div>
                            <div class="file-edoc-box">
                                <span class="edoc-empty" id="anak_akta_lahir_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                                <input type="file" id="anak_akta_lahir" style="display:none" onchange="document.getElementById('anak_akta_lahir_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'">
                                <button type="button" class="edoc-upload" title="Unggah" onclick="document.getElementById('anak_akta_lahir').click()"><i class="bi bi-folder2-open"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="alamat-card">
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Tempat Lahir</label>
                            <input type="text" id="anak_tempat_lahir" placeholder="Ketik Tempat" data-edit-col="2">
                        </div>
                        <div class="af-field">
                            <label>Tanggal Lahir</label>
                            <input type="date" id="anak_tanggal_lahir" placeholder="Pilih Tanggal" data-edit-col="3">
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Jenis Kelamin <span class="required">*</span></label>
                            <select id="anak_jenis_kelamin" required><option value="" selected>Pilih Jenis Kelamin</option><option>Laki-Laki</option><option>Perempuan</option></select>
                        </div>
                        <div class="af-field">
                            <label>Agama</label>
                            <select id="anak_agama"><option value="" selected>Pilih Agama</option><option>Islam</option><option>Kristen</option><option>Katolik</option><option>Hindu</option><option>Buddha</option><option>Konghucu</option></select>
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>NIK</label>
                            <input type="text" id="anak_nik">
                        </div>
                        <div class="af-field">
                            <label>Pendidikan Terakhir</label>
                            <select id="anak_pendidikan_terakhir"><option value="" selected>Pilih Pendidikan Terakhir</option><option>Belum Sekolah</option><option>SD</option><option>SMP</option><option>SMA</option><option>D3</option><option>S1</option><option>S2</option><option>S3</option></select>
                        </div>
                    </div>
                    <div class="af-field" style="margin-bottom:0;">
                        <label>Foto Anak</label>
                        <div style="border:1px solid #D1D5DB; border-top:1px solid #1B2F4B; min-height:110px; background:#fff;"></div>
                        <div class="file-edoc-box">
                            <span class="edoc-empty" id="anak_foto_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <input type="file" id="anak_foto_anak" accept="image/*" style="display:none" onchange="document.getElementById('anak_foto_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'">
                            <button type="button" class="edoc-upload" title="Unggah" onclick="document.getElementById('anak_foto_anak').click()"><i class="bi bi-folder2-open"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" class="btn-simpan-green" onclick="simpanAnak()"><i class="bi bi-save"></i> Simpan</button>
        </div>
    </div><!-- /#tab-anak -->

    <div id="tab-orangtua" class="module-view d-none">
        <div id="ortu-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list"></i> ORANG TUA</div>
                <div class="dh-right" id="ortu-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="resetOrtuForm();showOrtuForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showOrtuList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th style="width:48px;">NO</th>
                            <th>HUBUNGAN KELUARGA</th>
                            <th>NAMA ORANG TUA</th>
                            <th>TEMPAT LAHIR</th>
                            <th>TANGGAL LAHIR <i class="bi bi-arrow-down-up" style="font-size:.65rem;"></i></th>
                            <th>PEKERJAAN</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="ortu-body"></tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#ortu-list -->

        <div id="ortu-form" class="d-none">
            <div class="alamat-form-cols">
                <div class="alamat-card">
                    <input type="hidden" id="ortu_id_hidden" value="">
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Hubungan Keluarga <span class="required">*</span></label>
                            <select id="ortu_hubungan_keluarga" required data-edit-col="1"><option value="" selected>Pilih Hubungan Keluarga</option><option>Bapak Kandung</option><option>Ibu Kandung</option><option>Bapak Mertua</option><option>Ibu Mertua</option></select>
                        </div>
                        <div class="af-field">
                            <label>Pekerjaan</label>
                            <select id="ortu_pekerjaan" data-edit-col="5">
                                <option selected>Bapak/Ibu Rumah Tangga</option>
                                <option>ASN MA</option>
                                <option>ASN Instansi Luar</option>
                                <option>Pegawai Swasta</option>
                                <option>Pelajar/Mahasiswa</option>
                                <option>Calon ASN</option>
                                <option>TNI/POLRI</option>
                                <option>Pensiunan</option>
                                <option>Belum Bekerja</option>
                                <option>Honorer</option>
                                <option>Wiraswasta</option>
                                <option>Lain-lain</option>
                            </select>
                        </div>
                    </div>
                    <div class="af-field">
                        <label>Nama <span class="required">*</span></label>
                        <input type="text" id="ortu_nama" data-edit-col="2">
                    </div>
                    <div class="af-grid cols-3">
                        <div class="af-field">
                            <label>Masih Hidup <span class="required">*</span></label>
                            <select id="ortu_masih_hidup" required><option selected>Ya</option><option>Tidak</option></select>
                        </div>
                        <div class="af-field">
                            <label>Status Perkawinan <span class="required">*</span></label>
                            <select id="ortu_status_perkawinan" required><option selected>Kawin</option><option>Belum Kawin</option><option>Cerai</option><option>Meninggal</option></select>
                        </div>
                        <div class="af-field" style="margin-bottom:0;">
                            <label>Tanggal Menikah</label>
                            <input type="date" id="ortu_tanggal_menikah" placeholder="Pilih Tanggal">
                        </div>
                    </div>
                </div>
                <div class="alamat-card">
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Tempat Lahir</label>
                            <input type="text" id="ortu_tempat_lahir" placeholder="Ketik Tempat" data-edit-col="3">
                        </div>
                        <div class="af-field">
                            <label>Tanggal Lahir</label>
                            <input type="date" id="ortu_tanggal_lahir" placeholder="Pilih Tanggal" data-edit-col="4">
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>No HP</label>
                            <input type="text" id="ortu_no_hp">
                        </div>
                        <div class="af-field">
                            <label>NIK</label>
                            <input type="text" id="ortu_nik">
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Agama</label>
                            <select id="ortu_agama"><option value="" selected>Pilih Agama</option><option>Islam</option><option>Kristen</option><option>Katolik</option><option>Hindu</option><option>Buddha</option><option>Konghucu</option></select>
                        </div>
                        <div class="af-field" style="margin-bottom:0;">
                            <label>Foto</label>
                            <div style="border:1px solid #D1D5DB; border-top:1px solid #1B2F4B; min-height:110px; background:#fff;"></div>
                            <div class="file-edoc-box">
                                <span class="edoc-empty" id="ortu_foto_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                                <input type="file" id="ortu_foto" accept="image/*" style="display:none" onchange="document.getElementById('ortu_foto_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'">
                                <button type="button" class="edoc-upload" title="Unggah" onclick="document.getElementById('ortu_foto').click()"><i class="bi bi-folder2-open"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" class="btn-simpan-green" onclick="simpanOrtu()"><i class="bi bi-save"></i> Simpan</button>
        </div>
    </div>

    <div id="tab-saudara" class="module-view d-none">
        <div id="saudara-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list"></i> DAFTAR SAUDARA</div>
                <div class="dh-right" id="saudara-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="resetSaudaraForm();showSaudaraForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showSaudaraList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th style="width:48px;">NO</th>
                            <th>HUBUNGAN KELUARGA</th>
                            <th>NAMA SAUDARA</th>
                            <th>JENIS KELAMIN</th>
                            <th>PEKERJAAN</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="saudara-body"></tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#saudara-list -->

        <div id="saudara-form" class="d-none">
            <div class="alamat-form-cols">
                <div class="alamat-card">
                    <input type="hidden" id="saudara_id_hidden" value="">
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Hubungan Keluarga <span class="required">*</span></label>
                            <select id="saudara_hubungan_keluarga" required data-edit-col="1">
                                <option selected>Saudara Kandung</option>
                                <option>Saudara Tiri</option>
                                <option>Saudara Ipar</option>
                                <option>Saudara Mertua</option>
                            </select>
                        </div>
                        <div class="af-field">
                            <label>Pekerjaan</label>
                            <select id="saudara_pekerjaan" data-edit-col="4">
                                <option>ASN MA</option>
                                <option>ASN Instansi Luar</option>
                                <option>Pegawai Swasta</option>
                                <option>Bapak/Ibu Rumah Tangga</option>
                                <option>Pelajar/Mahasiswa</option>
                                <option>Calon ASN</option>
                                <option>TNI/POLRI</option>
                                <option>Pensiunan</option>
                                <option>Belum Bekerja</option>
                                <option>Honorer</option>
                                <option>Wiraswasta</option>
                                <option selected>Lain-lain</option>
                            </select>
                        </div>
                    </div>
                    <div class="af-field">
                        <label>Nama <span class="required">*</span></label>
                        <input type="text" id="saudara_nama" data-edit-col="2">
                    </div>
                    <div class="af-grid cols-3">
                        <div class="af-field">
                            <label>Masih Hidup <span class="required">*</span></label>
                            <select id="saudara_masih_hidup" required><option selected>Ya</option><option>Tidak</option></select>
                        </div>
                        <div class="af-field">
                            <label>Status Perkawinan <span class="required">*</span></label>
                            <select id="saudara_status_perkawinan" required><option selected>Kawin</option><option>Belum Kawin</option><option>Cerai</option><option>Meninggal</option></select>
                        </div>
                        <div class="af-field" style="margin-bottom:0;">
                            <label>Tanggal Menikah</label>
                            <input type="date" id="saudara_tanggal_menikah" placeholder="Pilih Tanggal">
                        </div>
                    </div>
                </div>
                <div class="alamat-card">
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Tempat Lahir</label>
                            <input type="text" id="saudara_tempat_lahir" placeholder="Ketik Tempat">
                        </div>
                        <div class="af-field">
                            <label>Tanggal Lahir</label>
                            <input type="date" id="saudara_tanggal_lahir" placeholder="Pilih Tanggal">
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Jenis Kelamin <span class="required">*</span></label>
                            <select id="saudara_jenis_kelamin" required data-edit-col="3"><option value="" selected>Pilih Jenis Kelamin</option><option>Pria</option><option>Wanita</option></select>
                        </div>
                        <div class="af-field">
                            <label>Agama</label>
                            <select id="saudara_agama"><option value="" selected>Pilih Agama</option><option>Islam</option><option>Kristen</option><option>Katolik</option><option>Hindu</option><option>Buddha</option><option>Konghucu</option></select>
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>No HP</label>
                            <input type="text" id="saudara_no_hp">
                        </div>
                        <div class="af-field">
                            <label>NIK</label>
                            <input type="text" id="saudara_nik">
                        </div>
                    </div>
                    <div class="af-field" style="margin-bottom:0;">
                        <label>Foto</label>
                        <div style="border:1px solid #D1D5DB; border-top:1px solid #1B2F4B; min-height:110px; background:#fff;"></div>
                        <div class="file-edoc-box">
                            <span class="edoc-empty" id="saudara_foto_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <input type="file" id="saudara_foto" accept="image/*" style="display:none" onchange="document.getElementById('saudara_foto_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'">
                            <button type="button" class="edoc-upload" title="Unggah" onclick="document.getElementById('saudara_foto').click()"><i class="bi bi-folder2-open"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" class="btn-simpan-green" onclick="simpanSaudara()"><i class="bi bi-save"></i> Simpan</button>
        </div><!-- /#saudara-form -->
    </div>

    <div id="tab-perubahan-nip" class="module-view d-none">
        <div id="perubahan-nip-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list"></i> RIWAYAT PERUBAHAN NIP</div>
                <div class="dh-right" id="nip-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="resetNipForm();showPerubahanNipForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showPerubahanNipList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th style="width:48px;">NO</th>
                            <th>JENIS NIP</th>
                            <th>NIP LAMA</th>
                            <th>NIP BARU</th>
                            <th>NO SK</th>
                            <th>TANGGAL SK</th>
                            <th>TMT NIP BARU <i class="bi bi-arrow-down" style="font-size:0.7rem; margin-left:4px;"></i></th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="nip-body">
                        <tr><td colspan="9">Tidak ada data yang ditemukan.</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#perubahan-nip-list -->

        <div id="perubahan-nip-form" class="d-none">
            <div class="alamat-form-cols">
                <div class="alamat-card">
                    <input type="hidden" id="nip_id_hidden" value="">
                    <div class="af-field">
                        <label>NIP Baru <span class="required">*</span></label>
                        <input type="text" id="nip_baru" placeholder="Ketik NIP" maxlength="18">
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Tanggal SK</label>
                            <input type="date" id="nip_tanggal_sk">
                        </div>
                        <div class="af-field">
                            <label>Jenis NIP <span class="required">*</span></label>
                            <select class="nip-select" required id="form-jenis-nip">
                                <option value="">Pilih Jenis NIP</option>
                                <option>NIP Baru</option>
                                <option>NIP Lama</option>
                            </select>
                        </div>
                    </div>
                    <div class="af-field" style="margin-bottom:0;">
                        <label>Alasan Perubahan</label>
                        <textarea rows="3" id="nip_alasan_perubahan" placeholder="Ketikkan keterangan"></textarea>
                    </div>
                </div>
                <div class="alamat-card">
                    <div class="af-field">
                        <label>No SK</label>
                        <input type="text" id="nip_no_sk" placeholder="Nomor Surat Keputusan">
                    </div>
                    <div class="af-field">
                        <label>TMT NIP Baru</label>
                        <input type="date" id="nip_tmt_nip_baru">
                    </div>
                    <div class="af-field">
                        <label>SK</label>
                        <div class="nip-sk-box"></div>
                        <div class="file-edoc-box mt-2">
                            <span class="edoc-empty" id="nip_sk_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <input type="file" id="nip_sk_file" style="display:none" onchange="document.getElementById('nip_sk_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'">
                            <button type="button" class="edoc-upload" title="Unggah" onclick="document.getElementById('nip_sk_file').click()"><i class="bi bi-folder2-open"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" class="btn-simpan-green" onclick="simpanPerubahanNIP()"><i class="bi bi-save"></i> Simpan</button>
        </div><!-- /#perubahan-nip-form -->
    </div>

    <!-- Perubahan Nama -->
    <div id="tab-perubahan-nama" class="module-view d-none">
        <div id="perubahan-nama-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-person-badge"></i> PERUBAHAN NAMA</div>
                <div class="dh-right" id="perubahan-nama-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="resetPerubahanNamaForm();showPerubahanNamaForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showPerubahanNamaList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export" onclick="aksiEkspor('Perubahan Nama')"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th style="width:48px;">NO</th>
                            <th>NAMA LAMA</th>
                            <th>NAMA BARU</th>
                            <th>NO SK</th>
                            <th>TANGGAL SK</th>
                            <th>TMT NAMA BARU</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="perubahan-nama-body"></tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#perubahan-nama-list -->

        <div id="perubahan-nama-form" class="d-none">
            <div class="alamat-form-cols">
                <div class="alamat-card">
                    <input type="hidden" id="perubahan_nama_id_hidden" value="">
                    <div class="af-field">
                        <label>Nama Lama <span class="required">*</span></label>
                        <input type="text" id="nama_lama" data-edit-col="1">
                    </div>
                    <div class="af-field">
                        <label>Nama Baru <span class="required">*</span></label>
                        <input type="text" id="nama_baru" data-edit-col="2">
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>No SK</label>
                            <input type="text" id="nama_no_sk" data-edit-col="3">
                        </div>
                        <div class="af-field">
                            <label>Tanggal SK</label>
                            <input type="date" id="nama_tanggal_sk">
                        </div>
                    </div>
                </div>
                <div class="alamat-card">
                    <div class="af-field">
                        <label>TMT Nama Baru</label>
                        <input type="date" id="nama_tmt_baru" data-edit-col="5">
                    </div>
                    <div class="af-field" style="margin-bottom:0;">
                        <label>SK Perubahan Nama</label>
                        <div class="file-edoc-box">
                            <span class="edoc-empty" id="nama_sk_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <input type="file" id="nama_sk_file" style="display:none" onchange="document.getElementById('nama_sk_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'">
                            <button type="button" class="edoc-upload" title="Unggah" onclick="document.getElementById('nama_sk_file').click()"><i class="bi bi-folder2-open"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" class="btn-simpan-green" onclick="simpanPerubahanNama()"><i class="bi bi-save"></i> Simpan</button>
        </div>
    </div>

    <!-- CPNS -->
    <div id="tab-cpns" class="module-view d-none">
        <div id="cpns-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> RIWAYAT CPNS</div>
                <div class="dh-right" id="cpns-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="resetCpnsForm();showCpnsForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showCpnsList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export" onclick="aksiEkspor('CPNS')"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th style="width:48px;">NO</th>
                            <th style="width:120px;">JENIS NIP</th>
                            <th>NIP</th>
                            <th style="width:110px;">TAHUN</th>
                            <th style="width:90px;">TMT</th>
                            <th style="width:100px;">STATUS</th>
                            <th style="width:80px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="cpns-body"></tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#cpns-list -->

        <div id="cpns-view" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn danger" onclick="aksiHapus('CPNS', this)"><i class="bi bi-trash"></i> Hapus</button>
                <button class="mt-btn" onclick="aksiSKP('CPNS')"><i class="bi bi-file-text"></i> SKP</button>
                <button class="mt-btn" onclick="showCpnsEdit(0)"><i class="bi bi-pencil"></i> Perbarui</button>
                <button class="mt-btn" onclick="aksiLog('Detail CPNS')"><i class="bi bi-journal-text"></i> Log</button>
                <button class="mt-btn" onclick="location.reload()"><i class="bi bi-arrow-repeat"></i> Refresh</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-person-vcard"></i> Detail CPNS</div>
                </div>

                <!-- A. INFORMASI JABATAN -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-briefcase"></i> INFORMASI JABATAN</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">Kelompok Jabatan</td><td>Pelaksana</td></tr>
                                <tr><td class="md-view-label">Lokasi</td><td>Pengadilan (Struktur Baru)</td></tr>
                                <tr><td class="md-view-label">Unit Kerja</td><td>Pengadilan Negeri Solok - Subbagian Kepegawaian, Organisasi, dan Tata Laksana</td></tr>
                                <tr><td class="md-view-label">Jabatan</td><td>Staf</td></tr>
                                <tr><td class="md-view-label">Pejabat SK</td><td>Sekretaris Mahkamah Agung RI</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- B. INFORMASI PANGKAT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-award"></i> INFORMASI PANGKAT</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">Nomor SK CPNS</td><td>253/SEK/CPNS.04.1/2/2015</td></tr>
                                <tr><td class="md-view-label">Nomor Persetujuan Teknis</td><td>-</td></tr>
                                <tr><td class="md-view-label">Tingkat Pendidikan</td><td><span class="text-danger fst-italic">(tidak diset)</span></td></tr>
                                <tr><td class="md-view-label">Jenis Pangkat</td><td>Pengangkatan CPNS</td></tr>
                                <tr><td class="md-view-label">Golongan CPNS</td><td>II/c - Pengatur</td></tr>
                                <tr><td class="md-view-label">Gaji Pokok</td><td>Rp 1.654.480,00</td></tr>
                                <tr><td class="md-view-label">Jabatan Penanda Tangan SK CPNS</td><td>Sekretaris Mahkamah Agung RI</td></tr>
                                <tr><td class="md-view-label">Tanggal SK CPNS</td><td>27 Februari 2015</td></tr>
                                <tr><td class="md-view-label">Masa Kerja</td><td>3 Tahun 0 bulan</td></tr>
                                <tr><td class="md-view-label">Tanggal Persetujuan Teknis</td><td>01 Maret 2015</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- SK CPNS eDoc -->
                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-pdf text-danger"></i> SK CPNS</div>
                    <div class="mdp-edoc-body">
                        <div class="edoc-viewer-placeholder">
                            <i class="bi bi-file-earmark-pdf text-danger" style="font-size: 3rem;"></i>
                            <div class="mt-2">[Embedded Document Viewer]</div>
                            <div class="text-muted small">Pratinjau file PDF/gambar hasil pindai SK CPNS</div>
                            <div class="edoc-controls mt-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary" title="Rotasi"><i class="bi bi-arrow-repeat"></i></button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" title="Zoom"><i class="bi bi-zoom-in"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dokumen Persetujuan Teknis eDoc -->
                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-text text-secondary"></i> Dokumen Persetujuan Teknis</div>
                    <div class="mdp-edoc-body">
                        <div class="edoc-empty"><i class="bi bi-file-earmark-text"></i> (Kosong / Tidak ada file terlampir)</div>
                    </div>
                </div>

                <!-- C. INFORMASI SPMT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-check"></i> INFORMASI SPMT (Surat Pernyataan Melaksanakan Tugas)</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">TMT SPMT</td><td>25 Agustus 2015</td></tr>
                                <tr><td class="md-view-label">Nomor SPMT</td><td>W3.U7/07/KP.04.6/VIII/2015</td></tr>
                                <tr><td class="md-view-label">Tanggal SPMT</td><td>25 Agustus 2015</td></tr>
                                <tr><td class="md-view-label">Pejabat SPMT</td><td>Ketua Pengadilan Negeri Solok</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- eDoc SPMT -->
                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-pdf text-danger"></i> eDoc SPMT</div>
                    <div class="mdp-edoc-body">
                        <div class="edoc-viewer-placeholder">
                            <i class="bi bi-file-earmark-pdf text-danger" style="font-size: 3rem;"></i>
                            <div class="mt-2">[Embedded Document Viewer]</div>
                            <div class="text-muted small">Pratinjau dokumen hasil pindai SPMT</div>
                            <div class="edoc-controls mt-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary" title="Rotasi"><i class="bi bi-arrow-repeat"></i></button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" title="Zoom"><i class="bi bi-zoom-in"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- D. INFORMASI TMT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-calendar-event"></i> INFORMASI TMT (Terhitung Mulai Tanggal)</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">TMT SK</td><td>01 Maret 2015</td></tr>
                                <tr><td class="md-view-label">KPPN</td><td>SOLOK</td></tr>
                                <tr><td class="md-view-label">Lokasi Taspen</td><td>Kantor Cabang Padang. Jl. Jend. Sudirman No 63</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- E. INFORMASI MASA KERJA TAMBAHAN -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-clock-history"></i> INFORMASI MASA KERJA TAMBAHAN</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">Masa Kerja Fiktif</td><td>3 tahun 0 bulan</td></tr>
                                <tr><td class="md-view-label">Masa Kerja Honorer</td><td><span class="text-danger fst-italic">(tidak diset)</span></td></tr>
                                <tr><td class="md-view-label">Masa Kerja Swasta</td><td><span class="text-danger fst-italic">(tidak diset)</span></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div><!-- /#cpns-view -->

        <div id="cpns-edit" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showCpnsView(0)"><i class="bi bi-eye"></i> Batal</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-person-vcard"></i> Edit CPNS</div>
                </div>

                <!-- A. INFORMASI JABATAN -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-briefcase"></i> INFORMASI JABATAN</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>JENIS NIP <span class="required">*</span></label>
                                <select class="cpns-field bd-select" style="width:100%;">
                                    <option>NIP CPNS</option>
                                    <option>NIP PNS</option>
                                </select>
                            </div>
                            <div class="af-field">
                                <label>NIP <span class="required">*</span></label>
                                <input type="text" class="cpns-field bd-input" style="width:100%;" value="198911262015032003">
                            </div>
                            <div class="af-field">
                                <label>TAHUN <span class="required">*</span></label>
                                <input type="text" class="cpns-field bd-input" style="width:100%;" value="2015">
                            </div>
                            <div class="af-field">
                                <label>TMT <span class="required">*</span></label>
                                <input type="text" class="cpns-field bd-input" style="width:100%;" value="03 Mar 2015">
                            </div>
                            <div class="af-field">
                                <label>STATUS <span class="required">*</span></label>
                                <select class="cpns-field bd-select" style="width:100%;">
                                    <option>Selesai</option>
                                    <option>Belum Selesai</option>
                                </select>
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>Kelompok Jabatan <span class="required">*</span></label>
                                <input type="text" class="cpns-field" placeholder="Pelaksana">
                            </div>
                            <div class="af-field">
                                <label>Lokasi <span class="required">*</span></label>
                                <input type="text" class="cpns-field" placeholder="Pengadilan (Struktur Baru)">
                            </div>
                            <div class="af-field">
                                <label>Unit Kerja <span class="required">*</span></label>
                                <input type="text" class="cpns-field" placeholder="Pengadilan Negeri Solok - Subbagian Kepegawaian, Organisasi, dan Tata Laksana">
                            </div>
                            <div class="af-field">
                                <label>Jabatan <span class="required">*</span></label>
                                <input type="text" class="cpns-field" placeholder="Staf">
                            </div>
                            <div class="af-field">
                                <label>Pejabat SK <span class="required">*</span></label>
                                <input type="text" class="cpns-field" placeholder="Sekretaris Mahkamah Agung RI">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- B. INFORMASI PANGKAT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-award"></i> INFORMASI PANGKAT</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>Nomor SK CPNS <span class="required">*</span></label>
                                <input type="text" class="cpns-field" placeholder="253/SEK/CPNS.04.1/2/2015">
                            </div>
                            <div class="af-field">
                                <label>Nomor Persetujuan Teknis <span class="required">*</span></label>
                                <input type="text" class="cpns-field" placeholder="-">
                            </div>
                            <div class="af-field">
                                <label>Tingkat Pendidikan <span class="required">*</span></label>
                                <input type="text" class="cpns-field" placeholder="S1">
                            </div>
                            <div class="af-field">
                                <label>Jenis Pangkat <span class="required">*</span></label>
                                <input type="text" class="cpns-field" placeholder="Pengangkatan CPNS">
                            </div>
                            <div class="af-field">
                                <label>Golongan CPNS <span class="required">*</span></label>
                                <input type="text" class="cpns-field" placeholder="II/c - Pengatur">
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>Gaji Pokok <span class="required">*</span></label>
                                <input type="text" class="cpns-field" placeholder="Rp 1.654.480,00">
                            </div>
                            <div class="af-field">
                                <label>Jabatan Penanda Tangan SK CPNS <span class="required">*</span></label>
                                <input type="text" class="cpns-field" placeholder="Sekretaris Mahkamah Agung RI">
                            </div>
                            <div class="af-field">
                                <label>Tanggal SK CPNS <span class="required">*</span></label>
                                <input type="date" class="cpns-field">
                            </div>
                            <div class="af-field">
                                <label>Masa Kerja <span class="required">*</span></label>
                                <input type="text" class="cpns-field" placeholder="3 Tahun 0 bulan">
                            </div>
                            <div class="af-field">
                                <label>Tanggal Persetujuan Teknis <span class="required">*</span></label>
                                <input type="date" class="cpns-field">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- C. INFORMASI SPMT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-check"></i> INFORMASI SPMT</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>TMT SPMT <span class="required">*</span></label>
                                <input type="date" class="cpns-field">
                            </div>
                            <div class="af-field">
                                <label>Nomor SPMT <span class="required">*</span></label>
                                <input type="text" class="cpns-field" placeholder="W3.U7/07/KP.04.6/VIII/2015">
                            </div>
                            <div class="af-field">
                                <label>Tanggal SPMT <span class="required">*</span></label>
                                <input type="date" class="cpns-field">
                            </div>
                            <div class="af-field">
                                <label>Pejabat SPMT <span class="required">*</span></label>
                                <input type="text" class="cpns-field" placeholder="Ketua Pengadilan Negeri Solok">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- D. INFORMASI TMT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-calendar-event"></i> INFORMASI TMT</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>TMT SK <span class="required">*</span></label>
                                <input type="date" class="cpns-field">
                            </div>
                            <div class="af-field">
                                <label>KPPN <span class="required">*</span></label>
                                <input type="text" class="cpns-field" placeholder="SOLOK">
                            </div>
                            <div class="af-field">
                                <label>Lokasi Taspen <span class="required">*</span></label>
                                <input type="text" class="cpns-field" placeholder="Kantor Cabang Padang. Jl. Jend. Sudirman No 63">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- E. INFORMASI MASA KERJA TAMBAHAN -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-clock-history"></i> INFORMASI MASA KERJA TAMBAHAN</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>Masa Kerja Fiktif <span class="required">*</span></label>
                                <input type="text" class="cpns-field" placeholder="3 tahun 0 bulan">
                            </div>
                            <div class="af-field">
                                <label>Masa Kerja Honorer</label>
                                <input type="text" class="cpns-field" placeholder="-">
                            </div>
                            <div class="af-field">
                                <label>Masa Kerja Swasta</label>
                                <input type="text" class="cpns-field" placeholder="-">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-pdf text-danger"></i> SK CPNS</div>
                    <div class="mdp-edoc-body">
                        <div class="file-edoc-box mt-2">
                            <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
                        </div>
                    </div>
                </div>

                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-text text-secondary"></i> Dokumen Persetujuan Teknis</div>
                    <div class="mdp-edoc-body">
                        <div class="file-edoc-box mt-2">
                            <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
                        </div>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanCpnsEdit()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div><!-- /#cpns-edit -->

        <div id="cpns-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="aksiLog('Detail CPNS')"><i class="bi bi-journal-text"></i> Log</button>
                <button class="mt-btn" onclick="aksiLihat('CPNS')"><i class="bi bi-eye"></i> Lihat</button>
                <button class="mt-btn" onclick="aksiEkspor('CPNS')"><i class="bi bi-download"></i> Export</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-person-vcard"></i> Tambah / Edit CPNS</div>
                </div>
                <input type="hidden" id="cpns_id_hidden" value="">

                <!-- A. INFORMASI JABATAN -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-briefcase"></i> INFORMASI JABATAN</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>JENIS NIP <span class="required">*</span></label>
                                <select class="cpns-field" data-field="jenis_nip" required>
                                    <option value="" selected>Pilih Jenis NIP</option>
                                    <option>NIP CPNS</option>
                                    <option>NIP PNS</option>
                                </select>
                            </div>
                            <div class="af-field">
                                <label>NIP <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="nip" maxlength="18">
                            </div>
                            <div class="af-field">
                                <label>TAHUN <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="tahun" maxlength="4">
                            </div>
                            <div class="af-field">
                                <label>TMT</label>
                                <input type="date" class="cpns-field" data-field="tmt">
                            </div>
                            <div class="af-field">
                                <label>STATUS</label>
                                <select class="cpns-field" data-field="status">
                                    <option>Selesai</option>
                                    <option>Belum Selesai</option>
                                </select>
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>Kelompok Jabatan <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="kelompok_jabatan" required placeholder="Pelaksana">
                            </div>
                            <div class="af-field">
                                <label>Lokasi <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="lokasi" required placeholder="Pengadilan (Struktur Baru)">
                            </div>
                            <div class="af-field">
                                <label>Unit Kerja <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="unit_kerja" required placeholder="Pengadilan Negeri Solok - Subbagian Kepegawaian, Organisasi, dan Tata Laksana">
                            </div>
                            <div class="af-field">
                                <label>Jabatan <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="jabatan" required placeholder="Staf">
                            </div>
                            <div class="af-field">
                                <label>Pejabat SK <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="pejabat_sk" required placeholder="Sekretaris Mahkamah Agung RI">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- B. INFORMASI PANGKAT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-award"></i> INFORMASI PANGKAT</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>Nomor SK CPNS <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="nomor_sk_cpns" required placeholder="253/SEK/CPNS.04.1/2/2015">
                            </div>
                            <div class="af-field">
                                <label>Nomor Persetujuan Teknis <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="nomor_persetujuan_teknis" required placeholder="-">
                            </div>
                            <div class="af-field">
                                <label>Tingkat Pendidikan <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="tingkat_pendidikan" required placeholder="S1">
                            </div>
                            <div class="af-field">
                                <label>Jenis Pangkat <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="jenis_pangkat" required placeholder="Pengangkatan CPNS">
                            </div>
                            <div class="af-field">
                                <label>Golongan CPNS <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="golongan_cpns" required placeholder="II/c - Pengatur">
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>Gaji Pokok <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="gaji_pokok" required placeholder="Rp 1.654.480,00">
                            </div>
                            <div class="af-field">
                                <label>Jabatan Penanda Tangan SK CPNS <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="jabatan_ttd_sk" required placeholder="Sekretaris Mahkamah Agung RI">
                            </div>
                            <div class="af-field">
                                <label>Tanggal SK CPNS <span class="required">*</span></label>
                                <input type="date" class="cpns-field" data-field="tanggal_sk_cpns" required>
                            </div>
                            <div class="af-field">
                                <label>Masa Kerja <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="masa_kerja" required placeholder="3 Tahun 0 bulan">
                            </div>
                            <div class="af-field">
                                <label>Tanggal Persetujuan Teknis <span class="required">*</span></label>
                                <input type="date" class="cpns-field" data-field="tanggal_persetujuan_teknis" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- C. INFORMASI SPMT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-check"></i> INFORMASI SPMT</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>TMT SPMT <span class="required">*</span></label>
                                <input type="date" class="cpns-field" data-field="tmt_spmt" required>
                            </div>
                            <div class="af-field">
                                <label>Nomor SPMT <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="nomor_spmt" required placeholder="W3.U7/07/KP.04.6/VIII/2015">
                            </div>
                            <div class="af-field">
                                <label>Tanggal SPMT <span class="required">*</span></label>
                                <input type="date" class="cpns-field" data-field="tanggal_spmt" required>
                            </div>
                            <div class="af-field">
                                <label>Pejabat SPMT <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="pejabat_spmt" required placeholder="Ketua Pengadilan Negeri Solok">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- D. INFORMASI TMT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-calendar-event"></i> INFORMASI TMT</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>TMT SK <span class="required">*</span></label>
                                <input type="number" class="cpns-field" data-field="tmt_sk" required>
                            </div>
                            <div class="af-field">
                                <label>KPPN <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="kppn" required placeholder="SOLOK">
                            </div>
                            <div class="af-field">
                                <label>Lokasi Taspen <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="lokasi_taspen" required placeholder="Kantor Cabang Padang. Jl. Jend. Sudirman No 63">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- E. INFORMASI MASA KERJA TAMBAHAN -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-clock-history"></i> INFORMASI MASA KERJA TAMBAHAN</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>Masa Kerja Fiktif <span class="required">*</span></label>
                                <input type="text" class="cpns-field" data-field="masa_kerja_fiktif" required placeholder="3 tahun 0 bulan">
                            </div>
                            <div class="af-field">
                                <label>Masa Kerja Honorer</label>
                                <input type="text" class="cpns-field" data-field="masa_kerja_honor" placeholder="-">
                            </div>
                            <div class="af-field">
                                <label>Masa Kerja Swasta</label>
                                <input type="text" class="cpns-field" data-field="masa_kerja_swasta" placeholder="-">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- eDocs -->
                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-pdf text-danger"></i> SK CPNS</div>
                    <div class="mdp-edoc-body">
                        <div class="file-edoc-box mt-2">
                            <span class="edoc-empty" id="cpns_sk_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <input type="file" id="cpns_sk_cpns_file" style="display:none" onchange="document.getElementById('cpns_sk_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'">
                            <button type="button" class="edoc-upload" title="Unggah" onclick="document.getElementById('cpns_sk_cpns_file').click()"><i class="bi bi-folder2-open"></i></button>
                        </div>
                    </div>
                </div>

                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-text text-secondary"></i> Dokumen Persetujuan Teknis</div>
                    <div class="mdp-edoc-body">
                        <div class="file-edoc-box mt-2">
                            <span class="edoc-empty" id="cpns_dok_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <input type="file" id="cpns_dok_file" style="display:none" onchange="document.getElementById('cpns_dok_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'">
                            <button type="button" class="edoc-upload" title="Unggah" onclick="document.getElementById('cpns_dok_file').click()"><i class="bi bi-folder2-open"></i></button>
                        </div>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanCpns()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div><!-- /#cpns-form -->
    </div>

    <!-- PNS -->
    <div id="tab-pns" class="module-view d-none">
        <div id="pns-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> RIWAYAT PNS</div>
                <div class="dh-right" id="pns-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="resetPnsForm();showPnsForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showPnsList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export" onclick="aksiEkspor('PNS')"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th style="width:48px;">NO</th>
                            <th style="width:120px;">JENIS NIP</th>
                            <th>NIP</th>
                            <th style="width:110px;">TAHUN</th>
                            <th style="width:90px;">TMT</th>
                            <th style="width:100px;">STATUS</th>
                            <th style="width:80px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="pns-body"></tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#pns-list -->

        <div id="pns-view" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn danger" onclick="aksiHapus('PNS', this)"><i class="bi bi-trash"></i> Hapus</button>
                <button class="mt-btn" onclick="aksiSKP('PNS')"><i class="bi bi-file-text"></i> SKP</button>
                <button class="mt-btn" onclick="showPnsEdit(0)"><i class="bi bi-pencil"></i> Perbarui</button>
                <button class="mt-btn" onclick="aksiLog('Detail PNS')"><i class="bi bi-journal-text"></i> Log</button>
                <button class="mt-btn" onclick="location.reload()"><i class="bi bi-arrow-repeat"></i> Refresh</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-person-check"></i> Detail PNS</div>
                </div>

                <!-- A. INFORMASI JABATAN -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-briefcase"></i> INFORMASI JABATAN</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">Kelompok Jabatan</td><td>Pelaksana</td></tr>
                                <tr><td class="md-view-label">Lokasi</td><td>Pengadilan (Struktur Baru)</td></tr>
                                <tr><td class="md-view-label">Unit Kerja</td><td>Pengadilan Negeri Solok - Subbagian Kepegawaian, Organisasi, dan Tata Laksana</td></tr>
                                <tr><td class="md-view-label">Jabatan</td><td>Staf</td></tr>
                                <tr><td class="md-view-label">Pejabat SK</td><td>Ketua Pengadilan Tinggi Padang</td></tr>
                                <tr><td class="md-view-label">Tanggal Pelantikan</td><td><span class="text-danger fst-italic">(tidak diset)</span></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- B. INFORMASI SK (Surat Keputusan) -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-text"></i> INFORMASI SK (Surat Keputusan)</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">Nomor SK</td><td>W3.U/60/SK/KP/VIII/2016</td></tr>
                                <tr><td class="md-view-label">Tanggal SK</td><td>15 Agustus 2016</td></tr>
                                <tr><td class="md-view-label">Pejabat SK</td><td>Ketua Pengadilan Tinggi Padang</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- eDoc SK -->
                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-pdf text-danger"></i> eDoc SK</div>
                    <div class="mdp-edoc-body">
                        <div class="edoc-viewer-placeholder">
                            <i class="bi bi-file-earmark-pdf text-danger" style="font-size: 3rem;"></i>
                            <div class="mt-2">[Embedded Document Viewer]</div>
                            <div class="text-muted small">Pratinjau file pindai SK dari Pengadilan Tinggi Padang</div>
                            <div class="edoc-controls mt-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary" title="Rotasi"><i class="bi bi-arrow-repeat"></i></button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" title="Zoom"><i class="bi bi-zoom-in"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- C. INFORMASI SPMT (Surat Pernyataan Melaksanakan Tugas) -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-check"></i> INFORMASI SPMT (Surat Pernyataan Melaksanakan Tugas)</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">TMT SPMT</td><td>03 April 2026</td></tr>
                                <tr><td class="md-view-label">Nomor SPMT</td><td>157/KPT.W13-U/IV/2026</td></tr>
                                <tr><td class="md-view-label">Tanggal SPMT</td><td>03 April 2026</td></tr>
                                <tr><td class="md-view-label">Pejabat SPMT</td><td>Ketua Pengadilan Negeri Yogyakarta</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- D. INFORMASI SPP (Surat Perintah Pindah) -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-text"></i> INFORMASI SPP (Surat Perintah Pindah)</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">Nomor SPP</td><td>157/SPP.W13-U/IV/2026</td></tr>
                                <tr><td class="md-view-label">Tanggal SPP</td><td>03 April 2026</td></tr>
                                <tr><td class="md-view-label">Pejabat Pemberi SPP</td><td>Ketua Pengadilan Negeri Yogyakarta</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- eDoc SPP -->
                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-pdf text-danger"></i> eDoc SPP</div>
                    <div class="mdp-edoc-body">
                        <div class="edoc-empty"><i class="bi bi-file-earmark-text"></i> <span class="text-danger fst-italic">(Tidak ada edoc)</span></div>
                    </div>
                </div>

                <!-- eDoc SPMT -->
                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-pdf text-danger"></i> eDoc SPMT</div>
                    <div class="mdp-edoc-body">
                        <div class="edoc-empty"><i class="bi bi-file-earmark-text"></i> <span class="text-danger fst-italic">(Tidak ada edoc)</span></div>
                    </div>
                </div>

                <!-- D. INFORMASI TMT (Terhitung Mulai Tanggal) -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-calendar-event"></i> INFORMASI TMT (Terhitung Mulai Tanggal)</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">Jenis Mutasi</td><td>Mutasi Jabatan</td></tr>
                                <tr><td class="md-view-label">TMT SK / TMT Jabatan</td><td>01 September 2016</td></tr>
                                <tr><td class="md-view-label">KPPN</td><td>SOLOK</td></tr>
                                <tr><td class="md-view-label">Lokasi Taspen</td><td>Kantor Cabang Padang. Jl. Jend. Sudirman No 63</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- E. INFORMASI PANGKAT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-award"></i> INFORMASI PANGKAT</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">Nomor SK PNS</td><td>W3.U/60/SK/KP/VIII/2016</td></tr>
                                <tr><td class="md-view-label">Nomor Persetujuan Teknis</td><td>-</td></tr>
                                <tr><td class="md-view-label">Tingkat Pendidikan</td><td><span class="text-danger fst-italic">(tidak diset)</span></td></tr>
                                <tr><td class="md-view-label">Jenis Pangkat</td><td>Pengangkatan PNS</td></tr>
                                <tr><td class="md-view-label">Golongan PNS</td><td>III/a - Penata Muda</td></tr>
                                <tr><td class="md-view-label">Gaji Pokok</td><td>Rp 4.365.700,00</td></tr>
                                <tr><td class="md-view-label">Jabatan Penanda Tangan SK PNS</td><td>Ketua Pengadilan Tinggi Padang</td></tr>
                                <tr><td class="md-view-label">Tanggal SK PNS</td><td>15 Agustus 2016</td></tr>
                                <tr><td class="md-view-label">Masa Kerja</td><td>5 Tahun 0 bulan</td></tr>
                                <tr><td class="md-view-label">Tanggal Persetujuan Teknis</td><td>01 September 2016</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Dokumen Persetujuan Teknis eDoc -->
                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-text text-secondary"></i> Dokumen Persetujuan Teknis</div>
                    <div class="mdp-edoc-body">
                        <div class="edoc-empty"><i class="bi bi-file-earmark-text"></i> (Kosong / Tidak ada file terlampir)</div>
                    </div>
                </div>
            </div>
        </div><!-- /#pns-view -->

        <div id="pns-edit" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showPnsView(0)"><i class="bi bi-eye"></i> Batal</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-person-check"></i> Edit PNS</div>
                </div>

                <!-- A. INFORMASI JABATAN -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-briefcase"></i> INFORMASI JABATAN</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>JENIS NIP <span class="required">*</span></label>
                                <select class="pns-field bd-select" style="width:100%;">
                                    <option>NIP CPNS</option>
                                    <option>NIP PNS</option>
                                </select>
                            </div>
                            <div class="af-field">
                                <label>NIP <span class="required">*</span></label>
                                <input type="text" class="pns-field bd-input" style="width:100%;" value="198911262015032003">
                            </div>
                            <div class="af-field">
                                <label>TAHUN <span class="required">*</span></label>
                                <input type="text" class="pns-field bd-input" style="width:100%;" value="2015">
                            </div>
                            <div class="af-field">
                                <label>TMT <span class="required">*</span></label>
                                <input type="text" class="pns-field bd-input" style="width:100%;" value="01 Sep 2016">
                            </div>
                            <div class="af-field">
                                <label>STATUS <span class="required">*</span></label>
                                <select class="pns-field bd-select" style="width:100%;">
                                    <option>Selesai</option>
                                    <option>Belum Selesai</option>
                                </select>
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>Kelompok Jabatan <span class="required">*</span></label>
                                <input type="text" class="pns-field" placeholder="Pelaksana">
                            </div>
                            <div class="af-field">
                                <label>Lokasi <span class="required">*</span></label>
                                <input type="text" class="pns-field" placeholder="Pengadilan (Struktur Baru)">
                            </div>
                            <div class="af-field">
                                <label>Unit Kerja <span class="required">*</span></label>
                                <input type="text" class="pns-field" placeholder="Pengadilan Negeri Solok - Subbagian Kepegawaian, Organisasi, dan Tata Laksana">
                            </div>
                            <div class="af-field">
                                <label>Jabatan <span class="required">*</span></label>
                                <input type="text" class="pns-field" placeholder="Staf">
                            </div>
                            <div class="af-field">
                                <label>Pejabat SK <span class="required">*</span></label>
                                <input type="text" class="pns-field" placeholder="Sekretaris Mahkamah Agung RI">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- B. INFORMASI PANGKAT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-award"></i> INFORMASI PANGKAT</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>Nomor SK PNS <span class="required">*</span></label>
                                <input type="text" class="pns-field" placeholder="253/SEK/CPNS.04.1/2/2015">
                            </div>
                            <div class="af-field">
                                <label>Nomor Persetujuan Teknis <span class="required">*</span></label>
                                <input type="text" class="pns-field" placeholder="-">
                            </div>
                            <div class="af-field">
                                <label>Tingkat Pendidikan <span class="required">*</span></label>
                                <input type="text" class="pns-field" placeholder="S1">
                            </div>
                            <div class="af-field">
                                <label>Jenis Pangkat <span class="required">*</span></label>
                                <input type="text" class="pns-field" placeholder="Pengangkatan CPNS">
                            </div>
                            <div class="af-field">
                                <label>Golongan PNS <span class="required">*</span></label>
                                <input type="text" class="pns-field" placeholder="II/c - Pengatur">
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>Gaji Pokok <span class="required">*</span></label>
                                <input type="text" class="pns-field" placeholder="Rp 1.654.480,00">
                            </div>
                            <div class="af-field">
                                <label>Jabatan Penanda Tangan SK PNS <span class="required">*</span></label>
                                <input type="text" class="pns-field" placeholder="Sekretaris Mahkamah Agung RI">
                            </div>
                            <div class="af-field">
                                <label>Tanggal SK PNS <span class="required">*</span></label>
                                <input type="date" class="pns-field">
                            </div>
                            <div class="af-field">
                                <label>Masa Kerja <span class="required">*</span></label>
                                <input type="text" class="pns-field" placeholder="3 Tahun 0 bulan">
                            </div>
                            <div class="af-field">
                                <label>Tanggal Persetujuan Teknis <span class="required">*</span></label>
                                <input type="date" class="pns-field">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- C. INFORMASI SPMT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-check"></i> INFORMASI SPMT</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>TMT SPMT <span class="required">*</span></label>
                                <input type="date" class="pns-field">
                            </div>
                            <div class="af-field">
                                <label>Nomor SPMT <span class="required">*</span></label>
                                <input type="text" class="pns-field" placeholder="W3.U7/07/KP.04.6/VIII/2015">
                            </div>
                            <div class="af-field">
                                <label>Tanggal SPMT <span class="required">*</span></label>
                                <input type="date" class="pns-field">
                            </div>
                            <div class="af-field">
                                <label>Pejabat SPMT <span class="required">*</span></label>
                                <input type="text" class="pns-field" placeholder="Ketua Pengadilan Negeri Solok">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- D. INFORMASI TMT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-calendar-event"></i> INFORMASI TMT</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>TMT SK <span class="required">*</span></label>
                                <input type="date" class="pns-field">
                            </div>
                            <div class="af-field">
                                <label>KPPN <span class="required">*</span></label>
                                <input type="text" class="pns-field" placeholder="SOLOK">
                            </div>
                            <div class="af-field">
                                <label>Lokasi Taspen <span class="required">*</span></label>
                                <input type="text" class="pns-field" placeholder="Kantor Cabang Padang. Jl. Jend. Sudirman No 63">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-pdf text-danger"></i> SK PNS</div>
                    <div class="mdp-edoc-body">
                        <div class="file-edoc-box mt-2">
                            <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
                        </div>
                    </div>
                </div>

                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-text text-secondary"></i> Dokumen Persetujuan Teknis</div>
                    <div class="mdp-edoc-body">
                        <div class="file-edoc-box mt-2">
                            <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
                        </div>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanPnsEdit()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div><!-- /#pns-edit -->

        <div id="pns-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="aksiLog('Detail PNS')"><i class="bi bi-journal-text"></i> Log</button>
                <button class="mt-btn" onclick="aksiLihat('PNS')"><i class="bi bi-eye"></i> Lihat</button>
                <button class="mt-btn" onclick="aksiEkspor('PNS')"><i class="bi bi-download"></i> Export</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-person-check"></i> Tambah / Edit PNS</div>
                </div>
                <input type="hidden" id="pns_id_hidden" value="">

                <!-- A. INFORMASI JABATAN -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-briefcase"></i> INFORMASI JABATAN</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>JENIS NIP <span class="required">*</span></label>
                                <select class="pns-field" data-field="jenis_nip" required>
                                    <option value="" selected>Pilih Jenis NIP</option>
                                    <option>NIP CPNS</option>
                                    <option>NIP PNS</option>
                                </select>
                            </div>
                            <div class="af-field">
                                <label>NIP <span class="required">*</span></label>
                                <input type="text" class="pns-field" data-field="nip" maxlength="18" required>
                            </div>
                            <div class="af-field">
                                <label>TAHUN <span class="required">*</span></label>
                                <input type="text" class="pns-field" data-field="tahun" maxlength="4" required>
                            </div>
                            <div class="af-field">
                                <label>TMT</label>
                                <input type="date" class="pns-field" data-field="tmt">
                            </div>
                            <div class="af-field">
                                <label>STATUS</label>
                                <select class="pns-field" data-field="status">
                                    <option>Selesai</option>
                                    <option>Belum Selesai</option>
                                </select>
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>Kelompok Jabatan <span class="required">*</span></label>
                                <input type="text" class="pns-field" data-field="kelompok_jabatan" required placeholder="Pelaksana">
                            </div>
                            <div class="af-field">
                                <label>Lokasi <span class="required">*</span></label>
                                <input type="text" class="pns-field" data-field="lokasi" required placeholder="Pengadilan (Struktur Baru)">
                            </div>
                            <div class="af-field">
                                <label>Unit Kerja <span class="required">*</span></label>
                                <input type="text" class="pns-field" data-field="unit_kerja" required placeholder="Pengadilan Negeri Solok - Subbagian Kepegawaian, Organisasi, dan Tata Laksana">
                            </div>
                            <div class="af-field">
                                <label>Jabatan <span class="required">*</span></label>
                                <input type="text" class="pns-field" data-field="jabatan" required placeholder="Staf">
                            </div>
                            <div class="af-field">
                                <label>Pejabat SK <span class="required">*</span></label>
                                <input type="text" class="pns-field" data-field="pejabat_sk" required placeholder="Sekretaris Mahkamah Agung RI">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- B. INFORMASI PANGKAT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-award"></i> INFORMASI PANGKAT</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>Nomor SK PNS <span class="required">*</span></label>
                                <input type="text" class="pns-field" data-field="nomor_sk_pns" required placeholder="253/SEK/CPNS.04.1/2/2015">
                            </div>
                            <div class="af-field">
                                <label>Nomor Persetujuan Teknis <span class="required">*</span></label>
                                <input type="text" class="pns-field" data-field="nomor_persetujuan_teknis" required placeholder="-">
                            </div>
                            <div class="af-field">
                                <label>Tingkat Pendidikan <span class="required">*</span></label>
                                <input type="text" class="pns-field" data-field="tingkat_pendidikan" required placeholder="S1">
                            </div>
                            <div class="af-field">
                                <label>Jenis Pangkat <span class="required">*</span></label>
                                <input type="text" class="pns-field" data-field="jenis_pangkat" required placeholder="Pengangkatan CPNS">
                            </div>
                            <div class="af-field">
                                <label>Golongan PNS <span class="required">*</span></label>
                                <input type="text" class="pns-field" data-field="golongan_pns" required placeholder="II/c - Pengatur">
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>Gaji Pokok <span class="required">*</span></label>
                                <input type="text" class="pns-field" data-field="gaji_pokok" required placeholder="Rp 1.654.480,00">
                            </div>
                            <div class="af-field">
                                <label>Jabatan Penanda Tangan SK PNS <span class="required">*</span></label>
                                <input type="text" class="pns-field" data-field="jabatan_ttd_sk" required placeholder="Sekretaris Mahkamah Agung RI">
                            </div>
                            <div class="af-field">
                                <label>Tanggal SK PNS <span class="required">*</span></label>
                                <input type="date" class="pns-field" data-field="tanggal_sk_pns" required>
                            </div>
                            <div class="af-field">
                                <label>Masa Kerja <span class="required">*</span></label>
                                <input type="text" class="pns-field" data-field="masa_kerja" required placeholder="3 Tahun 0 bulan">
                            </div>
                            <div class="af-field">
                                <label>Tanggal Persetujuan Teknis <span class="required">*</span></label>
                                <input type="date" class="pns-field" data-field="tanggal_persetujuan_teknis" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- C. INFORMASI SPMT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-check"></i> INFORMASI SPMT</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>TMT SPMT <span class="required">*</span></label>
                                <input type="date" class="pns-field" data-field="tmt_spmt" required>
                            </div>
                            <div class="af-field">
                                <label>Nomor SPMT <span class="required">*</span></label>
                                <input type="text" class="pns-field" data-field="nomor_spmt" required placeholder="W3.U7/07/KP.04.6/VIII/2015">
                            </div>
                            <div class="af-field">
                                <label>Tanggal SPMT <span class="required">*</span></label>
                                <input type="date" class="pns-field" data-field="tanggal_spmt" required>
                            </div>
                            <div class="af-field">
                                <label>Pejabat SPMT <span class="required">*</span></label>
                                <input type="text" class="pns-field" data-field="pejabat_spmt" required placeholder="Ketua Pengadilan Negeri Solok">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- D. INFORMASI TMT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-calendar-event"></i> INFORMASI TMT</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>TMT SK <span class="required">*</span></label>
                                <input type="number" class="pns-field" data-field="tmt_sk" required>
                            </div>
                            <div class="af-field">
                                <label>KPPN <span class="required">*</span></label>
                                <input type="text" class="pns-field" data-field="kppn" required placeholder="SOLOK">
                            </div>
                            <div class="af-field">
                                <label>Lokasi Taspen <span class="required">*</span></label>
                                <input type="text" class="pns-field" data-field="lokasi_taspen" required placeholder="Kantor Cabang Padang. Jl. Jend. Sudirman No 63">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- eDocs -->
                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-pdf text-danger"></i> SK PNS</div>
                    <div class="mdp-edoc-body">
                        <div class="file-edoc-box mt-2">
                            <span class="edoc-empty" id="pns_sk_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <input type="file" id="pns_sk_pns_file" style="display:none" onchange="document.getElementById('pns_sk_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'">
                            <button type="button" class="edoc-upload" title="Unggah" onclick="document.getElementById('pns_sk_pns_file').click()"><i class="bi bi-folder2-open"></i></button>
                        </div>
                    </div>
                </div>

                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-text text-secondary"></i> Dokumen Persetujuan Teknis</div>
                    <div class="mdp-edoc-body">
                        <div class="file-edoc-box mt-2">
                            <span class="edoc-empty" id="pns_dok_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <input type="file" id="pns_dok_file" style="display:none" onchange="document.getElementById('pns_dok_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'">
                            <button type="button" class="edoc-upload" title="Unggah" onclick="document.getElementById('pns_dok_file').click()"><i class="bi bi-folder2-open"></i></button>
                        </div>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanPns()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div><!-- /#pns-form -->
    </div>

    <!-- Pangkat -->
    <div id="tab-pangkat" class="module-view d-none">

        <div id="pangkat-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> RIWAYAT PANGKAT</div>
                <div class="dh-right" id="pangkat-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="resetPangkatForm();showPangkatForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showPangkatList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export" onclick="aksiEkspor('Pangkat')"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th style="width:44px;">NO</th>
                            <th style="width:170px;">RIWAYAT PANGKAT</th>
                            <th>JABATAN PENANDA TANGAN SK</th>
                            <th style="width:110px;">TMT GOLONGAN</th>
                            <th style="width:170px;">NOMOR SK PANGKAT</th>
                            <th style="width:110px;">JENIS PANGKAT</th>
                            <th style="width:90px;">STATUS VALIDASI</th>
                            <th style="width:80px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="pangkat-body"></tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#pangkat-list -->

        <div id="pangkat-edit" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showPangkatList()"><i class="bi bi-arrow-left"></i> Batal</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-person-bounding-box"></i> Ubah Riwayat Pangkat</div>
                </div>

                <div class="alamat-form-cols">
                    <div class="alamat-card">
                        <div class="af-field">
                            <label>NOMOR SK PANGKAT <span class="required">*</span></label>
                            <input type="text" class="pangkat-field pe-field" data-field="nomor_sk" value="55/KPT.W13-U/SK.KP.2.1.III/2026">
                        </div>
                        <div class="af-field">
                            <label>JENIS PANGKAT <span class="required">*</span></label>
                            <select class="pangkat-field pe-field" data-field="jenis_pangkat">
                                <option>Pilih Pangkat</option>
                                <option>Regular</option>
                                <option>Pilihan</option>
                                <option>Pengabdian</option>
                                <option>Penyesuaian Ijazah</option>
                            </select>
                        </div>
                        <div class="af-field">
                            <label>NOMOR PERSETUJUAN TEKNIS <span class="required">*</span></label>
                            <input type="text" class="pangkat-field pe-field" data-field="nomor_persetujuan" value="55/KPT.W13-U/SK.KP.2.1.III/2026">
                        </div>
                        <div class="af-field">
                            <label>TANGGAL PERSETUJUAN TEKNIS <span class="required">*</span></label>
                            <div class="datagroup">
                                <input type="number" class="dg-input" data-dg="hari" value="01" min="0" max="31">
                                <input type="number" class="dg-input" data-dg="bulan" value="04" min="0" max="12">
                                <input type="number" class="dg-input" data-dg="tahun" value="2026" min="0">
                            </div>
                        </div>
                        <div class="af-field">
                            <label>TINGKAT PENDIDIKAN <span class="required">*</span></label>
                            <select class="pangkat-field pe-field" data-field="tingkat_pendidikan">
                                <option>STRATA I</option>
                                <option>STRATA II</option>
                                <option>STRATA III</option>
                                <option>D-III</option>
                                <option>D-IV</option>
                                <option>SMA/MA</option>
                                <option>SMP</option>
                                <option>SD</option>
                            </select>
                        </div>
                        <div class="af-field">
                            <label>TMT GOLONGAN <span class="required">*</span></label>
                            <div class="datagroup">
                                <input type="number" class="dg-input" data-dg="hari" value="01" min="0" max="31">
                                <input type="number" class="dg-input" data-dg="bulan" value="04" min="0" max="12">
                                <input type="number" class="dg-input" data-dg="tahun" value="2026" min="0">
                            </div>
                        </div>
                        <div class="af-field">
                            <label>GOLONGAN RUANG <span class="required">*</span></label>
                            <select class="pangkat-field pe-field" data-field="golongan_ruang">
                                <option>III/b - Penata Muda Tingkat I</option>
                                <option>III/a - Penata Muda</option>
                                <option>II/d - Pengatur Tingkat I</option>
                                <option>II/c - Pengatur</option>
                            </select>
                        </div>
                        <div class="af-field">
                            <label>MASA KERJA (TAHUN) <span class="required">*</span></label>
                            <input type="number" class="pangkat-field pe-field" data-field="masa_kerja_tahun" value="3" min="0">
                        </div>
                    </div>
                    <div class="alamat-card">
                        <div class="af-field">
                            <label>MASA KERJA (BULAN) <span class="required">*</span></label>
                            <input type="number" class="pangkat-field pe-field" data-field="masa_kerja_bulan" value="6" min="0" max="12">
                        </div>
                        <div class="af-field">
                            <label>TANGGAL SK PANGKAT <span class="required">*</span></label>
                            <div class="datagroup">
                                <input type="number" class="dg-input" data-dg="hari" value="01" min="0" max="31">
                                <input type="number" class="dg-input" data-dg="bulan" value="04" min="0" max="12">
                                <input type="number" class="dg-input" data-dg="tahun" value="2026" min="0">
                            </div>
                        </div>
                        <div class="af-field">
                            <label>GAJI POKOK</label>
                            <input type="text" class="pangkat-field pe-field" data-field="gaji_pokok" value="1525000">
                        </div>
                        <div class="af-field">
                            <label>JABATAN PENANDA TANGAN SK <span class="required">*</span></label>
                            <input type="text" class="pangkat-field pe-field" data-field="jabatan_penanda" value="KETUA PENGADILAN TINGGI YOGYAKARTA">
                        </div>
                        <div class="af-field">
                            <label>SK PANGKAT <span class="required">*</span></label>
                            <div class="file-edoc-box mt-2">
                                <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                                <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
                            </div>
                        </div>
                        <div class="af-field" style="margin-bottom:0;">
                            <label>DOKUMEN PERSETUJUAN TEKNIS</label>
                            <div class="file-edoc-box mt-2">
                                <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                                <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanPangkatEdit()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div><!-- /#pangkat-edit -->

        <div id="pangkat-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="aksiLog('Detail Pangkat')"><i class="bi bi-journal-text"></i> Log</button>
                <button class="mt-btn" onclick="aksiLihat('Detail Pangkat', 0)"><i class="bi bi-eye"></i> Lihat</button>
                <button class="mt-btn" onclick="aksiEkspor('Pangkat')"><i class="bi bi-download"></i> Export</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-person-bounding-box"></i> Tambah / Edit Riwayat Pangkat</div>
                </div>
                <input type="hidden" id="pangkat_id_hidden" value="">

                <div class="alamat-form-cols">
                    <div class="alamat-card">
                        <div class="af-field">
                            <label>NOMOR SK PANGKAT <span class="required">*</span></label>
                            <input type="text" class="pangkat-field pf-field" data-field="nomor_sk">
                        </div>
                        <div class="af-field">
                            <label>JENIS PANGKAT <span class="required">*</span></label>
                            <select class="pangkat-field pf-field" data-field="jenis_pangkat">
                                <option value="" selected>Pilih Pangkat</option>
                                <option>Regular</option>
                                <option>Pilihan</option>
                                <option>Pengabdian</option>
                                <option>Penyesuaian Ijazah</option>
                            </select>
                        </div>
                        <div class="af-field">
                            <label>NOMOR PERSETUJUAN TEKNIS <span class="required">*</span></label>
                            <input type="text" class="pangkat-field pf-field" data-field="nomor_persetujuan">
                        </div>
                        <div class="af-field">
                            <label>TANGGAL PERSETUJUAN TEKNIS <span class="required">*</span></label>
                            <input type="date" class="pangkat-field pf-field" data-field="tanggal_persetujuan_teknis">
                        </div>
                        <div class="af-field">
                            <label>TINGKAT PENDIDIKAN <span class="required">*</span></label>
                            <select class="pangkat-field pf-field" data-field="tingkat_pendidikan">
                                <option value="">Pilih Pendidikan</option>
                                <option>STRATA I</option>
                                <option>STRATA II</option>
                                <option>STRATA III</option>
                                <option>D-III</option>
                                <option>D-IV</option>
                                <option>SMA/MA</option>
                                <option>SMP</option>
                                <option>SD</option>
                            </select>
                        </div>
                        <div class="af-field">
                            <label>TMT GOLONGAN <span class="required">*</span></label>
                            <input type="date" class="pangkat-field pf-field" data-field="tmt_golongan">
                        </div>
                        <div class="af-field">
                            <label>GOLONGAN RUANG <span class="required">*</span></label>
                            <select class="pangkat-field pf-field" data-field="golongan_ruang">
                                <option value="">Pilih Golongan</option>
                                <option>III/b - Penata Muda Tingkat I</option>
                                <option>III/a - Penata Muda</option>
                                <option>II/d - Pengatur Tingkat I</option>
                                <option>II/c - Pengatur</option>
                            </select>
                        </div>
                        <div class="af-field">
                            <label>MASA KERJA (TAHUN) <span class="required">*</span></label>
                            <input type="number" class="pangkat-field pf-field" data-field="masa_kerja_tahun" min="0">
                        </div>
                    </div>
                    <div class="alamat-card">
                        <div class="af-field">
                            <label>MASA KERJA (BULAN) <span class="required">*</span></label>
                            <input type="number" class="pangkat-field pf-field" data-field="masa_kerja_bulan" min="0" max="12">
                        </div>
                        <div class="af-field">
                            <label>TANGGAL SK PANGKAT <span class="required">*</span></label>
                            <input type="date" class="pangkat-field pf-field" data-field="tanggal_sk_pangkat">
                        </div>
                        <div class="af-field">
                            <label>GAJI POKOK</label>
                            <input type="text" class="pangkat-field pf-field" data-field="gaji_pokok">
                        </div>
                        <div class="af-field">
                            <label>JABATAN PENANDA TANGAN SK <span class="required">*</span></label>
                            <input type="text" class="pangkat-field pf-field" data-field="jabatan_penanda">
                        </div>
                        <div class="af-field">
                            <label>SK PANGKAT <span class="required">*</span></label>
                            <div class="file-edoc-box mt-2">
                                <span class="edoc-empty" id="pangkat_sk_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                                <input type="file" id="pangkat_sk_file" style="display:none" onchange="document.getElementById('pangkat_sk_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'">
                                <button type="button" class="edoc-upload" title="Unggah" onclick="document.getElementById('pangkat_sk_file').click()"><i class="bi bi-folder2-open"></i></button>
                            </div>
                        </div>
                        <div class="af-field" style="margin-bottom:0;">
                            <label>DOKUMEN PERSETUJUAN TEKNIS</label>
                            <div class="file-edoc-box mt-2">
                                <span class="edoc-empty" id="pangkat_dok_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                                <input type="file" id="pangkat_dok_file" style="display:none" onchange="document.getElementById('pangkat_dok_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'">
                                <button type="button" class="edoc-upload" title="Unggah" onclick="document.getElementById('pangkat_dok_file').click()"><i class="bi bi-folder2-open"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanPangkat()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div><!-- /#pangkat-form -->

    </div>

    <!-- Jabatan (rebuilt per screenshots 44-52) -->
    <div id="tab-jabatan" class="module-view d-none">
        <!-- LIST -->
        <div id="jabatan-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> RIWAYAT JABATAN</div>
                <div class="dh-right" id="jabatan-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah Jabatan" onclick="resetJabatanForm();showJabatanForm('jabatan')"><i class="bi bi-plus"></i> Jabatan</button>
                    <button type="button" class="daftar-btn primary" title="Tambah Jabatan PLH/PLT" onclick="resetJabatanPlhForm();showJabatanForm('plh')"><i class="bi bi-plus"></i> Jabatan PLH/PLT</button>
                    <button type="button" class="daftar-btn primary" title="Tambah Jabatan Non MA" onclick="resetJabatanNonmaForm();showJabatanForm('nonma')"><i class="bi bi-plus"></i> Jabatan Non MA</button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showJabatanList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export" onclick="aksiEkspor('Jabatan')"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th style="width:48px;">NO</th>
                            <th style="width:160px;">JABATAN</th>
                            <th>INSTANSI / UNIT</th>
                            <th style="width:110px;">TANGGAL</th>
                            <th style="width:100px;">TMT</th>
                            <th style="width:120px;">JENIS</th>
                            <th style="width:100px;">STATUS</th>
                            <th style="width:90px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="jabatan-body"></tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#jabatan-list -->

        <!-- VIEW -->
        <div id="jabatan-view" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn danger" onclick="aksiHapus('Jabatan', this)"><i class="bi bi-trash"></i> Hapus</button>
                <button class="mt-btn" onclick="aksiSKP('Jabatan')"><i class="bi bi-file-text"></i> SKP</button>
                <button class="mt-btn" onclick="showJabatanEdit(0)"><i class="bi bi-pencil"></i> Perbarui</button>
                <button class="mt-btn" onclick="aksiLogJabatan(0)"><i class="bi bi-journal-text"></i> Log Perubahan</button>
                <button class="mt-btn" onclick="location.reload()"><i class="bi bi-arrow-repeat"></i> Refresh</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-person-lines-fill"></i> Detail Jabatan</div>
                </div>

                <!-- A. INFORMASI JABATAN -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-briefcase"></i> INFORMASI JABATAN</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">Jenis Jabatan</td><td>Struktural</td></tr>
                                <tr><td class="md-view-label">Kelompok Jabatan</td><td>Pelaksana</td></tr>
                                <tr><td class="md-view-label">Lokasi</td><td>Pengadilan (Struktur Baru)</td></tr>
                                <tr><td class="md-view-label">Unit Kerja</td><td>Pengadilan Negeri Yogyakarta - Subbagian Kepegawaian, Organisasi, dan Tata Laksana</td></tr>
                                <tr><td class="md-view-label">Jabatan</td><td>Kasie Perdataan dan Kepustakaan</td></tr>
                                <tr><td class="md-view-label">Pejabat SK</td><td>Ketua Pengadilan Negeri Yogyakarta</td></tr>
                                <tr><td class="md-view-label">Tanggal Pelantikan</td><td>02 Maret 2026</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- B. INFORMASI SK -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-text"></i> INFORMASI SK (Surat Keputusan)</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">Nomor SK</td><td>157/KPT.W13-U/IV/2026</td></tr>
                                <tr><td class="md-view-label">Tanggal SK</td><td>04 April 2026</td></tr>
                                <tr><td class="md-view-label">Pejabat Penanda Tangan</td><td>Ketua Pengadilan Negeri Yogyakarta</td></tr>
                                <tr><td class="md-view-label">TMT SK</td><td>03 April 2026</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- eDoc SK -->
                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-pdf text-danger"></i> eDoc SK Jabatan</div>
                    <div class="mdp-edoc-body">
                        <div class="edoc-viewer-placeholder">
                            <i class="bi bi-file-earmark-pdf text-danger" style="font-size: 3rem;"></i>
                            <div class="mt-2">[Embedded Document Viewer]</div>
                            <div class="text-muted small">Pratinjau file pindai SK Jabatan Struktural</div>
                            <div class="edoc-controls mt-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary" title="Rotasi"><i class="bi bi-arrow-repeat"></i></button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" title="Zoom"><i class="bi bi-zoom-in"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- C. INFORMASI SPMT (Surat Pernyataan Melaksanakan Tugas) -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-check"></i> INFORMASI SPMT (Surat Pernyataan Melaksanakan Tugas)</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">TMT SPMT</td><td>03 April 2026</td></tr>
                                <tr><td class="md-view-label">Nomor SPMT</td><td>157/KPT.W13-U/IV/2026</td></tr>
                                <tr><td class="md-view-label">Tanggal SPMT</td><td>03 April 2026</td></tr>
                                <tr><td class="md-view-label">Pejabat SPMT</td><td>Ketua Pengadilan Negeri Yogyakarta</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- D. INFORMASI SPP (Surat Perintah Pindah) -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-text"></i> INFORMASI SPP (Surat Perintah Pindah)</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">Nomor SPP</td><td>157/SPP.W13-U/IV/2026</td></tr>
                                <tr><td class="md-view-label">Tanggal SPP</td><td>03 April 2026</td></tr>
                                <tr><td class="md-view-label">Pejabat Pemberi SPP</td><td>Ketua Pengadilan Negeri Yogyakarta</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- eDoc SPP -->
                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-pdf text-danger"></i> eDoc SPP</div>
                    <div class="mdp-edoc-body">
                        <div class="edoc-empty"><i class="bi bi-file-earmark-text"></i> <span class="text-danger fst-italic">(Tidak ada edoc)</span></div>
                    </div>
                </div>

                <!-- eDoc SPMT -->
                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-pdf text-danger"></i> eDoc SPMT</div>
                    <div class="mdp-edoc-body">
                        <div class="edoc-empty"><i class="bi bi-file-earmark-text"></i> <span class="text-danger fst-italic">(Tidak ada edoc)</span></div>
                    </div>
                </div>

                <!-- D. INFORMASI TMT (dengan Jenis Mutasi) -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-calendar-event"></i> INFORMASI TMT (Terhitung Mulai Tanggal)</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">Jenis Mutasi</td><td>Mutasi Jabatan Struktural</td></tr>
                                <tr><td class="md-view-label">TMT SK / TMT Jabatan</td><td>03 April 2026</td></tr>
                                <tr><td class="md-view-label">KPPN</td><td>KPPN Yogyakarta</td></tr>
                                <tr><td class="md-view-label">Lokasi Taspen</td><td>Yogyakarta</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- E. INFORMASI PANGKAT SAAT JABATAN -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-award"></i> INFORMASI PANGKAT SAAT JABATAN</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">Pangkat/Golongan</td><td>III/b - Penata Muda Tingkat I</td></tr>
                                <tr><td class="md-view-label">Gaji Pokok</td><td>Rp 2.854.000,00</td></tr>
                                <tr><td class="md-view-label">Masa Kerja</td><td>11 Tahun 08 Bulan</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div><!-- /#jabatan-view -->

        <!-- EDIT -->
        <div id="jabatan-edit" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showJabatanView(0)"><i class="bi bi-eye"></i> Batal</button>
                <button class="mt-btn" onclick="aksiLogJabatan(0)"><i class="bi bi-journal-text"></i> Log Perubahan</button>
                <button class="mt-btn" onclick="simpanJabatanEdit()"><i class="bi bi-save"></i> Simpan Perubahan</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-pencil"></i> Perbarui Jabatan</div>
                </div>

                <!-- A. INFORMASI JABATAN -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-briefcase"></i> INFORMASI JABATAN</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>JENIS JABATAN <span class="required">*</span></label>
                                <select class="jabatan-field" data-field="jenis_jabatan" required>
                                    <option value="" selected>Pilih Jenis Jabatan</option>
                                    <option>Struktural</option>
                                    <option>Fungsional</option>
                                    <option>Pelaksana</option>
                                </select>
                            </div>
                            <div class="af-field">
                                <label>KELOMPOK JABATAN <span class="required">*</span></label>
                                <select class="jabatan-field" data-field="kelompok_jabatan" required>
                                    <option value="" selected>Pilih Kelompok</option>
                                    <option>Eselon I</option>
                                    <option>Eselon II</option>
                                    <option>Eselon III</option>
                                    <option>Eselon IV</option>
                                    <option>Pelaksana</option>
                                </select>
                            </div>
                            <div class="af-field">
                                <label>LOKASI <span class="required">*</span></label>
                                <select class="jabatan-field" data-field="lokasi" required>
                                    <option value="" selected>Pilih Lokasi</option>
                                    <option>Pengadilan (Struktur Baru)</option>
                                    <option>Pengadilan Tinggi</option>
                                    <option>Pengadilan Negeri</option>
                                    <option>Mahkamah Agung</option>
                                </select>
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>UNIT KERJA <span class="required">*</span></label>
                                <input type="text" class="jabatan-field" data-field="unit_kerja" placeholder="Pengadilan Negeri Yogyakarta - Subbagian Kepegawaian, Organisasi, dan Tata Laksana">
                            </div>
                            <div class="af-field">
                                <label>JABATAN <span class="required">*</span></label>
                                <input type="text" class="jabatan-field" data-field="jabatan" placeholder="Kasie Perdataan dan Kepustakaan">
                            </div>
                            <div class="af-field">
                                <label>PEJABAT SK <span class="required">*</span></label>
                                <input type="text" class="jabatan-field" data-field="pejabat_sk" placeholder="Ketua Pengadilan Negeri Yogyakarta">
                            </div>
                            <div class="af-field">
                                <label>TANGGAL PELANTIKAN <span class="required">*</span></label>
                                <input type="date" class="jabatan-field" data-field="tgl_pelantikan">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- B. INFORMASI SK -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-text"></i> INFORMASI SK (Surat Keputusan)</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>NOMOR SK <span class="required">*</span></label>
                                <input type="text" class="jabatan-field" data-field="nomor_sk" placeholder="157/KPT.W13-U/IV/2026">
                            </div>
                            <div class="af-field">
                                <label>TANGGAL SK <span class="required">*</span></label>
                                <input type="date" class="jabatan-field" data-field="tanggal_sk">
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>PEJABAT PENANDA TANGAN <span class="required">*</span></label>
                                <input type="text" class="jabatan-field" data-field="pejabat_penanda" placeholder="Ketua Pengadilan Negeri Yogyakarta">
                            </div>
                            <div class="af-field">
                                <label>TMT SK <span class="required">*</span></label>
                                <input type="date" class="jabatan-field" data-field="tmt_sk">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- eDoc SK Jabatan -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-pdf text-danger"></i> eDoc SK Jabatan</div>
                    <div class="af-field">
                        <label>SK JABATAN (eDoc)</label>
                        <div class="file-edoc-box mt-2">
                            <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-upload"></i></button>
                        </div>
                    </div>
                </div>

                <!-- eDoc SPMT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-pdf text-danger"></i> eDoc SPMT</div>
                    <div class="af-field">
                        <label>SPMT (eDoc)</label>
                        <div class="file-edoc-box mt-2">
                            <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-upload"></i></button>
                        </div>
                    </div>
                </div>

                <!-- eDoc SK Lainnya -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-pdf text-danger"></i> eDoc SK Lainnya</div>
                    <div class="af-field">
                        <label>SK LAINNYA (eDoc)</label>
                        <div class="file-edoc-box mt-2">
                            <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-upload"></i></button>
                        </div>
                    </div>
                </div>

                <!-- C. INFORMASI SPMT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-check"></i> INFORMASI SPMT (Surat Pernyataan Melaksanakan Tugas)</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>TMT SPMT</label>
                                <input type="date" class="jabatan-field" data-field="tmt_spmt">
                            </div>
                            <div class="af-field">
                                <label>NOMOR SPMT</label>
                                <input type="text" class="jabatan-field" data-field="nomor_spmt" placeholder="Nomor SPMT">
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>TANGGAL SPMT</label>
                                <input type="date" class="jabatan-field" data-field="tanggal_spmt">
                            </div>
                            <div class="af-field">
                                <label>PEJABAT SPMT</label>
                                <input type="text" class="jabatan-field" data-field="pejabat_spmt" placeholder="Pejabat SPMT">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- D. INFORMASI TMT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-calendar-event"></i> INFORMASI TMT (Terhitung Mulai Tanggal)</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>JENIS MUTASI <span class="required">*</span></label>
                                <select class="jabatan-field" data-field="jenis_mutasi" required>
                                    <option value="" selected>Pilih Jenis Mutasi</option>
                                    <option>Mutasi Jabatan Struktural</option>
                                    <option>Kenaikan Pangkat</option>
                                    <option>Mutasi Pindah</option>
                                    <option>Promosi</option>
                                    <option>Rotasi</option>
                                </select>
                            </div>
                            <div class="af-field">
                                <label>TMT SK / TMT JABATAN</label>
                                <input type="date" class="jabatan-field" data-field="tmt_jabatan">
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>KPPN</label>
                                <input type="text" class="jabatan-field" data-field="kppn" placeholder="KPPN Yogyakarta">
                            </div>
                            <div class="af-field">
                                <label>LOKASI TASPEN</label>
                                <input type="text" class="jabatan-field" data-field="lokasi_taspen" placeholder="Yogyakarta">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- E. INFORMASI PANGKAT SAAT JABATAN -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-award"></i> INFORMASI PANGKAT SAAT JABATAN</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>PANGKAT/GOLONGAN</label>
                                <input type="text" class="jabatan-field" data-field="pangkat_golongan" placeholder="III/b - Penata Muda Tingkat I">
                            </div>
                            <div class="af-field">
                                <label>GAJI POKOK</label>
                                <input type="text" class="jabatan-field" data-field="gaji_pokok" placeholder="Rp 2.854.000,00">
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>MASA KERJA</label>
                                <input type="text" class="jabatan-field" data-field="masa_kerja" placeholder="11 Tahun 08 Bulan" readonly>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div><!-- /#jabatan-edit -->

        <!-- FORM -->
        <div id="jabatan-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showJabatanList()"><i class="bi bi-arrow-left"></i> Kembali</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-plus"></i> Tambah / Edit Jabatan</div>
                </div>
                <input type="hidden" id="jabatan_id_hidden" value="">

                <!-- A. INFORMASI JABATAN -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-briefcase"></i> INFORMASI JABATAN</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>JENIS JABATAN <span class="required">*</span></label>
                                <select class="jabatan-field" data-field="jenis_jabatan" required>
                                    <option value="" selected>Pilih Jenis Jabatan</option>
                                    <option>Struktural</option>
                                    <option>Fungsional</option>
                                    <option>Pelaksana</option>
                                </select>
                            </div>
                            <div class="af-field">
                                <label>KELOMPOK JABATAN <span class="required">*</span></label>
                                <select class="jabatan-field" data-field="kelompok_jabatan" required>
                                    <option value="" selected>Pilih Kelompok</option>
                                    <option>Eselon I</option>
                                    <option>Eselon II</option>
                                    <option>Eselon III</option>
                                    <option>Eselon IV</option>
                                    <option>Pelaksana</option>
                                </select>
                            </div>
                            <div class="af-field">
                                <label>LOKASI <span class="required">*</span></label>
                                <select class="jabatan-field" data-field="lokasi" required>
                                    <option value="" selected>Pilih Lokasi</option>
                                    <option>Pengadilan (Struktur Baru)</option>
                                    <option>Pengadilan Tinggi</option>
                                    <option>Pengadilan Negeri</option>
                                    <option>Mahkamah Agung</option>
                                </select>
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>UNIT KERJA <span class="required">*</span></label>
                                <input type="text" class="jabatan-field" data-field="unit_kerja" placeholder="Pengadilan Negeri Yogyakarta - Subbagian Kepegawaian, Organisasi, dan Tata Laksana">
                            </div>
                            <div class="af-field">
                                <label>JABATAN <span class="required">*</span></label>
                                <input type="text" class="jabatan-field" data-field="jabatan" placeholder="Kasie Perdataan dan Kepustakaan">
                            </div>
                            <div class="af-field">
                                <label>PEJABAT SK <span class="required">*</span></label>
                                <input type="text" class="jabatan-field" data-field="pejabat_sk" placeholder="Ketua Pengadilan Negeri Yogyakarta">
                            </div>
                            <div class="af-field">
                                <label>TANGGAL PELANTIKAN <span class="required">*</span></label>
                                <input type="date" class="jabatan-field" data-field="tgl_pelantikan">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- B. INFORMASI SK -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-text"></i> INFORMASI SK (Surat Keputusan)</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>NOMOR SK <span class="required">*</span></label>
                                <input type="text" class="jabatan-field" data-field="nomor_sk" placeholder="157/KPT.W13-U/IV/2026">
                            </div>
                            <div class="af-field">
                                <label>TANGGAL SK <span class="required">*</span></label>
                                <input type="date" class="jabatan-field" data-field="tanggal_sk">
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>PEJABAT PENANDA TANGAN <span class="required">*</span></label>
                                <input type="text" class="jabatan-field" data-field="pejabat_penanda" placeholder="Ketua Pengadilan Negeri Yogyakarta">
                            </div>
                            <div class="af-field">
                                <label>TMT SK <span class="required">*</span></label>
                                <input type="date" class="jabatan-field" data-field="tmt_sk">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- eDoc SK Jabatan -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-pdf text-danger"></i> eDoc SK Jabatan</div>
                    <div class="af-field">
                        <label>SK JABATAN (eDoc)</label>
                        <div class="file-edoc-box mt-2">
                            <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-upload"></i></button>
                        </div>
                    </div>
                </div>

                <!-- eDoc SPMT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-pdf text-danger"></i> eDoc SPMT</div>
                    <div class="af-field">
                        <label>SPMT (eDoc)</label>
                        <div class="file-edoc-box mt-2">
                            <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-upload"></i></button>
                        </div>
                    </div>
                </div>

                <!-- eDoc SK Lainnya -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-pdf text-danger"></i> eDoc SK Lainnya</div>
                    <div class="af-field">
                        <label>SK LAINNYA (eDoc)</label>
                        <div class="file-edoc-box mt-2">
                            <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-upload"></i></button>
                        </div>
                    </div>
                </div>

                <!-- C. INFORMASI SPMT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-check"></i> INFORMASI SPMT (Surat Pernyataan Melaksanakan Tugas)</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>TMT SPMT</label>
                                <input type="date" class="jabatan-field" data-field="tmt_spmt">
                            </div>
                            <div class="af-field">
                                <label>NOMOR SPMT</label>
                                <input type="text" class="jabatan-field" data-field="nomor_spmt" placeholder="Nomor SPMT">
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>TANGGAL SPMT</label>
                                <input type="date" class="jabatan-field" data-field="tanggal_spmt">
                            </div>
                            <div class="af-field">
                                <label>PEJABAT SPMT</label>
                                <input type="text" class="jabatan-field" data-field="pejabat_spmt" placeholder="Pejabat SPMT">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- D. INFORMASI TMT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-calendar-event"></i> INFORMASI TMT (Terhitung Mulai Tanggal)</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>JENIS MUTASI <span class="required">*</span></label>
                                <select class="jabatan-field" data-field="jenis_mutasi" required>
                                    <option value="" selected>Pilih Jenis Mutasi</option>
                                    <option>Mutasi Jabatan Struktural</option>
                                    <option>Kenaikan Pangkat</option>
                                    <option>Mutasi Pindah</option>
                                    <option>Promosi</option>
                                    <option>Rotasi</option>
                                </select>
                            </div>
                            <div class="af-field">
                                <label>TMT SK / TMT JABATAN</label>
                                <input type="date" class="jabatan-field" data-field="tmt_jabatan">
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>KPPN</label>
                                <input type="text" class="jabatan-field" data-field="kppn" placeholder="KPPN Yogyakarta">
                            </div>
                            <div class="af-field">
                                <label>LOKASI TASPEN</label>
                                <input type="text" class="jabatan-field" data-field="lokasi_taspen" placeholder="Yogyakarta">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- E. INFORMASI PANGKAT SAAT JABATAN -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-award"></i> INFORMASI PANGKAT SAAT JABATAN</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>PANGKAT/GOLONGAN</label>
                                <input type="text" class="jabatan-field" data-field="pangkat_golongan" placeholder="III/b - Penata Muda Tingkat I">
                            </div>
                            <div class="af-field">
                                <label>GAJI POKOK</label>
                                <input type="text" class="jabatan-field" data-field="gaji_pokok" placeholder="Rp 2.854.000,00">
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>MASA KERJA</label>
                                <input type="text" class="jabatan-field" data-field="masa_kerja" placeholder="11 Tahun 08 Bulan" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanJabatan()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div><!-- /#jabatan-form -->

        <!-- PLH/PLT FORM (per screenshots 53-54) -->
        <div id="jabatan-plh-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showJabatanList()"><i class="bi bi-arrow-left"></i> Kembali</button>
                <button class="mt-btn" onclick="aksiLogJabatan(0)"><i class="bi bi-journal-text"></i> Log Perubahan</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-person-badge"></i> Tambah Jabatan PLH/PLT</div>
                </div>

                <!-- A. INFORMASI JABATAN PLH/PLT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-person-badge"></i> INFORMASI JABATAN PLH/PLT</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>JENIS JABATAN <span class="required">*</span></label>
                                <select class="jabatan-plh-field" data-field="jenis_jabatan_plh" required>
                                    <option value="" selected>Pilih Jenis</option>
                                    <option>PLH (Pelaksana Harian)</option>
                                    <option>PLT (Pelaksana Tugas)</option>
                                </select>
                            </div>
                            <div class="af-field">
                                <label>JABATAN YANG DIPANGKU <span class="required">*</span></label>
                                <input type="text" class="jabatan-plh-field" data-field="jabatan_dipangku" placeholder="Kasie Perdataan dan Kepustakaan" required>
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>PEJABAT YANG DIGANTI <span class="required">*</span></label>
                                <input type="text" class="jabatan-plh-field" data-field="pejabat_diganti" placeholder="Nama pejabat yang diganti" required>
                            </div>
                            <div class="af-field">
                                <label>NIP PEJABAT YANG DIGANTI</label>
                                <input type="text" class="jabatan-plh-field" data-field="nip_pejabat_diganti" placeholder="18 digit NIP" maxlength="18">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- B. INFORMASI TMT PLH/PLT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-calendar-event"></i> INFORMASI TMT PLH/PLT</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>TMT MULAI <span class="required">*</span></label>
                                <input type="date" class="jabatan-plh-field" data-field="tmt_mulai" required>
                            </div>
                            <div class="af-field">
                                <label>TMT SELESAI</label>
                                <input type="date" class="jabatan-plh-field" data-field="tmt_selesai">
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>LAMA MENJABAT (BULAN)</label>
                                <input type="number" class="jabatan-plh-field" data-field="lama_menjabat" placeholder="Otomatis dihitung" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- C. DASAR HUKUM (SK) -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-text"></i> DASAR HUKUM (Surat Keputusan)</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>NOMOR SK <span class="required">*</span></label>
                                <input type="text" class="jabatan-plh-field" data-field="nomor_sk_plh" placeholder="Nomor SK PLH/PLT" required>
                            </div>
                            <div class="af-field">
                                <label>TANGGAL SK <span class="required">*</span></label>
                                <input type="date" class="jabatan-plh-field" data-field="tanggal_sk_plh" required>
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>PEJABAT PENANDA TANGAN <span class="required">*</span></label>
                                <input type="text" class="jabatan-plh-field" data-field="pejabat_penanda_plh" placeholder="Pejabat penanda tangan SK" required>
                            </div>
                            <div class="af-field">
                                <label>TMT SK <span class="required">*</span></label>
                                <input type="date" class="jabatan-plh-field" data-field="tmt_sk_plh" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- eDoc SK PLH/PLT -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-pdf text-danger"></i> eDoc SK PLH/PLT</div>
                    <div class="alamat-card">
                        <div class="af-field">
                            <label>SK PLH/PLT (eDoc)</label>
                            <div class="file-edoc-box mt-2">
                                <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                                <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-upload"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- eDoc SK Pelantikan -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-pdf text-danger"></i> eDoc SK Pelantikan</div>
                    <div class="alamat-card">
                        <div class="af-field">
                            <label>SK PELANTIKAN (eDoc)</label>
                            <div class="file-edoc-box mt-2">
                                <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                                <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-upload"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- eDoc SK Lainnya -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-pdf text-danger"></i> eDoc SK Lainnya</div>
                    <div class="alamat-card">
                        <div class="af-field">
                            <label>SK LAINNYA (eDoc)</label>
                            <div class="file-edoc-box mt-2">
                                <span class="edoc-empty" id="plh_sk_lainnya_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                                <input type="file" id="plh_sk_lainnya_file" style="display:none" onchange="document.getElementById('plh_sk_lainnya_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'">
                                <button type="button" class="edoc-upload" title="Unggah" onclick="document.getElementById('plh_sk_lainnya_file').click()"><i class="bi bi-upload"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanJabatanPLH()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div><!-- /#jabatan-plh-form -->

        <!-- NON MA FORM (per screenshots 55-58) -->
        <div id="jabatan-nonma-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showJabatanList()"><i class="bi bi-arrow-left"></i> Kembali</button>
                <button class="mt-btn" onclick="aksiLogJabatan(0)"><i class="bi bi-journal-text"></i> Log Perubahan</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-building"></i> Tambah / Edit Jabatan Non MA</div>
                </div>
                <input type="hidden" id="jabatan_nonma_id_hidden" value="">

                <!-- A. INFORMASI INSTANSI NON MA -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-building"></i> INFORMASI INSTANSI NON MA</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>JENIS INSTANSI <span class="required">*</span></label>
                                <select class="jabatan-nonma-field" data-field="jenis_instansi" required>
                                    <option value="" selected>Pilih Jenis Instansi</option>
                                    <option>Kementerian/Lembaga</option>
                                    <option>BUMN/BUMD</option>
                                    <option>Lembaga Swasta</option>
                                    <option>Organisasi Internasional</option>
                                    <option>Lainnya</option>
                                </select>
                            </div>
                            <div class="af-field">
                                <label>NAMA INSTANSI <span class="required">*</span></label>
                                <input type="text" class="jabatan-nonma-field" data-field="nama_instansi" placeholder="Kementerian Keuangan / PT. PLN / dll" required>
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>UNIT KERJA / BAGIAN <span class="required">*</span></label>
                                <input type="text" class="jabatan-nonma-field" data-field="unit_kerja_nonma" placeholder="Biro Kepegawaian / Direktorat SDM / dll" required>
                            </div>
                            <div class="af-field">
                                <label>ALAMAT INSTANSI</label>
                                <textarea class="jabatan-nonma-field" data-field="alamat_instansi" rows="2" placeholder="Jl. Jend. Gatot Subroto No. 1, Jakarta Pusat"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- B. INFORMASI JABATAN NON MA -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-person-badge"></i> INFORMASI JABATAN NON MA</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>JABATAN <span class="required">*</span></label>
                                <input type="text" class="jabatan-nonma-field" data-field="jabatan_nonma" placeholder="Kepala Biro / Direktur / Manager SDM" required>
                            </div>
                            <div class="af-field">
                                <label>TINGKAT JABATAN</label>
                                <select class="jabatan-nonma-field" data-field="tingkat_jabatan_nonma">
                                    <option value="">Pilih Tingkat</option>
                                    <option>Eselon I</option>
                                    <option>Eselon II</option>
                                    <option>Eselon III</option>
                                    <option>Eselon IV</option>
                                    <option>Pelaksana</option>
                                    <option>Direktur</option>
                                    <option>Komisaris</option>
                                    <option>Manager</option>
                                    <option>Staf</option>
                                </select>
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>STATUS KEPEGAWAIAN</label>
                                <select class="jabatan-nonma-field" data-field="status_kepegawaian_nonma">
                                    <option value="">Pilih Status</option>
                                    <option>PNS Disetel</option>
                                    <option>PNS Tidak Disetel</option>
                                    <option>Kontrak</option>
                                    <option>Magang</option>
                                    <option>Honorer</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- C. INFORMASI TMT NON MA -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-calendar-event"></i> INFORMASI TMT NON MA</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>TMT MULAI <span class="required">*</span></label>
                                <input type="date" class="jabatan-nonma-field" data-field="tmt_mulai_nonma" required>
                            </div>
                            <div class="af-field">
                                <label>TMT SELESAI</label>
                                <input type="date" class="jabatan-nonma-field" data-field="tmt_selesai_nonma">
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>LAMA MENJABAT (BULAN)</label>
                                <input type="number" class="jabatan-nonma-field" data-field="lama_menjabat_nonma" placeholder="Otomatis dihitung" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- D. DASAR HUKUM / SK NON MA -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-text"></i> DASAR HUKUM / SK PENGANGKATAN</div>
                    <div class="alamat-form-cols">
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>NOMOR SK <span class="required">*</span></label>
                                <input type="text" class="jabatan-nonma-field" data-field="nomor_sk_nonma" placeholder="Nomor SK Pengangkatan" required>
                            </div>
                            <div class="af-field">
                                <label>TANGGAL SK <span class="required">*</span></label>
                                <input type="date" class="jabatan-nonma-field" data-field="tanggal_sk_nonma" required>
                            </div>
                        </div>
                        <div class="alamat-card">
                            <div class="af-field">
                                <label>PEJABAT PENANDA TANGAN <span class="required">*</span></label>
                                <input type="text" class="jabatan-nonma-field" data-field="pejabat_penanda_nonma" placeholder="Menteri / Dirut / Pejabat Berwenang" required>
                            </div>
                            <div class="af-field">
                                <label>TMT SK <span class="required">*</span></label>
                                <input type="date" class="jabatan-nonma-field" data-field="tmt_sk_nonma" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- eDoc SK Pengangkatan -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-pdf text-danger"></i> eDoc SK Pengangkatan</div>
                    <div class="af-field">
                        <label>SK PENGANGKATAN (eDoc)</label>
                        <div class="file-edoc-box mt-2">
                            <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-upload"></i></button>
                        </div>
                    </div>
                </div>

                <!-- eDoc SK Pelepasan -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-pdf text-danger"></i> eDoc SK Pelepasan</div>
                    <div class="af-field">
                        <label>SK PELEPASAN (eDoc)</label>
                        <div class="file-edoc-box mt-2">
                            <span class="edoc-empty" id="nonma_sk_pelepasan_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <input type="file" id="nonma_sk_pelepasan_file" style="display:none" onchange="document.getElementById('nonma_sk_pelepasan_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'">
                            <button type="button" class="edoc-upload" title="Unggah" onclick="document.getElementById('nonma_sk_pelepasan_file').click()"><i class="bi bi-upload"></i></button>
                        </div>
                    </div>
                </div>

                <!-- eDoc SK Lainnya -->
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-pdf text-danger"></i> eDoc SK Lainnya</div>
                    <div class="af-field">
                        <label>SK LAINNYA (eDoc)</label>
                        <div class="file-edoc-box mt-2">
                            <span class="edoc-empty" id="nonma_sk_lainnya_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <input type="file" id="nonma_sk_lainnya_file" style="display:none" onchange="document.getElementById('nonma_sk_lainnya_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'">
                            <button type="button" class="edoc-upload" title="Unggah" onclick="document.getElementById('nonma_sk_lainnya_file').click()"><i class="bi bi-upload"></i></button>
                        </div>
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanJabatanNonMA()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div><!-- /#jabatan-nonma-form -->

    </div>

    <!-- KGB -->
    <div id="tab-kgb" class="module-view d-none">
        <!-- LIST -->
        <div id="kgb-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> KGB</div>
                <div class="dh-right" id="kgb-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah KGB" onclick="resetKgbForm();showKgbForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showKgbList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export" onclick="aksiEkspor('KGB')"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>JENIS KGB</th>
                            <th>TANGGAL SK KGB</th>
                            <th>NOMOR SK KGB</th>
                            <th>NOMOR PERTEK BKN</th>
                            <th>TANGGAL PERTEK BKN</th>
                            <th>MULAI TMT KGB</th>
                            <th>MASA KERJA</th>
                            <th>GOLONGAN RUANG</th>
                            <th>GAJI POKOK</th>
                            <th>PERATURAN</th>
                            <th>BESARAN GAJI</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="kgb-body"></tbody>
                </table>
            </div>
        </div>
        </div><!-- /#kgb-list -->

        <!-- FORM TAMBAH -->
        <div id="kgb-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showKgbList()"><i class="bi bi-arrow-left"></i> Kembali</button>
            </div>
            <div class="module-detail-panel">
                <div class="mdp-toolbar"><div class="mdp-title"><i class="bi bi-plus"></i> Tambah / Edit KGB</div></div>
                <input type="hidden" id="kgb_id_hidden" value="">
                <div class="alamat-form-cols">
                    <div class="alamat-card">
                        <div class="af-field"><label>JENIS KGB <span class="required">*</span></label><select class="kgb-field" data-field="jenis_kgb" required><option value="">Pilih Jenis KGB</option><option>KGB Berkala</option><option>KGB Penyesuaian</option><option>KGB Perpanjangan</option></select></div>
                        <div class="af-field"><label>NOMOR SK KGB <span class="required">*</span></label><input type="text" class="kgb-field" data-field="nomor_sk_kgb" required></div>
                        <div class="af-field"><label>TANGGAL SK KGB <span class="required">*</span></label><input type="date" class="kgb-field" data-field="tanggal_sk_kgb" required></div>
                        <div class="af-field"><label>NOMOR PERTEK BKN <span class="required">*</span></label><input type="text" class="kgb-field" data-field="nomor_pertek_bkn" required></div>
                        <div class="af-field"><label>TANGGAL PERTEK BKN <span class="required">*</span></label><input type="date" class="kgb-field" data-field="tanggal_pertek_bkn" required></div>
                        <div class="af-field"><label>MULAI TMT KGB <span class="required">*</span></label><input type="date" class="kgb-field" data-field="tmt_kgb" required></div>
                        <div class="af-grid cols-2">
                            <div class="af-field"><label>MASA KERJA TAHUN <span class="required">*</span></label><input type="number" class="kgb-field" data-field="masa_kerja_tahun" required></div>
                            <div class="af-field"><label>MASA KERJA BULAN <span class="required">*</span></label><input type="number" class="kgb-field" data-field="masa_kerja_bulan" required></div>
                        </div>
                        <div class="af-grid cols-2">
                            <div class="af-field"><label>GOLONGAN RUANG <span class="required">*</span></label><input type="text" class="kgb-field" data-field="golongan_ruang" placeholder="III/b - Penata Muda Tingkat I"></div>
                            <div class="af-field"><label>GAJI POKOK <span class="required">*</span></label><input type="text" class="kgb-field" data-field="gaji_pokok" placeholder="Rp 2.854.000,00"></div>
                        </div>
                        <div class="af-grid cols-2">
                            <div class="af-field"><label>PERATURAN <span class="required">*</span></label><input type="text" class="kgb-field" data-field="peraturan" placeholder="PP No. 13 Tahun 2017"></div>
                            <div class="af-field"><label>BESARAN GAJI <span class="required">*</span></label><input type="text" class="kgb-field" data-field="besaran_gaji" placeholder="Rp 500.000,00"></div>
                        </div>
                    </div>
                    <div class="alamat-card">
                        <div class="af-field">
                            <label>SK KGB <span class="required">*</span></label>
                            <div class="file-edoc-box"><span class="edoc-empty" id="kgb_sk_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="kgb_sk_file" style="display:none" onchange="document.getElementById('kgb_sk_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('kgb_sk_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                        </div>
                        <div class="af-field">
                            <label>PERTEK BKN <span class="required">*</span></label>
                            <div class="file-edoc-box"><span class="edoc-empty" id="kgb_pertek_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="kgb_pertek_file" style="display:none" onchange="document.getElementById('kgb_pertek_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('kgb_pertek_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                        </div>
                        <div class="af-field">
                            <label>SK LAINNYA <span class="required">*</span></label>
                            <div class="file-edoc-box"><span class="edoc-empty" id="kgb_sk_lainnya_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="kgb_sk_lainnya_file" style="display:none" onchange="document.getElementById('kgb_sk_lainnya_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('kgb_sk_lainnya_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                        </div>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanKgb()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Persetujuan Menjadi Tenaga Teknis -->
    <div id="tab-ppn" class="module-view d-none">
        <!-- LIST -->
        <div id="ppn-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> Persetujuan Menjadi Tenaga Teknis</div>
                <div class="dh-right" id="ppn-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah PPN" onclick="resetPpnForm();showPpnForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showPpnList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export" onclick="aksiEkspor('PPN')"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>JENIS KEPUTUSAN</th>
                            <th>NOMOR SK</th>
                            <th>TANGGAL SK</th>
                            <th>TMT</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="ppn-body"></tbody>
                </table>
            </div>
        </div>
        </div><!-- /#ppn-list -->

        <!-- FORM TAMBAH -->
        <div id="ppn-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showPpnList()"><i class="bi bi-arrow-left"></i> Kembali</button>
            </div>
            <div class="module-detail-panel">
                <div class="mdp-toolbar"><div class="mdp-title"><i class="bi bi-plus"></i> Tambah / Edit Persetujuan Menjadi Tenaga Teknis</div></div>
                <input type="hidden" id="ppn_id_hidden" value="">
                <div class="alamat-form-cols">
                    <div class="alamat-card">
                        <div class="af-field"><label>JENIS KEPUTUSAN <span class="required">*</span></label><select class="ppn-field" data-field="jenis_keputusan" required><option value="">Pilih Jenis Keputusan</option><option>Persetujuan Menjadi Tenaga Teknis</option><option>Penolakan Menjadi Tenaga Teknis</option></select></div>
                        <div class="af-field"><label>NOMOR SK <span class="required">*</span></label><input type="text" class="ppn-field" data-field="nomor_sk" required></div>
                        <div class="af-field"><label>TANGGAL SK <span class="required">*</span></label><input type="date" class="ppn-field" data-field="tanggal_sk" required></div>
                        <div class="af-field"><label>TMT <span class="required">*</span></label><input type="date" class="ppn-field" data-field="tmt" required></div>
                        <div class="af-field"><label>JABATAN PENANDA TANGAN SK <span class="required">*</span></label><input type="text" class="ppn-field" data-field="jabatan_penanda" required></div>
                        <div class="af-field"><label>PERATURAN GAJI <span class="required">*</span></label><select class="ppn-field" data-field="peraturan_gaji" required><option>Peraturan Pemerintah Republik Indonesia Nomor 42 Tahun 2010</option></select></div>
                        <div class="af-field"><label>GAJI POKOK <span class="required">*</span></label><input type="text" class="ppn-field" data-field="gaji_pokok" placeholder="Rp." required></div>
                        <div class="af-grid cols-3">
                            <div class="af-field"><label>PANGKAT/GOLONGAN <span class="required">*</span></label><select class="ppn-field" data-field="pangkat_golongan" required><option>III/b</option></select></div>
                            <div class="af-field"><label>MASA KERJA TAHUN <span class="required">*</span></label><input type="number" class="ppn-field" data-field="masa_kerja_tahun" required></div>
                            <div class="af-field"><label>MASA KERJA BULAN <span class="required">*</span></label><input type="number" class="ppn-field" data-field="masa_kerja_bulan" required></div>
                        </div>
                    </div>
                    <div class="alamat-card">
                        <div class="af-field">
                            <label>SK <span class="required">*</span></label>
                            <div class="file-edoc-box"><span class="edoc-empty" id="ppn_sk_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="ppn_sk_file" style="display:none" onchange="document.getElementById('ppn_sk_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('ppn_sk_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                        </div>
                        <div class="af-field">
                            <label>SK LAINNYA <span class="required">*</span></label>
                            <div class="file-edoc-box"><span class="edoc-empty" id="ppn_sk_lainnya_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="ppn_sk_lainnya_file" style="display:none" onchange="document.getElementById('ppn_sk_lainnya_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('ppn_sk_lainnya_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                        </div>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanPpn()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Pensiun/Berhenti -->
    <div id="tab-pensiun" class="module-view d-none">
        <!-- LIST -->
        <div id="pensiun-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> Pensiun/Berhenti</div>
                <div class="dh-right" id="pensiun-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah Pensiun/Berhenti" onclick="resetPensiunForm();showPensiunForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showPensiunList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export" onclick="aksiEkspor('Pensiun')"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>JENIS</th>
                            <th>NOMOR SK</th>
                            <th>TANGGAL SK</th>
                            <th>TMT</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="pensiun-body"></tbody>
                </table>
            </div>
        </div>
        </div><!-- /#pensiun-list -->

        <!-- FORM TAMBAH -->
        <div id="pensiun-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showPensiunList()"><i class="bi bi-arrow-left"></i> Kembali</button>
            </div>
            <div class="module-detail-panel">
                <div class="mdp-toolbar"><div class="mdp-title"><i class="bi bi-plus"></i> Tambah / Edit Pensiun/Berhenti</div></div>
                <input type="hidden" id="pensiun_id_hidden" value="">
                <div class="alamat-form-cols">
                    <div class="alamat-card">
                        <div class="af-field"><label>JENIS <span class="required">*</span></label><select class="pensiun-field" data-field="jenis" id="pensiun-jenis" required onchange="togglePensiunFields()"><option value="">Pilih Jenis</option><option value="Pensiun">Pensiun</option><option value="Berhenti">Berhenti</option><option value="Meninggal Dunia">Meninggal Dunia</option></select></div>
                        <div class="af-field"><label>NOMOR SK <span class="required">*</span></label><input type="text" class="pensiun-field" data-field="nomor_sk" required></div>
                        <div class="af-field"><label>PEJABAT PENDA TANGAN SK <span class="required">*</span></label><input type="text" class="pensiun-field" data-field="pejabat_penanda_sk" required></div>
                        <div class="af-field"><label>TANGGAL SK <span class="required">*</span></label><input type="date" class="pensiun-field" data-field="tanggal_sk" required></div>
                        <div class="af-field"><label>TMT <span class="required">*</span></label><input type="date" class="pensiun-field" data-field="tmt" required></div>
                        <div class="af-field" id="pensiun-alasan-wrap" style="display:none;"><label>ALASAN <span class="required">*</span></label><textarea class="pensiun-field" data-field="alasan" rows="2"></textarea></div>
                        <div class="af-field" id="pensiun-pejabat-wrap" style="display:none;"><label>PEJABAT PENETAP <span class="required">*</span></label><input type="text" class="pensiun-field" data-field="pejabat_penetap"></div>
                    </div>
                    <div class="alamat-card">
                        <div class="af-field">
                            <label>SK PENSIUN/BERHENTI <span class="required">*</span></label>
                            <div class="file-edoc-box"><span class="edoc-empty" id="pensiun_sk_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="pensiun_sk_file" style="display:none" onchange="document.getElementById('pensiun_sk_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('pensiun_sk_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                        </div>
                        <div class="af-field">
                            <label>SK LAINNYA <span class="required">*</span></label>
                            <div class="file-edoc-box"><span class="edoc-empty" id="pensiun_sk_lainnya_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="pensiun_sk_lainnya_file" style="display:none" onchange="document.getElementById('pensiun_sk_lainnya_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('pensiun_sk_lainnya_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                        </div>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanPensiun()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Penghargaan (ref screenshot 111-113) -->
    <div id="tab-riwayat-penghargaan" class="module-view d-none">
        <!-- LIST -->
        <div id="penghargaan-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> Riwayat Penghargaan</div>
                <div class="dh-right" id="penghargaan-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEM.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn bkn-sync" title="Sinkronisasi Data Dengan BKN" onclick="openPenghargaanSyncModal()">Sinkronisasi Data Dengan BKN</button>
                    <button type="button" class="daftar-btn primary" title="Tambah Penghargaan" onclick="resetPenghargaanForm();showPenghargaanForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showPenghargaanList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export" onclick="aksiEkspor('Penghargaan')"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>NAMA TANDA JASA</th>
                            <th>NAMA PENGHARGAAN</th>
                            <th>JENIS TANDA KEHORMATAN</th>
                            <th>TAHUN</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="penghargaan-body"></tbody>
                </table>
            </div>
        </div>
        </div><!-- /#penghargaan-list -->

        <!-- FORM TAMBAH -->
        <div id="penghargaan-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showPenghargaanList()"><i class="bi bi-arrow-left"></i> Kembali</button>
            </div>
            <div class="module-detail-panel">
                <div class="mdp-toolbar"><div class="mdp-title"><i class="bi bi-plus"></i> <span id="penghargaan-form-title">Tambah Penghargaan</span></div></div>
                <input type="hidden" id="penghargaan_id_hidden" value="">
                <div class="penghargaan-form-cols">
                    <!-- Kartu Kiri: Form Fields -->
                    <div class="ph-card">
                        <div class="ph-card-body">
                            <div class="ph-field">
                                <label>Nama Tanda Jasa <span class="required">*</span></label>
                                <input type="text" class="penghargaan-field" data-field="nama_tanda_jasa" id="ph-nama-tanda-jasa" required placeholder="Nama Tanda Jasa">
                            </div>
                            <div class="ph-field">
                                <label>Nama Penghargaan <span class="required">*</span></label>
                                <input type="text" class="penghargaan-field" data-field="nama_penghargaan" id="ph-nama-penghargaan" required placeholder="Nama Penghargaan">
                            </div>
                            <div class="ph-field">
                                <label>Tahun <span class="required">*</span></label>
                                <input type="number" class="penghargaan-field" data-field="tahun" id="ph-tahun" required placeholder="Tahun" min="1945" max="2100">
                            </div>
                            <div class="ph-field">
                                <label>Negara</label>
                                <input type="text" class="penghargaan-field" data-field="negara" id="ph-negara" placeholder="Negara">
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Kanan: Dokumen -->
                    <div class="ph-card">
                        <div class="ph-card-body">
                            <div class="ph-field">
                                <label>Nomor SK <span class="required">*</span></label>
                                <input type="text" class="penghargaan-field" data-field="nomor_sk" id="ph-nomor-sk" required placeholder="Nomor SK">
                            </div>
                            <div class="ph-field">
                                <label>Tanggal SK <span class="required">*</span></label>
                                <input type="date" class="penghargaan-field" data-field="tanggal_sk" id="ph-tgl-sk" required>
                            </div>
                            <div class="ph-field">
                                <label>Nomor Urut</label>
                                <input type="text" class="penghargaan-field" data-field="nomor_urut" id="ph-nomor-urut" placeholder="Nomor Urut">
                            </div>
                            <div class="ph-field ph-file">
                                <label>Sertifikat <span class="required">*</span></label>
                                <div class="file-edoc-box"><span class="edoc-empty" id="ph_sertifikat_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="ph_sertifikat_file" style="display:none" onchange="document.getElementById('ph_sertifikat_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('ph_sertifikat_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanPenghargaan()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div>

        <!-- Modal Sinkronisasi Penghargaan (ref screenshot 113) -->
        <div class="modal fade" id="modal-penghargaan-sync" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius:8px; border:none;">
                    <div class="modal-header" style="background:linear-gradient(90deg,#1B2F4B 0%,#2C5282 100%); color:#fff; border:none; border-radius:8px 8px 0 0; padding:1rem 1.5rem;">
                        <h5 class="modal-title mb-0"><i class="bi bi-cloud-arrow-up me-2"></i>Sinkronisasi Riwayat Penghargaan dari SIKEP ke SIASN</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding:2rem 1.5rem; text-align:center;">
                        <div style="font-size:4rem; color:#10B981; margin-bottom:1rem;"><i class="bi bi-check-circle-fill"></i></div>
                        <h5 class="fw-bold mb-1" style="color:#1B2F4B;">Sinkronisasi Sukses</h5>
                        <p class="text-muted mb-3">Data penghargaan telah berhasil disinkronkan ke SIASN.</p>
                        <div style="background:#F1F4F5; padding:1rem; border-radius:6px; font-size:0.85rem; color:#374151;">
                            <i class="bi bi-clock me-1"></i> <strong>21 Sep 2026, 03.15 WIB</strong>
                        </div>
                    </div>
                    <div class="modal-footer" style="border:none; padding:1rem 1.5rem; justify-content:center;">
                        <button type="button" class="btn btn-teal" data-bs-dismiss="modal"><i class="bi bi-check me-1"></i> Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Prestasi -->
    <div id="tab-riwayat-prestasi" class="module-view d-none">
        <div id="riwayat-prestasi-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-trophy"></i> RIWAYAT PRESTASI</div>
                <div class="dh-right">SHOWING <strong>0-0</strong> OF <strong>0</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="showRiwayatPrestasiForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th style="width:48px;">NO</th>
                            <th>NAMA PRESTASI</th>
                            <th>PERINGKAT</th>
                            <th>TAHUN</th>
                            <th>KATEGORI</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="7" class="text-center text-muted">Tidak ada data yang ditemukan.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#riwayat-prestasi-list -->

        <div id="riwayat-prestasi-form" class="d-none">
            <div class="alamat-form-cols">
                <div class="alamat-card">
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Nama Prestasi <span class="required">*</span></label>
                            <input type="text" placeholder="Nama Prestasi" data-edit-col="1">
                        </div>
                        <div class="af-field">
                            <label>Peringkat <span class="required">*</span></label>
                            <select required data-edit-col="2">
                                <option value="" selected>Pilih Peringkat</option>
                                <option>Juara 1</option>
                                <option>Juara 2</option>
                                <option>Juara 3</option>
                                <option>Juara 4</option>
                                <option>Juara 5</option>
                            </select>
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Tahun <span class="required">*</span></label>
                            <input type="text" placeholder="Tahun" data-edit-col="3">
                        </div>
                        <div class="af-field">
                            <label>Kategori</label>
                            <select data-edit-col="4">
                                <option value="" selected>Pilih Kategori</option>
                                <option>Olahraga</option>
                                <option>Seni/Budaya</option>
                                <option>Akademik</option>
                                <option>Keaksaraan</option>
                                <option>Lainnya</option>
                            </select>
                        </div>
                    </div>
                    <div class="af-field" style="margin-bottom:0;">
                        <label>Keterangan</label>
                        <textarea rows="2" placeholder="Ketikkan keterangan"></textarea>
                    </div>
                </div>
                <div class="alamat-card">
                    <div class="af-field">
                        <label>Instansi / Penyelenggara</label>
                        <input type="text" placeholder="Instansi / Penyelenggara">
                    </div>
                    <div class="af-field" style="margin-bottom:0;">
                        <label>Sertifikat Prestasi</label>
                        <div class="file-edoc-box">
                            <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" class="btn-simpan-green" onclick="simpanRiwayatPrestasi()"><i class="bi bi-save"></i> Simpan</button>
        </div>
    </div>

    <!-- Riwayat Pengembangan -->
    <div id="tab-riwayat-pengembangan" class="module-view d-none">
        <div id="pengembangan-list">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="resetPengembanganForm();showPengembanganForm()"><i class="bi bi-plus"></i> Tambah</button>
                <button class="mt-btn" onclick="aksiLog('Riwayat Pengembangan')"><i class="bi bi-journal-text"></i> Log</button>
                <button class="mt-btn" onclick="showPengembanganList()"><i class="bi bi-arrow-repeat"></i> Refresh</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-collection"></i> Riwayat Pengembangan Kompetensi</div>
                </div>
                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-collection"></i> Riwayat Pengembangan Kompetensi</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <thead>
                                <tr>
                                    <th style="width:48px;">NO</th>
                                    <th style="width:140px;">JENIS KEGIATAN</th>
                                    <th>URAIAN</th>
                                    <th style="width:90px;">TAHUN</th>
                                    <th style="width:100px;">STATUS</th>
                                    <th style="width:110px;">AKSI</th>
                                </tr>
                            </thead>
                            <tbody id="pengembangan-body"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div id="pengembangan-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showPengembanganList()"><i class="bi bi-arrow-left"></i> Kembali</button>
            </div>
            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-plus"></i> <span id="pengembangan-form-title">Tambah Riwayat Pengembangan Kompetensi</span></div>
                </div>
                <input type="hidden" id="pengembangan_id_hidden" value="">
                <div class="alamat-form-cols">
                    <div class="alamat-card">
                        <div class="af-field">
                            <label>JENIS KEGIATAN <span class="required">*</span></label>
                            <input type="text" class="pengembangan-field" data-field="jenis_kegiatan" id="pengembangan_jenis_kegiatan" placeholder="Contoh: PAK / Diklat / Seminar">
                        </div>
                        <div class="af-field">
                            <label>URAIAN <span class="required">*</span></label>
                            <textarea class="pengembangan-field" data-field="uraian" id="pengembangan_uraian" rows="3" placeholder="Uraian kegiatan"></textarea>
                        </div>
                        <div class="af-field">
                            <label>TAHUN <span class="required">*</span></label>
                            <input type="number" class="pengembangan-field" data-field="tahun" id="pengembangan_tahun" min="1900" max="2100" placeholder="2026">
                        </div>
                    </div>
                    <div class="alamat-card">
                        <div class="af-field">
                            <label>STATUS <span class="required">*</span></label>
                            <select class="pengembangan-field" data-field="status" id="pengembangan_status">
                                <option value="">Pilih Status</option>
                                <option value="Selesai">Selesai</option>
                                <option value="Belum Selesai">Belum Selesai</option>
                            </select>
                        </div>
                        <div class="af-field">
                            <label>Bukti Dokumen</label>
                            <div class="file-edoc-box">
                                <span class="edoc-empty" id="pengembangan_bukti_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                                <input type="file" id="pengembangan_bukti_file" style="display:none" onchange="document.getElementById('pengembangan_bukti_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'">
                                <button type="button" class="edoc-upload" onclick="document.getElementById('pengembangan_bukti_file').click()"><i class="bi bi-folder2-open"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanPengembangan()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Pendidikan (ref screenshot 76-79) -->
    <div id="tab-riwayat-pendidikan" class="module-view d-none">
        <!-- LIST -->
        <div id="pendidikan-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> Riwayat Pendidikan</div>
                <div class="dh-right" id="pendidikan-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn bkn-check" title="Check Data di BKN" onclick="checkDataBKN('Pendidikan')">Check Data di BKN</button>
                    <button type="button" class="daftar-btn bkn-sync" title="Sinkronisasi Data Dengan BKN" onclick="sinkronDataBKN('Pendidikan')">Sinkronisasi Data Dengan BKN</button>
                    <button type="button" class="daftar-btn primary" title="Tambah Pendidikan" onclick="resetPendidikanForm();showPendidikanForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showPendidikanList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export" onclick="aksiEkspor('Pendidikan')"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>TINGKAT PENDIDIKAN</th>
                            <th>NAMA SEKOLAH</th>
                            <th>TAHUN LULUS</th>
                            <th>TANGGAL IJAZAH</th>
                            <th>NOMOR IJAZAH</th>
                            <th>NEGARA</th>
                            <th>SESUAI DATA BKN</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="pendidikan-body"></tbody>
                </table>
            </div>
        </div>
        </div><!-- /#pendidikan-list -->

        <!-- FORM TAMBAH -->
        <div id="pendidikan-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showPendidikanList()"><i class="bi bi-arrow-left"></i> Kembali</button>
            </div>
            <div class="module-detail-panel">
                <div class="mdp-toolbar"><div class="mdp-title"><i class="bi bi-plus"></i> Tambah / Edit Pendidikan</div></div>
                <input type="hidden" id="pendidikan_id_hidden" value="">
                <div class="pendidikan-form-cols">
                    <!-- Kartu Kiri: PENDIDIKAN -->
                    <div class="pf-card">
                        <div class="pf-card-head">PENDIDIKAN</div>
                        <div class="pf-card-body">
                            <div class="pf-field">
                                <label>Flag Pendidikan CPNS/PPPK</label>
                                <div class="pf-input-wrap"><input type="text" class="pendidikan-field" data-field="flag_pendidikan" id="pendidikan-flag" value="Bukan" readonly><button type="button" class="pf-btn-pilih" onclick="(function(){var el=document.getElementById('pendidikan-flag'); el.value=(el.value==='Bukan'?'Ya':'Bukan'); this.textContent=el.value;}).call(this)">Bukan</button></div>
                            </div>
                            <div class="pf-grid pf-grid-2">
                                <div class="pf-field">
                                    <label>Tingkat Pendidikan <span class="required">*</span></label>
                                    <select class="pendidikan-field" data-field="tingkat_pendidikan" id="pendidikan-tingkat" required onchange="togglePendidikanFields()"><option value="">Pilih Tingkat Pendidikan</option><option value="SD">SD</option><option value="SMP">SMP</option><option value="SMA">SMA</option><option value="D1">D1</option><option value="D2">D2</option><option value="D3">D3</option><option value="D4">D4</option><option value="S1">S1</option><option value="S2">S2</option><option value="S3">S3</option></select>
                                </div>
                                <div class="pf-field">
                                    <label>Tahun Lulus <span class="required">*</span></label>
                                    <div class="pf-input-wrap"><select class="pendidikan-field" id="pendidikan-tahun" required><option value="">Pilih Tahun</option></select><button type="button" class="pf-btn-clear">×</button></div>
                                </div>
                                <div class="pf-field">
                                    <label>Negara <span class="required">*</span></label>
                                    <div class="pf-input-wrap"><select class="pendidikan-field" required><option value="Indonesia">Indonesia</option></select><button type="button" class="pf-btn-clear">×</button></div>
                                </div>
                                <div class="pf-field">
                                    <label>Nama Sekolah</label>
                                    <input type="text" class="pendidikan-field" data-field="nama_sekolah" placeholder="Nama sekolah / perguruan tinggi">
                                </div>
                                <div class="pf-field">
                                    <label>Nomor Ijazah</label>
                                    <input type="text" class="pendidikan-field" data-field="nomor_ijazah" placeholder="Nomor ijazah">
                                </div>
                                <div class="pf-field">
                                    <label>Nama Rektor / Kepala Instansi</label>
                                    <input type="text" class="pendidikan-field" data-field="nama_kepala" placeholder="Nama rektor atau kepala instansi">
                                </div>
                                <div class="pf-field">
                                    <label>Tanggal Ijazah</label>
                                    <input type="date" class="pendidikan-field" data-field="tanggal_ijazah">
                                </div>
                                <div class="pf-field pf-file">
                                    <label>Dokumen Ijazah</label>
                                    <div class="file-edoc-box"><span class="edoc-empty" id="pendidikan_ijazah_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="pendidikan_ijazah_file" style="display:none" onchange="document.getElementById('pendidikan_ijazah_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('pendidikan_ijazah_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Kanan: PENCANTUMAN GELAR -->
                    <div class="pf-card">
                        <div class="pf-card-head">PENCANTUMAN GELAR</div>
                        <div class="pf-card-body">
                            <div class="pf-field">
                                <label>Nomor Surat Pencantuman Gelar BKN</label>
                                <input type="text" class="pendidikan-field" placeholder="Nomor surat pencantuman gelar BKN">
                            </div>
                            <div class="pf-field">
                                <label>Tanggal Pencantuman Gelar</label>
                                <input type="date" class="pendidikan-field">
                            </div>
                            <div class="pf-field pf-file">
                                <label>Dokumen Pencantuman Gelar</label>
                                <div class="file-edoc-box"><span class="edoc-empty" id="pendidikan_gelar_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="pendidikan_gelar_file" style="display:none" onchange="document.getElementById('pendidikan_gelar_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('pendidikan_gelar_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanPendidikan()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tugas Belajar (ref screenshot 80-82) -->
    <div id="tab-riwayat-tugas-belajar" class="module-view d-none">
        <!-- LIST -->
        <div id="tugasbelajar-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> Riwayat Tugas Belajar</div>
                <div class="dh-right" id="tugasbelajar-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEM.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn bkn-check" title="Check Data di BKN" onclick="checkDataBKN('Tugas Belajar')">Check Data di BKN</button>
                    <button type="button" class="daftar-btn bkn-sync" title="Sinkronisasi Data Dengan BKN" onclick="sinkronDataBKN('Tugas Belajar')">Sinkronisasi Data Dengan BKN</button>
                    <button type="button" class="daftar-btn primary" title="Tambah Tugas Belajar" onclick="resetTugasBelajarForm();showTugasBelajarForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showTugasBelajarList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export" onclick="aksiEkspor('Tugas Belajar')"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>TIPE</th>
                            <th>TINGKAT PENDIDIKAN</th>
                            <th>NOMOR ST BELAJAR</th>
                            <th>TANGGAL ST BELAJAR</th>
                            <th>STATUS</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="tugasbelajar-body">
                    </tbody>
                </table>
            </div>
        </div>
        </div><!-- /#tugasbelajar-list -->

        <!-- FORM TAMBAH -->
        <div id="tugasbelajar-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showTugasBelajarList()"><i class="bi bi-arrow-left"></i> Kembali</button>
            </div>
            <div class="module-detail-panel">
                <div class="mdp-toolbar"><div class="mdp-title"><i class="bi bi-plus"></i> <span id="tugasbelajar-form-title">Tambah Tugas Belajar</span></div></div>
                <input type="hidden" id="tugasbelajar_id_hidden" value="">
                <div class="tugasbelajar-form-cols">
                    <!-- Kartu Kiri: Form Fields -->
                    <div class="tb-card">
                        <div class="tb-card-body">
                            <div class="tb-field">
                                <label>Tipe <span class="required">*</span></label>
                                <select class="tugasbelajar-field" data-field="tipe" id="tb-tipe" required><option value="">Pilih Tipe</option><option value="Tugas Belajar Biaya Mandiri">Tugas Belajar Biaya Mandiri</option><option value="Tugas Belajar">Tugas Belajar</option><option value="Ujian Dinas Tingkat II">Ujian Dinas Tingkat II</option><option value="Surat Keterangan">Surat Keterangan</option></select>
                            </div>
                            <div class="tb-field">
                                <label>Tanggal Pengajuan</label>
                                <input type="date" class="tugasbelajar-field" data-field="tanggal_pengajuan" id="tb-tgl-pengajuan">
                            </div>
                            <div class="tb-field">
                                <label>Tingkat Pendidikan</label>
                                <select class="tugasbelajar-field" data-field="tingkat_pendidikan" id="tb-tingkat"><option value="">Pilih Tingkat Pendidikan</option><option value="SD">SD</option><option value="SMP">SMP</option><option value="SMA">SMA</option><option value="D1">D1</option><option value="D2">D2</option><option value="D3">D3</option><option value="D4">D4</option><option value="S-1">S-1</option><option value="S-2">S-2</option><option value="S-3">S-3</option></select>
                            </div>
                            <div class="tb-field">
                                <label>Jurusan</label>
                                <input type="text" class="tugasbelajar-field" data-field="jurusan" id="tb-jurusan" placeholder="Pilih/isi jurusan">
                            </div>
                            <div class="tb-field">
                                <label>Perguruan Tinggi</label>
                                <input type="text" class="tugasbelajar-field" data-field="perguruan_tinggi" id="tb-pt" placeholder="Pilih/isi perguruan tinggi">
                            </div>
                            <div class="tb-field">
                                <label>Tanggal Mulai - Tanggal Selesai <span class="required">*</span></label>
                                <div class="tb-daterange">
                                    <input type="date" class="tugasbelajar-field" data-field="tanggal_mulai" id="tb-tgl-mulai" required>
                                    <span>s/d</span>
                                    <input type="date" class="tugasbelajar-field" data-field="tanggal_selesai" id="tb-tgl-selesai" required>
                                </div>
                            </div>
                            <div class="tb-field">
                                <label>Jabatan Penandatangan ST Belajar</label>
                                <input type="text" class="tugasbelajar-field" data-field="jabatan_penandatangan_st" id="tb-jabatan-ttd" placeholder="Pilih/isi jabatan">
                            </div>
                            <div class="tb-field">
                                <label>Nomor ST Belajar <span class="required">*</span></label>
                                <input type="text" class="tugasbelajar-field" data-field="nomor_st_belajar" id="tb-nomor-st" required>
                            </div>
                            <div class="tb-field">
                                <label>Status</label>
                                <select class="tugasbelajar-field" data-field="status" id="tb-status"><option value="">Pilih Status</option><option value="Lulus">Lulus</option><option value="Belum Lulus">Belum Lulus</option><option value="Berhenti">Berhenti</option><option value="Proses">Proses</option></select>
                            </div>
                            <div class="tb-field">
                                <label>Tanggal ST Belajar <span class="required">*</span></label>
                                <div class="tb-input-wrap"><input type="date" class="tugasbelajar-field" data-field="tanggal_st_belajar" id="tb-tgl-st" required></div>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Kanan: Dokumen -->
                    <div class="tb-card">
                        <div class="tb-card-body">
                            <div class="tb-field tb-file">
                                <label>Dokumen ST Belajar</label>
                                <div class="file-edoc-box"><span class="edoc-empty" id="tb_st_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="tb_st_file" style="display:none" onchange="document.getElementById('tb_st_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('tb_st_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                            </div>
                            <div class="tb-field tb-file">
                                <label>Dokumen Makalah <span style="color:#DC2626;">* Untuk usulan Penyesuaian ijazah/Ujian Dinas</span></label>
                                <div class="file-edoc-box"><span class="edoc-empty" id="tb_makalah_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="tb_makalah_file" style="display:none" onchange="document.getElementById('tb_makalah_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('tb_makalah_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanTugasBelajar()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Pelatihan (ref screenshot 86-88) -->
    <div id="tab-riwayat-pelatihan" class="module-view d-none">
        <!-- LIST -->
        <div id="pelatihan-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> Riwayat Pelatihan</div>
                <div class="dh-right" id="pelatihan-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEM.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn bkn-sync" title="Sinkronisasi Data Dengan BKN" onclick="openPelatihanSyncModal()">Sinkronisasi Data Dengan BKN</button>
                    <button type="button" class="daftar-btn primary" title="Tambah Pelatihan" onclick="resetPelatihanForm();showPelatihanForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showPelatihanList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export" onclick="aksiEkspor('Pelatihan')"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>JALUR PELATIHAN</th>
                            <th>NAMA PELATIHAN</th>
                            <th>INSTITUSI PENYELENGGARA</th>
                            <th>NOMOR SERTIFIKAT</th>
                            <th>TANGGAL SERTIFIKAT</th>
                            <th>SESUAI DATA BKN</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="pelatihan-body"></tbody>
                </table>
            </div>
        </div>
        </div><!-- /#pelatihan-list -->

        <!-- FORM TAMBAH -->
        <div id="pelatihan-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showPelatihanList()"><i class="bi bi-arrow-left"></i> Kembali</button>
            </div>
            <div class="module-detail-panel">
                <div class="mdp-toolbar"><div class="mdp-title"><i class="bi bi-plus"></i> <span id="pelatihan-form-title">Tambah Pelatihan</span></div></div>
                <input type="hidden" id="pelatihan_id_hidden" value="">
                <div class="pelatihan-form-cols">
                    <!-- Kartu Kiri: Form Fields -->
                    <div class="pl-card">
                        <div class="pl-card-body">
                            <div class="pl-field">
                                <label>Jalur Pelatihan <span class="required">*</span></label>
                                <select class="pelatihan-field" data-field="jalur_pelatihan" id="pl-jalur" required><option value="">Pilih Jalur Pelatihan</option><option value="Pelatihan Struktural Kepemimpinan">Pelatihan Struktural Kepemimpinan</option><option value="Pelatihan Fungsional">Pelatihan Fungsional</option><option value="Pelatihan Teknis">Pelatihan Teknis</option><option value="Pelatihan Lainnya">Pelatihan Lainnya</option></select>
                            </div>
                            <div class="pl-field">
                                <label>Nama Pelatihan <span class="required">*</span></label>
                                <input type="text" class="pelatihan-field" data-field="nama_pelatihan" id="pl-nama" required placeholder="Nama pelatihan">
                            </div>
                            <div class="pl-field">
                                <label>Instansi Penyelenggara <span class="required">*</span></label>
                                <input type="text" class="pelatihan-field" data-field="instansi_penyelenggara" id="pl-instansi" required placeholder="Instansi penyelenggara">
                            </div>
                            <div class="pl-field">
                                <label>Nomor Sertifikat <span class="required">*</span></label>
                                <input type="text" class="pelatihan-field" data-field="nomor_sertifikat" id="pl-nomor-sertifikat" required placeholder="Nomor sertifikat">
                            </div>
                            <div class="pl-field">
                                <label>Tanggal Sertifikat <span class="required">*</span></label>
                                <input type="date" class="pelatihan-field" data-field="tanggal_sertifikat" id="pl-tgl-sertifikat" required>
                            </div>
                            <div class="pl-field">
                                <label>Jumlah Jam</label>
                                <input type="number" class="pelatihan-field" data-field="jumlah_jam" id="pl-jumlah-jam" placeholder="Jumlah jam">
                            </div>
                            <div class="pl-field">
                                <label>Tahun Pelatihan</label>
                                <input type="number" class="pelatihan-field" data-field="tahun_pelatihan" id="pl-tahun" placeholder="Tahun">
                            </div>
                            <div class="pl-field">
                                <label>Tempat Pelaksanaan</label>
                                <input type="text" class="pelatihan-field" data-field="tempat_pelaksanaan" id="pl-tempat" placeholder="Tempat pelaksanaan">
                            </div>
                            <div class="pl-field">
                                <label>Biaya</label>
                                <input type="text" class="pelatihan-field" data-field="biaya" id="pl-biaya" placeholder="Biaya (Rp)">
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Kanan: Dokumen -->
                    <div class="pl-card">
                        <div class="pl-card-body">
                            <div class="pl-field pl-file">
                                <label>Dokumen Sertifikat <span class="required">*</span></label>
                                <div class="file-edoc-box"><span class="edoc-empty" id="pl_sertifikat_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="pl_sertifikat_file" style="display:none" onchange="document.getElementById('pl_sertifikat_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('pl_sertifikat_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                            </div>
                            <div class="pl-field pl-file">
                                <label>Dokumen Surat Tugas</label>
                                <div class="file-edoc-box"><span class="edoc-empty" id="pl_stugas_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="pl_stugas_file" style="display:none" onchange="document.getElementById('pl_stugas_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('pl_stugas_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                            </div>
                            <div class="pl-field pl-file">
                                <label>Dokumen Lainnya</label>
                                <div class="file-edoc-box"><span class="edoc-empty" id="pl_lainnya_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="pl_lainnya_file" style="display:none" onchange="document.getElementById('pl_lainnya_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('pl_lainnya_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanPelatihan()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div>

        <!-- Modal Sinkronisasi Pelatihan (ref screenshot 87) -->
        <div class="modal fade" id="modal-pelatihan-sync" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius:8px; border:none;">
                    <div class="modal-header" style="background:linear-gradient(90deg,#1B2F4B 0%,#2C5282 100%); color:#fff; border:none; border-radius:8px 8px 0 0; padding:1rem 1.5rem;">
                        <h5 class="modal-title mb-0"><i class="bi bi-cloud-arrow-up me-2"></i>Sinkronisasi Riwayat Pelatihan dari SIKEP ke SIASN</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding:2rem 1.5rem; text-align:center;">
                        <div style="font-size:4rem; color:#10B981; margin-bottom:1rem;"><i class="bi bi-check-circle-fill"></i></div>
                        <h5 class="fw-bold mb-1" style="color:#1B2F4B;">Sinkronisasi Sukses</h5>
                        <p class="text-muted mb-3">Data pelatihan telah berhasil disinkronkan ke SIASN.</p>
                        <div style="background:#F1F4F5; padding:1rem; border-radius:6px; font-size:0.85rem; color:#374151;">
                            <i class="bi bi-clock me-1"></i> <strong>17 Sep 2026, 15.20 WIB</strong>
                        </div>
                    </div>
                    <div class="modal-footer" style="border:none; padding:1rem 1.5rem; justify-content:center;">
                        <button type="button" class="btn btn-teal" data-bs-dismiss="modal"><i class="bi bi-check me-1"></i> Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sertifikasi (ref screenshot 89-90) -->
    <div id="tab-riwayat-sertifikasi" class="module-view d-none">
        <!-- LIST -->
        <div id="sertifikasi-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> Riwayat Sertifikasi</div>
                <div class="dh-right" id="sertifikasi-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEM.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn bkn-sync" title="Sinkronisasi Data Dengan BKN" onclick="openSertifikasiSyncModal()">Sinkronisasi Data Dengan BKN</button>
                    <button type="button" class="daftar-btn primary" title="Tambah Sertifikasi" onclick="resetSertifikasiForm();showSertifikasiForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showSertifikasiList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export" onclick="aksiEkspor('Sertifikasi')"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>JENIS SERTIFIKASI</th>
                            <th>NAMA SERTIFIKASI</th>
                            <th>INSTITUSI PENYELENGGARA</th>
                            <th>NOMOR SERTIFIKAT</th>
                            <th>TANGGAL SERTIFIKAT</th>
                            <th>MASA BERLAKU</th>
                            <th>SESUAI DATA BKN</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="sertifikasi-body"></tbody>
                </table>
            </div>
        </div>
        </div><!-- /#sertifikasi-list -->

        <!-- FORM TAMBAH -->
        <div id="sertifikasi-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showSertifikasiList()"><i class="bi bi-arrow-left"></i> Kembali</button>
            </div>
            <div class="module-detail-panel">
                <div class="mdp-toolbar"><div class="mdp-title"><i class="bi bi-plus"></i> <span id="sertifikasi-form-title">Tambah Sertifikasi</span></div></div>
                <input type="hidden" id="sertifikasi_id_hidden" value="">
                <div class="sertifikasi-form-cols">
                    <!-- Kartu Kiri: Form Fields -->
                    <div class="sr-card">
                        <div class="sr-card-body">
                            <div class="sr-field">
                                <label>Jenis Sertifikasi <span class="required">*</span></label>
                                <select class="sertifikasi-field" data-field="jenis_sertifikasi" id="sr-jenis" required><option value="">Pilih Jenis Sertifikasi</option><option value="Sertifikasi Keahlian">Sertifikasi Keahlian</option><option value="Sertifikasi Profesi">Sertifikasi Profesi</option><option value="Sertifikasi Kompetensi">Sertifikasi Kompetensi</option><option value="Sertifikasi Lainnya">Sertifikasi Lainnya</option></select>
                            </div>
                            <div class="sr-field">
                                <label>Nama Sertifikasi <span class="required">*</span></label>
                                <input type="text" class="sertifikasi-field" data-field="nama_sertifikasi" id="sr-nama" required placeholder="Nama sertifikasi">
                            </div>
                            <div class="sr-field">
                                <label>Instansi Penyelenggara <span class="required">*</span></label>
                                <input type="text" class="sertifikasi-field" data-field="instansi_penyelenggara" id="sr-instansi" required placeholder="Instansi penyelenggara">
                            </div>
                            <div class="sr-field">
                                <label>Nomor Sertifikat <span class="required">*</span></label>
                                <input type="text" class="sertifikasi-field" data-field="nomor_sertifikat" id="sr-nomor" required placeholder="Nomor sertifikat">
                            </div>
                            <div class="sr-field">
                                <label>Tanggal Sertifikat <span class="required">*</span></label>
                                <input type="date" class="sertifikasi-field" data-field="tanggal_sertifikat" id="sr-tgl-sertifikat" required>
                            </div>
                            <div class="sr-field">
                                <label>Masa Berlaku (Tahun) <span class="required">*</span></label>
                                <input type="number" class="sertifikasi-field" data-field="masa_berlaku_tahun" id="sr-masa-berlaku" required placeholder="5" min="1" max="20">
                            </div>
                            <div class="sr-field">
                                <label>Tanggal Berakhir <span class="required">*</span></label>
                                <input type="date" class="sertifikasi-field" data-field="tanggal_berakhir" id="sr-tgl-berakhir" required>
                            </div>
                            <div class="sr-field">
                                <label>Level/Kualifikasi</label>
                                <select class="sertifikasi-field" data-field="level_kualifikasi" id="sr-level"><option value="">Pilih Level</option><option value="Ahli Muda">Ahli Muda</option><option value="Ahli Madya">Ahli Madya</option><option value="Ahli Utama">Ahli Utama</option></select>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Kanan: Dokumen -->
                    <div class="sr-card">
                        <div class="sr-card-body">
                            <div class="sr-field sr-file">
                                <label>Dokumen Sertifikat <span class="required">*</span></label>
                                <div class="file-edoc-box"><span class="edoc-empty" id="sr_sertifikat_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="sr_sertifikat_file" style="display:none" onchange="document.getElementById('sr_sertifikat_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('sr_sertifikat_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                            </div>
                            <div class="sr-field sr-file">
                                <label>Dokumen Kartu Sertifikasi</label>
                                <div class="file-edoc-box"><span class="edoc-empty" id="sr_kartu_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="sr_kartu_file" style="display:none" onchange="document.getElementById('sr_kartu_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('sr_kartu_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanSertifikasi()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div>

        <!-- Modal Sinkronisasi Sertifikasi (ref screenshot 90) -->
        <div class="modal fade" id="modal-sertifikasi-sync" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius:8px; border:none;">
                    <div class="modal-header" style="background:linear-gradient(90deg,#1B2F4B 0%,#2C5282 100%); color:#fff; border:none; border-radius:8px 8px 0 0; padding:1rem 1.5rem;">
                        <h5 class="modal-title mb-0"><i class="bi bi-cloud-arrow-up me-2"></i>Sinkronisasi Riwayat Sertifikasi dari SIKEP ke SIASN</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding:2rem 1.5rem; text-align:center;">
                        <div style="font-size:4rem; color:#10B981; margin-bottom:1rem;"><i class="bi bi-check-circle-fill"></i></div>
                        <h5 class="fw-bold mb-1" style="color:#1B2F4B;">Sinkronisasi Sukses</h5>
                        <p class="text-muted mb-3">Data sertifikasi telah berhasil disinkronkan ke SIASN.</p>
                        <div style="background:#F1F4F5; padding:1rem; border-radius:6px; font-size:0.85rem; color:#374151;">
                            <i class="bi bi-clock me-1"></i> <strong>17 Sep 2026, 15.25 WIB</strong>
                        </div>
                    </div>
                    <div class="modal-footer" style="border:none; padding:1rem 1.5rem; justify-content:center;">
                        <button type="button" class="btn btn-teal" data-bs-dismiss="modal"><i class="bi bi-check me-1"></i> Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SKP / Penilaian (ref screenshot 98-99) -->
    <div id="tab-riwayat-skp" class="module-view d-none">
        <!-- LIST -->
        <div id="skp-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> RIWAYAT SKP</div>
                <div class="dh-right" id="skp-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn bkn-sync" title="Sinkronisasi Data Penilaian Periodik dengan E-KINERJA" onclick="openSkpSyncModal()">Sinkronisasi Data Penilaian Periodik dengan E-KINERJA</button>
                    <button type="button" class="daftar-btn primary" title="Tambah SKP" onclick="resetSkpForm();showSkpForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showSkpList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export" onclick="aksiEkspor('SKP')"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>TAHUN SKP</th>
                            <th>PREDIKAT / NILAI KINERJA PEGAWAI</th>
                            <th>PEJABAT PENILAI</th>
                            <th>PENILAIAN PERIODIK</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="skp-body"></tbody>
                </table>
            </div>
        </div>
        </div><!-- /#skp-list -->

        <!-- FORM TAMBAH -->
        <div id="skp-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showSkpList()"><i class="bi bi-arrow-left"></i> Kembali</button>
            </div>
            <div class="module-detail-panel">
                <div class="mdp-toolbar"><div class="mdp-title"><i class="bi bi-plus"></i> <span id="skp-form-title">Tambah SKP</span></div></div>
                <input type="hidden" id="skp_id_hidden" value="">
                <div class="skp-form-cols">
                    <!-- Kartu Kiri: Form Fields -->
                    <div class="skp-card">
                        <div class="skp-card-body">
                            <div class="skp-field">
                                <label>Tahun SKP <span class="required">*</span></label>
                                <select class="skp-field skp-input" data-field="tahun_skp" id="skp-tahun" required><option value="">Pilih Tahun</option></select>
                            </div>
                            <div class="skp-field">
                                <label>Predikat <span class="required">*</span></label>
                                <select class="skp-field skp-input" data-field="predikat" id="skp-predikat" required><option value="">Pilih Predikat</option><option value="SB">SB (Sangat Baik)</option><option value="B">B (Baik)</option><option value="C">C (Cukup)</option><option value="K">K (Kurang)</option></select>
                            </div>
                            <div class="skp-field">
                                <label>Nilai Kinerja <span class="required">*</span></label>
                                <input type="number" class="skp-field skp-input" data-field="nilai_kinerja" id="skp-nilai" required placeholder="0.00" step="0.01" min="0" max="100">
                            </div>
                            <div class="skp-field">
                                <label>Pejabat Penilai <span class="required">*</span></label>
                                <input type="text" class="skp-field skp-input" data-field="pejabat_penilai" id="skp-pejabat-penilai" required placeholder="Nama pejabat penilai">
                            </div>
                            <div class="skp-field">
                                <label>NIP Pejabat Penilai</label>
                                <input type="text" class="skp-field skp-input" data-field="nip_pejabat_penilai" id="skp-nip-penilai" placeholder="NIP pejabat penilai">
                            </div>
                            <div class="skp-field">
                                <label>Jabatan Pejabat Penilai</label>
                                <input type="text" class="skp-field skp-input" data-field="jabatan_pejabat_penilai" id="skp-jabatan-penilai" placeholder="Jabatan pejabat penilai">
                            </div>
                            <div class="skp-field">
                                <label>Pejabat Atasan Penilai</label>
                                <input type="text" class="skp-field skp-input" data-field="pejabat_atasan_penilai" id="skp-pejabat-atasan" placeholder="Nama pejabat atasan penilai">
                            </div>
                            <div class="skp-field">
                                <label>Periode Penilaian <span class="required">*</span></label>
                                <div class="skp-daterange">
                                    <input type="date" class="skp-field skp-input" data-field="periode_mulai" id="skp-periode-mulai" required>
                                    <span>s/d</span>
                                    <input type="date" class="skp-field skp-input" data-field="periode_selesai" id="skp-periode-selesai" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Kanan: Dokumen -->
                    <div class="skp-card">
                        <div class="skp-card-body">
                            <div class="skp-field skp-file">
                                <label>Dokumen SKP <span class="required">*</span></label>
                                <div class="file-edoc-box"><span class="edoc-empty" id="skp_dok_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="skp_dok_file" style="display:none" onchange="document.getElementById('skp_dok_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('skp_dok_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                            </div>
                            <div class="skp-field skp-file">
                                <label>Dokumen Penilaian Periodik</label>
                                <div class="file-edoc-box"><span class="edoc-empty" id="skp_periodik_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="skp_periodik_file" style="display:none" onchange="document.getElementById('skp_periodik_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('skp_periodik_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanSkp()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div>

        <!-- Modal Sinkronisasi SKP (ref screenshot 99) -->
        <div class="modal fade" id="modal-skp-sync" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius:8px; border:none;">
                    <div class="modal-header" style="background:linear-gradient(90deg,#1B2F4B 0%,#2C5282 100%); color:#fff; border:none; border-radius:8px 8px 0 0; padding:1rem 1.5rem;">
                        <h5 class="modal-title mb-0"><i class="bi bi-cloud-arrow-up me-2"></i>Sinkronisasi Data Penilaian Periodik dari E-KINERJA</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding:2rem 1.5rem; text-align:center;">
                        <div style="font-size:4rem; color:#10B981; margin-bottom:1rem;"><i class="bi bi-check-circle-fill"></i></div>
                        <h5 class="fw-bold mb-1" style="color:#1B2F4B;">Sinkronisasi Sukses</h5>
                        <p class="text-muted mb-3">Data penilaian periodik telah berhasil disinkronkan dari E-KINERJA.</p>
                        <div style="background:#F1F4F5; padding:1rem; border-radius:6px; font-size:0.85rem; color:#374151;">
                            <i class="bi bi-clock me-1"></i> <strong>21 Sep 2026, 03.10 WIB</strong>
                        </div>
                    </div>
                    <div class="modal-footer" style="border:none; padding:1rem 1.5rem; justify-content:center;">
                        <button type="button" class="btn btn-teal" data-bs-dismiss="modal"><i class="bi bi-check me-1"></i> Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- IHKP / LHKPN-LHKASN (ref screenshot 134-135) -->
    <div id="tab-ihkp" class="module-view d-none">
        <!-- LIST -->
        <div id="ihkp-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> RIWAYAT LHKPN/LHKASN</div>
                <div class="dh-right" id="ihkp-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah Riwayat LHKPN/LHKASN" onclick="resetIhkpForm();showIhkpForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showIhkpList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export" onclick="aksiEkspor('IHKP')"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>TAHUN</th>
                            <th>STATUS PELAPORAN</th>
                            <th>TANGGAL KIRIM LAPORAN</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="ihkp-body"></tbody>
                </table>
            </div>
        </div>
        </div><!-- /#ihkp-list -->

        <!-- FORM TAMBAH -->
        <div id="ihkp-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showIhkpList()"><i class="bi bi-arrow-left"></i> Kembali</button>
            </div>
            <div class="module-detail-panel">
                <div class="mdp-toolbar"><div class="mdp-title"><i class="bi bi-plus"></i> <span id="ihkp-form-title">Tambah Riwayat LHKPN/LHKASN</span></div></div>
                <input type="hidden" id="ihkp_id_hidden" value="">
                <div class="ihkp-form-cols">
                    <!-- Kartu Kiri: Form Fields -->
                    <div class="ihkp-card">
                        <div class="ihkp-card-body">
                            <div class="ihkp-field">
                                <label>Tahun <span class="required">*</span></label>
                                <select class="ihkp-field ihkp-input" data-field="tahun" id="ihkp-tahun" required><option value="">Pilih Tahun</option></select>
                            </div>
                            <div class="ihkp-field">
                                <label>Status Pelaporan <span class="required">*</span></label>
                                <select class="ihkp-field ihkp-input" data-field="status_pelaporan" id="ihkp-status-pelaporan" required><option value="">Pilih Status Pelaporan</option><option value="Sudah Lapor - Tepat">Sudah Lapor - Tepat</option><option value="Terverifikasi Lengkap">Terverifikasi Lengkap</option><option value="Belum Lapor">Belum Lapor</option></select>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Kanan: Dokumen -->
                    <div class="ihkp-card">
                        <div class="ihkp-card-body">
                            <div class="ihkp-field">
                                <label>Tanggal Kirim Laporan <span class="required">*</span></label>
                                <input type="date" class="ihkp-field ihkp-input" data-field="tanggal_kirim_laporan" id="ihkp-tgl-kirim" required>
                            </div>
                            <div class="ihkp-field ihkp-file">
                                <label>Dokumen LHKPN/LHKASN <span class="required">*</span></label>
                                <div class="file-edoc-box"><span class="edoc-empty" id="ihkp_dok_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="ihkp_dok_file" style="display:none" onchange="document.getElementById('ihkp_dok_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('ihkp_dok_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanIhkp()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Cuti / Ijin (ref screenshot 137-139) -->
    <div id="tab-cuti-ijin" class="module-view d-none">
        <!-- LIST -->
        <div id="cuti-ijin-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> Riwayat Cuti/Ijin</div>
                <div class="dh-right" id="cuti-ijin-count">SHOWING <strong>0</strong> OF <strong>0</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah Cuti/Ijin" onclick="resetCutiIjinForm();showCutiIjinForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh" onclick="showCutiIjinList()"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export" onclick="aksiEkspor('CutiIjin')"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>JENIS CUTI/IJIN</th>
                            <th>TANGGAL MULAI - SELESAI</th>
                            <th>JUMLAH HARI</th>
                            <th>ALASAN</th>
                            <th>NOMOR SK</th>
                            <th>TANGGAL SK</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="cuti-ijin-body"></tbody>
                </table>
            </div>
        </div>
        </div><!-- /#cuti-ijin-list -->

        <!-- FORM TAMBAH -->
        <div id="cuti-ijin-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showCutiIjinList()"><i class="bi bi-arrow-left"></i> Kembali</button>
            </div>
            <div class="module-detail-panel">
                <div class="mdp-toolbar"><div class="mdp-title"><i class="bi bi-plus"></i> <span id="cuti-ijin-form-title">Tambah Cuti/Ijin</span></div></div>
                <input type="hidden" id="cuti_ijin_id_hidden" value="">
                <div class="cuti-ijin-form-cols">
                    <!-- Kartu Kiri: Form Fields -->
                    <div class="ci-card">
                        <div class="ci-card-body">
                            <div class="ci-field">
                                <label>Jenis Cuti/Ijin <span class="required">*</span></label>
                                <select class="cuti-ijin-field" data-field="jenis_cuti_ijin" id="ci-jenis" required><option value="">Pilih Jenis Cuti/Ijin</option><option value="Cuti Tahunan">Cuti Tahunan</option><option value="Cuti Sakit">Cuti Sakit</option><option value="Cuti Melahirkan">Cuti Melahirkan</option><option value="Cuti Alasan Penting">Cuti Alasan Penting</option><option value="Cuti Di Luar Tanggungan Negara">Cuti Di Luar Tanggungan Negara</option><option value="Ijin Belajar">Ijin Belajar</option><option value="Ijin Lainnya">Ijin Lainnya</option></select>
                            </div>
                            <div class="ci-field">
                                <label>Tanggal Mulai <span class="required">*</span></label>
                                <input type="date" class="cuti-ijin-field" data-field="tanggal_mulai" id="ci-tgl-mulai" required>
                            </div>
                            <div class="ci-field">
                                <label>Tanggal Selesai <span class="required">*</span></label>
                                <input type="date" class="cuti-ijin-field" data-field="tanggal_selesai" id="ci-tgl-selesai" required>
                            </div>
                            <div class="ci-field">
                                <label>Jumlah Hari <span class="required">*</span></label>
                                <input type="number" class="cuti-ijin-field" data-field="jumlah_hari" id="ci-jumlah-hari" required placeholder="Jumlah hari" min="1">
                            </div>
                            <div class="ci-field">
                                <label>Alasan <span class="required">*</span></label>
                                <textarea class="cuti-ijin-field" data-field="alasan" id="ci-alasan" required placeholder="Alasan cuti/ijin" rows="3"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Kanan: Dokumen -->
                    <div class="ci-card">
                        <div class="ci-card-body">
                            <div class="ci-field">
                                <label>Nomor SK <span class="required">*</span></label>
                                <input type="text" class="cuti-ijin-field" data-field="nomor_sk" id="ci-nomor-sk" required placeholder="Nomor SK">
                            </div>
                            <div class="ci-field">
                                <label>Tanggal SK <span class="required">*</span></label>
                                <input type="date" class="cuti-ijin-field" data-field="tanggal_sk" id="ci-tgl-sk" required>
                            </div>
                            <div class="ci-field ci-file">
                                <label>Dokumen SK <span class="required">*</span></label>
                                <div class="file-edoc-box"><span class="edoc-empty" id="ci_sk_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="ci_sk_file" style="display:none" onchange="document.getElementById('ci_sk_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('ci_sk_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                            </div>
                            <div class="ci-field ci-file">
                                <label>Dokumen Pendukung</label>
                                <div class="file-edoc-box"><span class="edoc-empty" id="ci_pendukung_label"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span><input type="file" id="ci_pendukung_file" style="display:none" onchange="document.getElementById('ci_pendukung_label').textContent=this.files[0]?this.files[0].name:'(Tidak ada edoc)'"><button type="button" class="edoc-upload" onclick="document.getElementById('ci_pendukung_file').click()"><i class="bi bi-folder2-open"></i></button></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                    <button type="button" class="btn-simpan-green" onclick="simpanCutiIjin()"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Collapsible forms -->
    <div class="collapse" id="collapse-biodata">
        <div class="form-card mb-4">
            <div class="form-card-header">
                <div>
                    <div class="fch-title"><i class="bi bi-person-lines-fill"></i> Tambah Biodata</div>
                    <div class="fch-sub">Lengkapi data pokok di bawah. Kolom bertanda * wajib diisi.</div>
                </div>
            </div>
            <div class="form-card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="field-underline"><label>Nama Lengkap <span class="required">*</span></label>
                            <input placeholder="Nama sesuai identitas"><div class="ferror">Nama lengkap tidak boleh kosong.</div>
                        </div>
                        <div class="field-underline"><label>Tempat, Tanggal Lahir <span class="required">*</span></label>
                            <input placeholder="mis. Jakarta, 05/01/1985"><div class="ferror">Tempat dan tanggal lahir tidak boleh kosong.</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-underline"><label>Agama <span class="required">*</span></label>
                            <select required>
                                <option value="">-- Pilih --</option>
                                <option>Islam</option><option>Kristen</option><option>Katolik</option>
                                <option>Hindu</option><option>Buddha</option>
                            </select><div class="ferror">Agama tidak boleh kosong.</div>
                        </div>
                        <div class="field-underline"><label>Pendidikan Terakhir</label>
                            <select>
                                <option value="">-- Pilih --</option>
                                <option>S1</option><option>S2</option><option>S3</option><option>D4</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-footer">
                <button class="btn-cancel" data-bs-toggle="collapse" data-bs-target="#collapse-biodata">Batal</button>
                <button class="btn-teal" onclick="simpanUmum(this,'collapse-biodata')">
                    <i class="bi bi-save"></i> Simpan
                </button>
            </div>
        </div>
    </div>

    <div class="collapse" id="collapse-alamat">
        <div class="form-card mb-4">
            <div class="form-card-header">
                <div>
                    <div class="fch-title"><i class="bi bi-house-heart"></i> Tambah Alamat</div>
                    <div class="fch-sub">Lengkapi data alamat di bawah. Kolom bertanda * wajib diisi.</div>
                </div>
            </div>
            <div class="form-card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="field-underline"><label>Jenis Alamat <span class="required">*</span></label>
                            <select required>
                                <option value="">-- Pilih --</option>
                                <option>KTP / Domisili</option><option>Tempat Tinggal</option><option>Tempat Kerja</option>
                            </select><div class="ferror">Jenis alamat tidak boleh kosong.</div>
                        </div>
                        <div class="field-underline"><label>Kode Pos</label>
                            <input placeholder="5 digit"><div class="ferror">Kode pos minimal 5 digit.</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-underline"><label>Alamat Lengkap <span class="required">*</span></label>
                            <input placeholder="Jalan, nomor, RT/RW"><div class="ferror">Alamat lengkap tidak boleh kosong.</div>
                        </div>
                        <div class="field-underline"><label>Telepon</label>
                            <input placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-footer">
                <button class="btn-cancel" data-bs-toggle="collapse" data-bs-target="#collapse-alamat">Batal</button>
                <button class="btn-teal" onclick="simpanUmum(this,'collapse-alamat')">
                    <i class="bi bi-save"></i> Simpan
                </button>
            </div>
        </div>
    </div>

    <div class="collapse" id="collapse-saudara">
        <div class="form-card mb-4">
            <div class="form-card-header">
                <div>
                    <div class="fch-title"><i class="bi bi-person-plus"></i> Tambah Daftar Saudara</div>
                    <div class="fch-sub">Hubungan darah/sekandung yang akan dilaporkan.</div>
                </div>
            </div>
            <div class="form-card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="field-underline"><label>Nama Lengkap <span class="required">*</span></label>
                            <input placeholder="Nama sesuai identitas"><div class="ferror">Nama lengkap tidak boleh kosong.</div>
                        </div>
                        <div class="field-underline"><label>Hubungan <span class="required">*</span></label>
                            <select required>
                                <option value="">-- Pilih --</option>
                                <option>Istri/Suami</option><option>Anak</option><option>Orang Tua</option>
                                <option>Bersaudara</option><option>Mertua</option><option>Ipar</option>
                            </select><div class="ferror">Hubungan tidak boleh kosong.</div>
                        </div>
                        <div class="field-underline"><label>Pekerjaan</label>
                            <select>
                                <option value="">-- Pilih --</option>
                                <option>PNS</option><option>Pegawai Swasta</option><option>Pengusaha</option>
                                <option>Pelajar</option><option>Pensiunan</option><option>Lainnya</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-underline"><label>NIK</label>
                            <input placeholder="16 digit NIK" maxlength="16"><div class="ferror">NIK harus 16 digit.</div>
                        </div>
                        <div class="field-underline"><label>Tempat, Tanggal Lahir</label>
                            <input placeholder="mis. Jakarta, 05/01/1985">
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-footer">
                <button class="btn-cancel" data-bs-toggle="collapse" data-bs-target="#collapse-saudara">Batal</button>
                <button class="btn-teal" onclick="simpanUmum(this,'collapse-saudara')">
                    <i class="bi bi-save"></i> Simpan
                </button>
            </div>
        </div>
    </div>

    <div class="collapse" id="collapse-riwayat-nip">
        <div class="form-card mb-4">
            <div class="form-card-header">
                <div>
                    <div class="fch-title"><i class="bi bi-clock-history"></i> Tambah Riwayat NIP</div>
                    <div class="fch-sub">Catat perubahan NIP beserta jenis dan tanggal mutasi.</div>
                </div>
            </div>
            <div class="form-card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="field-underline"><label>Jenis NIP <span class="required">*</span></label>
                            <select required id="nip-jenis">
                                <option value="">-- Pilih --</option>
                                <option>NIP Asli</option><option>NIP Baru</option><option>Perbaikan NIP</option>
                            </select>
                            <div class="ferror">Jenis NIP tidak boleh kosong.</div>
                        </div>
                        <div class="field-underline"><label>NIP Baru</label>
                            <input placeholder="18 digit NIP" maxlength="18">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-underline"><label>Tanggal Efektif <span class="required">*</span></label>
                            <input type="date" required>
                            <div class="ferror">Tanggal efektif tidak boleh kosong.</div>
                        </div>
                        <div class="field-underline"><label>Keterangan</label>
                            <input placeholder="Opsional">
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-footer">
                <button class="btn-cancel" data-bs-toggle="collapse" data-bs-target="#collapse-riwayat-nip">Batal</button>
                <button class="btn-teal" onclick="simpanRiwayatNIP(this)">
                    <i class="bi bi-save"></i> Simpan
                </button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .af-homebase {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .af-homebase .switch-container {
        position: relative;
        display: inline-block;
        width: 56px;
        height: 26px;
        cursor: pointer;
    }
    .af-homebase .switch-container input { opacity: 0; width: 0; height: 0; }
    .af-homebase .switch-container {
        position: relative;
        display: inline-block;
        width: 80px;
        height: 34px;
        cursor: pointer;
    }
    .af-homebase .switch-container input { opacity: 0; width: 0; height: 0; }
    .af-homebase .slider {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-color: #bdc3c7;
        transition: .3s;
        border-radius: 34px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 12px;
        color: white;
        font-weight: 700;
        font-size: 11px;
    }
    .af-homebase .slider:before {
        position: absolute;
        content: "";
        height: 26px;
        width: 26px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .3s;
        border-radius: 50%;
    }
    input:checked + .slider { background-color: #1B2F4B; }
    input:checked + .slider:before { transform: translateX(46px); }
    .label-ya { display: none; }
    input:checked + .slider .label-ya { display: block; }
    .label-bukan { display: block; }
    input:checked + .slider .label-bukan { display: none; }
</style>
@endpush

@push('scripts')
<script>
function setCrumbDetail(label){
    var el = document.getElementById('crumb-detail');
    if(!el) return;
    el.innerHTML = label ? ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">'+label+'</span>' : '';
}

function openModuleView(target){
    var panel = document.querySelector(target);
    if(!panel) return;
    document.querySelectorAll('.module-view').forEach(function(p){ p.classList.add('d-none'); });
    panel.classList.remove('d-none');
    document.querySelectorAll('.section-module').forEach(function(p){ p.classList.add('d-none'); });
    var labels = {
        'tab-biodata': 'Detail Biodata',
        'tab-alamat': 'Daftar Alamat',
        'tab-kartu': 'Detail Kartu',
        'tab-pasangan': 'Pasangan',
        'tab-anak': 'Anak',
        'tab-orangtua': 'Orang Tua',
        'tab-saudara': 'Daftar Saudara',
        'tab-perubahan-nip': 'Riwayat Perubahan NIP',
        'tab-perubahan-nama': 'Detail Perubahan Nama',
        'tab-cpns': 'Detail CPNS',
        'tab-pns': 'Detail PNS',
        'tab-pangkat': 'Detail Pangkat',
        'tab-jabatan': 'Detail Jabatan',
        'tab-kgb': 'Detail KGB',
        'tab-riwayat-penghargaan': 'Detail Riwayat Penghargaan',
        'tab-riwayat-prestasi': 'Detail Riwayat Prestasi',
        'tab-riwayat-pengembangan': 'Detail Riwayat Pengembangan',
        'tab-riwayat-pendidikan': 'Detail Pendidikan',
        'tab-riwayat-tugas-belajar': 'Detail Tugas Belajar',
        'tab-riwayat-pelatihan': 'Detail Pelatihan',
        'tab-riwayat-sertifikasi': 'Detail Sertifikasi',
        'tab-ppn': 'Detail PPN',
        'tab-pensiun': 'Detail Pensiun',
        'tab-ihkp': 'Detail LHKP',
        'tab-cuti-ijin': 'Detail Cuti/Ijin'
    };
    var id = target.replace('#','');
    setCrumbDetail(labels[id] || '');
    if(id === 'tab-biodata'){ showBiodataPhotos(); loadPegawaiUserList(); updateActivePegawaiLabel(); }
    if(id === 'tab-alamat'){ showAlamatList(true); }
    if(id === 'tab-kartu'){ showKartuList(true); }
    if(id === 'tab-pasangan'){ showPasanganList(true); }
    if(id === 'tab-anak'){ showAnakList(true); }
    if(id === 'tab-orangtua'){ showOrtuList(true); }
    if(id === 'tab-saudara'){ showSaudaraList(true); }
    if(id === 'tab-perubahan-nip'){ showPerubahanNipList(true); }
    if(id === 'tab-perubahan-nama'){ showPerubahanNamaList(true); }
    if(id === 'tab-cpns'){ showCpnsList(true); }
    if(id === 'tab-pns'){ showPnsList(true); }
    if(id === 'tab-pangkat'){ showPangkatList(true); }
    if(id === 'tab-jabatan'){ showJabatanList(true); }
    if(id === 'tab-kgb'){ showKgbList(true); }
    if(id === 'tab-riwayat-penghargaan'){ showRiwayatPenghargaanList(true); }
    if(id === 'tab-riwayat-prestasi'){ showRiwayatPrestasiList(true); }
    if(id === 'tab-riwayat-pengembangan'){ showRiwayatPengembanganList(true); }
    if(id === 'tab-riwayat-pendidikan'){ showPendidikanList(true); }
    if(id === 'tab-riwayat-tugas-belajar'){ showTugasBelajarList(true); }
    if(id === 'tab-riwayat-pelatihan'){ showPelatihanList(true); }
    if(id === 'tab-riwayat-sertifikasi'){ showSertifikasiList(true); }
    if(id === 'tab-riwayat-skp'){ showSkpList(true); }
    if(id === 'tab-riwayat-pendidikan'){ showPendidikanList(true); }
    if(id === 'tab-ppn'){ showPpnList(true); }
    if(id === 'tab-pensiun'){ showPensiunList(true); }
    if(id === 'tab-ihkp'){ showIhkpList(true); }
    if(id === 'tab-cuti-ijin'){ showCutiIjinList(true); }
    window.scrollTo({top: 0, behavior:'smooth'});
}

function showDetailPanel(slug, silent){
    var tab = document.getElementById('tab-' + slug);
    if(!tab) return;
    if(!silent) setCrumbDetail((tab.querySelector('.mdp-title') ? tab.querySelector('.mdp-title').innerText.trim() : 'Detail'));
}


function renderPegawaiBanner(item){
    const nameEl=document.getElementById('pegawai-banner-name');
    const detailEl=document.getElementById('pegawai-banner-detail');
    const rightEl=document.getElementById('pegawai-banner-right');
    const photoEl=document.getElementById('pegawai-banner-photo');
    if(!nameEl||!detailEl||!rightEl) return;
    const ids = getActivePegawaiIds();
    const names = (window.ACTIVE_PEGAWAI_NAMES && window.ACTIVE_PEGAWAI_NAMES.length) ? window.ACTIVE_PEGAWAI_NAMES : (window.ACTIVE_PEGAWAI_NAMA ? [window.ACTIVE_PEGAWAI_NAMA] : []);
    if(!ids.length){
        if(photoEl) photoEl.textContent='-';
        nameEl.textContent='Belum ada user terpilih';
        nameEl.style.fontSize='';
        detailEl.innerHTML='Silahkan pilih user di tab Biodata.';
        rightEl.innerHTML='<div style="color:#dbe7f3;font-size:13px;">Belum ada user terpilih</div>';
        return;
    }
    if(ids.length > 1){
        if(photoEl) photoEl.textContent=ids.length;
        const size = Math.max(12, 22 - Math.min(ids.length, 10));
        nameEl.style.fontSize = size + 'px';
        nameEl.style.lineHeight = '1.35';
        nameEl.textContent = names.join(', ');
        detailEl.innerHTML = `<span style="opacity:.9;">Mode broadcast: ${ids.length} user terpilih. Tambah data modul akan disimpan ke semua user terpilih.</span>`;
        rightEl.innerHTML = `<div style="color:#dbe7f3;font-size:13px;">${ids.length} user dipilih</div>`;
        return;
    }
    if(!item){
        if(photoEl) photoEl.textContent='-';
        nameEl.textContent='Belum ada user terpilih';
        nameEl.style.fontSize='';
        detailEl.innerHTML='Silahkan pilih user di tab Biodata.';
        rightEl.innerHTML='<div style="color:#dbe7f3;font-size:13px;">Belum ada user terpilih</div>';
        return;
    }
    const nama = ((item.gelar_depan?item.gelar_depan+' ':'') + (item.nama||'-') + (item.gelar_belakang?(', '+item.gelar_belakang):''));
    const inisial = (item.nama||'-').trim().split(/\s+/).slice(0,2).map(s=>s[0]).join('').toUpperCase() || '-';
    if(photoEl) photoEl.textContent=inisial;
    nameEl.style.fontSize='';
    nameEl.style.lineHeight='';
    const lahir = [item.tempat_lahir, item.tanggal_lahir].filter(Boolean).join(', ');
    nameEl.textContent = nama;
    detailEl.innerHTML = `${item.status_pns||'-'}<br>NIP: ${item.nip||'-'}${lahir?'<br>'+lahir:''}<br><span style="opacity:.9;">Pilih/ubah user di tab Biodata untuk relasi data modul.</span>`;
    rightEl.innerHTML = `<div><i class="bi bi-telephone"></i> ${item.no_telp||'-'}</div><div><i class="bi bi-envelope"></i> ${item.email||'-'}</div><div><i class="bi bi-hash"></i> ID Pegawai: ${item.id}</div>`;
}
function updateActivePegawaiLabel(){
    const el=document.getElementById('active-pegawai-label');
    if(!el) return;
    const ids=getActivePegawaiIds();
    if(ids.length>1){ el.textContent = ids.length + ' user (broadcast): ' + (window.ACTIVE_PEGAWAI_NAMES||[]).join(', '); return; }
    const nama = window.ACTIVE_PEGAWAI_NAMA ? (' - ' + window.ACTIVE_PEGAWAI_NAMA) : '';
    el.textContent = (getActivePegawaiId()?('#'+getActivePegawaiId()):'-') + nama;
}
function resetPegawaiUserForm(){
    document.getElementById('pegawai_user_id_hidden').value='';
    document.getElementById('pegawai_user_nip').value='';
    document.getElementById('pegawai_user_nama').value='';
    document.getElementById('pegawai_user_gelar_depan').value='';
    document.getElementById('pegawai_user_gelar_belakang').value='';
    document.getElementById('pegawai_user_status').value='PNS';
    document.getElementById('pegawai_user_email').value='';
    document.getElementById('pegawai_user_no_telp').value='';
    document.getElementById('pegawai_user_tempat_lahir').value='';
    document.getElementById('pegawai_user_tanggal_lahir').value='';
}
function showPegawaiUserForm(){ document.getElementById('pegawai-user-form').classList.remove('d-none'); }
function hidePegawaiUserForm(){ document.getElementById('pegawai-user-form').classList.add('d-none'); }
function loadPegawaiUserList(){
    fetch('/pegawai-data').then(r=>r.json()).then(data=>{
        window.__PEGAWAI_USER_CACHE = data || [];
        let html='';
        data.forEach((item,i)=>{
            const selected = getActivePegawaiIds().map(String).includes(String(item.id));
            const active = String(item.id) === String(getActivePegawaiId());
            const nama = ((item.gelar_depan?item.gelar_depan+' ':'') + (item.nama||'-') + (item.gelar_belakang?(', '+item.gelar_belakang):''));
            html += `<tr class="${i%2===0?'da-row-gray':''}" style="${selected?'background:#eefbf4;':''}">
                <td style="white-space:nowrap;"><input type="checkbox" class="pegawai-broadcast-check" value="${item.id}" ${selected?'checked':''} onchange="togglePegawaiBroadcast(${item.id}, this.checked)"> ${i+1}</td>
                <td>${item.nip||'-'}</td>
                <td>${nama}${active ? ' <span class="badge-terverifikasi" style="margin-left:6px;">Aktif</span>' : ''}${(selected && !active) ? ' <span class="badge-terverifikasi" style="margin-left:6px;background:#6b7280;">Dipilih</span>' : ''}</td>
                <td>${item.status_pns||'-'}</td>
                <td class="aksi" style="white-space:nowrap;">
                    <button type="button" class="daftar-btn" style="padding:2px 8px;font-size:11px;" onclick="pilihPegawaiUser(${item.id}, ${JSON.stringify(item.nama||'').replace(/"/g,'&quot;')})"><i class="bi bi-check2-circle"></i> Pilih</button>
                    <i class="bi bi-pencil" title="Ubah" onclick="editPegawaiUser(${JSON.stringify(item).replace(/"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusPegawaiUser(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('pegawai-user-body').innerHTML = html || '<tr><td colspan="5" style="text-align:center;color:#888;">Belum ada user/pegawai. Klik Tambah User.</td></tr>';
        syncActivePegawaiFromCache();
    }).catch(err=>{ console.error(err); const b=document.getElementById('pegawai-user-body'); if(b) b.innerHTML='<tr><td colspan="5" style="text-align:center;color:#c00;">Gagal memuat data pegawai.</td></tr>'; });
}
function syncActivePegawaiFromCache(){
    const data = window.__PEGAWAI_USER_CACHE || [];
    const ids = getActivePegawaiIds().filter(id => data.some(x => String(x.id)===String(id)));
    window.ACTIVE_PEGAWAI_IDS = ids;
    window.ACTIVE_PEGAWAI_ID = ids[0] || 0;
    window.ACTIVE_PEGAWAI_NAMES = ids.map(id => {
        const it = data.find(x=>String(x.id)===String(id));
        return it ? (it.nama||('User #'+id)) : ('User #'+id);
    });
    window.ACTIVE_PEGAWAI_NAMA = window.ACTIVE_PEGAWAI_NAMES[0] || '';
    persistActivePegawai();
    const activeItem = data.find(x => String(x.id) === String(getActivePegawaiId()));
    if(isBroadcastMode()) renderPegawaiBanner(null);
    else if(activeItem) renderPegawaiBanner(activeItem);
    else renderPegawaiBanner(null);
    updateActivePegawaiLabel();
}
function pilihPegawaiUser(id, nama){
    window.ACTIVE_PEGAWAI_ID = parseInt(id,10) || 0;
    window.ACTIVE_PEGAWAI_NAMA = nama || '';
    window.ACTIVE_PEGAWAI_IDS = window.ACTIVE_PEGAWAI_ID ? [window.ACTIVE_PEGAWAI_ID] : [];
    window.ACTIVE_PEGAWAI_NAMES = window.ACTIVE_PEGAWAI_NAMA ? [window.ACTIVE_PEGAWAI_NAMA] : [];
    persistActivePegawai();
    updateActivePegawaiLabel();
    loadPegawaiUserList();
    alert('Pegawai aktif dipilih: ' + (nama||('#'+id)) + '. Semua data modul akan direlasikan ke pegawai ini.');
}
function togglePegawaiBroadcast(id, checked){
    const data = window.__PEGAWAI_USER_CACHE || [];
    let ids = getActivePegawaiIds().map(String);
    const sid = String(id);
    if(checked){ if(!ids.includes(sid)) ids.push(sid); }
    else { ids = ids.filter(x=>x!==sid); }
    window.ACTIVE_PEGAWAI_IDS = ids.map(x=>parseInt(x,10));
    window.ACTIVE_PEGAWAI_ID = window.ACTIVE_PEGAWAI_IDS[0] || 0;
    window.ACTIVE_PEGAWAI_NAMES = window.ACTIVE_PEGAWAI_IDS.map(pid=>{ const it=data.find(x=>String(x.id)===String(pid)); return it ? (it.nama||('User #'+pid)) : ('User #'+pid); });
    window.ACTIVE_PEGAWAI_NAMA = window.ACTIVE_PEGAWAI_NAMES[0] || '';
    persistActivePegawai();
    loadPegawaiUserList();
}
function clearBroadcastSelection(){
    window.ACTIVE_PEGAWAI_IDS=[]; window.ACTIVE_PEGAWAI_NAMES=[]; window.ACTIVE_PEGAWAI_ID=0; window.ACTIVE_PEGAWAI_NAMA='';
    persistActivePegawai(); loadPegawaiUserList();
}
function selectAllPegawaiUsers(){
    const data = window.__PEGAWAI_USER_CACHE || [];
    if(!data.length){ alert('Data user belum dimuat.'); return; }
    window.ACTIVE_PEGAWAI_IDS = data.map(x=>parseInt(x.id,10)).filter(Boolean);
    window.ACTIVE_PEGAWAI_NAMES = data.map(x=>x.nama || ('User #'+x.id));
    window.ACTIVE_PEGAWAI_ID = window.ACTIVE_PEGAWAI_IDS[0] || 0;
    window.ACTIVE_PEGAWAI_NAMA = window.ACTIVE_PEGAWAI_NAMES[0] || '';
    persistActivePegawai();
    loadPegawaiUserList();
}

function editPegawaiUser(item){
    showPegawaiUserForm();
    document.getElementById('pegawai_user_id_hidden').value=item.id||'';
    document.getElementById('pegawai_user_nip').value=item.nip||'';
    document.getElementById('pegawai_user_nama').value=item.nama||'';
    document.getElementById('pegawai_user_gelar_depan').value=item.gelar_depan||'';
    document.getElementById('pegawai_user_gelar_belakang').value=item.gelar_belakang||'';
    document.getElementById('pegawai_user_status').value=item.status_pns||'PNS';
    document.getElementById('pegawai_user_email').value=item.email||'';
    document.getElementById('pegawai_user_no_telp').value=item.no_telp||'';
    document.getElementById('pegawai_user_tempat_lahir').value=item.tempat_lahir||'';
    document.getElementById('pegawai_user_tanggal_lahir').value=item.tanggal_lahir||'';
}
function hapusPegawaiUser(id){
    if(!confirm('Hapus user/pegawai ini? Data relasi modul bisa ikut terdampak.')) return;
    fetch('/pegawai-data/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ if(String(getActivePegawaiId())===String(id)){ window.ACTIVE_PEGAWAI_ID=1; window.ACTIVE_PEGAWAI_NAMA=''; } loadPegawaiUserList(); alert('User/pegawai dihapus.'); } else alert('Gagal menghapus'); });
}
function simpanPegawaiUser(){
    const nip=document.getElementById('pegawai_user_nip').value.trim();
    const nama=document.getElementById('pegawai_user_nama').value.trim();
    const status=document.getElementById('pegawai_user_status').value;
    if(!nip||!nama||!status){ alert('NIP, Nama, dan Status wajib diisi.'); return; }
    const fd=new FormData();
    const id=document.getElementById('pegawai_user_id_hidden').value;
    if(id) fd.append('pegawai_id',id);
    fd.append('nip',nip); fd.append('nama',nama); fd.append('status_pns',status);
    fd.append('gelar_depan',document.getElementById('pegawai_user_gelar_depan').value.trim());
    fd.append('gelar_belakang',document.getElementById('pegawai_user_gelar_belakang').value.trim());
    fd.append('email',document.getElementById('pegawai_user_email').value.trim());
    fd.append('no_telp',document.getElementById('pegawai_user_no_telp').value.trim());
    fd.append('tempat_lahir',document.getElementById('pegawai_user_tempat_lahir').value.trim());
    fd.append('tanggal_lahir',document.getElementById('pegawai_user_tanggal_lahir').value);
    fd.append('satuan_kerja_id','1');
    fetch('/pegawai-data',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{
        if(res.status==='success'){
            hidePegawaiUserForm(); resetPegawaiUserForm(); loadPegawaiUserList();
            if(!id && res.id){ pilihPegawaiUser(res.id, nama); }
            else alert('Data user/pegawai disimpan.');
        } else alert(res.message||'Gagal menyimpan');
    }).catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}

function showBiodataPhotos(){
    var photos = document.getElementById('biodata-photos');
    var detail = document.getElementById('biodata-detail');
    var toolbar = document.querySelector('#tab-biodata .mini-toolbar');
    if(photos) photos.classList.remove('d-none');
    if(detail) detail.classList.add('d-none');
    if(toolbar) toolbar.classList.remove('d-none');
    var btn = document.getElementById('btn-perbarui');
    if(btn) btn.classList.remove('active-perbarui');
}

function showBiodataDetail(){
    var photos = document.getElementById('biodata-photos');
    var detail = document.getElementById('biodata-detail');
    var toolbar = document.querySelector('#tab-biodata .mini-toolbar');
    if(photos) photos.classList.add('d-none');
    if(detail) detail.classList.remove('d-none');
    if(toolbar) toolbar.classList.add('d-none');
    var btn = document.getElementById('btn-perbarui');
    if(btn) btn.classList.add('active-perbarui');
}

function showAlamatForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    var list = document.getElementById('alamat-list');
    var form = document.getElementById('alamat-form');
    if(list) list.classList.add('d-none');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Daftar Alamat</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">Tambah Daftar Alamat</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function showAlamatDetail(){
    var list = document.getElementById('alamat-list');
    var form = document.getElementById('alamat-form');
    var det = document.getElementById('alamat-detail');
    if(list) list.classList.add('d-none');
    if(form) form.classList.add('d-none');
    if(det) det.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Daftar Alamat</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">Detail Daftar Alamat</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function editAlamat(data) {
    // Isi field lokasi
    document.getElementById('provinsi').value = data.provinsi || '';
    loadKabupaten(data.provinsi);
    setTimeout(() => {
        const kab = document.getElementById('kabupaten');
        for (let i = 0; i < kab.options.length; i++) {
            if (kab.options[i].value === data.kabupaten) {
                kab.selectedIndex = i;
                break;
            }
        }
        loadKecamatan(data.kabupaten);
        setTimeout(() => {
            const kec = document.getElementById('kecamatan');
            for (let i = 0; i < kec.options.length; i++) {
                if (kec.options[i].value === data.kecamatan) {
                    kec.selectedIndex = i;
                    break;
                }
            }
        }, 100);
    }, 200);

    // Isi field alamat lengkap
    document.querySelector('textarea').value = data.alamat || '';
    document.querySelector('select[data-edit-col="2"]').value = data.jenis_alamat || '';
    
    // Isi field tambahan: RT, RW, Nomor Telepon, Kelurahan, Kode Pos
    const inputs = document.querySelectorAll('#alamat-form input[type="text"]');
    if (inputs.length > 0) inputs[0].value = data.rt || '';
    if (inputs.length > 1) inputs[1].value = data.rw || '';
    if (inputs.length > 2) inputs[2].value = data.nomor_telepon || '';
    if (inputs.length > 3) inputs[3].value = data.kelurahan || '';
    if (inputs.length > 4) inputs[4].value = data.kode_pos || '';
    
    // Isi Home Base
    document.getElementById('is_homebase_input').value = data.is_homebase ? '1' : '0';
    document.getElementById('is_homebase_toggle').checked = data.is_homebase == 1;
    updateHomebaseValue(document.getElementById('is_homebase_toggle'));
    
    // Set hidden ID for update (jika ada)
    document.getElementById('alamat_id_hidden').value = data.id || '';

    // Tampilkan form
    showAlamatForm();
}

function showAlamatList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('alamat-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('alamat-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('alamat-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/alamat-data?pegawai_ids='+getActivePegawaiIds().join(','))
    .then(r => r.json())
    .then(data => {
        let html = '';
        data.forEach((item, i) => {
            html += `<tr>
                <td>${i+1}</td>
                <td>${item.is_homebase ? 'Ya' : 'Bukan'}</td>
                <td>${item.jenis_alamat || '-'}</td>
                <td>${item.alamat || '-'}</td>
                <td>${item.kabupaten || '-'}</td>
                <td>${item.kecamatan || '-'}</td>
                <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    <i class="bi bi-eye" title="Lihat"></i>
                    <i class="bi bi-pencil" title="Ubah" onclick="editAlamat(${JSON.stringify(item).replace(/"/g, '&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusAlamat(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('alamat-body').innerHTML = html;
        
        var list = document.getElementById('alamat-list');
        var form = document.getElementById('alamat-form');
        var det = document.getElementById('alamat-detail');
        if(list) list.classList.remove('d-none');
        if(form) form.classList.add('d-none');
        if(det) det.classList.add('d-none');
        if(!silent) setCrumbDetail('Daftar Alamat');
    });
}

function setCookie(name,value,days){
    const d=new Date(); d.setTime(d.getTime()+((days||30)*24*60*60*1000));
    document.cookie = name+'='+encodeURIComponent(value)+';expires='+d.toUTCString()+';path=/';
}
function getCookie(name){
    const m=document.cookie.match(new RegExp('(?:^|; )'+name.replace(/([.$?*|{}()\[\]\\\/\+^])/g,'\\$1')+'=([^;]*)'));
    return m ? decodeURIComponent(m[1]) : '';
}
function getCookieJson(name, fallback){
    try { const v=getCookie(name); return v ? JSON.parse(v) : fallback; } catch(e){ return fallback; }
}
window.ACTIVE_PEGAWAI_IDS = getCookieJson('active_pegawai_ids', []);
window.ACTIVE_PEGAWAI_NAMES = getCookieJson('active_pegawai_names', []);
window.ACTIVE_PEGAWAI_ID = parseInt(getCookie('active_pegawai_id') || '0', 10) || (window.ACTIVE_PEGAWAI_IDS[0] || 0);
window.ACTIVE_PEGAWAI_NAMA = getCookie('active_pegawai_nama') || (window.ACTIVE_PEGAWAI_NAMES[0] || '');
if(window.ACTIVE_PEGAWAI_IDS.length===0 && window.ACTIVE_PEGAWAI_ID){ window.ACTIVE_PEGAWAI_IDS=[window.ACTIVE_PEGAWAI_ID]; window.ACTIVE_PEGAWAI_NAMES=[window.ACTIVE_PEGAWAI_NAMA||('User #'+window.ACTIVE_PEGAWAI_ID)]; }
function getActivePegawaiId(){ return window.ACTIVE_PEGAWAI_ID || (window.ACTIVE_PEGAWAI_IDS[0] || 0); }
function getActivePegawaiIds(){ return (window.ACTIVE_PEGAWAI_IDS && window.ACTIVE_PEGAWAI_IDS.length) ? window.ACTIVE_PEGAWAI_IDS : (getActivePegawaiId() ? [getActivePegawaiId()] : []); }
function isBroadcastMode(){ return getActivePegawaiIds().length > 1; }
function ensureActivePegawai(){ if(!getActivePegawaiId()){ alert('Pilih user/pegawai dulu di tab Biodata.'); return false; } return true; }
function persistActivePegawai(){
    setCookie('active_pegawai_id', String(getActivePegawaiId()||''), 30);
    setCookie('active_pegawai_nama', window.ACTIVE_PEGAWAI_NAMA || '', 30);
    setCookie('active_pegawai_ids', JSON.stringify(getActivePegawaiIds()), 30);
    setCookie('active_pegawai_names', JSON.stringify(window.ACTIVE_PEGAWAI_NAMES||[]), 30);
}
const __origFetch = window.fetch.bind(window);
window.fetch = function(url, opts){
    try {
        const method = ((opts && opts.method) || 'GET').toUpperCase();
        const body = opts && opts.body;
        const ids = getActivePegawaiIds();
        const urlStr = String(url||'');
        const isSave = method==='POST' && body instanceof FormData && !urlStr.includes('/pegawai-data') && !urlStr.includes('-data?') && !urlStr.endsWith('-data');
        let hasExistingId = false;
        if(isSave){
            for(const [k,v] of body.entries()){
                if(k !== 'pegawai_id' && k.endsWith('_id') && String(v||'').trim() !== '') { hasExistingId = true; break; }
            }
        }
        if(isSave && !hasExistingId && ids.length>1 && body.has('pegawai_id')){
            const calls = ids.map(id => {
                const fd = new FormData();
                for(const [k,v] of body.entries()){
                    if(k==='pegawai_id') fd.append('pegawai_id', id);
                    else fd.append(k, v);
                }
                return __origFetch(url, Object.assign({}, opts, { body: fd }));
            });
            return Promise.all(calls).then(results => results[results.length-1]);
        }
    } catch(e) { console.error('broadcast fetch wrapper', e); }
    return __origFetch(url, opts);
};

const areaData = {
    'DIY': {
        'Bantul': ['Bantul', 'Sewon', 'Pleret', 'Banguntapan', 'Piyungan'],
        'Sleman': ['Depok', 'Mlati', 'Gamping', 'Ngaglik', 'Seyegan'],
        'Yogyakarta': ['Umbulharjo', 'Kotagede', 'Mantinegaran', 'Danurejan'],
        'Kulon Progo': ['Wates', 'Sentolo', 'Pengasih'],
        'Gunung Kidul': ['Wonosari', 'Playen', 'Karangmojo']
    }
};

function loadKabupaten(provId) {
    const kabSelect = document.getElementById('kabupaten');
    const kecSelect = document.getElementById('kecamatan');
    kabSelect.innerHTML = '<option value="">Pilih Kabupaten</option>';
    kecSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
    kecSelect.disabled = true;

    if (!provId || !areaData[provId]) {
        kabSelect.disabled = true;
        return;
    }

    Object.keys(areaData[provId]).forEach(kab => {
        kabSelect.innerHTML += `<option value="${kab}">${kab}</option>`;
    });
    kabSelect.disabled = false;
}

function loadKecamatan(kabId) {
    const provId = document.getElementById('provinsi').value;
    const kecSelect = document.getElementById('kecamatan');
    kecSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';

    if (!kabId || !areaData[provId] || !areaData[provId][kabId]) {
        kecSelect.disabled = true;
        return;
    }

    areaData[provId][kabId].forEach(kec => {
        kecSelect.innerHTML += `<option value="${kec}">${kec}</option>`;
    });
    kecSelect.disabled = false;
}

function updateHomebaseValue(cb) {
    let input = document.getElementById('is_homebase_input');
    input.value = cb.checked ? '1' : '0';
}

function hapusAlamat(id) {
    if(!confirm('Anda yakin ingin menghapus data ini?')) return;
    
    fetch('/alamat/' + id, {
        method: 'DELETE',
        headers: { 
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') 
        }
    })
    .then(r => r.json())
    .then(res => {
        if(res.status === 'success') {
            showAlamatList();
            alert('Data berhasil dihapus');
        } else {
            alert('Gagal menghapus data');
        }
    });
}

function simpanAlamat(){
    if(!ensureActivePegawai()) return;
    let form = document.getElementById('alamat-form');
    let isHomebase = document.getElementById('is_homebase_input').value === '1';

    // Pengecekan sederhana (bisa diperluas ke DB via fetch)
    // Untuk notifikasi "homebase sudah ada", ini memerlukan pengecekan data di controller
    
    let formData = {
        pegawai_id: getActivePegawaiId(), 
        alamat: form.querySelector('textarea').value,
        provinsi: document.getElementById('provinsi').value,
        kabupaten: document.getElementById('kabupaten').value,
        kecamatan: document.getElementById('kecamatan').value,
        jenis_alamat: form.querySelector('select[data-edit-col="2"]').value,
        is_homebase: document.getElementById('is_homebase_input').value,
        rt: form.querySelectorAll('input[type="text"]')[0].value,
        rw: form.querySelectorAll('input[type="text"]')[1].value,
        nomor_telepon: form.querySelectorAll('input[type="text"]')[2].value,
        kelurahan: form.querySelectorAll('input[type="text"]')[3].value,
        kode_pos: form.querySelectorAll('input[type="text"]')[4].value,
        alamat_id: document.getElementById('alamat_id_hidden').value
    };

    if (!formData.provinsi || !formData.kabupaten || !formData.kecamatan) {
        alert('Harap pilih lokasi lengkap (Propinsi, Kabupaten, Kecamatan).');
        return;
    }

    let method = formData.alamat_id ? 'PUT' : 'POST';
    let url = formData.alamat_id ? '/alamat/' + formData.alamat_id : '/alamat';

    fetch(url, {
        method: method,
        headers: { 
            'Content-Type': 'application/json', 
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') 
        },
        body: JSON.stringify(formData)
    })
    .then(r => {
        if(!r.ok) throw new Error('HTTP error ' + r.status);
        return r.json();
    })
    .then(res => {
        if(res.status === 'success') {
            showAlamatList();
            alert('Data berhasil disimpan');
        } else {
            alert(res.message || 'Gagal menyimpan data');
        }
    });
}

function showKartuForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    var list = document.getElementById('kartu-list');
    var form = document.getElementById('kartu-form');
    if(list) list.classList.add('d-none');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Kartu</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">' + (document.getElementById('kartu_id_hidden').value ? 'Edit Kartu' : 'Tambah Kartu') + '</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function showKartuList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('kartu-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('kartu-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('kartu-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/kartu-data?pegawai_ids='+getActivePegawaiIds().join(','))
    .then(r => r.json())
    .then(data => {
        let html = '';
        data.forEach((item, i) => {
            const fileLink = item.file_kartu ? `<a href="/storage/${item.file_kartu}" target="_blank" title="Lihat file"><i class="bi bi-file-earmark-text"></i></a>` : '<span class="not-set">(tidak ada)</span>';
            html += `<tr>
                <td>${i+1}</td>
                <td>${item.jenis_kartu || '-'}</td>
                <td>${item.no_kartu || '-'}</td>
                <td>${item.keterangan || '<span class="not-set">(tidak diset)</span>'}</td>
                <td><span class="badge-terverifikasi">Terverifikasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.file_kartu ? `<a href="/storage/${item.file_kartu}" target="_blank" title="Dokumen"><i class="bi bi-file-earmark-text"></i></a>` : `<i class="bi bi-file-earmark-text text-muted" title="Dokumen"></i>`}
                    <i class="bi bi-pencil" title="Ubah" onclick="editKartu(${JSON.stringify(item).replace(/"/g, '&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusKartu(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('kartu-body').innerHTML = html;
        var countEl = document.getElementById('kartu-count');
        if(countEl) countEl.innerHTML = 'SHOWING <strong>' + (data.length ? ('1-' + data.length) : '0') + '</strong> OF <strong>' + data.length + '</strong> ITEMS.';
        var list = document.getElementById('kartu-list');
        var form = document.getElementById('kartu-form');
        if(list) list.classList.remove('d-none');
        if(form) form.classList.add('d-none');
        if(!silent) setCrumbDetail('Kartu');
    });
}

function editKartu(data){
    document.getElementById('kartu_id_hidden').value = data.id || '';
    document.getElementById('kartu_jenis').value = data.jenis_kartu || '';
    document.getElementById('kartu_no').value = data.no_kartu || '';
    document.getElementById('kartu_keterangan').value = data.keterangan || '';
    document.getElementById('kartu_file_input').value = '';
    document.getElementById('kartu_file_label').textContent = data.file_kartu ? data.file_kartu.split('/').pop() : '(Tidak ada edoc)';
    showKartuForm();
}

function hapusKartu(id){
    if(!confirm('Anda yakin ingin menghapus kartu ini?')) return;
    fetch('/kartu/' + id, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
    })
    .then(r => r.json())
    .then(res => {
        if(res.status === 'success'){ showKartuList(); alert('Kartu berhasil dihapus'); }
        else { alert('Gagal menghapus kartu'); }
    });
}

function simpanKartu(){
    if(!ensureActivePegawai()) return;
    var form = document.getElementById('kartu-form');
    var jenis = document.getElementById('kartu_jenis').value;
    var no = document.getElementById('kartu_no').value;
    if(!jenis || !no){ alert('Jenis Kartu dan No. Kartu wajib diisi.'); return; }

    var fd = new FormData();
    fd.append('pegawai_id', getActivePegawaiId());
    fd.append('jenis_kartu', jenis);
    fd.append('no_kartu', no);
    fd.append('keterangan', document.getElementById('kartu_keterangan').value);
    var file = document.getElementById('kartu_file_input').files[0];
    if(file) fd.append('file_kartu', file);
    var id = document.getElementById('kartu_id_hidden').value;
    if(id) fd.append('kartu_id', id);

    fetch('/kartu', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
        body: fd
    })
    .then(r => { if(!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
    .then(res => {
        if(res.status === 'success'){
            // reset form
            document.getElementById('kartu_id_hidden').value = '';
            document.getElementById('kartu_jenis').value = '';
            document.getElementById('kartu_no').value = '';
            document.getElementById('kartu_keterangan').value = '';
            document.getElementById('kartu_file_input').value = '';
            document.getElementById('kartu_file_label').textContent = '(Tidak ada edoc)';
            showKartuList();
            alert(id ? 'Perubahan kartu berhasil disimpan.' : 'Kartu baru berhasil disimpan.');
        } else {
            alert(res.message || 'Gagal menyimpan kartu');
        }
    })
    .catch(err => { console.error(err); alert('Gagal menyimpan: ' + err.message); });
}

function resetPasanganForm(){
    document.getElementById('pasangan_id_hidden').value='';
    ['pasangan_tanggal_menikah','pasangan_jabatan','pasangan_instansi','pasangan_alamat_kantor','pasangan_nama','pasangan_nomor_kartu_suami','pasangan_ke','pasangan_tempat_lahir','pasangan_tanggal_lahir','pasangan_no_hp','pasangan_nik'].forEach(id=>{const el=document.getElementById(id); if(el) el.value='';});
    document.getElementById('pasangan_pekerjaan').value='Bapak/Ibu Rumah Tangga';
    document.getElementById('pasangan_status_perkawinan').value='Kawin';
    document.getElementById('pasangan_masih_hidup').value='Ya';
    document.getElementById('pasangan_berhak_tunjangan').value='Ya';
    document.getElementById('pasangan_agama').value='';
    document.getElementById('pasangan_pendidikan_terakhir').value='';
    ['pasangan_buku_nikah','pasangan_ktp_pasangan','pasangan_foto_pasangan'].forEach(id=>{const el=document.getElementById(id); if(el) el.value='';});
    document.getElementById('pasangan_buku_nikah_label').textContent='(Tidak ada edoc)';
    document.getElementById('pasangan_ktp_label').textContent='(Tidak ada edoc)';
    document.getElementById('pasangan_foto_label').textContent='(Belum ada foto)';
}

function showPasanganForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    var list = document.getElementById('pasangan-list');
    var form = document.getElementById('pasangan-form');
    if(list) list.classList.add('d-none');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Pasangan</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">' + (document.getElementById('pasangan_id_hidden').value ? 'Edit Pasangan' : 'Tambah Pasangan') + '</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function showPasanganList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('pasangan-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('pasangan-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('pasangan-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/pasangan-data?pegawai_ids='+getActivePegawaiIds().join(','))
    .then(r=>r.json())
    .then(data=>{
        let html='';
        data.forEach((item,i)=>{
            html += `<tr>
                <td>${i+1}</td>
                <td>${item.nama || '-'}</td>
                <td>${item.tempat_lahir || '-'}</td>
                <td>${item.tanggal_lahir || '-'}</td>
                <td>${item.pekerjaan || '-'}</td>
                <td>${item.jabatan || '-'}</td>
                <td>${item.instansi || '-'}</td>
                <td>${item.alamat_kantor || '-'}</td>
                <td><span class="badge-terverifikasi">Terverifikasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.buku_nikah ? `<a href="/storage/${item.buku_nikah}" target="_blank" title="Lihat Buku Nikah"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>` : `<i class="bi bi-file-earmark-pdf text-muted" title="Buku Nikah (kosong)"></i>`}
                    ${item.ktp_pasangan ? `<a href="/storage/${item.ktp_pasangan}" target="_blank" title="Lihat KTP Pasangan"><i class="bi bi-person-vcard" style="color:#f59e0b;"></i></a>` : `<i class="bi bi-person-vcard text-muted" title="KTP Pasangan (kosong)"></i>`}
                    ${item.foto_pasangan ? `<a href="/storage/${item.foto_pasangan}" target="_blank" title="Lihat Foto Pasangan"><i class="bi bi-image" style="color:#f59e0b;"></i></a>` : `<i class="bi bi-image text-muted" title="Foto Pasangan (kosong)"></i>`}
                    <i class="bi bi-pencil" title="Ubah" onclick="editPasangan(${JSON.stringify(item).replace(/"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusPasangan(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('pasangan-body').innerHTML = html;
        const countEl = document.getElementById('pasangan-count');
        if(countEl) countEl.innerHTML = 'SHOWING <strong>' + (data.length?('1-'+data.length):'0') + '</strong> OF <strong>' + data.length + '</strong> ITEMS.';
        var list = document.getElementById('pasangan-list');
        var form = document.getElementById('pasangan-form');
        if(list) list.classList.remove('d-none');
        if(form) form.classList.add('d-none');
        if(!silent) setCrumbDetail('Pasangan');
    });
}

function editPasangan(data){
    document.getElementById('pasangan_id_hidden').value = data.id || '';
    document.getElementById('pasangan_tanggal_menikah').value = data.tanggal_menikah || '';
    document.getElementById('pasangan_pekerjaan').value = data.pekerjaan || 'Bapak/Ibu Rumah Tangga';
    document.getElementById('pasangan_jabatan').value = data.jabatan || '';
    document.getElementById('pasangan_instansi').value = data.instansi || '';
    document.getElementById('pasangan_alamat_kantor').value = data.alamat_kantor || '';
    document.getElementById('pasangan_nama').value = data.nama || '';
    document.getElementById('pasangan_nomor_kartu_suami').value = data.nomor_kartu_suami || '';
    document.getElementById('pasangan_ke').value = data.pasangan_ke || '';
    document.getElementById('pasangan_status_perkawinan').value = data.status_perkawinan || 'Kawin';
    document.getElementById('pasangan_masih_hidup').value = data.masih_hidup || 'Ya';
    document.getElementById('pasangan_berhak_tunjangan').value = data.berhak_tunjangan || 'Ya';
    document.getElementById('pasangan_tempat_lahir').value = data.tempat_lahir || '';
    document.getElementById('pasangan_tanggal_lahir').value = data.tanggal_lahir || '';
    document.getElementById('pasangan_no_hp').value = data.no_hp || '';
    document.getElementById('pasangan_nik').value = data.nik || '';
    document.getElementById('pasangan_agama').value = data.agama || '';
    document.getElementById('pasangan_pendidikan_terakhir').value = data.pendidikan_terakhir || '';
    ['pasangan_buku_nikah','pasangan_ktp_pasangan','pasangan_foto_pasangan'].forEach(id=>{const el=document.getElementById(id); if(el) el.value='';});
    const setFileLabel = (labelId, path, emptyText) => {
        const el = document.getElementById(labelId);
        if(path){ el.innerHTML = `<a href="/storage/${path}" target="_blank" style="color:#2563eb;text-decoration:underline;">${path.split('/').pop()}</a>`; }
        else { el.textContent = emptyText; }
    };
    setFileLabel('pasangan_buku_nikah_label', data.buku_nikah, '(Tidak ada edoc)');
    setFileLabel('pasangan_ktp_label', data.ktp_pasangan, '(Tidak ada edoc)');
    setFileLabel('pasangan_foto_label', data.foto_pasangan, '(Belum ada foto)');
    showPasanganForm();
}

function hapusPasangan(id){
    if(!confirm('Anda yakin ingin menghapus data pasangan ini?')) return;
    fetch('/pasangan/' + id, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
    }).then(r=>r.json()).then(res=>{
        if(res.status==='success'){ showPasanganList(); alert('Data pasangan berhasil dihapus'); }
        else alert('Gagal menghapus data pasangan');
    });
}

function simpanPasangan(){
    if(!ensureActivePegawai()) return;
    var nama = document.getElementById('pasangan_nama').value;
    if(!nama){ alert('Nama wajib diisi.'); return; }
    var fd = new FormData();
    fd.append('pegawai_id', getActivePegawaiId());
    fd.append('tanggal_menikah', document.getElementById('pasangan_tanggal_menikah').value);
    fd.append('pekerjaan', document.getElementById('pasangan_pekerjaan').value);
    fd.append('jabatan', document.getElementById('pasangan_jabatan').value);
    fd.append('instansi', document.getElementById('pasangan_instansi').value);
    fd.append('alamat_kantor', document.getElementById('pasangan_alamat_kantor').value);
    fd.append('nama', nama);
    fd.append('nomor_kartu_suami', document.getElementById('pasangan_nomor_kartu_suami').value);
    fd.append('pasangan_ke', document.getElementById('pasangan_ke').value);
    fd.append('status_perkawinan', document.getElementById('pasangan_status_perkawinan').value);
    fd.append('masih_hidup', document.getElementById('pasangan_masih_hidup').value);
    fd.append('berhak_tunjangan', document.getElementById('pasangan_berhak_tunjangan').value);
    fd.append('tempat_lahir', document.getElementById('pasangan_tempat_lahir').value);
    fd.append('tanggal_lahir', document.getElementById('pasangan_tanggal_lahir').value);
    fd.append('no_hp', document.getElementById('pasangan_no_hp').value);
    fd.append('nik', document.getElementById('pasangan_nik').value);
    fd.append('agama', document.getElementById('pasangan_agama').value);
    fd.append('pendidikan_terakhir', document.getElementById('pasangan_pendidikan_terakhir').value);
    var id = document.getElementById('pasangan_id_hidden').value;
    if(id) fd.append('pasangan_id', id);
    ['buku_nikah','ktp_pasangan','foto_pasangan'].forEach(f=>{
        const el = document.getElementById('pasangan_' + f);
        if(el && el.files[0]) fd.append(f, el.files[0]);
    });

    fetch('/pasangan', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
        body: fd
    }).then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{
        if(res.status==='success'){ resetPasanganForm(); showPasanganList(); alert(id ? 'Perubahan pasangan berhasil disimpan.' : 'Pasangan baru berhasil disimpan.'); }
        else alert(res.message || 'Gagal menyimpan pasangan');
    }).catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}

function resetAnakForm(){
    document.getElementById('anak_id_hidden').value='';
    ['anak_ke','anak_nama','anak_tempat_lahir','anak_tanggal_lahir','anak_nik'].forEach(id=>{const el=document.getElementById(id); if(el) el.value='';});
    document.getElementById('anak_hubungan_keluarga').value='Anak Kandung';
    document.getElementById('anak_pekerjaan').value='Belum Bekerja';
    document.getElementById('anak_berhak_tunjangan').value='Ya';
    document.getElementById('anak_status_perkawinan').value='Belum Kawin';
    document.getElementById('anak_masih_hidup').value='Ya';
    document.getElementById('anak_jenis_kelamin').value='';
    document.getElementById('anak_agama').value='';
    document.getElementById('anak_pendidikan_terakhir').value='';
    ['anak_akta_lahir','anak_foto_anak'].forEach(id=>{const el=document.getElementById(id); if(el) el.value='';});
    document.getElementById('anak_akta_lahir_label').textContent='(Tidak ada edoc)';
    document.getElementById('anak_foto_label').textContent='(Tidak ada edoc)';
}

function showAnakForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    var list = document.getElementById('anak-list');
    var form = document.getElementById('anak-form');
    if(list) list.classList.add('d-none');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Anak</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">' + (document.getElementById('anak_id_hidden').value ? 'Edit Anak' : 'Tambah Anak') + '</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function showAnakList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('anak-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('anak-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('anak-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/anak-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            html += `<tr>
                <td>${i+1}</td>
                <td>${item.nama || '-'}</td>
                <td>${item.tempat_lahir || '-'}</td>
                <td>${item.tanggal_lahir || '-'}</td>
                <td>${item.pekerjaan || '-'}</td>
                <td><span class="badge-terverifikasi">Terverifikasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.akta_lahir ? `<a href="/storage/${item.akta_lahir}" target="_blank" title="Lihat Akta Lahir"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>` : `<i class="bi bi-file-earmark-pdf text-muted" title="Akta Lahir (kosong)"></i>`}
                    ${item.foto_anak ? `<a href="/storage/${item.foto_anak}" target="_blank" title="Lihat Foto Anak"><i class="bi bi-image" style="color:#f59e0b;"></i></a>` : `<i class="bi bi-image text-muted" title="Foto Anak (kosong)"></i>`}
                    <i class="bi bi-pencil" title="Ubah" onclick="editAnak(${JSON.stringify(item).replace(/"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusAnak(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('anak-body').innerHTML = html;
        const countEl = document.getElementById('anak-count');
        if(countEl) countEl.innerHTML = 'SHOWING <strong>' + (data.length?('1-'+data.length):'0') + '</strong> OF <strong>' + data.length + '</strong> ITEMS.';
        var list = document.getElementById('anak-list');
        var form = document.getElementById('anak-form');
        if(list) list.classList.remove('d-none');
        if(form) form.classList.add('d-none');
        if(!silent) setCrumbDetail('Anak');
    });
}

function editAnak(data){
    document.getElementById('anak_id_hidden').value = data.id || '';
    document.getElementById('anak_hubungan_keluarga').value = data.hubungan_keluarga || 'Anak Kandung';
    document.getElementById('anak_ke').value = data.anak_ke || '';
    document.getElementById('anak_pekerjaan').value = data.pekerjaan || 'Belum Bekerja';
    document.getElementById('anak_nama').value = data.nama || '';
    document.getElementById('anak_berhak_tunjangan').value = data.berhak_tunjangan || 'Ya';
    document.getElementById('anak_status_perkawinan').value = data.status_perkawinan || 'Belum Kawin';
    document.getElementById('anak_masih_hidup').value = data.masih_hidup || 'Ya';
    document.getElementById('anak_tempat_lahir').value = data.tempat_lahir || '';
    document.getElementById('anak_tanggal_lahir').value = data.tanggal_lahir || '';
    document.getElementById('anak_jenis_kelamin').value = data.jenis_kelamin || '';
    document.getElementById('anak_agama').value = data.agama || '';
    document.getElementById('anak_nik').value = data.nik || '';
    document.getElementById('anak_pendidikan_terakhir').value = data.pendidikan_terakhir || '';
    ['anak_akta_lahir','anak_foto_anak'].forEach(id=>{const el=document.getElementById(id); if(el) el.value='';});
    const setLbl=(id,path,empty)=>{const el=document.getElementById(id); if(path){el.innerHTML=`<a href="/storage/${path}" target="_blank" style="color:#2563eb;text-decoration:underline;">${path.split('/').pop()}</a>`;} else {el.textContent=empty;}};
    setLbl('anak_akta_lahir_label', data.akta_lahir, '(Tidak ada edoc)');
    setLbl('anak_foto_label', data.foto_anak, '(Tidak ada edoc)');
    showAnakForm();
}

function hapusAnak(id){
    if(!confirm('Anda yakin ingin menghapus data anak ini?')) return;
    fetch('/anak/' + id, { method:'DELETE', headers:{ 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') } })
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showAnakList(); alert('Data anak berhasil dihapus'); } else alert('Gagal menghapus data anak'); });
}

function simpanAnak(){
    if(!ensureActivePegawai()) return;
    var nama = document.getElementById('anak_nama').value;
    var jk = document.getElementById('anak_jenis_kelamin').value;
    if(!nama || !jk){ alert('Nama dan Jenis Kelamin wajib diisi.'); return; }
    var fd = new FormData();
    fd.append('pegawai_id', getActivePegawaiId());
    fd.append('hubungan_keluarga', document.getElementById('anak_hubungan_keluarga').value);
    fd.append('anak_ke', document.getElementById('anak_ke').value);
    fd.append('pekerjaan', document.getElementById('anak_pekerjaan').value);
    fd.append('nama', nama);
    fd.append('berhak_tunjangan', document.getElementById('anak_berhak_tunjangan').value);
    fd.append('status_perkawinan', document.getElementById('anak_status_perkawinan').value);
    fd.append('masih_hidup', document.getElementById('anak_masih_hidup').value);
    fd.append('tempat_lahir', document.getElementById('anak_tempat_lahir').value);
    fd.append('tanggal_lahir', document.getElementById('anak_tanggal_lahir').value);
    fd.append('jenis_kelamin', jk);
    fd.append('agama', document.getElementById('anak_agama').value);
    fd.append('nik', document.getElementById('anak_nik').value);
    fd.append('pendidikan_terakhir', document.getElementById('anak_pendidikan_terakhir').value);
    var id = document.getElementById('anak_id_hidden').value;
    if(id) fd.append('anak_id', id);
    var akta = document.getElementById('anak_akta_lahir').files[0];
    var foto = document.getElementById('anak_foto_anak').files[0];
    if(akta) fd.append('akta_lahir', akta);
    if(foto) fd.append('foto_anak', foto);

    fetch('/anak', { method:'POST', headers:{ 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }, body: fd })
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetAnakForm(); showAnakList(); alert(id ? 'Perubahan data anak berhasil disimpan.' : 'Data anak berhasil disimpan.'); } else alert(res.message || 'Gagal menyimpan data anak'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}

function resetOrtuForm(){
    document.getElementById('ortu_id_hidden').value='';
    ['ortu_nama','ortu_tanggal_menikah','ortu_tempat_lahir','ortu_tanggal_lahir','ortu_no_hp','ortu_nik'].forEach(id=>{const el=document.getElementById(id); if(el) el.value='';});
    document.getElementById('ortu_hubungan_keluarga').value='';
    document.getElementById('ortu_pekerjaan').value='Bapak/Ibu Rumah Tangga';
    document.getElementById('ortu_masih_hidup').value='Ya';
    document.getElementById('ortu_status_perkawinan').value='Kawin';
    document.getElementById('ortu_agama').value='';
    const f=document.getElementById('ortu_foto'); if(f) f.value='';
    document.getElementById('ortu_foto_label').textContent='(Tidak ada edoc)';
}
function showOrtuForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    var list = document.getElementById('ortu-list');
    var form = document.getElementById('ortu-form');
    if(list) list.classList.add('d-none');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Orang Tua</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">' + (document.getElementById('ortu_id_hidden').value ? 'Edit Orang Tua' : 'Tambah Orang Tua') + '</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}
function showOrtuList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('orangtua-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('orangtua-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('orangtua-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/ortu-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            html += `<tr>
                <td>${i+1}</td>
                <td>${item.hubungan_keluarga || '-'}</td>
                <td>${item.nama || '-'}</td>
                <td>${item.tempat_lahir || '-'}</td>
                <td>${item.tanggal_lahir || '-'}</td>
                <td>${item.pekerjaan || '-'}</td>
                <td><span class="badge-terverifikasi">Terverifikasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.foto ? `<a href="/storage/${item.foto}" target="_blank" title="Lihat Foto"><i class="bi bi-image" style="color:#f59e0b;"></i></a>` : `<i class="bi bi-image text-muted" title="Foto (kosong)"></i>`}
                    <i class="bi bi-pencil" title="Ubah" onclick="editOrtu(${JSON.stringify(item).replace(/"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusOrtu(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('ortu-body').innerHTML = html;
        const countEl=document.getElementById('ortu-count');
        if(countEl) countEl.innerHTML='SHOWING <strong>'+(data.length?('1-'+data.length):'0')+'</strong> OF <strong>'+data.length+'</strong> ITEMS.';
        var list = document.getElementById('ortu-list');
        var form = document.getElementById('ortu-form');
        if(list) list.classList.remove('d-none');
        if(form) form.classList.add('d-none');
        if(!silent) setCrumbDetail('Orang Tua');
    });
}
function editOrtu(data){
    document.getElementById('ortu_id_hidden').value=data.id||'';
    document.getElementById('ortu_hubungan_keluarga').value=data.hubungan_keluarga||'';
    document.getElementById('ortu_pekerjaan').value=data.pekerjaan||'Bapak/Ibu Rumah Tangga';
    document.getElementById('ortu_nama').value=data.nama||'';
    document.getElementById('ortu_masih_hidup').value=data.masih_hidup||'Ya';
    document.getElementById('ortu_status_perkawinan').value=data.status_perkawinan||'Kawin';
    document.getElementById('ortu_tanggal_menikah').value=data.tanggal_menikah||'';
    document.getElementById('ortu_tempat_lahir').value=data.tempat_lahir||'';
    document.getElementById('ortu_tanggal_lahir').value=data.tanggal_lahir||'';
    document.getElementById('ortu_no_hp').value=data.no_hp||'';
    document.getElementById('ortu_nik').value=data.nik||'';
    document.getElementById('ortu_agama').value=data.agama||'';
    const f=document.getElementById('ortu_foto'); if(f) f.value='';
    const lbl=document.getElementById('ortu_foto_label');
    if(data.foto){ lbl.innerHTML=`<a href="/storage/${data.foto}" target="_blank" style="color:#2563eb;text-decoration:underline;">${data.foto.split('/').pop()}</a>`; } else { lbl.textContent='(Tidak ada edoc)'; }
    showOrtuForm();
}
function hapusOrtu(id){
    if(!confirm('Anda yakin ingin menghapus data orang tua ini?')) return;
    fetch('/ortu/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showOrtuList(); alert('Data orang tua berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function simpanOrtu(){
    if(!ensureActivePegawai()) return;
    var nama=document.getElementById('ortu_nama').value;
    var hub=document.getElementById('ortu_hubungan_keluarga').value;
    if(!nama || !hub){ alert('Hubungan Keluarga dan Nama wajib diisi.'); return; }
    var fd=new FormData();
    fd.append('pegawai_id', getActivePegawaiId());
    fd.append('hubungan_keluarga',hub);
    fd.append('pekerjaan',document.getElementById('ortu_pekerjaan').value);
    fd.append('nama',nama);
    fd.append('masih_hidup',document.getElementById('ortu_masih_hidup').value);
    fd.append('status_perkawinan',document.getElementById('ortu_status_perkawinan').value);
    fd.append('tanggal_menikah',document.getElementById('ortu_tanggal_menikah').value);
    fd.append('tempat_lahir',document.getElementById('ortu_tempat_lahir').value);
    fd.append('tanggal_lahir',document.getElementById('ortu_tanggal_lahir').value);
    fd.append('no_hp',document.getElementById('ortu_no_hp').value);
    fd.append('nik',document.getElementById('ortu_nik').value);
    fd.append('agama',document.getElementById('ortu_agama').value);
    var id=document.getElementById('ortu_id_hidden').value;
    if(id) fd.append('ortu_id',id);
    var foto=document.getElementById('ortu_foto').files[0];
    if(foto) fd.append('foto',foto);
    fetch('/ortu',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetOrtuForm(); showOrtuList(); alert(id?'Perubahan data orang tua berhasil disimpan.':'Data orang tua berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}

function resetSaudaraForm(){
    document.getElementById('saudara_id_hidden').value='';
    ['saudara_nama','saudara_tanggal_menikah','saudara_tempat_lahir','saudara_tanggal_lahir','saudara_no_hp','saudara_nik'].forEach(id=>{const el=document.getElementById(id); if(el) el.value='';});
    document.getElementById('saudara_hubungan_keluarga').value='Saudara Kandung';
    document.getElementById('saudara_pekerjaan').value='Lain-lain';
    document.getElementById('saudara_masih_hidup').value='Ya';
    document.getElementById('saudara_status_perkawinan').value='Kawin';
    document.getElementById('saudara_jenis_kelamin').value='';
    document.getElementById('saudara_agama').value='';
    const f=document.getElementById('saudara_foto'); if(f) f.value='';
    document.getElementById('saudara_foto_label').textContent='(Tidak ada edoc)';
}
function showSaudaraForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    var list = document.getElementById('saudara-list');
    var form = document.getElementById('saudara-form');
    if(list) list.classList.add('d-none');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Daftar Saudara</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">' + (document.getElementById('saudara_id_hidden').value ? 'Edit Saudara' : 'Tambah Saudara') + '</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}
function showSaudaraList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('saudara-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('saudara-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('saudara-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/saudara-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            html += `<tr>
                <td>${i+1}</td>
                <td>${item.hubungan_keluarga || '-'}</td>
                <td>${item.nama || '-'}</td>
                <td>${item.jenis_kelamin || '-'}</td>
                <td>${item.pekerjaan || '-'}</td>
                <td><span class="badge-terverifikasi">Terverifikasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.foto ? `<a href="/storage/${item.foto}" target="_blank" title="Lihat Foto"><i class="bi bi-image" style="color:#f59e0b;"></i></a>` : `<i class="bi bi-image text-muted" title="Foto (kosong)"></i>`}
                    <i class="bi bi-pencil" title="Ubah" onclick="editSaudara(${JSON.stringify(item).replace(/"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusSaudara(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('saudara-body').innerHTML = html;
        const countEl=document.getElementById('saudara-count');
        if(countEl) countEl.innerHTML='SHOWING <strong>'+(data.length?('1-'+data.length):'0')+'</strong> OF <strong>'+data.length+'</strong> ITEMS.';
        var list = document.getElementById('saudara-list');
        var form = document.getElementById('saudara-form');
        if(list) list.classList.remove('d-none');
        if(form) form.classList.add('d-none');
        if(!silent) setCrumbDetail('Daftar Saudara');
    });
}
function editSaudara(data){
    document.getElementById('saudara_id_hidden').value=data.id||'';
    document.getElementById('saudara_hubungan_keluarga').value=data.hubungan_keluarga||'Saudara Kandung';
    document.getElementById('saudara_pekerjaan').value=data.pekerjaan||'Lain-lain';
    document.getElementById('saudara_nama').value=data.nama||'';
    document.getElementById('saudara_masih_hidup').value=data.masih_hidup||'Ya';
    document.getElementById('saudara_status_perkawinan').value=data.status_perkawinan||'Kawin';
    document.getElementById('saudara_tanggal_menikah').value=data.tanggal_menikah||'';
    document.getElementById('saudara_tempat_lahir').value=data.tempat_lahir||'';
    document.getElementById('saudara_tanggal_lahir').value=data.tanggal_lahir||'';
    document.getElementById('saudara_jenis_kelamin').value=data.jenis_kelamin||'';
    document.getElementById('saudara_agama').value=data.agama||'';
    document.getElementById('saudara_no_hp').value=data.no_hp||'';
    document.getElementById('saudara_nik').value=data.nik||'';
    const f=document.getElementById('saudara_foto'); if(f) f.value='';
    const lbl=document.getElementById('saudara_foto_label');
    if(data.foto){ lbl.innerHTML=`<a href="/storage/${data.foto}" target="_blank" style="color:#2563eb;text-decoration:underline;">${data.foto.split('/').pop()}</a>`; } else { lbl.textContent='(Tidak ada edoc)'; }
    showSaudaraForm();
}
function hapusSaudara(id){
    if(!confirm('Anda yakin ingin menghapus data saudara ini?')) return;
    fetch('/saudara/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showSaudaraList(); alert('Data saudara berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function simpanSaudara(){
    if(!ensureActivePegawai()) return;
    var nama=document.getElementById('saudara_nama').value;
    var jk=document.getElementById('saudara_jenis_kelamin').value;
    if(!nama||!jk){ alert('Nama dan Jenis Kelamin wajib diisi.'); return; }
    var fd=new FormData();
    fd.append('pegawai_id', getActivePegawaiId());
    fd.append('hubungan_keluarga',document.getElementById('saudara_hubungan_keluarga').value);
    fd.append('pekerjaan',document.getElementById('saudara_pekerjaan').value);
    fd.append('nama',nama);
    fd.append('masih_hidup',document.getElementById('saudara_masih_hidup').value);
    fd.append('status_perkawinan',document.getElementById('saudara_status_perkawinan').value);
    fd.append('tanggal_menikah',document.getElementById('saudara_tanggal_menikah').value);
    fd.append('tempat_lahir',document.getElementById('saudara_tempat_lahir').value);
    fd.append('tanggal_lahir',document.getElementById('saudara_tanggal_lahir').value);
    fd.append('jenis_kelamin',jk);
    fd.append('agama',document.getElementById('saudara_agama').value);
    fd.append('no_hp',document.getElementById('saudara_no_hp').value);
    fd.append('nik',document.getElementById('saudara_nik').value);
    var id=document.getElementById('saudara_id_hidden').value;
    if(id) fd.append('saudara_id',id);
    var foto=document.getElementById('saudara_foto').files[0];
    if(foto) fd.append('foto',foto);
    fetch('/saudara',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetSaudaraForm(); showSaudaraList(); alert(id?'Perubahan data saudara berhasil disimpan.':'Data saudara berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}

var EDIT_FORM_LABELS = {
    'alamat-list': 'Alamat',
    'kartu-list': 'Kartu',
    'pasangan-list': 'Pasangan',
    'anak-list': 'Anak',
    'ortu-list': 'Orang Tua',
    'saudara-list': 'Saudara',
    'riwayat-penghargaan-list': 'Riwayat Penghargaan',
    'riwayat-prestasi-list': 'Riwayat Prestasi',
    'perubahan-nama-list': 'Perubahan Nama'
};

function showFormByList(listId){
    switch(listId){
        case 'alamat-list': showAlamatForm(); break;
        case 'kartu-list': showKartuForm(); break;
        case 'pasangan-list': showPasanganForm(); break;
        case 'anak-list': showAnakForm(); break;
        case 'ortu-list': showOrtuForm(); break;
        case 'saudara-list': showSaudaraForm(); break;
        case 'riwayat-penghargaan-list': showRiwayatPenghargaanForm(); break;
        case 'riwayat-prestasi-list': showRiwayatPrestasiForm(); break;
        case 'perubahan-nama-list': showPerubahanNamaForm(); break;
    }
}

function resetPerubahanNamaForm(){
    document.getElementById('perubahan_nama_id_hidden').value='';
    document.getElementById('nama_lama').value='';
    document.getElementById('nama_baru').value='';
    document.getElementById('nama_no_sk').value='';
    document.getElementById('nama_tanggal_sk').value='';
    document.getElementById('nama_tmt_baru').value='';
    const f=document.getElementById('nama_sk_file'); if(f) f.value='';
    document.getElementById('nama_sk_label').textContent='(Tidak ada edoc)';
}
function showPerubahanNamaList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('perubahan-nama-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('perubahan-nama-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('perubahan-nama-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/perubahan-nama-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            html += `<tr>
                <td>${i+1}</td>
                <td>${item.nama_lama || '-'}</td>
                <td>${item.nama_baru || '-'}</td>
                <td>${item.no_sk || '-'}</td>
                <td>${item.tanggal_sk || '-'}</td>
                <td>${item.tmt_nama_baru || '-'}</td>
                <td><span class="badge-terverifikasi">Terverifikasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.sk_file ? `<a href="/storage/${item.sk_file}" target="_blank" title="Lihat SK"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>` : `<i class="bi bi-file-earmark-pdf text-muted" title="SK (kosong)"></i>`}
                    <i class="bi bi-pencil" title="Ubah" onclick="editPerubahanNama(${JSON.stringify(item).replace(/"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusPerubahanNama(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('perubahan-nama-body').innerHTML = html;
        const countEl=document.getElementById('perubahan-nama-count');
        if(countEl) countEl.innerHTML='SHOWING <strong>'+(data.length?('1-'+data.length):'0')+'</strong> OF <strong>'+data.length+'</strong> ITEMS.';
        var list = document.getElementById('perubahan-nama-list');
        var form = document.getElementById('perubahan-nama-form');
        if(list) list.classList.remove('d-none');
        if(form) form.classList.add('d-none');
        if(!silent) setCrumbDetail('Riwayat Perubahan Nama');
    });
}

function showPerubahanNamaForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    var list = document.getElementById('perubahan-nama-list');
    var form = document.getElementById('perubahan-nama-form');
    if(list) list.classList.add('d-none');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Perubahan Nama</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">' + (document.getElementById('perubahan_nama_id_hidden').value ? 'Edit Perubahan Nama' : 'Tambah Perubahan Nama') + '</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}
function editPerubahanNama(data){
    document.getElementById('perubahan_nama_id_hidden').value=data.id||'';
    document.getElementById('nama_lama').value=data.nama_lama||'';
    document.getElementById('nama_baru').value=data.nama_baru||'';
    document.getElementById('nama_no_sk').value=data.no_sk||'';
    document.getElementById('nama_tanggal_sk').value=data.tanggal_sk||'';
    document.getElementById('nama_tmt_baru').value=data.tmt_nama_baru||'';
    const f=document.getElementById('nama_sk_file'); if(f) f.value='';
    const lbl=document.getElementById('nama_sk_label');
    if(data.sk_file){ lbl.innerHTML=`<a href="/storage/${data.sk_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${data.sk_file.split('/').pop()}</a>`; } else { lbl.textContent='(Tidak ada edoc)'; }
    showPerubahanNamaForm();
}
function hapusPerubahanNama(id){
    if(!confirm('Anda yakin ingin menghapus data perubahan nama ini?')) return;
    fetch('/perubahan-nama/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showPerubahanNamaList(); alert('Data perubahan nama berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function simpanPerubahanNama(){
    if(!ensureActivePegawai()) return;
    var lama=document.getElementById('nama_lama').value;
    var baru=document.getElementById('nama_baru').value;
    if(!lama||!baru){ alert('Nama Lama dan Nama Baru wajib diisi.'); return; }
    var fd=new FormData();
    fd.append('pegawai_id', getActivePegawaiId());
    fd.append('nama_lama',lama);
    fd.append('nama_baru',baru);
    fd.append('no_sk',document.getElementById('nama_no_sk').value);
    fd.append('tanggal_sk',document.getElementById('nama_tanggal_sk').value);
    fd.append('tmt_nama_baru',document.getElementById('nama_tmt_baru').value);
    var id=document.getElementById('perubahan_nama_id_hidden').value;
    if(id) fd.append('perubahan_nama_id',id);
    var sk=document.getElementById('nama_sk_file').files[0];
    if(sk) fd.append('sk_file',sk);
    fetch('/perubahan-nama',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetPerubahanNamaForm(); showPerubahanNamaList(); alert(id?'Perubahan data nama berhasil disimpan.':'Data perubahan nama berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}

function resetPenghargaanForm(){
    document.getElementById('penghargaan_id_hidden').value='';
    document.querySelectorAll('.penghargaan-field[data-field]').forEach(f=>{ f.value=''; });
    const fi=document.getElementById('ph_sertifikat_file'); if(fi) fi.value='';
    const lb=document.getElementById('ph_sertifikat_label'); if(lb) lb.textContent='(Tidak ada edoc)';
    const t=document.getElementById('penghargaan-form-title'); if(t) t.textContent='Tambah Penghargaan';
}
function showPenghargaanList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('penghargaan-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('penghargaan-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('penghargaan-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/penghargaan-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            html += `<tr class="${i%2===0?'da-row-gray':''}">
                <td>${i+1}</td>
                <td>${item.nama_tanda_jasa||'-'}</td>
                <td>${item.nama_penghargaan||'-'}</td>
                <td>-</td>
                <td>${item.tahun||'-'}</td>
                <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.sertifikat_file ? `<a href="/storage/${item.sertifikat_file}" target="_blank" title="Lihat Sertifikat"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>` : ``}
                    <i class="bi bi-pencil" title="Ubah" onclick="editPenghargaan(${JSON.stringify(item).replace(/\"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusPenghargaan(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('penghargaan-body').innerHTML = html || '<tr><td colspan="7" style="text-align:center;color:#888;">Tidak ada data.</td></tr>';
        const countEl=document.getElementById('penghargaan-count');
        if(countEl) countEl.innerHTML='SHOWING <strong>'+(data.length?('1-'+data.length):'0')+'</strong> OF <strong>'+data.length+'</strong> ITEM.';
        document.getElementById('penghargaan-list').classList.remove('d-none');
        document.getElementById('penghargaan-form').classList.add('d-none');
        if(!silent) setCrumbDetail('Riwayat Penghargaan');
    }).catch(err=>{ console.error(err); document.getElementById('penghargaan-list').classList.remove('d-none'); document.getElementById('penghargaan-form').classList.add('d-none'); });
}
function showRiwayatPenghargaanList(silent){ showPenghargaanList(silent); }
function showPenghargaanForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    ['penghargaan-list'].forEach(function(id){ var el=document.getElementById(id); if(el) el.classList.add('d-none'); });
    var form=document.getElementById('penghargaan-form'); if(form) form.classList.remove('d-none');
    const editing = isEdit===true || !!document.getElementById('penghargaan_id_hidden').value;
    const t=document.getElementById('penghargaan-form-title'); if(t) t.textContent = editing ? 'Edit Penghargaan' : 'Tambah Penghargaan';
    var el=document.getElementById('crumb-detail');
    if(el) el.innerHTML = '<span class="cg-seg">Penghargaan</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">'+(editing?'Edit Penghargaan':'Tambah Penghargaan')+'</span>';
    window.scrollTo({top:0,behavior:'smooth'});
}
function showRiwayatPenghargaanForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return; resetPenghargaanForm(); showPenghargaanForm(); }
function openPenghargaanSyncModal(){
    var modal = new bootstrap.Modal(document.getElementById('modal-penghargaan-sync'));
    modal.show();
}
function editPenghargaan(item){
    resetPenghargaanForm();
    document.getElementById('penghargaan_id_hidden').value=item.id||'';
    document.querySelectorAll('.penghargaan-field[data-field]').forEach(f=>{ const k=f.getAttribute('data-field'); if(item[k]!==undefined&&item[k]!==null) f.value=item[k]; });
    const lb=document.getElementById('ph_sertifikat_label');
    if(item.sertifikat_file){ lb.innerHTML=`<a href="/storage/${item.sertifikat_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${item.sertifikat_file.split('/').pop()}</a>`; } else { lb.textContent='(Tidak ada edoc)'; }
    showPenghargaanForm(true);
}
function hapusPenghargaan(id){
    if(!confirm('Anda yakin ingin menghapus data penghargaan ini?')) return;
    fetch('/penghargaan/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showPenghargaanList(); alert('Data penghargaan berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function simpanPenghargaan(){
    if(!ensureActivePegawai()) return;
    var form = document.getElementById('penghargaan-form');
    var ok = true;
    form.querySelectorAll('.penghargaan-field[required]').forEach(function(f){
        var field = f.closest('.ph-field');
        if(f.offsetParent === null) return;
        if(!f.value){ if(field) field.classList.add('invalid-field'); ok=false; } else { if(field) field.classList.remove('invalid-field'); }
    });
    const id=document.getElementById('penghargaan_id_hidden').value;
    const file=document.getElementById('ph_sertifikat_file').files[0];
    if(!id && !file){ alert('Sertifikat wajib diupload.'); return; }
    if(!ok){ alert('Lengkapi field wajib penghargaan.'); return; }
    var fd=new FormData(); fd.append('pegawai_id', getActivePegawaiId());
    if(id) fd.append('penghargaan_id',id);
    form.querySelectorAll('.penghargaan-field[data-field]').forEach(function(f){ fd.append(f.getAttribute('data-field'), f.value); });
    if(file) fd.append('sertifikat_file',file);
    fetch('/penghargaan',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetPenghargaanForm(); showPenghargaanList(); alert(id?'Perubahan penghargaan berhasil disimpan.':'Penghargaan baru berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}

function resetIhkpForm(){
    document.getElementById('ihkp_id_hidden').value='';
    document.querySelectorAll('.ihkp-input[data-field]').forEach(f=>{ if(f.tagName==='SELECT') f.selectedIndex=0; else f.value=''; });
    const fi=document.getElementById('ihkp_dok_file'); if(fi) fi.value='';
    const lb=document.getElementById('ihkp_dok_label'); if(lb) lb.textContent='(Tidak ada edoc)';
    const t=document.getElementById('ihkp-form-title'); if(t) t.textContent='Tambah Riwayat LHKPN/LHKASN';
}
function fillIhkpTahun(){
    var tahunSelect = document.getElementById('ihkp-tahun');
    if(tahunSelect && tahunSelect.options.length <= 1){
        var currentYear = new Date().getFullYear();
        for(var y = currentYear; y >= 2000; y--){
            var opt = document.createElement('option'); opt.value = y; opt.textContent = y; tahunSelect.appendChild(opt);
        }
    }
}
function showIhkpList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('ihkp-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('ihkp-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('ihkp-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/lhkp-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            html += `<tr class="${i%2===0?'da-row-gray':''}">
                <td>${i+1}</td>
                <td>${item.tahun||'-'}</td>
                <td><span class="text-success fw-bold">${item.status_pelaporan||'-'}</span></td>
                <td>${item.tanggal_kirim_laporan||'-'}</td>
                <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.dokumen_lhkp_file ? `<a href="/storage/${item.dokumen_lhkp_file}" target="_blank" title="Lihat Dokumen"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>` : ``}
                    <i class="bi bi-pencil" title="Ubah" onclick="editIhkp(${JSON.stringify(item).replace(/\"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusIhkp(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('ihkp-body').innerHTML = html || '<tr><td colspan="6" style="text-align:center;color:#888;">Tidak ada data.</td></tr>';
        const countEl=document.getElementById('ihkp-count');
        if(countEl) countEl.innerHTML='SHOWING <strong>'+(data.length?('1-'+data.length):'0')+'</strong> OF <strong>'+data.length+'</strong> ITEMS.';
        document.getElementById('ihkp-list').classList.remove('d-none');
        document.getElementById('ihkp-form').classList.add('d-none');
        if(!silent) setCrumbDetail('Riwayat LHKPN/LHKASN');
    }).catch(err=>{ console.error(err); document.getElementById('ihkp-list').classList.remove('d-none'); document.getElementById('ihkp-form').classList.add('d-none'); });
}
function showIhkpForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    ['ihkp-list'].forEach(function(id){ var el=document.getElementById(id); if(el) el.classList.add('d-none'); });
    var form=document.getElementById('ihkp-form'); if(form) form.classList.remove('d-none');
    fillIhkpTahun();
    const editing = isEdit===true || !!document.getElementById('ihkp_id_hidden').value;
    const t=document.getElementById('ihkp-form-title'); if(t) t.textContent = editing ? 'Edit Riwayat LHKPN/LHKASN' : 'Tambah Riwayat LHKPN/LHKASN';
    var el=document.getElementById('crumb-detail');
    if(el) el.innerHTML = '<span class="cg-seg">LHKP</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">'+(editing?'Edit Riwayat LHKPN/LHKASN':'Tambah Riwayat LHKPN/LHKASN')+'</span>';
    window.scrollTo({top:0,behavior:'smooth'});
}
function editIhkp(item){
    resetIhkpForm(); fillIhkpTahun();
    document.getElementById('ihkp_id_hidden').value=item.id||'';
    document.querySelectorAll('.ihkp-input[data-field]').forEach(f=>{ const k=f.getAttribute('data-field'); if(item[k]!==undefined&&item[k]!==null) f.value=item[k]; });
    const lb=document.getElementById('ihkp_dok_label');
    if(item.dokumen_lhkp_file){ lb.innerHTML=`<a href="/storage/${item.dokumen_lhkp_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${item.dokumen_lhkp_file.split('/').pop()}</a>`; } else { lb.textContent='(Tidak ada edoc)'; }
    showIhkpForm(true);
}
function hapusIhkp(id){
    if(!confirm('Anda yakin ingin menghapus data LHKP ini?')) return;
    fetch('/lhkp/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showIhkpList(); alert('Data LHKP berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function simpanIhkp(){
    if(!ensureActivePegawai()) return;
    var form = document.getElementById('ihkp-form');
    var ok = true;
    form.querySelectorAll('.ihkp-input[required]').forEach(function(f){
        var field = f.closest('.ihkp-field');
        if(f.offsetParent === null) return;
        if(!f.value){ if(field) field.classList.add('invalid-field'); ok=false; } else { if(field) field.classList.remove('invalid-field'); }
    });
    const id=document.getElementById('ihkp_id_hidden').value;
    const file=document.getElementById('ihkp_dok_file').files[0];
    if(!id && !file){ alert('Dokumen LHKPN/LHKASN wajib diupload.'); return; }
    if(!ok){ alert('Lengkapi field wajib LHKP.'); return; }
    var fd=new FormData(); fd.append('pegawai_id', getActivePegawaiId());
    if(id) fd.append('lhkp_id',id);
    form.querySelectorAll('.ihkp-input[data-field]').forEach(function(f){ fd.append(f.getAttribute('data-field'), f.value); });
    if(file) fd.append('dokumen_lhkp_file',file);
    fetch('/lhkp',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetIhkpForm(); showIhkpList(); alert(id?'Perubahan LHKP berhasil disimpan.':'Riwayat LHKPN/LHKASN baru berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}

function resetCutiIjinForm(){
    document.getElementById('cuti_ijin_id_hidden').value='';
    document.querySelectorAll('.cuti-ijin-field[data-field]').forEach(f=>{ if(f.tagName==='SELECT') f.selectedIndex=0; else f.value=''; });
    ['ci_sk_file','ci_pendukung_file'].forEach(id=>{ const el=document.getElementById(id); if(el) el.value=''; });
    ['ci_sk_label','ci_pendukung_label'].forEach(id=>{ const el=document.getElementById(id); if(el) el.textContent='(Tidak ada edoc)'; });
    const t=document.getElementById('cuti-ijin-form-title'); if(t) t.textContent='Tambah Cuti/Ijin';
}
function showCutiIjinList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('cuti-ijin-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('cuti-ijin-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('cuti-ijin-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/cuti-ijin-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            const periode = (item.tanggal_mulai||'-') + ' - ' + (item.tanggal_selesai||'-');
            html += `<tr class="${i%2===0?'da-row-gray':''}">
                <td>${i+1}</td>
                <td>${item.jenis_cuti_ijin||'-'}</td>
                <td>${periode}</td>
                <td>${item.jumlah_hari ?? '-'}</td>
                <td>${item.alasan||'-'}</td>
                <td>${item.nomor_sk||'-'}</td>
                <td>${item.tanggal_sk||'-'}</td>
                <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.dokumen_sk_file ? `<a href="/storage/${item.dokumen_sk_file}" target="_blank" title="Lihat Dokumen SK"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>` : ``}
                    <i class="bi bi-pencil" title="Ubah" onclick="editCutiIjin(${JSON.stringify(item).replace(/\"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusCutiIjin(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('cuti-ijin-body').innerHTML = html || '<tr><td colspan="9" style="text-align:center;color:#888;">Tidak ada data.</td></tr>';
        const countEl=document.getElementById('cuti-ijin-count');
        if(countEl) countEl.innerHTML='SHOWING <strong>'+(data.length?('1-'+data.length):'0')+'</strong> OF <strong>'+data.length+'</strong> ITEMS.';
        document.getElementById('cuti-ijin-list').classList.remove('d-none');
        document.getElementById('cuti-ijin-form').classList.add('d-none');
        if(!silent) setCrumbDetail('Riwayat Cuti/Ijin');
    }).catch(err=>{ console.error(err); document.getElementById('cuti-ijin-list').classList.remove('d-none'); document.getElementById('cuti-ijin-form').classList.add('d-none'); });
}
function showCutiIjinForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    ['cuti-ijin-list'].forEach(function(id){ var el=document.getElementById(id); if(el) el.classList.add('d-none'); });
    var form=document.getElementById('cuti-ijin-form'); if(form) form.classList.remove('d-none');
    const editing = isEdit===true || !!document.getElementById('cuti_ijin_id_hidden').value;
    const t=document.getElementById('cuti-ijin-form-title'); if(t) t.textContent = editing ? 'Edit Cuti/Ijin' : 'Tambah Cuti/Ijin';
    var el=document.getElementById('crumb-detail');
    if(el) el.innerHTML = '<span class="cg-seg">Cuti/Ijin</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">'+(editing?'Edit Cuti/Ijin':'Tambah Cuti/Ijin')+'</span>';
    window.scrollTo({top:0,behavior:'smooth'});
}
function editCutiIjin(item){
    resetCutiIjinForm();
    document.getElementById('cuti_ijin_id_hidden').value=item.id||'';
    document.querySelectorAll('.cuti-ijin-field[data-field]').forEach(f=>{ const k=f.getAttribute('data-field'); if(item[k]!==undefined&&item[k]!==null) f.value=item[k]; });
    const map={dokumen_sk_file:'ci_sk_label',dokumen_pendukung_file:'ci_pendukung_label'};
    Object.keys(map).forEach(k=>{ const lb=document.getElementById(map[k]); if(item[k]) lb.innerHTML=`<a href="/storage/${item[k]}" target="_blank" style="color:#2563eb;text-decoration:underline;">${item[k].split('/').pop()}</a>`; else lb.textContent='(Tidak ada edoc)'; });
    showCutiIjinForm(true);
}
function hapusCutiIjin(id){
    if(!confirm('Anda yakin ingin menghapus data cuti/ijin ini?')) return;
    fetch('/cuti-ijin/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showCutiIjinList(); alert('Data cuti/ijin berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function simpanCutiIjin(){
    if(!ensureActivePegawai()) return;
    var form = document.getElementById('cuti-ijin-form');
    var ok = true;
    form.querySelectorAll('.cuti-ijin-field[required]').forEach(function(f){
        var field = f.closest('.ci-field');
        if(f.offsetParent === null) return;
        if(!f.value){ if(field) field.classList.add('invalid-field'); ok=false; } else { if(field) field.classList.remove('invalid-field'); }
    });
    const id=document.getElementById('cuti_ijin_id_hidden').value;
    const skFile=document.getElementById('ci_sk_file').files[0];
    if(!id && !skFile){ alert('Dokumen SK wajib diupload.'); return; }
    if(!ok){ alert('Lengkapi field wajib cuti/ijin.'); return; }
    var fd=new FormData(); fd.append('pegawai_id', getActivePegawaiId());
    if(id) fd.append('cuti_ijin_id',id);
    form.querySelectorAll('.cuti-ijin-field[data-field]').forEach(function(f){ fd.append(f.getAttribute('data-field'), f.value); });
    if(skFile) fd.append('dokumen_sk_file',skFile);
    const pend=document.getElementById('ci_pendukung_file').files[0]; if(pend) fd.append('dokumen_pendukung_file',pend);
    fetch('/cuti-ijin',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetCutiIjinForm(); showCutiIjinList(); alert(id?'Perubahan cuti/ijin berhasil disimpan.':'Cuti/Ijin baru berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}

function showRiwayatPrestasiList(silent){
    var list = document.getElementById('riwayat-prestasi-list');
    var form = document.getElementById('riwayat-prestasi-form');
    if(list) list.classList.remove('d-none');
    if(form) form.classList.add('d-none');
    if(!silent) setCrumbDetail('Riwayat Prestasi');
}

function showRiwayatPrestasiForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    var list = document.getElementById('riwayat-prestasi-list');
    var form = document.getElementById('riwayat-prestasi-form');
    if(list) list.classList.add('d-none');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Riwayat Prestasi</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">Tambah Riwayat Prestasi</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function simpanRiwayatPrestasi(){
    if(!ensureActivePegawai()) return;
    var form = document.getElementById('riwayat-prestasi-form');
    if(isEditForm(form)){
        applyEditFormToRow(form);
        resetEditForm(form);
        showRiwayatPrestasiList();
        showAlert('Perubahan riwayat prestasi berhasil disimpan.');
    } else {
        showRiwayatPrestasiList();
        showAlert('Riwayat prestasi baru berhasil disimpan.');
    }
}

function resetPengembanganForm(){
    document.getElementById('pengembangan_id_hidden').value='';
    document.querySelectorAll('.pengembangan-field[data-field]').forEach(f=>{ if(f.tagName==='SELECT') f.selectedIndex=0; else f.value=''; });
    const fi=document.getElementById('pengembangan_bukti_file'); if(fi) fi.value='';
    const lb=document.getElementById('pengembangan_bukti_label'); if(lb) lb.textContent='(Tidak ada edoc)';
    const t=document.getElementById('pengembangan-form-title'); if(t) t.textContent='Tambah Riwayat Pengembangan Kompetensi';
}
function showPengembanganList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('pengembangan-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('pengembangan-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('pengembangan-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/pengembangan-kompetensi-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            const statusBadge = (item.status==='Selesai')
                ? '<span class="badge-mdp done">Selesai</span>'
                : '<span class="badge-mdp pending">'+(item.status||'-')+'</span>';
            const bukti = item.bukti_dokumen_file
                ? `<a href="/storage/${item.bukti_dokumen_file}" target="_blank" title="Lihat Bukti Dokumen"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>`
                : `<i class="bi bi-file-earmark-pdf" style="color:#d1d5db;" title="Bukti Dokumen (kosong)"></i>`;
            html += `<tr>
                <td>${i+1}</td>
                <td>${item.jenis_kegiatan||'-'}</td>
                <td>${item.uraian||'-'}</td>
                <td>${item.tahun||'-'}</td>
                <td>${statusBadge}</td>
                <td class="aksi" style="white-space:nowrap;">
                    ${bukti}
                    <i class="bi bi-pencil" title="Ubah" onclick="editPengembangan(${JSON.stringify(item).replace(/"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusPengembangan(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('pengembangan-body').innerHTML = html || '<tr><td colspan="6" style="text-align:center;color:#888;">Tidak ada data.</td></tr>';
        document.getElementById('pengembangan-list').classList.remove('d-none');
        document.getElementById('pengembangan-form').classList.add('d-none');
        if(!silent) setCrumbDetail('Detail Riwayat Pengembangan');
    }).catch(()=>{ 
        document.getElementById('pengembangan-list').classList.remove('d-none');
        document.getElementById('pengembangan-form').classList.add('d-none');
        if(!silent) setCrumbDetail('Detail Riwayat Pengembangan');
    });
}
function showRiwayatPengembanganList(silent){ showPengembanganList(silent); }
function showPengembanganForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    document.getElementById('pengembangan-list').classList.add('d-none');
    document.getElementById('pengembangan-form').classList.remove('d-none');
    const t=document.getElementById('pengembangan-form-title');
    const editing = isEdit===true || !!document.getElementById('pengembangan_id_hidden').value;
    if(t) t.textContent = editing ? 'Edit Riwayat Pengembangan Kompetensi' : 'Tambah Riwayat Pengembangan Kompetensi';
    var el=document.getElementById('crumb-detail');
    if(el) el.innerHTML = '<span class="cg-seg">Pengembangan Kompetensi</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">'+(editing?'Edit':'Tambah')+'</span>';
    window.scrollTo({top:0,behavior:'smooth'});
}
function editPengembangan(item){
    resetPengembanganForm();
    document.getElementById('pengembangan_id_hidden').value=item.id||'';
    document.querySelectorAll('.pengembangan-field[data-field]').forEach(f=>{ const k=f.getAttribute('data-field'); if(item[k]!==undefined&&item[k]!==null) f.value=item[k]; });
    const lb=document.getElementById('pengembangan_bukti_label');
    if(item.bukti_dokumen_file){ lb.innerHTML=`<a href="/storage/${item.bukti_dokumen_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${item.bukti_dokumen_file.split('/').pop()}</a>`; }
    else { lb.textContent='(Tidak ada edoc)'; }
    showPengembanganForm(true);
}
function hapusPengembangan(id){
    if(!confirm('Anda yakin ingin menghapus data ini?')) return;
    fetch('/pengembangan-kompetensi/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showPengembanganList(); alert('Data berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function simpanPengembangan(){
    if(!ensureActivePegawai()) return;
    const jenis=document.getElementById('pengembangan_jenis_kegiatan').value.trim();
    const uraian=document.getElementById('pengembangan_uraian').value.trim();
    const tahun=document.getElementById('pengembangan_tahun').value.trim();
    const status=document.getElementById('pengembangan_status').value;
    if(!jenis||!uraian||!tahun||!status){ alert('Lengkapi field wajib (Jenis Kegiatan, Uraian, Tahun, Status).'); return; }
    var fd=new FormData(); fd.append('pegawai_id', getActivePegawaiId());
    const id=document.getElementById('pengembangan_id_hidden').value; if(id) fd.append('pengembangan_id',id);
    document.querySelectorAll('.pengembangan-field[data-field]').forEach(f=>fd.append(f.getAttribute('data-field'), f.value));
    const file=document.getElementById('pengembangan_bukti_file').files[0]; if(file) fd.append('bukti_dokumen_file',file);
    fetch('/pengembangan-kompetensi',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetPengembanganForm(); showPengembanganList(); alert(id?'Perubahan berhasil disimpan.':'Data berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}

/* ================= Action views (LOG / Edit / Lihat / Hapus / Perubahan / Ekspor) ================= */
var AKSI_LOG_STORE = {};

function aksiLog(sect){
    var key = 'log-' + sect;
    if(!AKSI_LOG_STORE[key]){
        AKSI_LOG_STORE[key] = [
            { date: '04 Des 2026 09:15', user: 'novita.diastuti', action: 'Ubah ' + sect, detail: 'Perbarui data ' + sect },
            { date: '03 Des 2026 14:22', user: 'novita.diastuti', action: 'Lihat ' + sect, detail: 'Melihat detail ' + sect },
            { date: '01 Nov 2026 10:05', user: 'admin', action: 'Validasi', detail: 'Data ' + sect + ' divalidasi' }
        ];
    }
    var rows = AKSI_LOG_STORE[key].map(function(l){
        return '<tr><td>' + l.date + '</td><td>' + l.user + '</td><td>' + l.action + '</td><td>' + l.detail + '</td></tr>';
    }).join('');
    openModalPanel('LOG — ' + sect,
        '<table class="daftar-table" style="margin:0;"><thead><tr><th>WAKTU</th><th>USER</th><th>AKSI</th><th>KETERANGAN</th></tr></thead><tbody>' + rows + '</tbody></table>',
        '');
}

function aksiLogJabatan(idx){
    // Sample log data for jabatan - in real app this would come from server
    var jabatanLogs = [
        { no: 1, aksi: 'Tambah', pegawai: 'Novita Diastuti', ts_pegawai: '04 Des 2026 09:15', validator: 'Admin Kepegawaian', ts_validator: '04 Des 2026 10:30', keterangan: 'Input jabatan baru Kasie Perdataan dan Kepustakaan' },
        { no: 2, aksi: 'Ubah', pegawai: 'Novita Diastuti', ts_pegawai: '03 Des 2026 14:22', validator: 'Admin Kepegawaian', ts_validator: '03 Des 2026 15:45', keterangan: 'Perubahan TMT jabatan dari 02 Mar ke 03 Mar 2026' },
        { no: 3, aksi: 'Validasi', pegawai: 'Admin Kepegawaian', ts_pegawai: '02 Des 2026 11:00', validator: 'Kepala Subbagian Kepegawaian', ts_validator: '02 Des 2026 11:30', keterangan: 'Validasi jabatan struktural' },
        { no: 4, aksi: 'Lihat', pegawai: 'Admin Kepegawaian', ts_pegawai: '01 Nov 2026 10:05', validator: '-', ts_validator: '-', keterangan: 'Melihat detail jabatan' }
    ];
    var rows = jabatanLogs.map(function(l){
        return '<tr>' +
            '<td style="width:50px;text-align:center;">' + l.no + '</td>' +
            '<td style="width:100px;">' + l.aksi + '</td>' +
            '<td>' + l.pegawai + '</td>' +
            '<td style="width:160px;">' + l.ts_pegawai + '</td>' +
            '<td>' + l.validator + '</td>' +
            '<td style="width:160px;">' + l.ts_validator + '</td>' +
            '<td>' + l.keterangan + '</td>' +
        '</tr>';
    }).join('');
    var html = '<table class="daftar-table" style="margin:0;">' +
        '<thead><tr>' +
            '<th style="width:50px;">No</th>' +
            '<th style="width:100px;">Aksi</th>' +
            '<th>Pegawai</th>' +
            '<th style="width:160px;">Timestamp Pegawai</th>' +
            '<th>Validator</th>' +
            '<th style="width:160px;">Timestamp Validator</th>' +
            '<th>Keterangan</th>' +
        '</tr></thead><tbody>' + rows + '</tbody></table>';
    openModalPanel('LOG PERUBAHAN JABATAN #' + (idx + 1), html, '');
}

function aksiLihat(sect, idx){
    var panel = document.querySelector('.module-view:not(.d-none)');
    var table = panel ? panel.querySelector('.md-table') || panel.querySelector('.daftar-table') : null;
    var row = table && table.tBodies[0].rows[idx];
    var head = table ? Array.prototype.map.call(table.tHead.rows[0].cells, function(c){ return c.innerText.trim(); }) : [];
    var body = row ? Array.prototype.map.call(row.cells, function(c){ return c.innerText.trim(); }) : [];
    var html = '<div class="aksi-view-body">';
    if(head.length){
        html += '<table class="md-table" style="margin-bottom:0;"><tbody>';
        head.forEach(function(h, i){
            html += '<tr><td class="bd-label" style="width:160px;">' + h + '</td><td>' + (body[i] || '-') + '</td></tr>';
        });
        html += '</tbody></table>';
    } else {
        html += '<div class="text-muted">Tidak ada data untuk ditampilkan.</div>';
    }
    html += '</div>';
    openModalPanel('LIHAT — ' + sect + ' #' + ((idx || 0) + 1), html, 'Tutup');
}

function aksiUbah(sect, idx){
    openModalPanel('UBAH — ' + sect + ' #' + ((idx || 0) + 1),
        '<div class="aksi-view-body"><p>Formulir ubah "' + sect + '" akan dimuat di sini.</p>' +
        '<div class="af-field"><label>Uraian</label><input type="text"></div>' +
        '<div class="af-field"><label>Tanggal</label><input type="date"></div></div>',
        '<button type="button" class="btn-simpan-green" style="float:right;margin-left:8px;" onclick="tutupModal();showAlert(\'Perubahan ' + sect + ' berhasil disimpan.\');"><i class="bi bi-save"></i> Simpan Perubahan</button>');
}

function aksiHapus(sect, el){
    var btn = document.createElement('button');
    btn.className = 'btn-hapus-red';
    btn.type = 'button';
    btn.innerHTML = '<i class="bi bi-trash"></i> Hapus';
    openModalPanel('HAPUS — ' + sect,
        '<div class="aksi-view-body"><p><i class="bi bi-exclamation-triangle text-danger"></i> Data <strong>' + sect + '</strong> akan dihapus permanen.</p><p class="text-muted">Aksi ini hanya bersifat visual (frontend), data tidak benar-benar dihapus.</p></div>',
        btn, function(){
            var row = el ? el.closest('tr') : null;
            if(row && row.parentElement){ row.parentElement.removeChild(row); }
            tutupModal();
            showAlert('Data ' + sect + ' berhasil dihapus.');
        });
}

function aksiEkspor(sect){
    showAlert('Ekspor data "' + sect + '" sedang diproses. Unduhan akan dimulai setelah selesai.');
}

function aksiTambah(){
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Data</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">Tambah Data</span>';
    showAlert('Formulir Tambah Data akan dimuat di sini.');
}

function bukaEdoc(tile){
    var label = tile.getAttribute('data-edoc') || 'Dokumen';
    openModalPanel('EDOC — ' + label,
        '<div class="edoc-viewer"><div class="ev-placeholder"><i class="bi bi-file-earmark-pdf"></i><span>(Tidak ada edoc)</span></div></div>',
        'Tutup');
}

function openModalPanel(title, bodyHtml, footerHtml, onFooterClick){
    var overlay = document.createElement('div');
    overlay.className = 'aksi-overlay';
    overlay.innerHTML =
        '<div class="aksi-panel" role="dialog" aria-modal="true">' +
            '<div class="aksi-panel-head"><i class="bi bi-file-earmark"></i> ' + title +
                '<button type="button" class="aksi-close" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>' +
            '</div>' +
            '<div class="aksi-panel-body">' + bodyHtml + '</div>' +
            '<div class="aksi-panel-foot"></div>' +
        '</div>';
    document.body.appendChild(overlay);
    requestAnimationFrame(function(){ overlay.classList.add('open'); });
    function close(){
        overlay.classList.remove('open');
        setTimeout(function(){ overlay.remove(); }, 180);
        document.removeEventListener('keydown', esc);
    }
    function esc(e){ if(e.key === 'Escape'){ close(); } }
    document.addEventListener('keydown', esc);
    overlay.addEventListener('click', function(e){ if(e.target === overlay){ close(); } });
    var foot = overlay.querySelector('.aksi-panel-foot');
    if(footerHtml){
        if(typeof footerHtml === 'string'){ foot.innerHTML = '<button type="button" class="btn-teal">' + footerHtml + '</button>'; }
        else if(footerHtml instanceof HTMLElement){ foot.appendChild(footerHtml); }
    }
    overlay.querySelector('.aksi-close').addEventListener('click', close);
    var footBtn = foot.querySelector('button');
    if(footBtn){
        footBtn.addEventListener('click', function(){
            if(onFooterClick){ onFooterClick(); }
            else { close(); }
        });
    }
}

function tutupModal(){
    document.querySelectorAll('.aksi-overlay').forEach(function(o){
        o.classList.remove('open');
        setTimeout(function(){ o.remove(); }, 180);
    });
}

function isEditForm(form){
    return form && 'editRow' in form.dataset;
}

function prefillFormFromRow(form, row){
    form.querySelectorAll('[data-edit-col]').forEach(function(field){
        var col = parseInt(field.getAttribute('data-edit-col'), 10);
        var cell = row.cells[col];
        if(!cell) return;
        var val = cell.innerText.trim();
        if(val === '(tidak diset)' || val === '-'){ val = ''; }
        if(field.tagName === 'SELECT'){
            var matched = false;
            for(var i = 0; i < field.options.length; i++){
                if(field.options[i].text === val || field.options[i].value === val){
                    field.selectedIndex = i;
                    matched = true;
                    break;
                }
            }
            if(!matched && val){
                var opt = document.createElement('option');
                opt.value = val;
                opt.textContent = val;
                field.appendChild(opt);
                field.value = val;
            }
        } else {
            field.value = val;
        }
    });
}

function applyEditFormToRow(form){
    var rowIdx = parseInt(form.getAttribute('data-edit-row'), 10);
    var listId = form.getAttribute('data-edit-list');
    var list = document.getElementById(listId);
    var table = list ? list.querySelector('.daftar-table') : null;
    if(!table || isNaN(rowIdx)) return;
    var row = table.tBodies[0].rows[rowIdx];
    if(!row) return;
    form.querySelectorAll('[data-edit-col]').forEach(function(field){
        var cell = row.cells[parseInt(field.getAttribute('data-edit-col'), 10)];
        if(cell){ cell.innerText = field.value; }
    });
}

function setSaveButtonText(form, editing){
    var btn = form.querySelector('.btn-simpan-green');
    if(!btn) return;
    btn.innerHTML = '<i class="bi bi-save"></i> ' + (editing ? 'Simpan Perubahan' : 'Simpan');
}

function resetEditForm(form){
    if(!form) return;
    delete form.dataset.editRow;
    delete form.dataset.editList;
    setSaveButtonText(form, false);
    form.querySelectorAll('[data-edit-col]').forEach(function(f){
        if(f.tagName === 'SELECT'){ f.selectedIndex = 0; }
        else { f.value = ''; }
    });
}

function openEditFromPencil(e){
    var pencil = e.target.closest('i.bi-pencil[title="Ubah"]');
    if(!pencil) return;
    var row = pencil.closest('tr');
    var panel = pencil.closest('.daftar-panel');
    var list = panel ? panel.parentElement : null;
    if(!row || !list) return;
    var formId = list.id.replace('-list', '-form');
    var form = document.getElementById(formId);
    if(!form) return;
    form.dataset.editRow = row.rowIndex;
    form.dataset.editList = list.id;
    showFormByList(list.id);
    var label = EDIT_FORM_LABELS[list.id] || 'Data';
    var crumb = document.getElementById('crumb-detail');
    if(crumb) crumb.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">' + label + '</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">Ubah ' + label + '</span>';
    prefillFormFromRow(form, row);
    setSaveButtonText(form, true);
}

document.addEventListener('click', function(e){
    if(e.target.closest('i.bi-pencil[title="Ubah"]')){
        openEditFromPencil(e);
    }
});

function resetCpnsForm(){
    document.getElementById('cpns_id_hidden').value='';
    document.querySelectorAll('#cpns-form .cpns-field[data-field]').forEach(f=>{ f.value=''; });
    const st=document.querySelector('#cpns-form .cpns-field[data-field="status"]'); if(st) st.value='Selesai';
    const sk=document.getElementById('cpns_sk_cpns_file'); if(sk) sk.value='';
    const dk=document.getElementById('cpns_dok_file'); if(dk) dk.value='';
    const sl=document.getElementById('cpns_sk_label'); if(sl) sl.textContent='(Tidak ada edoc)';
    const dl=document.getElementById('cpns_dok_label'); if(dl) dl.textContent='(Tidak ada edoc)';
}
function showCpnsList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('cpns-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('cpns-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('cpns-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/cpns-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            html += `<tr>
                <td>${i+1}</td>
                <td>${item.jenis_nip || '-'}</td>
                <td>${item.nip || '-'}</td>
                <td>${item.tahun || '-'}</td>
                <td>${item.tmt || '-'}</td>
                <td><span class="badge-terverifikasi">${item.status || 'Selesai'}</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.sk_cpns_file ? `<a href="/storage/${item.sk_cpns_file}" target="_blank" title="Lihat SK CPNS"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>` : ``}
                    <i class="bi bi-pencil" title="Ubah" onclick="editCpns(${JSON.stringify(item).replace(/"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusCpns(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('cpns-body').innerHTML = html;
        const countEl=document.getElementById('cpns-count');
        if(countEl) countEl.innerHTML='SHOWING <strong>'+(data.length?('1-'+data.length):'0')+'</strong> OF <strong>'+data.length+'</strong> ITEMS.';
        ['cpns-view','cpns-edit','cpns-form'].forEach(function(id){ var el=document.getElementById(id); if(el) el.classList.add('d-none'); });
        var list = document.getElementById('cpns-list');
        if(list) list.classList.remove('d-none');
        if(!silent) setCrumbDetail('Riwayat CPNS');
    });
}
function showCpnsView(idx){ showCpnsList(); }
function showCpnsEdit(idx){ showCpnsList(); }
function editCpns(data){
    resetCpnsForm();
    document.getElementById('cpns_id_hidden').value=data.id||'';
    document.querySelectorAll('#cpns-form .cpns-field[data-field]').forEach(f=>{
        const k=f.getAttribute('data-field'); if(data[k] !== undefined && data[k] !== null) f.value = data[k];
    });
    const sl=document.getElementById('cpns_sk_label');
    if(data.sk_cpns_file){ sl.innerHTML=`<a href="/storage/${data.sk_cpns_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${data.sk_cpns_file.split('/').pop()}</a>`; } else { sl.textContent='(Tidak ada edoc)'; }
    const dl=document.getElementById('cpns_dok_label');
    if(data.dok_persetujuan_teknis_file){ dl.innerHTML=`<a href="/storage/${data.dok_persetujuan_teknis_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${data.dok_persetujuan_teknis_file.split('/').pop()}</a>`; } else { dl.textContent='(Tidak ada edoc)'; }
    showCpnsForm(true);
}
function showCpnsForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    ['cpns-list','cpns-view','cpns-edit'].forEach(function(id){ var el=document.getElementById(id); if(el) el.classList.add('d-none'); });
    var form = document.getElementById('cpns-form');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    const editing = isEdit === true || !!document.getElementById('cpns_id_hidden').value;
    if(el) el.innerHTML = '<span class="cg-seg">CPNS</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">' + (editing ? 'Edit CPNS' : 'Tambah CPNS') + '</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}
function hapusCpns(id){
    if(!confirm('Anda yakin ingin menghapus data CPNS ini?')) return;
    fetch('/cpns/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showCpnsList(); alert('Data CPNS berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function simpanCpns(){
    if(!ensureActivePegawai()) return;
    var form = document.getElementById('cpns-form');
    var ok = true;
    form.querySelectorAll('.cpns-field[required]').forEach(function(f){
        var field = f.closest('.af-field');
        if(!f.value){ field.classList.add('invalid-field'); ok = false; } else { field.classList.remove('invalid-field'); }
    });
    if(!ok){ alert('Lengkapi field wajib CPNS.'); return; }
    var fd = new FormData();
    fd.append('pegawai_id', getActivePegawaiId());
    var id = document.getElementById('cpns_id_hidden').value;
    if(id) fd.append('cpns_id', id);
    form.querySelectorAll('.cpns-field[data-field]').forEach(function(f){ fd.append(f.getAttribute('data-field'), f.value); });
    var sk=document.getElementById('cpns_sk_cpns_file').files[0]; if(sk) fd.append('sk_cpns_file', sk);
    var dk=document.getElementById('cpns_dok_file').files[0]; if(dk) fd.append('dok_persetujuan_teknis_file', dk);
    fetch('/cpns',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetCpnsForm(); showCpnsList(); alert(id?'Perubahan CPNS berhasil disimpan.':'CPNS baru berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}
function simpanCpnsEdit(){
    if(!ensureActivePegawai()) return; simpanCpns(); }

function resetPnsForm(){
    document.getElementById('pns_id_hidden').value='';
    document.querySelectorAll('#pns-form .pns-field[data-field]').forEach(f=>{ f.value=''; });
    const st=document.querySelector('#pns-form .pns-field[data-field="status"]'); if(st) st.value='Selesai';
    const sk=document.getElementById('pns_sk_pns_file'); if(sk) sk.value='';
    const dk=document.getElementById('pns_dok_file'); if(dk) dk.value='';
    const sl=document.getElementById('pns_sk_label'); if(sl) sl.textContent='(Tidak ada edoc)';
    const dl=document.getElementById('pns_dok_label'); if(dl) dl.textContent='(Tidak ada edoc)';
}
function showPnsList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('pns-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('pns-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('pns-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/pns-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            html += `<tr>
                <td>${i+1}</td>
                <td>${item.jenis_nip || '-'}</td>
                <td>${item.nip || '-'}</td>
                <td>${item.tahun || '-'}</td>
                <td>${item.tmt || '-'}</td>
                <td><span class="badge-terverifikasi">${item.status || 'Selesai'}</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.sk_pns_file ? `<a href="/storage/${item.sk_pns_file}" target="_blank" title="Lihat SK PNS"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>` : ``}
                    <i class="bi bi-pencil" title="Ubah" onclick="editPns(${JSON.stringify(item).replace(/"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusPns(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('pns-body').innerHTML = html;
        const countEl=document.getElementById('pns-count');
        if(countEl) countEl.innerHTML='SHOWING <strong>'+(data.length?('1-'+data.length):'0')+'</strong> OF <strong>'+data.length+'</strong> ITEMS.';
        ['pns-view','pns-edit','pns-form'].forEach(function(id){ var el=document.getElementById(id); if(el) el.classList.add('d-none'); });
        var list = document.getElementById('pns-list');
        if(list) list.classList.remove('d-none');
        if(!silent) setCrumbDetail('Riwayat PNS');
    });
}
function showPnsView(idx){ showPnsList(); }
function showPnsEdit(idx){ showPnsList(); }
function editPns(data){
    resetPnsForm();
    document.getElementById('pns_id_hidden').value=data.id||'';
    document.querySelectorAll('#pns-form .pns-field[data-field]').forEach(f=>{
        const k=f.getAttribute('data-field'); if(data[k] !== undefined && data[k] !== null) f.value = data[k];
    });
    const sl=document.getElementById('pns_sk_label');
    if(data.sk_pns_file){ sl.innerHTML=`<a href="/storage/${data.sk_pns_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${data.sk_pns_file.split('/').pop()}</a>`; } else { sl.textContent='(Tidak ada edoc)'; }
    const dl=document.getElementById('pns_dok_label');
    if(data.dok_persetujuan_teknis_file){ dl.innerHTML=`<a href="/storage/${data.dok_persetujuan_teknis_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${data.dok_persetujuan_teknis_file.split('/').pop()}</a>`; } else { dl.textContent='(Tidak ada edoc)'; }
    showPnsForm(true);
}
function showPnsForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    ['pns-list','pns-view','pns-edit'].forEach(function(id){ var el=document.getElementById(id); if(el) el.classList.add('d-none'); });
    var form = document.getElementById('pns-form');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    const editing = isEdit === true || !!document.getElementById('pns_id_hidden').value;
    if(el) el.innerHTML = '<span class="cg-seg">PNS</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">' + (editing ? 'Edit PNS' : 'Tambah PNS') + '</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}
function hapusPns(id){
    if(!confirm('Anda yakin ingin menghapus data PNS ini?')) return;
    fetch('/pns/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showPnsList(); alert('Data PNS berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function simpanPns(){
    if(!ensureActivePegawai()) return;
    var form = document.getElementById('pns-form');
    var ok = true;
    form.querySelectorAll('.pns-field[required]').forEach(function(f){
        var field = f.closest('.af-field');
        if(!f.value){ field.classList.add('invalid-field'); ok = false; } else { field.classList.remove('invalid-field'); }
    });
    if(!ok){ alert('Lengkapi field wajib PNS.'); return; }
    var fd = new FormData();
    fd.append('pegawai_id', getActivePegawaiId());
    var id = document.getElementById('pns_id_hidden').value;
    if(id) fd.append('pns_id', id);
    form.querySelectorAll('.pns-field[data-field]').forEach(function(f){ fd.append(f.getAttribute('data-field'), f.value); });
    var sk=document.getElementById('pns_sk_pns_file').files[0]; if(sk) fd.append('sk_pns_file', sk);
    var dk=document.getElementById('pns_dok_file').files[0]; if(dk) fd.append('dok_persetujuan_teknis_file', dk);
    fetch('/pns',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetPnsForm(); showPnsList(); alert(id?'Perubahan PNS berhasil disimpan.':'PNS baru berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}
function simpanPnsEdit(){
    if(!ensureActivePegawai()) return; simpanPns(); }

function resetJabatanForm(){
    document.getElementById('jabatan_id_hidden').value='';
    document.querySelectorAll('#jabatan-form .jabatan-field[data-field]').forEach(f=>{ if(f.tagName==='SELECT') f.selectedIndex=0; else f.value=''; });
}
function resetJabatanPlhForm(){
    document.getElementById('jabatan_plh_id_hidden').value='';
    document.querySelectorAll('#jabatan-plh-form .jabatan-plh-field[data-field]').forEach(f=>{ if(f.tagName==='SELECT') f.selectedIndex=0; else f.value=''; });
    const f=document.getElementById('plh_sk_lainnya_file'); if(f) f.value='';
    const l=document.getElementById('plh_sk_lainnya_label'); if(l) l.textContent='(Tidak ada edoc)';
}
function resetJabatanNonmaForm(){
    document.getElementById('jabatan_nonma_id_hidden').value='';
    document.querySelectorAll('#jabatan-nonma-form .jabatan-nonma-field[data-field]').forEach(f=>{ if(f.tagName==='SELECT') f.selectedIndex=0; else f.value=''; });
    ['nonma_sk_pelepasan_file','nonma_sk_lainnya_file'].forEach(id=>{ const el=document.getElementById(id); if(el) el.value=''; });
    ['nonma_sk_pelepasan_label','nonma_sk_lainnya_label'].forEach(id=>{ const el=document.getElementById(id); if(el) el.textContent='(Tidak ada edoc)'; });
}
function showJabatanList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('jabatan-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('jabatan-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('jabatan-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/jabatan-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            const tipe=item.tipe||'jabatan';
            const judul = tipe==='plh' ? (item.jabatan_dipangku||'-') : (tipe==='nonma' ? (item.jabatan_nonma||'-') : (item.jabatan||'-'));
            const inst = tipe==='plh' ? (item.pejabat_diganti||'-') : (tipe==='nonma' ? (item.nama_instansi||'-') : (item.unit_kerja||'-'));
            const tgl = tipe==='plh' ? (item.tanggal_sk_plh||'-') : (tipe==='nonma' ? (item.tanggal_sk_nonma||'-') : (item.tanggal_sk||'-'));
            const tmt = tipe==='plh' ? (item.tmt_mulai||'-') : (tipe==='nonma' ? (item.tmt_mulai_nonma||'-') : (item.tmt_jabatan||item.tmt_sk||'-'));
            const jenis = tipe==='plh' ? 'PLH/PLT' : (tipe==='nonma' ? 'Non MA' : (item.jenis_mutasi||'Jabatan'));
            const file = item.sk_lainnya_file || item.sk_pelepasan_file || '';
            html += `<tr>
                <td>${i+1}</td>
                <td>${judul}</td>
                <td>${inst}</td>
                <td>${tgl}</td>
                <td>${tmt}</td>
                <td>${jenis}</td>
                <td><span class="badge-terverifikasi">Terverifikasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${file ? `<a href="/storage/${file}" target="_blank" title="Lihat File"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>` : ``}
                    <i class="bi bi-pencil" title="Ubah" onclick="editJabatan(${JSON.stringify(item).replace(/"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusJabatan(${item.id},'${tipe}')"></i>
                </td>
            </tr>`;
        });
        document.getElementById('jabatan-body').innerHTML = html;
        const countEl=document.getElementById('jabatan-count');
        if(countEl) countEl.innerHTML='SHOWING <strong>'+(data.length?('1-'+data.length):'0')+'</strong> OF <strong>'+data.length+'</strong> ITEMS.';
        ['jabatan-view','jabatan-edit','jabatan-form','jabatan-plh-form','jabatan-nonma-form'].forEach(function(id){ var el=document.getElementById(id); if(el) el.classList.add('d-none'); });
        var list = document.getElementById('jabatan-list');
        if(list) list.classList.remove('d-none');
        if(!silent) setCrumbDetail('Riwayat Jabatan');
    });
}
function showJabatanView(idx){ showJabatanList(); }
function showJabatanEdit(idx){ showJabatanList(); }
function showJabatanForm(type, isEdit){
    type = type || 'jabatan';
    ['jabatan-list','jabatan-view','jabatan-edit','jabatan-form','jabatan-plh-form','jabatan-nonma-form'].forEach(function(id){ var el=document.getElementById(id); if(el) el.classList.add('d-none'); });
    var titles = { 'jabatan': (isEdit?'Edit Jabatan':'Tambah Jabatan'), 'plh': (isEdit?'Edit Jabatan PLH/PLT':'Tambah Jabatan PLH/PLT'), 'nonma': (isEdit?'Edit Jabatan Non MA':'Tambah Jabatan Non MA') };
    var formMap = { 'jabatan': 'jabatan-form', 'plh': 'jabatan-plh-form', 'nonma': 'jabatan-nonma-form' };
    var form = document.getElementById(formMap[type] || 'jabatan-form');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = '<span class="cg-seg">Jabatan</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">'+(titles[type] || titles.jabatan)+'</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}
function editJabatan(item){
    const tipe=item.tipe||'jabatan';
    if(tipe==='plh'){
        resetJabatanPlhForm();
        document.getElementById('jabatan_plh_id_hidden').value=item.id||'';
        document.querySelectorAll('#jabatan-plh-form .jabatan-plh-field[data-field]').forEach(f=>{ const k=f.getAttribute('data-field'); if(item[k]!==undefined&&item[k]!==null) f.value=item[k]; });
        const l=document.getElementById('plh_sk_lainnya_label');
        if(item.sk_lainnya_file){ l.innerHTML=`<a href="/storage/${item.sk_lainnya_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${item.sk_lainnya_file.split('/').pop()}</a>`; } else { l.textContent='(Tidak ada edoc)'; }
        showJabatanForm('plh', true);
    } else if(tipe==='nonma'){
        resetJabatanNonmaForm();
        document.getElementById('jabatan_nonma_id_hidden').value=item.id||'';
        document.querySelectorAll('#jabatan-nonma-form .jabatan-nonma-field[data-field]').forEach(f=>{ const k=f.getAttribute('data-field'); if(item[k]!==undefined&&item[k]!==null) f.value=item[k]; });
        const lp=document.getElementById('nonma_sk_pelepasan_label');
        if(item.sk_pelepasan_file){ lp.innerHTML=`<a href="/storage/${item.sk_pelepasan_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${item.sk_pelepasan_file.split('/').pop()}</a>`; } else { lp.textContent='(Tidak ada edoc)'; }
        const ll=document.getElementById('nonma_sk_lainnya_label');
        if(item.sk_lainnya_file){ ll.innerHTML=`<a href="/storage/${item.sk_lainnya_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${item.sk_lainnya_file.split('/').pop()}</a>`; } else { ll.textContent='(Tidak ada edoc)'; }
        showJabatanForm('nonma', true);
    } else {
        resetJabatanForm();
        document.getElementById('jabatan_id_hidden').value=item.id||'';
        document.querySelectorAll('#jabatan-form .jabatan-field[data-field]').forEach(f=>{ const k=f.getAttribute('data-field'); if(item[k]!==undefined&&item[k]!==null) f.value=item[k]; });
        showJabatanForm('jabatan', true);
    }
}
function hapusJabatan(id, tipe){
    if(!confirm('Anda yakin ingin menghapus data jabatan ini?')) return;
    fetch('/jabatan/'+id+'?tipe='+(tipe||'jabatan'),{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showJabatanList(); alert('Data jabatan berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function submitJabatanForm(formId, fieldClass, endpoint, tipe, idHiddenId, fileMap){
    var form=document.getElementById(formId);
    var ok=true;
    form.querySelectorAll('.'+fieldClass+'[required]').forEach(function(f){ var field=f.closest('.af-field'); if(!f.value){ if(field) field.classList.add('invalid-field'); ok=false; } else { if(field) field.classList.remove('invalid-field'); } });
    if(!ok){ alert('Lengkapi field wajib.'); return; }
    var fd=new FormData(); fd.append('pegawai_id', getActivePegawaiId()); fd.append('tipe',tipe);
    var id=document.getElementById(idHiddenId).value; if(id) fd.append('jabatan_id',id);
    form.querySelectorAll('.'+fieldClass+'[data-field]').forEach(function(f){ fd.append(f.getAttribute('data-field'), f.value); });
    Object.keys(fileMap||{}).forEach(function(k){ const inp=document.getElementById(k); if(inp && inp.files[0]) fd.append(fileMap[k], inp.files[0]); });
    fetch(endpoint,{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ if(tipe==='plh') resetJabatanPlhForm(); else if(tipe==='nonma') resetJabatanNonmaForm(); else resetJabatanForm(); showJabatanList(); alert(id?'Perubahan jabatan berhasil disimpan.':'Data jabatan berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}
function simpanJabatan(){
    if(!ensureActivePegawai()) return; submitJabatanForm('jabatan-form','jabatan-field','/jabatan','jabatan','jabatan_id_hidden',{}); }
function simpanJabatanPLH(){
    if(!ensureActivePegawai()) return; submitJabatanForm('jabatan-plh-form','jabatan-plh-field','/jabatan','plh','jabatan_plh_id_hidden',{'plh_sk_lainnya_file':'sk_lainnya_file'}); }
function simpanJabatanNonMA(){
    if(!ensureActivePegawai()) return; submitJabatanForm('jabatan-nonma-form','jabatan-nonma-field','/jabatan','nonma','jabatan_nonma_id_hidden',{'nonma_sk_pelepasan_file':'sk_pelepasan_file','nonma_sk_lainnya_file':'sk_lainnya_file'}); }
function simpanJabatanEdit(){
    if(!ensureActivePegawai()) return; simpanJabatan(); }

function resetKgbForm(){
    document.getElementById('kgb_id_hidden').value='';
    document.querySelectorAll('#kgb-form .kgb-field[data-field]').forEach(f=>{ if(f.tagName==='SELECT') f.selectedIndex=0; else f.value=''; });
    [['kgb_sk_file','kgb_sk_label'],['kgb_pertek_file','kgb_pertek_label'],['kgb_sk_lainnya_file','kgb_sk_lainnya_label']].forEach(([i,l])=>{ const fi=document.getElementById(i); if(fi) fi.value=''; const la=document.getElementById(l); if(la) la.textContent='(Tidak ada edoc)'; });
}
function showKgbList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('kgb-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('kgb-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('kgb-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/kgb-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            const masa = ((item.masa_kerja_tahun||0)+' Th ' + (item.masa_kerja_bulan||0)+' Bl');
            html += `<tr>
                <td>${i+1}</td>
                <td>${item.jenis_kgb||'-'}</td>
                <td>${item.tanggal_sk_kgb||'-'}</td>
                <td>${item.nomor_sk_kgb||'-'}</td>
                <td>${item.nomor_pertek_bkn||'-'}</td>
                <td>${item.tanggal_pertek_bkn||'-'}</td>
                <td>${item.tmt_kgb||'-'}</td>
                <td>${masa}</td>
                <td>${item.golongan_ruang||'-'}</td>
                <td>${item.gaji_pokok||'-'}</td>
                <td>${item.peraturan||'-'}</td>
                <td>${item.besaran_gaji||'-'}</td>
                <td><span class="badge-terverifikasi">Terverifikasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.sk_kgb_file ? `<a href="/storage/${item.sk_kgb_file}" target="_blank" title="Lihat SK KGB"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>` : ``}
                    <i class="bi bi-pencil" title="Ubah" onclick="editKgb(${JSON.stringify(item).replace(/"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusKgb(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('kgb-body').innerHTML = html || '<tr><td colspan="14">Tidak ada data yang ditemukan.</td></tr>';
        const countEl=document.getElementById('kgb-count');
        if(countEl) countEl.innerHTML='SHOWING <strong>'+(data.length?('1-'+data.length):'0')+'</strong> OF <strong>'+data.length+'</strong> ITEMS.';
        var list=document.getElementById('kgb-list'); var form=document.getElementById('kgb-form');
        if(list) list.classList.remove('d-none'); if(form) form.classList.add('d-none');
        if(!silent) setCrumbDetail('Riwayat KGB');
    });
}
function showKgbForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    var list=document.getElementById('kgb-list'); var form=document.getElementById('kgb-form');
    if(list) list.classList.add('d-none'); if(form) form.classList.remove('d-none');
    var el=document.getElementById('crumb-detail');
    const editing = isEdit===true || !!document.getElementById('kgb_id_hidden').value;
    if(el) el.innerHTML = '<span class="cg-seg">KGB</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">'+(editing?'Edit KGB':'Tambah KGB')+'</span>';
    window.scrollTo({top:0,behavior:'smooth'});
}
function editKgb(item){
    resetKgbForm();
    document.getElementById('kgb_id_hidden').value=item.id||'';
    document.querySelectorAll('#kgb-form .kgb-field[data-field]').forEach(f=>{ const k=f.getAttribute('data-field'); if(item[k]!==undefined&&item[k]!==null) f.value=item[k]; });
    [['sk_kgb_file','kgb_sk_label'],['pertek_bkn_file','kgb_pertek_label'],['sk_lainnya_file','kgb_sk_lainnya_label']].forEach(([k,lid])=>{ const l=document.getElementById(lid); if(item[k]){ l.innerHTML=`<a href="/storage/${item[k]}" target="_blank" style="color:#2563eb;text-decoration:underline;">${item[k].split('/').pop()}</a>`; } else { l.textContent='(Tidak ada edoc)'; } });
    showKgbForm(true);
}
function hapusKgb(id){
    if(!confirm('Anda yakin ingin menghapus data KGB ini?')) return;
    fetch('/kgb/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showKgbList(); alert('Data KGB berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function simpanKgb(){
    if(!ensureActivePegawai()) return;
    var form=document.getElementById('kgb-form');
    var ok=true;
    form.querySelectorAll('.kgb-field[required]').forEach(function(f){ var field=f.closest('.af-field'); if(!f.value){ if(field) field.classList.add('invalid-field'); ok=false; } else { if(field) field.classList.remove('invalid-field'); } });
    if(!ok){ alert('Lengkapi field wajib KGB.'); return; }
    var fd=new FormData(); fd.append('pegawai_id', getActivePegawaiId());
    var id=document.getElementById('kgb_id_hidden').value; if(id) fd.append('kgb_id',id);
    form.querySelectorAll('.kgb-field[data-field]').forEach(function(f){ fd.append(f.getAttribute('data-field'), f.value); });
    const sk=document.getElementById('kgb_sk_file').files[0]; if(sk) fd.append('sk_kgb_file',sk);
    const pertek=document.getElementById('kgb_pertek_file').files[0]; if(pertek) fd.append('pertek_bkn_file',pertek);
    const lain=document.getElementById('kgb_sk_lainnya_file').files[0]; if(lain) fd.append('sk_lainnya_file',lain);
    fetch('/kgb',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetKgbForm(); showKgbList(); alert(id?'Perubahan KGB berhasil disimpan.':'KGB baru berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}

function resetPpnForm(){
    document.getElementById('ppn_id_hidden').value='';
    document.querySelectorAll('#ppn-form .ppn-field[data-field]').forEach(f=>{ if(f.tagName==='SELECT') f.selectedIndex=0; else f.value=''; });
    [['ppn_sk_file','ppn_sk_label'],['ppn_sk_lainnya_file','ppn_sk_lainnya_label']].forEach(([i,l])=>{ const fi=document.getElementById(i); if(fi) fi.value=''; const la=document.getElementById(l); if(la) la.textContent='(Tidak ada edoc)'; });
}
function showPpnList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('ppn-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('ppn-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('ppn-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/ppn-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            html += `<tr>
                <td>${i+1}</td>
                <td>${item.jenis_keputusan||'-'}</td>
                <td>${item.nomor_sk||'-'}</td>
                <td>${item.tanggal_sk||'-'}</td>
                <td>${item.tmt||'-'}</td>
                <td><span class="badge-terverifikasi">Terverifikasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.sk_file ? `<a href="/storage/${item.sk_file}" target="_blank" title="Lihat SK"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>` : ``}
                    <i class="bi bi-pencil" title="Ubah" onclick="editPpn(${JSON.stringify(item).replace(/"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusPpn(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('ppn-body').innerHTML = html || '<tr><td colspan="7">Tidak ada data yang ditemukan.</td></tr>';
        const countEl=document.getElementById('ppn-count');
        if(countEl) countEl.innerHTML='SHOWING <strong>'+(data.length?('1-'+data.length):'0')+'</strong> OF <strong>'+data.length+'</strong> ITEMS.';
        var list=document.getElementById('ppn-list'); var form=document.getElementById('ppn-form');
        if(list) list.classList.remove('d-none'); if(form) form.classList.add('d-none');
        if(!silent) setCrumbDetail('Riwayat Persetujuan Menjadi Tenaga Teknis');
    });
}
function showPpnForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    var list=document.getElementById('ppn-list'); var form=document.getElementById('ppn-form');
    if(list) list.classList.add('d-none'); if(form) form.classList.remove('d-none');
    var el=document.getElementById('crumb-detail');
    const editing = isEdit===true || !!document.getElementById('ppn_id_hidden').value;
    if(el) el.innerHTML = '<span class="cg-seg">Persetujuan Menjadi Tenaga Teknis</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">'+(editing?'Edit Persetujuan Menjadi Tenaga Teknis':'Tambah Persetujuan Menjadi Tenaga Teknis')+'</span>';
    window.scrollTo({top:0,behavior:'smooth'});
}
function editPpn(item){
    resetPpnForm();
    document.getElementById('ppn_id_hidden').value=item.id||'';
    document.querySelectorAll('#ppn-form .ppn-field[data-field]').forEach(f=>{ const k=f.getAttribute('data-field'); if(item[k]!==undefined&&item[k]!==null) f.value=item[k]; });
    [['sk_file','ppn_sk_label'],['sk_lainnya_file','ppn_sk_lainnya_label']].forEach(([k,lid])=>{ const l=document.getElementById(lid); if(item[k]){ l.innerHTML=`<a href="/storage/${item[k]}" target="_blank" style="color:#2563eb;text-decoration:underline;">${item[k].split('/').pop()}</a>`; } else { l.textContent='(Tidak ada edoc)'; } });
    showPpnForm(true);
}
function hapusPpn(id){
    if(!confirm('Anda yakin ingin menghapus data PPN ini?')) return;
    fetch('/ppn/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showPpnList(); alert('Data PPN berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function simpanPpn(){
    if(!ensureActivePegawai()) return;
    var form=document.getElementById('ppn-form');
    var ok=true;
    form.querySelectorAll('.ppn-field[required]').forEach(function(f){ var field=f.closest('.af-field'); if(!f.value){ if(field) field.classList.add('invalid-field'); ok=false; } else { if(field) field.classList.remove('invalid-field'); } });
    if(!ok){ alert('Lengkapi field wajib.'); return; }
    var fd=new FormData(); fd.append('pegawai_id', getActivePegawaiId());
    var id=document.getElementById('ppn_id_hidden').value; if(id) fd.append('ppn_id',id);
    form.querySelectorAll('.ppn-field[data-field]').forEach(function(f){ fd.append(f.getAttribute('data-field'), f.value); });
    const sk=document.getElementById('ppn_sk_file').files[0]; if(sk) fd.append('sk_file',sk);
    const lain=document.getElementById('ppn_sk_lainnya_file').files[0]; if(lain) fd.append('sk_lainnya_file',lain);
    fetch('/ppn',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetPpnForm(); showPpnList(); alert(id?'Perubahan data berhasil disimpan.':'Data baru berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}

function resetPensiunForm(){
    document.getElementById('pensiun_id_hidden').value='';
    document.querySelectorAll('#pensiun-form .pensiun-field[data-field]').forEach(f=>{ if(f.tagName==='SELECT') f.selectedIndex=0; else f.value=''; });
    [['pensiun_sk_file','pensiun_sk_label'],['pensiun_sk_lainnya_file','pensiun_sk_lainnya_label']].forEach(([i,l])=>{ const fi=document.getElementById(i); if(fi) fi.value=''; const la=document.getElementById(l); if(la) la.textContent='(Tidak ada edoc)'; });
    togglePensiunFields();
}
function showPensiunList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('pensiun-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('pensiun-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('pensiun-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/pensiun-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            html += `<tr>
                <td>${i+1}</td>
                <td>${item.jenis||'-'}</td>
                <td>${item.nomor_sk||'-'}</td>
                <td>${item.tanggal_sk||'-'}</td>
                <td>${item.tmt||'-'}</td>
                <td><span class="badge-terverifikasi">Terverifikasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.sk_pensiun_file ? `<a href="/storage/${item.sk_pensiun_file}" target="_blank" title="Lihat SK"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>` : ``}
                    <i class="bi bi-pencil" title="Ubah" onclick="editPensiun(${JSON.stringify(item).replace(/"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusPensiun(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('pensiun-body').innerHTML = html || '<tr><td colspan="7">Tidak ada data yang ditemukan.</td></tr>';
        const countEl=document.getElementById('pensiun-count');
        if(countEl) countEl.innerHTML='SHOWING <strong>'+(data.length?('1-'+data.length):'0')+'</strong> OF <strong>'+data.length+'</strong> ITEMS.';
        var list=document.getElementById('pensiun-list'); var form=document.getElementById('pensiun-form');
        if(list) list.classList.remove('d-none'); if(form) form.classList.add('d-none');
        if(!silent) setCrumbDetail('Riwayat Pensiun/Berhenti');
    });
}
function showPensiunForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    var list=document.getElementById('pensiun-list'); var form=document.getElementById('pensiun-form');
    if(list) list.classList.add('d-none'); if(form) form.classList.remove('d-none');
    var el=document.getElementById('crumb-detail');
    const editing = isEdit===true || !!document.getElementById('pensiun_id_hidden').value;
    if(el) el.innerHTML = '<span class="cg-seg">Pensiun/Berhenti</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">'+(editing?'Edit Pensiun/Berhenti':'Tambah Pensiun/Berhenti')+'</span>';
    window.scrollTo({top:0,behavior:'smooth'});
}
function togglePensiunFields(){
    var jenis = document.getElementById('pensiun-jenis').value;
    var alasanWrap = document.getElementById('pensiun-alasan-wrap');
    var pejabatWrap = document.getElementById('pensiun-pejabat-wrap');
    if(jenis === 'Berhenti' || jenis === 'Meninggal Dunia'){
        if(alasanWrap) alasanWrap.style.display = 'block';
        if(pejabatWrap) pejabatWrap.style.display = 'block';
    } else {
        if(alasanWrap) alasanWrap.style.display = 'none';
        if(pejabatWrap) pejabatWrap.style.display = 'none';
    }
}
function editPensiun(item){
    resetPensiunForm();
    document.getElementById('pensiun_id_hidden').value=item.id||'';
    document.querySelectorAll('#pensiun-form .pensiun-field[data-field]').forEach(f=>{ const k=f.getAttribute('data-field'); if(item[k]!==undefined&&item[k]!==null) f.value=item[k]; });
    togglePensiunFields();
    [['sk_pensiun_file','pensiun_sk_label'],['sk_lainnya_file','pensiun_sk_lainnya_label']].forEach(([k,lid])=>{ const l=document.getElementById(lid); if(item[k]){ l.innerHTML=`<a href="/storage/${item[k]}" target="_blank" style="color:#2563eb;text-decoration:underline;">${item[k].split('/').pop()}</a>`; } else { l.textContent='(Tidak ada edoc)'; } });
    showPensiunForm(true);
}
function hapusPensiun(id){
    if(!confirm('Anda yakin ingin menghapus data pensiun ini?')) return;
    fetch('/pensiun/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showPensiunList(); alert('Data pensiun berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function simpanPensiun(){
    if(!ensureActivePegawai()) return;
    var form = document.getElementById('pensiun-form');
    var ok = true;
    form.querySelectorAll('.pensiun-field[required]').forEach(function(f){
        var field = f.closest('.af-field');
        if(f.offsetParent === null) return; // skip hidden fields
        if(!f.value){ if(field) field.classList.add('invalid-field'); ok = false; } else { if(field) field.classList.remove('invalid-field'); }
    });
    // validate conditional requireds when visible
    var jenis=document.getElementById('pensiun-jenis').value;
    if(jenis==='Berhenti' || jenis==='Meninggal Dunia'){
        ['alasan','pejabat_penetap'].forEach(k=>{ const f=form.querySelector('[data-field="'+k+'"]'); if(f && !f.value){ f.closest('.af-field').classList.add('invalid-field'); ok=false; } });
    }
    if(!ok){ alert('Lengkapi field wajib.'); return; }
    var fd=new FormData(); fd.append('pegawai_id', getActivePegawaiId());
    var id=document.getElementById('pensiun_id_hidden').value; if(id) fd.append('pensiun_id',id);
    form.querySelectorAll('.pensiun-field[data-field]').forEach(function(f){ fd.append(f.getAttribute('data-field'), f.value); });
    const sk=document.getElementById('pensiun_sk_file').files[0]; if(sk) fd.append('sk_pensiun_file',sk);
    const lain=document.getElementById('pensiun_sk_lainnya_file').files[0]; if(lain) fd.append('sk_lainnya_file',lain);
    fetch('/pensiun',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetPensiunForm(); showPensiunList(); alert(id?'Perubahan data berhasil disimpan.':'Data baru berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}

function resetPendidikanForm(){
    document.getElementById('pendidikan_id_hidden').value='';
    document.querySelectorAll('#pendidikan-form .pendidikan-field[data-field]').forEach(f=>{
        if(f.id==='pendidikan-flag'){ f.value='Bukan'; }
        else if(f.tagName==='SELECT'){ if(f.id==='pendidikan-negara') f.value='Indonesia'; else f.selectedIndex=0; }
        else f.value='';
    });
    const ij=document.getElementById('pendidikan_ijazah_file'); if(ij) ij.value='';
    const gl=document.getElementById('pendidikan_gelar_file'); if(gl) gl.value='';
    const il=document.getElementById('pendidikan_ijazah_label'); if(il) il.textContent='(Tidak ada edoc)';
    const gll=document.getElementById('pendidikan_gelar_label'); if(gll) gll.textContent='(Tidak ada edoc)';
}
function fillPendidikanTahun(){
    var tahunSelect = document.getElementById('pendidikan-tahun');
    if(tahunSelect && tahunSelect.options.length <= 1){
        var currentYear = new Date().getFullYear();
        for(var y = currentYear; y >= 1950; y--){
            var opt = document.createElement('option');
            opt.value = y; opt.textContent = y;
            tahunSelect.appendChild(opt);
        }
    }
}
function showPendidikanList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('pendidikan-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('pendidikan-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('pendidikan-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/pendidikan-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            html += `<tr class="${i%2===0?'da-row-gray':''}">
                <td>${i+1}</td>
                <td>${item.tingkat_pendidikan||'-'}</td>
                <td>${item.nama_sekolah||'-'}</td>
                <td>${item.tahun_lulus||'-'}</td>
                <td>${item.tanggal_ijazah||'-'}</td>
                <td>${item.nomor_ijazah||'-'}</td>
                <td>${item.negara||'-'}</td>
                <td><span class="badge-terverifikasi">Ya</span></td>
                <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.dokumen_ijazah_file ? `<a href="/storage/${item.dokumen_ijazah_file}" target="_blank" title="Lihat Ijazah"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>` : ``}
                    <i class="bi bi-pencil" title="Ubah" onclick="editPendidikan(${JSON.stringify(item).replace(/"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusPendidikan(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('pendidikan-body').innerHTML = html || '<tr><td colspan="10">Tidak ada data yang ditemukan.</td></tr>';
        const countEl=document.getElementById('pendidikan-count');
        if(countEl) countEl.innerHTML='SHOWING <strong>'+(data.length?('1-'+data.length):'0')+'</strong> OF <strong>'+data.length+'</strong> ITEMS.';
        var list=document.getElementById('pendidikan-list'); var form=document.getElementById('pendidikan-form');
        if(list) list.classList.remove('d-none'); if(form) form.classList.add('d-none');
        if(!silent) setCrumbDetail('Riwayat Pendidikan');
    });
}
function showPendidikanForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    ['pendidikan-list'].forEach(function(id){ var el=document.getElementById(id); if(el) el.classList.add('d-none'); });
    var form=document.getElementById('pendidikan-form'); if(form) form.classList.remove('d-none');
    fillPendidikanTahun();
    var el=document.getElementById('crumb-detail');
    const editing = isEdit===true || !!document.getElementById('pendidikan_id_hidden').value;
    if(el) el.innerHTML = '<span class="cg-seg">Pendidikan</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">'+(editing?'Edit Pendidikan':'Tambah Pendidikan')+'</span>';
    window.scrollTo({top:0,behavior:'smooth'});
}
function checkDataBKN(modul){ showAlert('Memeriksa data ' + modul + ' di BKN...'); setTimeout(function(){ showAlert('Check data BKN selesai.'); }, 1500); }
function sinkronDataBKN(modul){ showAlert('Menyinkronkan data ' + modul + ' dengan BKN...'); setTimeout(function(){ showAlert('Sinkronisasi data BKN selesai.'); }, 1500); }
function togglePendidikanFields(){ /* kept for compatibility */ }
function editPendidikan(item){
    resetPendidikanForm(); fillPendidikanTahun();
    document.getElementById('pendidikan_id_hidden').value=item.id||'';
    document.querySelectorAll('#pendidikan-form .pendidikan-field[data-field]').forEach(f=>{ const k=f.getAttribute('data-field'); if(item[k]!==undefined&&item[k]!==null) f.value=item[k]; });
    const il=document.getElementById('pendidikan_ijazah_label');
    if(item.dokumen_ijazah_file){ il.innerHTML=`<a href="/storage/${item.dokumen_ijazah_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${item.dokumen_ijazah_file.split('/').pop()}</a>`; } else { il.textContent='(Tidak ada edoc)'; }
    const gl=document.getElementById('pendidikan_gelar_label');
    if(item.dokumen_gelar_file){ gl.innerHTML=`<a href="/storage/${item.dokumen_gelar_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${item.dokumen_gelar_file.split('/').pop()}</a>`; } else { gl.textContent='(Tidak ada edoc)'; }
    showPendidikanForm(true);
}
function hapusPendidikan(id){
    if(!confirm('Anda yakin ingin menghapus data pendidikan ini?')) return;
    fetch('/pendidikan/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showPendidikanList(); alert('Data pendidikan berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function simpanPendidikan(){
    if(!ensureActivePegawai()) return;
    var form = document.getElementById('pendidikan-form');
    var ok = true;
    form.querySelectorAll('.pendidikan-field[required]').forEach(function(f){
        var field = f.closest('.pf-field');
        if(f.offsetParent === null) return;
        if(!f.value){ if(field) field.classList.add('invalid-field'); ok = false; } else { if(field) field.classList.remove('invalid-field'); }
    });
    if(!ok){ alert('Lengkapi field wajib pendidikan.'); return; }
    var fd=new FormData(); fd.append('pegawai_id', getActivePegawaiId());
    var id=document.getElementById('pendidikan_id_hidden').value; if(id) fd.append('pendidikan_id',id);
    form.querySelectorAll('.pendidikan-field[data-field]').forEach(function(f){ fd.append(f.getAttribute('data-field'), f.value); });
    const ij=document.getElementById('pendidikan_ijazah_file').files[0]; if(ij) fd.append('dokumen_ijazah_file',ij);
    const gl=document.getElementById('pendidikan_gelar_file').files[0]; if(gl) fd.append('dokumen_gelar_file',gl);
    fetch('/pendidikan',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetPendidikanForm(); showPendidikanList(); alert(id?'Perubahan pendidikan berhasil disimpan.':'Pendidikan baru berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}

function resetTugasBelajarForm(){
    document.getElementById('tugasbelajar_id_hidden').value='';
    document.querySelectorAll('.tugasbelajar-field[data-field]').forEach(f=>{ if(f.tagName==='SELECT') f.selectedIndex=0; else f.value=''; });
    const st=document.getElementById('tb_st_file'); if(st) st.value='';
    const mk=document.getElementById('tb_makalah_file'); if(mk) mk.value='';
    const sl=document.getElementById('tb_st_label'); if(sl) sl.textContent='(Tidak ada edoc)';
    const ml=document.getElementById('tb_makalah_label'); if(ml) ml.textContent='(Tidak ada edoc)';
    const t=document.getElementById('tugasbelajar-form-title'); if(t) t.textContent='Tambah Tugas Belajar';
}
function showTugasBelajarList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('tugasbelajar-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('tugasbelajar-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('tugasbelajar-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/tugas-belajar-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            const statusBadge = item.status ? `<span class="badge-mdp done">${item.status}</span>` : '-';
            html += `<tr class="${i%2===0?'da-row-gray':''}">
                <td>${i+1}</td>
                <td>${item.tipe||'-'}</td>
                <td>${item.tingkat_pendidikan||'-'}</td>
                <td>${item.nomor_st_belajar||'-'}</td>
                <td>${item.tanggal_st_belajar||'-'}</td>
                <td>${statusBadge}</td>
                <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.dokumen_st_belajar_file ? `<a href="/storage/${item.dokumen_st_belajar_file}" target="_blank" title="Lihat Dokumen ST"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>` : ``}
                    <i class="bi bi-pencil" title="Ubah" onclick="editTugasBelajar(${JSON.stringify(item).replace(/\"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusTugasBelajar(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('tugasbelajar-body').innerHTML = html || '<tr><td colspan="8" style="text-align:center;color:#888;">Tidak ada data.</td></tr>';
        const countEl=document.getElementById('tugasbelajar-count');
        if(countEl) countEl.innerHTML='SHOWING <strong>'+(data.length?('1-'+data.length):'0')+'</strong> OF <strong>'+data.length+'</strong> ITEM.';
        document.getElementById('tugasbelajar-list').classList.remove('d-none');
        document.getElementById('tugasbelajar-form').classList.add('d-none');
        if(!silent) setCrumbDetail('Riwayat Tugas Belajar');
    }).catch(err=>{ console.error(err); document.getElementById('tugasbelajar-list').classList.remove('d-none'); document.getElementById('tugasbelajar-form').classList.add('d-none'); });
}
function showTugasBelajarForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    ['tugasbelajar-list'].forEach(function(id){ var el=document.getElementById(id); if(el) el.classList.add('d-none'); });
    var form=document.getElementById('tugasbelajar-form'); if(form) form.classList.remove('d-none');
    const editing = isEdit===true || !!document.getElementById('tugasbelajar_id_hidden').value;
    const t=document.getElementById('tugasbelajar-form-title'); if(t) t.textContent = editing ? 'Edit Tugas Belajar' : 'Tambah Tugas Belajar';
    var el=document.getElementById('crumb-detail');
    if(el) el.innerHTML = '<span class="cg-seg">Tugas Belajar</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">'+(editing?'Edit Tugas Belajar':'Tambah Tugas Belajar')+'</span>';
    window.scrollTo({top:0,behavior:'smooth'});
}
function editTugasBelajar(item){
    resetTugasBelajarForm();
    document.getElementById('tugasbelajar_id_hidden').value=item.id||'';
    document.querySelectorAll('.tugasbelajar-field[data-field]').forEach(f=>{ const k=f.getAttribute('data-field'); if(item[k]!==undefined&&item[k]!==null) f.value=item[k]; });
    const sl=document.getElementById('tb_st_label');
    if(item.dokumen_st_belajar_file){ sl.innerHTML=`<a href="/storage/${item.dokumen_st_belajar_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${item.dokumen_st_belajar_file.split('/').pop()}</a>`; } else { sl.textContent='(Tidak ada edoc)'; }
    const ml=document.getElementById('tb_makalah_label');
    if(item.dokumen_makalah_file){ ml.innerHTML=`<a href="/storage/${item.dokumen_makalah_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${item.dokumen_makalah_file.split('/').pop()}</a>`; } else { ml.textContent='(Tidak ada edoc)'; }
    showTugasBelajarForm(true);
}
function hapusTugasBelajar(id){
    if(!confirm('Anda yakin ingin menghapus data tugas belajar ini?')) return;
    fetch('/tugas-belajar/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showTugasBelajarList(); alert('Data tugas belajar berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function simpanTugasBelajar(){
    if(!ensureActivePegawai()) return;
    var form = document.getElementById('tugasbelajar-form');
    var ok = true;
    form.querySelectorAll('.tugasbelajar-field[required]').forEach(function(f){
        var field = f.closest('.tb-field');
        if(f.offsetParent === null) return;
        if(!f.value){ if(field) field.classList.add('invalid-field'); ok=false; }
        else { if(field) field.classList.remove('invalid-field'); }
    });
    if(!ok){ alert('Lengkapi field wajib tugas belajar.'); return; }
    var fd=new FormData(); fd.append('pegawai_id', getActivePegawaiId());
    const id=document.getElementById('tugasbelajar_id_hidden').value; if(id) fd.append('tugas_belajar_id',id);
    form.querySelectorAll('.tugasbelajar-field[data-field]').forEach(function(f){ fd.append(f.getAttribute('data-field'), f.value); });
    const st=document.getElementById('tb_st_file').files[0]; if(st) fd.append('dokumen_st_belajar_file',st);
    const mk=document.getElementById('tb_makalah_file').files[0]; if(mk) fd.append('dokumen_makalah_file',mk);
    fetch('/tugas-belajar',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetTugasBelajarForm(); showTugasBelajarList(); alert(id?'Perubahan tugas belajar berhasil disimpan.':'Tugas belajar baru berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}

function resetPelatihanForm(){
    document.getElementById('pelatihan_id_hidden').value='';
    document.querySelectorAll('.pelatihan-field[data-field]').forEach(f=>{ if(f.tagName==='SELECT') f.selectedIndex=0; else f.value=''; });
    ['pl_sertifikat_file','pl_stugas_file','pl_lainnya_file'].forEach(id=>{ const el=document.getElementById(id); if(el) el.value=''; });
    const m={'pl_sertifikat_label':'(Tidak ada edoc)','pl_stugas_label':'(Tidak ada edoc)','pl_lainnya_label':'(Tidak ada edoc)'};
    Object.keys(m).forEach(id=>{ const el=document.getElementById(id); if(el) el.textContent=m[id]; });
    const t=document.getElementById('pelatihan-form-title'); if(t) t.textContent='Tambah Pelatihan';
}
function showPelatihanList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('pelatihan-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('pelatihan-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('pelatihan-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/pelatihan-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            html += `<tr class="${i%2===0?'da-row-gray':''}">
                <td>${i+1}</td>
                <td>${item.jalur_pelatihan||'-'}</td>
                <td>${item.nama_pelatihan||'-'}</td>
                <td>${item.instansi_penyelenggara||'-'}</td>
                <td>${item.nomor_sertifikat||'-'}</td>
                <td>${item.tanggal_sertifikat||'-'}</td>
                <td><span class="text-muted">Belum</span></td>
                <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.dokumen_sertifikat_file ? `<a href="/storage/${item.dokumen_sertifikat_file}" target="_blank" title="Lihat Sertifikat"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>` : ``}
                    <i class="bi bi-pencil" title="Ubah" onclick="editPelatihan(${JSON.stringify(item).replace(/\"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusPelatihan(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('pelatihan-body').innerHTML = html || '<tr><td colspan="9" style="text-align:center;color:#888;">Tidak ada data.</td></tr>';
        const countEl=document.getElementById('pelatihan-count');
        if(countEl) countEl.innerHTML='SHOWING <strong>'+(data.length?('1-'+data.length):'0')+'</strong> OF <strong>'+data.length+'</strong> ITEM.';
        document.getElementById('pelatihan-list').classList.remove('d-none');
        document.getElementById('pelatihan-form').classList.add('d-none');
        if(!silent) setCrumbDetail('Riwayat Pelatihan');
    }).catch(err=>{ console.error(err); document.getElementById('pelatihan-list').classList.remove('d-none'); document.getElementById('pelatihan-form').classList.add('d-none'); });
}
function showPelatihanForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    ['pelatihan-list'].forEach(function(id){ var el=document.getElementById(id); if(el) el.classList.add('d-none'); });
    var form=document.getElementById('pelatihan-form'); if(form) form.classList.remove('d-none');
    const editing = isEdit===true || !!document.getElementById('pelatihan_id_hidden').value;
    const t=document.getElementById('pelatihan-form-title'); if(t) t.textContent = editing ? 'Edit Pelatihan' : 'Tambah Pelatihan';
    var el=document.getElementById('crumb-detail');
    if(el) el.innerHTML = '<span class="cg-seg">Pelatihan</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">'+(editing?'Edit Pelatihan':'Tambah Pelatihan')+'</span>';
    window.scrollTo({top:0,behavior:'smooth'});
}
function openPelatihanSyncModal(){
    var modal = new bootstrap.Modal(document.getElementById('modal-pelatihan-sync'));
    modal.show();
}
function editPelatihan(item){
    resetPelatihanForm();
    document.getElementById('pelatihan_id_hidden').value=item.id||'';
    document.querySelectorAll('.pelatihan-field[data-field]').forEach(f=>{ const k=f.getAttribute('data-field'); if(item[k]!==undefined&&item[k]!==null) f.value=item[k]; });
    const map={dokumen_sertifikat_file:'pl_sertifikat_label',dokumen_surat_tugas_file:'pl_stugas_label',dokumen_lainnya_file:'pl_lainnya_label'};
    Object.keys(map).forEach(k=>{ const lb=document.getElementById(map[k]); if(item[k]) lb.innerHTML=`<a href="/storage/${item[k]}" target="_blank" style="color:#2563eb;text-decoration:underline;">${item[k].split('/').pop()}</a>`; else lb.textContent='(Tidak ada edoc)'; });
    showPelatihanForm(true);
}
function hapusPelatihan(id){
    if(!confirm('Anda yakin ingin menghapus data pelatihan ini?')) return;
    fetch('/pelatihan/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showPelatihanList(); alert('Data pelatihan berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function simpanPelatihan(){
    if(!ensureActivePegawai()) return;
    var form = document.getElementById('pelatihan-form');
    var ok = true;
    form.querySelectorAll('.pelatihan-field[required]').forEach(function(f){
        var field = f.closest('.pl-field');
        if(f.offsetParent === null) return;
        if(!f.value){ if(field) field.classList.add('invalid-field'); ok=false; } else { if(field) field.classList.remove('invalid-field'); }
    });
    // dokumen sertifikat required on create only
    const id=document.getElementById('pelatihan_id_hidden').value;
    const sertFile=document.getElementById('pl_sertifikat_file').files[0];
    if(!id && !sertFile){
        // check label has existing link? no, create case
        ok=false; alert('Dokumen Sertifikat wajib diupload.'); return;
    }
    if(!ok){ alert('Lengkapi field wajib pelatihan.'); return; }
    var fd=new FormData(); fd.append('pegawai_id', getActivePegawaiId());
    if(id) fd.append('pelatihan_id',id);
    form.querySelectorAll('.pelatihan-field[data-field]').forEach(function(f){ fd.append(f.getAttribute('data-field'), f.value); });
    if(sertFile) fd.append('dokumen_sertifikat_file',sertFile);
    const st=document.getElementById('pl_stugas_file').files[0]; if(st) fd.append('dokumen_surat_tugas_file',st);
    const ln=document.getElementById('pl_lainnya_file').files[0]; if(ln) fd.append('dokumen_lainnya_file',ln);
    fetch('/pelatihan',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetPelatihanForm(); showPelatihanList(); alert(id?'Perubahan pelatihan berhasil disimpan.':'Pelatihan baru berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}

function resetSertifikasiForm(){
    document.getElementById('sertifikasi_id_hidden').value='';
    document.querySelectorAll('.sertifikasi-field[data-field]').forEach(f=>{ if(f.tagName==='SELECT') f.selectedIndex=0; else f.value=''; });
    ['sr_sertifikat_file','sr_kartu_file'].forEach(id=>{ const el=document.getElementById(id); if(el) el.value=''; });
    ['sr_sertifikat_label','sr_kartu_label'].forEach(id=>{ const el=document.getElementById(id); if(el) el.textContent='(Tidak ada edoc)'; });
    const t=document.getElementById('sertifikasi-form-title'); if(t) t.textContent='Tambah Sertifikasi';
}
function showSertifikasiList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('sertifikasi-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('sertifikasi-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('sertifikasi-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/sertifikasi-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            html += `<tr class="${i%2===0?'da-row-gray':''}">
                <td>${i+1}</td>
                <td>${item.jenis_sertifikasi||'-'}</td>
                <td>${item.nama_sertifikasi||'-'}</td>
                <td>${item.instansi_penyelenggara||'-'}</td>
                <td>${item.nomor_sertifikat||'-'}</td>
                <td>${item.tanggal_sertifikat||'-'}</td>
                <td>${item.tanggal_berakhir||'-'}</td>
                <td><span class="text-muted">Belum</span></td>
                <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.dokumen_sertifikat_file ? `<a href="/storage/${item.dokumen_sertifikat_file}" target="_blank" title="Lihat Sertifikat"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>` : ``}
                    <i class="bi bi-pencil" title="Ubah" onclick="editSertifikasi(${JSON.stringify(item).replace(/\"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusSertifikasi(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('sertifikasi-body').innerHTML = html || '<tr><td colspan="10" style="text-align:center;color:#888;">Tidak ada data.</td></tr>';
        const countEl=document.getElementById('sertifikasi-count');
        if(countEl) countEl.innerHTML='SHOWING <strong>'+(data.length?('1-'+data.length):'0')+'</strong> OF <strong>'+data.length+'</strong> ITEM.';
        document.getElementById('sertifikasi-list').classList.remove('d-none');
        document.getElementById('sertifikasi-form').classList.add('d-none');
        if(!silent) setCrumbDetail('Riwayat Sertifikasi');
    }).catch(err=>{ console.error(err); document.getElementById('sertifikasi-list').classList.remove('d-none'); document.getElementById('sertifikasi-form').classList.add('d-none'); });
}
function showSertifikasiForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    ['sertifikasi-list'].forEach(function(id){ var el=document.getElementById(id); if(el) el.classList.add('d-none'); });
    var form=document.getElementById('sertifikasi-form'); if(form) form.classList.remove('d-none');
    const editing = isEdit===true || !!document.getElementById('sertifikasi_id_hidden').value;
    const t=document.getElementById('sertifikasi-form-title'); if(t) t.textContent = editing ? 'Edit Sertifikasi' : 'Tambah Sertifikasi';
    var el=document.getElementById('crumb-detail');
    if(el) el.innerHTML = '<span class="cg-seg">Sertifikasi</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">'+(editing?'Edit Sertifikasi':'Tambah Sertifikasi')+'</span>';
    window.scrollTo({top:0,behavior:'smooth'});
}
function openSertifikasiSyncModal(){
    var modal = new bootstrap.Modal(document.getElementById('modal-sertifikasi-sync'));
    modal.show();
}
function editSertifikasi(item){
    resetSertifikasiForm();
    document.getElementById('sertifikasi_id_hidden').value=item.id||'';
    document.querySelectorAll('.sertifikasi-field[data-field]').forEach(f=>{ const k=f.getAttribute('data-field'); if(item[k]!==undefined&&item[k]!==null) f.value=item[k]; });
    const map={dokumen_sertifikat_file:'sr_sertifikat_label',dokumen_kartu_file:'sr_kartu_label'};
    Object.keys(map).forEach(k=>{ const lb=document.getElementById(map[k]); if(item[k]) lb.innerHTML=`<a href="/storage/${item[k]}" target="_blank" style="color:#2563eb;text-decoration:underline;">${item[k].split('/').pop()}</a>`; else lb.textContent='(Tidak ada edoc)'; });
    showSertifikasiForm(true);
}
function hapusSertifikasi(id){
    if(!confirm('Anda yakin ingin menghapus data sertifikasi ini?')) return;
    fetch('/sertifikasi/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showSertifikasiList(); alert('Data sertifikasi berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function simpanSertifikasi(){
    if(!ensureActivePegawai()) return;
    var form = document.getElementById('sertifikasi-form');
    var ok = true;
    form.querySelectorAll('.sertifikasi-field[required]').forEach(function(f){
        var field = f.closest('.sr-field');
        if(f.offsetParent === null) return;
        if(!f.value){ if(field) field.classList.add('invalid-field'); ok=false; } else { if(field) field.classList.remove('invalid-field'); }
    });
    const id=document.getElementById('sertifikasi_id_hidden').value;
    const sertFile=document.getElementById('sr_sertifikat_file').files[0];
    if(!id && !sertFile){ alert('Dokumen Sertifikat wajib diupload.'); return; }
    if(!ok){ alert('Lengkapi field wajib sertifikasi.'); return; }
    var fd=new FormData(); fd.append('pegawai_id', getActivePegawaiId());
    if(id) fd.append('sertifikasi_id',id);
    form.querySelectorAll('.sertifikasi-field[data-field]').forEach(function(f){ fd.append(f.getAttribute('data-field'), f.value); });
    if(sertFile) fd.append('dokumen_sertifikat_file',sertFile);
    const kartu=document.getElementById('sr_kartu_file').files[0]; if(kartu) fd.append('dokumen_kartu_file',kartu);
    fetch('/sertifikasi',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetSertifikasiForm(); showSertifikasiList(); alert(id?'Perubahan sertifikasi berhasil disimpan.':'Sertifikasi baru berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}

function resetSkpForm(){
    document.getElementById('skp_id_hidden').value='';
    document.querySelectorAll('.skp-input[data-field]').forEach(f=>{ if(f.tagName==='SELECT') f.selectedIndex=0; else f.value=''; });
    ['skp_dok_file','skp_periodik_file'].forEach(id=>{ const el=document.getElementById(id); if(el) el.value=''; });
    const sl=document.getElementById('skp_dok_label'); if(sl) sl.textContent='(Tidak ada edoc)';
    const pl=document.getElementById('skp_periodik_label'); if(pl) pl.textContent='(Tidak ada edoc)';
    const t=document.getElementById('skp-form-title'); if(t) t.textContent='Tambah SKP';
}
function fillSkpTahun(){
    var tahunSelect = document.getElementById('skp-tahun');
    if(tahunSelect && tahunSelect.options.length <= 1){
        var currentYear = new Date().getFullYear();
        for(var y = currentYear; y >= 2000; y--){
            var opt = document.createElement('option'); opt.value = y; opt.textContent = y; tahunSelect.appendChild(opt);
        }
    }
}
function showSkpList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('skp-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('skp-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('skp-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/skp-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            const pred = (item.nilai_kinerja||item.predikat) ? `<span class="text-success fw-bold">${item.nilai_kinerja||'-'} / ${item.predikat||'-'}</span>` : '-';
            html += `<tr class="${i%2===0?'da-row-gray':''}">
                <td>${i+1}</td>
                <td>${item.tahun_skp||'-'}</td>
                <td>${pred}</td>
                <td>${item.pejabat_penilai||'-'}</td>
                <td><span class="text-muted">Belum</span></td>
                <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.dokumen_skp_file ? `<a href="/storage/${item.dokumen_skp_file}" target="_blank" title="Lihat Dokumen SKP"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>` : ``}
                    <i class="bi bi-pencil" title="Ubah" onclick="editSkp(${JSON.stringify(item).replace(/\"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusSkp(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('skp-body').innerHTML = html || '<tr><td colspan="7" style="text-align:center;color:#888;">Tidak ada data.</td></tr>';
        const countEl=document.getElementById('skp-count');
        if(countEl) countEl.innerHTML='SHOWING <strong>'+(data.length?('1-'+data.length):'0')+'</strong> OF <strong>'+data.length+'</strong> ITEMS.';
        document.getElementById('skp-list').classList.remove('d-none');
        document.getElementById('skp-form').classList.add('d-none');
        if(!silent) setCrumbDetail('Riwayat SKP');
    }).catch(err=>{ console.error(err); document.getElementById('skp-list').classList.remove('d-none'); document.getElementById('skp-form').classList.add('d-none'); });
}
function showSkpForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    ['skp-list'].forEach(function(id){ var el=document.getElementById(id); if(el) el.classList.add('d-none'); });
    var form=document.getElementById('skp-form'); if(form) form.classList.remove('d-none');
    fillSkpTahun();
    const editing = isEdit===true || !!document.getElementById('skp_id_hidden').value;
    const t=document.getElementById('skp-form-title'); if(t) t.textContent = editing ? 'Edit SKP' : 'Tambah SKP';
    var el=document.getElementById('crumb-detail');
    if(el) el.innerHTML = '<span class="cg-seg">SKP</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">'+(editing?'Edit SKP':'Tambah SKP')+'</span>';
    window.scrollTo({top:0,behavior:'smooth'});
}
function openSkpSyncModal(){
    var modal = new bootstrap.Modal(document.getElementById('modal-skp-sync'));
    modal.show();
}
function editSkp(item){
    resetSkpForm(); fillSkpTahun();
    document.getElementById('skp_id_hidden').value=item.id||'';
    document.querySelectorAll('.skp-input[data-field]').forEach(f=>{ const k=f.getAttribute('data-field'); if(item[k]!==undefined&&item[k]!==null) f.value=item[k]; });
    const sl=document.getElementById('skp_dok_label');
    if(item.dokumen_skp_file){ sl.innerHTML=`<a href="/storage/${item.dokumen_skp_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${item.dokumen_skp_file.split('/').pop()}</a>`; } else { sl.textContent='(Tidak ada edoc)'; }
    const pl=document.getElementById('skp_periodik_label');
    if(item.dokumen_periodik_file){ pl.innerHTML=`<a href="/storage/${item.dokumen_periodik_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${item.dokumen_periodik_file.split('/').pop()}</a>`; } else { pl.textContent='(Tidak ada edoc)'; }
    showSkpForm(true);
}
function hapusSkp(id){
    if(!confirm('Anda yakin ingin menghapus data SKP ini?')) return;
    fetch('/skp/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showSkpList(); alert('Data SKP berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function simpanSkp(){
    if(!ensureActivePegawai()) return;
    var form = document.getElementById('skp-form');
    var ok = true;
    form.querySelectorAll('.skp-input[required]').forEach(function(f){
        var field = f.closest('.skp-field');
        if(f.offsetParent === null) return;
        if(!f.value){ if(field) field.classList.add('invalid-field'); ok=false; } else { if(field) field.classList.remove('invalid-field'); }
    });
    const id=document.getElementById('skp_id_hidden').value;
    const dokFile=document.getElementById('skp_dok_file').files[0];
    if(!id && !dokFile){ alert('Dokumen SKP wajib diupload.'); return; }
    if(!ok){ alert('Lengkapi field wajib SKP.'); return; }
    var fd=new FormData(); fd.append('pegawai_id', getActivePegawaiId());
    if(id) fd.append('skp_id',id);
    form.querySelectorAll('.skp-input[data-field]').forEach(function(f){ fd.append(f.getAttribute('data-field'), f.value); });
    if(dokFile) fd.append('dokumen_skp_file',dokFile);
    const per=document.getElementById('skp_periodik_file').files[0]; if(per) fd.append('dokumen_periodik_file',per);
    fetch('/skp',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetSkpForm(); showSkpList(); alert(id?'Perubahan SKP berhasil disimpan.':'SKP baru berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}

function resetPangkatForm(){
    document.getElementById('pangkat_id_hidden').value='';
    document.querySelectorAll('#pangkat-form .pangkat-field[data-field]').forEach(f=>{ if(f.tagName==='SELECT') f.selectedIndex=0; else f.value=''; });
    const sk=document.getElementById('pangkat_sk_file'); if(sk) sk.value='';
    const dk=document.getElementById('pangkat_dok_file'); if(dk) dk.value='';
    const sl=document.getElementById('pangkat_sk_label'); if(sl) sl.textContent='(Tidak ada edoc)';
    const dl=document.getElementById('pangkat_dok_label'); if(dl) dl.textContent='(Tidak ada edoc)';
}
function showPangkatList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('pangkat-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('pangkat-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('pangkat-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/pangkat-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        data.forEach((item,i)=>{
            html += `<tr>
                <td>${i+1}</td>
                <td>${item.golongan_ruang || '-'}</td>
                <td>${item.jabatan_penanda || '-'}</td>
                <td>${item.tmt_golongan || '-'}</td>
                <td>${item.nomor_sk || '-'}</td>
                <td>${item.jenis_pangkat || '-'}</td>
                <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.sk_pangkat_file ? `<a href="/storage/${item.sk_pangkat_file}" target="_blank" title="Lihat SK"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>` : ``}
                    <i class="bi bi-pencil" title="Ubah" onclick="editPangkat(${JSON.stringify(item).replace(/"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusPangkat(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('pangkat-body').innerHTML = html;
        const countEl=document.getElementById('pangkat-count');
        if(countEl) countEl.innerHTML='SHOWING <strong>'+(data.length?('1-'+data.length):'0')+'</strong> OF <strong>'+data.length+'</strong> ITEMS.';
        ['pangkat-edit','pangkat-form'].forEach(function(id){ var el=document.getElementById(id); if(el) el.classList.add('d-none'); });
        var list = document.getElementById('pangkat-list');
        if(list) list.classList.remove('d-none');
        if(!silent) setCrumbDetail('Detail Pangkat');
    });
}
function showPangkatEdit(idx){ showPangkatList(); }
function editPangkat(data){
    resetPangkatForm();
    document.getElementById('pangkat_id_hidden').value=data.id||'';
    document.querySelectorAll('#pangkat-form .pangkat-field[data-field]').forEach(f=>{
        const k=f.getAttribute('data-field'); if(data[k] !== undefined && data[k] !== null) f.value = data[k];
    });
    const sl=document.getElementById('pangkat_sk_label');
    if(data.sk_pangkat_file){ sl.innerHTML=`<a href="/storage/${data.sk_pangkat_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${data.sk_pangkat_file.split('/').pop()}</a>`; } else { sl.textContent='(Tidak ada edoc)'; }
    const dl=document.getElementById('pangkat_dok_label');
    if(data.dok_persetujuan_teknis_file){ dl.innerHTML=`<a href="/storage/${data.dok_persetujuan_teknis_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${data.dok_persetujuan_teknis_file.split('/').pop()}</a>`; } else { dl.textContent='(Tidak ada edoc)'; }
    showPangkatForm(true);
}
function showPangkatForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    ['pangkat-list','pangkat-edit'].forEach(function(id){ var el=document.getElementById(id); if(el) el.classList.add('d-none'); });
    var form = document.getElementById('pangkat-form');
    if(form) form.classList.remove('d-none');
    var crumb = document.getElementById('crumb-detail');
    const editing = isEdit === true || !!document.getElementById('pangkat_id_hidden').value;
    if(crumb) crumb.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Riwayat Pangkat</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">' + (editing ? 'Ubah Riwayat Pangkat' : 'Tambah Riwayat Pangkat') + '</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}
function hapusPangkat(id){
    if(!confirm('Anda yakin ingin menghapus data pangkat ini?')) return;
    fetch('/pangkat/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showPangkatList(); alert('Data pangkat berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function simpanPangkat(){
    if(!ensureActivePegawai()) return;
    var form = document.getElementById('pangkat-form');
    var required = ['jenis_pangkat','nomor_persetujuan','tanggal_persetujuan_teknis','tingkat_pendidikan','tmt_golongan','golongan_ruang','masa_kerja_tahun','masa_kerja_bulan','tanggal_sk_pangkat','jabatan_penanda'];
    var ok = true;
    required.forEach(function(name){
        var f = form.querySelector('.pangkat-field[data-field="'+name+'"]');
        if(!f) return;
        var wrap = f.closest('.af-field');
        if(!f.value){ if(wrap) wrap.classList.add('invalid-field'); ok=false; } else { if(wrap) wrap.classList.remove('invalid-field'); }
    });
    var id = document.getElementById('pangkat_id_hidden').value;
    var skFile = document.getElementById('pangkat_sk_file').files[0];
    var skLabel = document.getElementById('pangkat_sk_label');
    if(!id && !skFile && skLabel && skLabel.textContent.indexOf('Tidak ada') !== -1){ ok=false; alert('SK Pangkat wajib diunggah.'); return; }
    if(!ok){ alert('Lengkapi field wajib Pangkat.'); return; }
    var fd = new FormData();
    fd.append('pegawai_id', getActivePegawaiId());
    if(id) fd.append('pangkat_id', id);
    form.querySelectorAll('.pangkat-field[data-field]').forEach(function(f){ fd.append(f.getAttribute('data-field'), f.value); });
    if(skFile) fd.append('sk_pangkat_file', skFile);
    var dk=document.getElementById('pangkat_dok_file').files[0]; if(dk) fd.append('dok_persetujuan_teknis_file', dk);
    fetch('/pangkat',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetPangkatForm(); showPangkatList(); alert(id?'Perubahan Riwayat Pangkat berhasil disimpan.':'Riwayat Pangkat baru berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}
function simpanPangkatEdit(){
    if(!ensureActivePegawai()) return; simpanPangkat(); }

function showJabatanDetail(){
    ['jabatan-view'].forEach(function(id){
        var el = document.getElementById(id);
        if(el) el.classList.add('d-none');
    });
    var detail = document.getElementById('jabatan-detail');
    if(detail) detail.classList.remove('d-none');
    setCrumbDetail('Detail Jabatan');
    window.scrollTo({top: 0, behavior:'smooth'});
}

function resetNipForm(){
    document.getElementById('nip_id_hidden').value='';
    document.getElementById('nip_baru').value='';
    document.getElementById('nip_tanggal_sk').value='';
    document.getElementById('form-jenis-nip').value='';
    document.getElementById('nip_alasan_perubahan').value='';
    document.getElementById('nip_no_sk').value='';
    document.getElementById('nip_tmt_nip_baru').value='';
    const f=document.getElementById('nip_sk_file'); if(f) f.value='';
    document.getElementById('nip_sk_label').textContent='(Tidak ada edoc)';
}
function showPerubahanNipList(silent){
    if(!getActivePegawaiId()){
        const b=document.getElementById('nip-body'); if(b) b.innerHTML='<tr><td colspan="20" style="text-align:center;color:#888;">Pilih user/pegawai dulu di tab Biodata.</td></tr>';
        const l=document.getElementById('nip-list'); if(l) l.classList.remove('d-none');
        const f=document.getElementById('nip-form'); if(f) f.classList.add('d-none');
        return;
    }
    fetch('/nip-data?pegawai_ids='+getActivePegawaiIds().join(',')).then(r=>r.json()).then(data=>{
        let html='';
        if(!data.length){ html='<tr><td colspan="9">Tidak ada data yang ditemukan.</td></tr>'; }
        data.forEach((item,i)=>{
            html += `<tr>
                <td>${i+1}</td>
                <td>${item.jenis_nip || '-'}</td>
                <td>-</td>
                <td>${item.nip_baru || '-'}</td>
                <td>${item.no_sk || '-'}</td>
                <td>${item.tanggal_sk || '-'}</td>
                <td>${item.tmt_nip_baru || '-'}</td>
                <td><span class="badge-terverifikasi">Terverifikasi</span></td>
                <td class="aksi" style="white-space:nowrap;">
                    ${item.sk_file ? `<a href="/storage/${item.sk_file}" target="_blank" title="Lihat SK"><i class="bi bi-file-earmark-pdf" style="color:#f59e0b;"></i></a>` : `<i class="bi bi-file-earmark-pdf text-muted" title="SK (kosong)"></i>`}
                    <i class="bi bi-pencil" title="Ubah" onclick="editNip(${JSON.stringify(item).replace(/"/g,'&quot;')})"></i>
                    <i class="bi bi-trash" title="Hapus" onclick="hapusNip(${item.id})"></i>
                </td>
            </tr>`;
        });
        document.getElementById('nip-body').innerHTML = html;
        const countEl=document.getElementById('nip-count');
        if(countEl) countEl.innerHTML='SHOWING <strong>'+(data.length?('1-'+data.length):'0')+'</strong> OF <strong>'+data.length+'</strong> ITEMS.';
        var list = document.getElementById('perubahan-nip-list');
        var form = document.getElementById('perubahan-nip-form');
        if(list) list.classList.remove('d-none');
        if(form) form.classList.add('d-none');
        if(!silent) setCrumbDetail('Riwayat Perubahan NIP');
    });
}

function showPerubahanNipForm(isEdit){
    if(!isEdit && !ensureActivePegawai()) return;
    var list = document.getElementById('perubahan-nip-list');
    var form = document.getElementById('perubahan-nip-form');
    if(list) list.classList.add('d-none');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Riwayat Perubahan NIP</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">' + (document.getElementById('nip_id_hidden').value ? 'Edit Riwayat Perubahan NIP' : 'Tambah Riwayat Perubahan NIP') + '</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function editNip(data){
    document.getElementById('nip_id_hidden').value=data.id||'';
    document.getElementById('nip_baru').value=data.nip_baru||'';
    document.getElementById('nip_tanggal_sk').value=data.tanggal_sk||'';
    document.getElementById('form-jenis-nip').value=data.jenis_nip||'';
    document.getElementById('nip_alasan_perubahan').value=data.alasan_perubahan||'';
    document.getElementById('nip_no_sk').value=data.no_sk||'';
    document.getElementById('nip_tmt_nip_baru').value=data.tmt_nip_baru||'';
    const f=document.getElementById('nip_sk_file'); if(f) f.value='';
    const lbl=document.getElementById('nip_sk_label');
    if(data.sk_file){ lbl.innerHTML=`<a href="/storage/${data.sk_file}" target="_blank" style="color:#2563eb;text-decoration:underline;">${data.sk_file.split('/').pop()}</a>`; } else { lbl.textContent='(Tidak ada edoc)'; }
    showPerubahanNipForm();
}
function hapusNip(id){
    if(!confirm('Anda yakin ingin menghapus data NIP ini?')) return;
    fetch('/nip/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(res=>{ if(res.status==='success'){ showPerubahanNipList(); alert('Data NIP berhasil dihapus'); } else alert('Gagal menghapus data'); });
}
function simpanPerubahanNIP(){
    if(!ensureActivePegawai()) return;
    var nip=document.getElementById('nip_baru').value;
    var jenis=document.getElementById('form-jenis-nip').value;
    if(!nip || !jenis){ alert('NIP Baru dan Jenis NIP wajib diisi.'); return; }
    var fd=new FormData();
    fd.append('pegawai_id', getActivePegawaiId());
    fd.append('nip_baru',nip);
    fd.append('tanggal_sk',document.getElementById('nip_tanggal_sk').value);
    fd.append('jenis_nip',jenis);
    fd.append('alasan_perubahan',document.getElementById('nip_alasan_perubahan').value);
    fd.append('no_sk',document.getElementById('nip_no_sk').value);
    fd.append('tmt_nip_baru',document.getElementById('nip_tmt_nip_baru').value);
    var id=document.getElementById('nip_id_hidden').value;
    if(id) fd.append('nip_id',id);
    var sk=document.getElementById('nip_sk_file').files[0];
    if(sk) fd.append('sk_file',sk);
    fetch('/nip',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:fd})
    .then(r=>{ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
    .then(res=>{ if(res.status==='success'){ resetNipForm(); showPerubahanNipList(); alert(id?'Perubahan data NIP berhasil disimpan.':'Data NIP berhasil disimpan.'); } else alert(res.message||'Gagal menyimpan'); })
    .catch(err=>{ console.error(err); alert('Gagal menyimpan: '+err.message); });
}

function initPerbarui(){
    var btn = document.getElementById('btn-perbarui');
    if(btn && !btn.dataset.bound){
        btn.dataset.bound = '1';
        btn.addEventListener('click', function(){ showBiodataDetail(); });
    }
}

var BULAN_ID = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

function formatTanggalId(iso){
    if(!iso) return '';
    var parts = iso.split('-');
    if(parts.length !== 3) return iso;
    var day = parseInt(parts[2], 10);
    var month = parseInt(parts[1], 10);
    var year = parseInt(parts[0], 10);
    if(!day || !month || !year || month < 1 || month > 12) return iso;
    return day + ' ' + BULAN_ID[month - 1] + ' ' + year;
}

function updateTinggiBeratPreview(){
    var tinggi = document.querySelector('#biodata-detail [name="tinggi_badan"]');
    var berat = document.querySelector('#biodata-detail [name="berat_badan"]');
    var preview = document.getElementById('preview-tinggi-berat');
    if(!tinggi || !berat || !preview) return;
    var t = tinggi.value.trim();
    var b = berat.value.trim();
    preview.textContent = (t || b) ? (t || '-') + ' Cm / ' + (b || '-') + ' Kg' : '-';
}

function updateTTLPreview(){
    var tempat = document.querySelector('#biodata-detail [name="tempat_lahir"]');
    var tanggal = document.querySelector('#biodata-detail [name="tanggal_lahir"]');
    var preview = document.getElementById('preview-ttl');
    if(!tempat || !tanggal || !preview) return;
    var t = tempat.value.trim();
    var d = tanggal.value;
    preview.textContent = (t || d) ? (t || '-') + ', ' + (formatTanggalId(d) || '-') : '-';
}

function initBiodataEditListeners(){
    var tinggi = document.querySelector('#biodata-detail [name="tinggi_badan"]');
    var berat = document.querySelector('#biodata-detail [name="berat_badan"]');
    var tempat = document.querySelector('#biodata-detail [name="tempat_lahir"]');
    var tanggal = document.querySelector('#biodata-detail [name="tanggal_lahir"]');
    [tinggi, berat].forEach(function(el){
        if(el) el.addEventListener('input', updateTinggiBeratPreview);
    });
    [tempat, tanggal].forEach(function(el){
        if(el) el.addEventListener('input', updateTTLPreview);
    });
}

function simpanBiodataEdit(){
    if(!ensureActivePegawai()) return;
    var container = document.getElementById('biodata-detail');
    if(!container) return;
    var inputs = container.querySelectorAll('.bd-input');
    var saved = [];
    var tinggiEl = container.querySelector('[name="tinggi_badan"]');
    var beratEl = container.querySelector('[name="berat_badan"]');
    var tinggiBerat = (tinggiEl && tinggiEl.value ? tinggiEl.value + ' Cm' : '-') + ' / ' + (beratEl && beratEl.value ? beratEl.value + ' Kg' : '-');
    var tempatEl = container.querySelector('[name="tempat_lahir"]');
    var tanggalEl = container.querySelector('[name="tanggal_lahir"]');
    var ttl = (tempatEl && tempatEl.value ? tempatEl.value.trim() : '-') + ', ' + (tanggalEl && tanggalEl.value ? formatTanggalId(tanggalEl.value) : '-');
    inputs.forEach(function(input){
        var field = input.dataset.field || input.name;
        var value = input.value;
        if(field === 'Tinggi Badan' || field === 'Berat Badan'){
            // combined preview replaces the two fields
            if(field === 'Tinggi Badan'){
                saved.push({ field: 'Tinggi/Berat Badan', value: tinggiBerat });
            }
            return;
        }
        if(field === 'Tempat Lahir' || field === 'Tanggal Lahir'){
            // combined preview replaces the two fields
            if(field === 'Tempat Lahir'){
                saved.push({ field: 'Tempat Tanggal Lahir', value: ttl });
            }
            return;
        }
        saved.push({ field: field, value: value });
    });
    showAlert('Perubahan biodata berhasil disimpan. Total ' + saved.length + ' field di-update. Tinggi/Berat Badan: ' + tinggiBerat + '. Tempat Tgl Lahir: ' + ttl);
}

function escapeHtml(str){
    return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

function cetakDRH(){
    var c = document.getElementById('biodata-detail');
    function v(name, fallback){
        var el = c ? c.querySelector('[name="' + name + '"]') : null;
        return el && el.value ? el.value : (fallback || '-');
    }
    var tempat = c ? c.querySelector('[name="tempat_lahir"]') : null;
    var tanggal = c ? c.querySelector('[name="tanggal_lahir"]') : null;
    var ttl = ((tempat && tempat.value ? tempat.value.trim() : 'Kab. Solok') + ', ' + (tanggal && tanggal.value ? formatTanggalId(tanggal.value) : '26 November 1989'));

    // Photo: prefer profile banner photo, fallback to photo slot, else placeholder
    var photoEl = document.querySelector('.profile-banner .pb-photo img');
    var photoSrc = photoEl ? photoEl.src : '';
    var nama = v('nama_lengkap', 'NOVITA DIASTUTI, S.Kom');

    var rows = [
        ['Nama Lengkap', nama],
        ['NIP', v('nip_nrp', '198911262015032003')],
        ['Jabatan', 'Penata Layanan Operasional, Subbagian Kepegawaian, Organisasi, dan Tata Laksana Pengadilan Negeri Yogyakarta'],
        ['Pangkat dan Golongan', v('gol_ruang', 'Penata Muda Tingkat I (III/b)')],
        ['Tempat lahir / tanggal lahir', ttl],
        ['Jenis Kelamin', v('jenis_kelamin', 'Wanita')],
        ['Agama', v('agama', 'Islam')],
        ['Pendidikan', '- S-1 TEKNIK INFORMATIKA STMIK AKAKOM (2020) - D-III MANAJEMEN INFORMATIKA STMIK AKAKOM (2013) - SMAN 1 CAWAS KLATEN (2008) - SMP 1 Karangdowo (2005) - SDN 5 Kampung Jawa (2002)'],
        ['Alamat Rumah', 'KARANGANOM, DI Yogyakarta'],
        ['Anggota Keluarga', "Pasangan: Nafi'uddin,sh Anak: 1. Muhammad Hasan Sadillah"],
        ['Riwayat Jabatan/Pekerjaan', '- Penata Layanan Operasional Pengadilan Negeri Yogyakarta (02 Oktober 2023) - Analis Tata Laksana Pengadilan Negeri Yogyakarta (01 Agustus 2022) - Pengelola Kepegawaian Pengadilan Negeri Yogyakarta (12 Juni 2020) - Pengadministrasi Umum Pengadilan Negeri Yogyakarta (01 Juni 2018) - Staf Pengadilan Negeri Solok (01 September 2016) - Staf Pengadilan Negeri Solok (01 Maret 2015)']
    ];

    var body = rows.map(function(r, i){
        var num = i + 1;
        return '<tr><td class="no">' + num + '</td><td class="lbl">' + escapeHtml(r[0]) + '</td><td class="val">' + escapeHtml(r[1]) + '</td></tr>';
    }).join('');

    var photoHtml = photoSrc
        ? '<img src="' + photoSrc + '" alt="Foto">'
        : '<div class="placeholder"><span>Foto formal Anda belum diunggah</span></div>';

    var html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title></title><style>' +
        '@page { size: A4; margin: 0; }' +
        '* { box-sizing: border-box; }' +
        'body { font-family: "Times New Roman", Times, serif; color: #111; background:#fff; font-size: 12pt; line-height: 1.45; margin: 0; padding: 20mm; }' +
        '.drh-page { min-height: 600px; }' +
        '.drh-photo-row { display: flex; justify-content: flex-end; margin-bottom: 16px; }' +
        '.drh-photo { width: 120px; height: 160px; border: 1px solid #444; overflow: hidden; background:#f5f5f5; display:flex; align-items:center; justify-content:center; flex-shrink:0; }' +
        '.drh-photo img { width:100%; height:100%; object-fit:cover; object-position: top; display:block; }' +
        '.drh-photo .placeholder { width:100%; height:100%; display:flex; align-items:flex-end; justify-content:center; padding: 10px; text-align:center; font-size: 9pt; color:#333; }' +
        'table.drh-table { width: 100%; border-collapse: collapse; }' +
        'table.drh-table td { border: 1px solid #111; padding: 6px 8px; vertical-align: top; }' +
        'table.drh-table td.no { width: 34px; text-align: center; font-weight: bold; }' +
        'table.drh-table td.lbl { width: 190px; font-weight: normal; }' +
        'table.drh-table td.val { font-weight: normal; }' +
        '.no-print { margin-bottom: 12px; }' +
        '@media print { .no-print { display: none; } }' +
        '</style></head><body>' +
        '<div class="no-print"><button onclick="window.print()" style="padding:6px 14px;">Cetak / Simpan PDF</button></div>' +
        '<div class="drh-page">' +
            '<div class="drh-photo-row"><div class="drh-photo">' + photoHtml + '</div></div>' +
            '<table class="drh-table"><tbody>' + body + '</tbody></table>' +
        '</div>' +
        '</body></html>';

    var w = window.open('', '_blank');
    w.document.write(html);
    w.document.close();
}
initPerbarui();
initBiodataEditListeners();
document.addEventListener('DOMContentLoaded', function(){ initPerbarui(); initBiodataEditListeners(); });

function closeModuleView(e){
    e.preventDefault();
    document.querySelectorAll('.module-view').forEach(function(p){ p.classList.add('d-none'); });
    document.querySelectorAll('.section-module').forEach(function(p){ p.classList.remove('d-none'); });
    showBiodataPhotos();
    showAlamatList(true);
    showKartuList(true);
    showPasanganList(true);
    showAnakList(true);
    showOrtuList(true);
    showSaudaraList(true);
    showPerubahanNipList(true);
    showPerubahanNamaList(true);
    showRiwayatPenghargaanList(true);
    showRiwayatPrestasiList(true);
    setCrumbDetail('');
    window.scrollTo({top: 0, behavior:'smooth'});
}

var cgBack = document.getElementById('cg-back');
if(cgBack){
    cgBack.addEventListener('click', function(e){
        var nipForm = document.getElementById('perubahan-nip-form');
        var nipOpen = document.getElementById('tab-perubahan-nip');
        if(nipOpen && !nipOpen.classList.contains('d-none') && nipForm && !nipForm.classList.contains('d-none')){
            e.preventDefault();
            showPerubahanNipList();
            return;
        }
        var saudaraForm = document.getElementById('saudara-form');
        var saudaraOpen = document.getElementById('tab-saudara');
        if(saudaraOpen && !saudaraOpen.classList.contains('d-none') && saudaraForm && !saudaraForm.classList.contains('d-none')){
            e.preventDefault();
            showSaudaraList();
            return;
        }
        var ortuForm = document.getElementById('ortu-form');
        var ortuOpen = document.getElementById('tab-orangtua');
        if(ortuOpen && !ortuOpen.classList.contains('d-none') && ortuForm && !ortuForm.classList.contains('d-none')){
            e.preventDefault();
            showOrtuList();
            return;
        }
        var anakForm = document.getElementById('anak-form');
        var anakOpen = document.getElementById('tab-anak');
        if(anakOpen && !anakOpen.classList.contains('d-none') && anakForm && !anakForm.classList.contains('d-none')){
            e.preventDefault();
            showAnakList();
            return;
        }
        var pasanganForm = document.getElementById('pasangan-form');
        var pasanganOpen = document.getElementById('tab-pasangan');
        if(pasanganOpen && !pasanganOpen.classList.contains('d-none') && pasanganForm && !pasanganForm.classList.contains('d-none')){
            e.preventDefault();
            showPasanganList();
            return;
        }
        var kartuForm = document.getElementById('kartu-form');
        var kartuOpen = document.getElementById('tab-kartu');
        if(kartuOpen && !kartuOpen.classList.contains('d-none') && kartuForm && !kartuForm.classList.contains('d-none')){
            e.preventDefault();
            showKartuList();
            return;
        }
        var alamatForm = document.getElementById('alamat-form');
        var alamatOpen = document.getElementById('tab-alamat');
        if(alamatOpen && !alamatOpen.classList.contains('d-none') && alamatForm && !alamatForm.classList.contains('d-none')){
            e.preventDefault();
            showAlamatList();
            return;
        }
        var penghargaanForm = document.getElementById('riwayat-penghargaan-form');
        var penghargaanOpen = document.getElementById('tab-riwayat-penghargaan');
        if(penghargaanOpen && !penghargaanOpen.classList.contains('d-none') && penghargaanForm && !penghargaanForm.classList.contains('d-none')){
            e.preventDefault();
            showRiwayatPenghargaanList();
            return;
        }
        var prestasiForm = document.getElementById('riwayat-prestasi-form');
        var prestasiOpen = document.getElementById('tab-riwayat-prestasi');
        if(prestasiOpen && !prestasiOpen.classList.contains('d-none') && prestasiForm && !prestasiForm.classList.contains('d-none')){
            e.preventDefault();
            showRiwayatPrestasiList();
            return;
        }
        var namaForm = document.getElementById('perubahan-nama-form');
        var namaOpen = document.getElementById('tab-perubahan-nama');
        if(namaOpen && !namaOpen.classList.contains('d-none') && namaForm && !namaForm.classList.contains('d-none')){
            e.preventDefault();
            showPerubahanNamaList();
            return;
        }
        var cpnsForm = document.getElementById('cpns-form');
        var cpnsOpen = document.getElementById('tab-cpns');
        if(cpnsOpen && !cpnsOpen.classList.contains('d-none') && cpnsForm && !cpnsForm.classList.contains('d-none')){
            e.preventDefault();
            showCpnsList();
            return;
        }
        var pnsForm = document.getElementById('pns-form');
        var pnsOpen = document.getElementById('tab-pns');
        if(pnsOpen && !pnsOpen.classList.contains('d-none') && pnsForm && !pnsForm.classList.contains('d-none')){
            e.preventDefault();
            showPnsList();
            return;
        }
        var pangkatForm = document.getElementById('pangkat-form');
        var pangkatOpen = document.getElementById('tab-pangkat');
        if(pangkatOpen && !pangkatOpen.classList.contains('d-none') && pangkatForm && !pangkatForm.classList.contains('d-none')){
            e.preventDefault();
            showPangkatList();
            return;
        }
        var pangkatEdit = document.getElementById('pangkat-edit');
        if(pangkatEdit && !pangkatEdit.classList.contains('d-none')){
            e.preventDefault();
            showPangkatList();
            return;
        }
        var jabatanForm = document.getElementById('jabatan-form');
        var jabatanOpen = document.getElementById('tab-jabatan');
        if(jabatanOpen && !jabatanOpen.classList.contains('d-none') && jabatanForm && !jabatanForm.classList.contains('d-none')){
            e.preventDefault();
            showJabatanList();
            return;
        }
        var jabatanEdit = document.getElementById('jabatan-edit');
        if(jabatanEdit && !jabatanEdit.classList.contains('d-none')){
            e.preventDefault();
            showJabatanList();
            return;
        }
        var jabatanPlhForm = document.getElementById('jabatan-plh-form');
        var jabatanPlhOpen = document.getElementById('tab-jabatan');
        if(jabatanPlhOpen && !jabatanPlhOpen.classList.contains('d-none') && jabatanPlhForm && !jabatanPlhForm.classList.contains('d-none')){
            e.preventDefault();
            showJabatanList();
            return;
        }
        var jabatanNonmaForm = document.getElementById('jabatan-nonma-form');
        if(jabatanNonmaForm && !jabatanNonmaForm.classList.contains('d-none')){
            e.preventDefault();
            showJabatanList();
            return;
        }
        var kgbForm = document.getElementById('kgb-form');
        var kgbOpen = document.getElementById('tab-kgb');
        if(kgbOpen && !kgbOpen.classList.contains('d-none') && kgbForm && !kgbForm.classList.contains('d-none')){
            e.preventDefault();
            showKgbList();
            return;
        }
        var ppnForm = document.getElementById('ppn-form');
        var ppnOpen = document.getElementById('tab-ppn');
        if(ppnOpen && !ppnOpen.classList.contains('d-none') && ppnForm && !ppnForm.classList.contains('d-none')){
            e.preventDefault();
            showPpnList();
            return;
        }
        var pensiunForm = document.getElementById('pensiun-form');
        var pensiunOpen = document.getElementById('tab-pensiun');
        if(pensiunOpen && !pensiunOpen.classList.contains('d-none') && pensiunForm && !pensiunForm.classList.contains('d-none')){
            e.preventDefault();
            showPensiunList();
            return;
        }
        var pengembanganForm = document.getElementById('riwayat-pengembangan-form');
        var pengembanganOpen = document.getElementById('tab-riwayat-pengembangan');
        if(pengembanganOpen && !pengembanganOpen.classList.contains('d-none') && pengembanganForm && !pengembanganForm.classList.contains('d-none')){
            e.preventDefault();
            showRiwayatPengembanganList();
            return;
        }
        var pendidikanForm = document.getElementById('pendidikan-form');
        var pendidikanOpen = document.getElementById('tab-pendidikan');
        if(pendidikanOpen && !pendidikanOpen.classList.contains('d-none') && pendidikanForm && !pendidikanForm.classList.contains('d-none')){
            e.preventDefault();
            showPendidikanList();
            return;
        }
        var tugasBelajarForm = document.getElementById('tugasbelajar-form');
        var tugasBelajarOpen = document.getElementById('tab-tugasbelajar');
        if(tugasBelajarOpen && !tugasBelajarOpen.classList.contains('d-none') && tugasBelajarForm && !tugasBelajarForm.classList.contains('d-none')){
            e.preventDefault();
            showTugasBelajarList();
            return;
        }
        var pelatihanForm = document.getElementById('pelatihan-form');
        var pelatihanOpen = document.getElementById('tab-pelatihan');
        if(pelatihanOpen && !pelatihanOpen.classList.contains('d-none') && pelatihanForm && !pelatihanForm.classList.contains('d-none')){
            e.preventDefault();
            showPelatihanList();
            return;
        }
        var sertifikasiForm = document.getElementById('sertifikasi-form');
        var sertifikasiOpen = document.getElementById('tab-sertifikasi');
        if(sertifikasiOpen && !sertifikasiOpen.classList.contains('d-none') && sertifikasiForm && !sertifikasiForm.classList.contains('d-none')){
            e.preventDefault();
            showSertifikasiList();
            return;
        }
        var skpForm = document.getElementById('skp-form');
        var skpOpen = document.getElementById('tab-skp');
        if(skpOpen && !skpOpen.classList.contains('d-none') && skpForm && !skpForm.classList.contains('d-none')){
            e.preventDefault();
            showSkpList();
            return;
        }
        var ihkpForm = document.getElementById('ihkp-form');
        var ihkpOpen = document.getElementById('tab-ihkp');
        if(ihkpOpen && !ihkpOpen.classList.contains('d-none') && ihkpForm && !ihkpForm.classList.contains('d-none')){
            e.preventDefault();
            showIhkpList();
            return;
        }
        var cutiIjinForm = document.getElementById('cuti-ijin-form');
        var cutiIjinOpen = document.getElementById('tab-cuti-ijin');
        if(cutiIjinOpen && !cutiIjinOpen.classList.contains('d-none') && cutiIjinForm && !cutiIjinForm.classList.contains('d-none')){
            e.preventDefault();
            showCutiIjinList();
            return;
        }
        var penghargaanForm = document.getElementById('penghargaan-form');
        var penghargaanOpen = document.getElementById('tab-penghargaan');
        if(penghargaanOpen && !penghargaanOpen.classList.contains('d-none') && penghargaanForm && !penghargaanForm.classList.contains('d-none')){
            e.preventDefault();
            showPenghargaanList();
            return;
        }
        var biodataDetail = document.getElementById('biodata-detail');
        var biodataPhotos = document.getElementById('biodata-photos');
        if(biodataDetail && !biodataDetail.classList.contains('d-none') && biodataPhotos && biodataPhotos.classList.contains('d-none')){
            e.preventDefault();
            showBiodataPhotos();
            return;
        }
        var open = document.querySelector('.module-view:not(.d-none)');
        if(open){ closeModuleView(e); }
    });
}

// Show sub-view when a module-item is clicked (single-page toggle)
document.addEventListener('DOMContentLoaded', function(){
    if(typeof openModuleView !== 'undefined') window.openModuleView = openModuleView;
    document.querySelectorAll('.module-item').forEach(function(item){
        item.addEventListener('click', function(e){
            var target = this.getAttribute('href');
            var panel = document.querySelector(target);
            if(panel){
                e.preventDefault();
                if(typeof openModuleView !== 'undefined') openModuleView(target);
                // Update hash without scroll
                history.pushState(null, '', target);
            }
        });
    });
});

// Deep-link support: open sub-view from URL hash (e.g. /dashboard#tab-biodata)
// Also handles hashchange for back/forward navigation
function handleHash(){
    var hash = window.location.hash;
    if(hash){
        var panel = document.querySelector(hash);
        if(panel){
            document.querySelectorAll('.module-view').forEach(function(p){ p.classList.add('d-none'); });
            openModuleView(hash);
        }
    }
}
// Initial load
if(typeof openModuleView !== 'undefined') handleHash();
// Listen for hash changes (back/forward, direct links)
window.addEventListener('hashchange', function(){
    if(typeof openModuleView !== 'undefined') handleHash();
});

function simpanUmum(btn, collapseId){
    var form = btn.closest('.form-card');
    var ok = true;
    form.querySelectorAll('[required]').forEach(function(el){
        var box = el.closest('.field-underline');
        if(!el.value){ box.classList.add('invalid'); ok = false; }
        else { box.classList.remove('invalid'); }
    });
    if(ok){
        document.getElementById(collapseId).classList.remove('show');
        showAlert('Data berhasil disimpan.');
    }
}

function simpanRiwayatNIP(btn){
    var form = btn.closest('.form-card');
    var jenis = document.getElementById('nip-jenis');
    var box = jenis.closest('.field-underline');
    var ok = jenis.value !== '';
    if(!ok){
        box.classList.add('invalid');
        box.querySelector('.ferror').textContent = 'Jenis NIP tidak boleh kosong.';
        return;
    }
    box.classList.remove('invalid');
    form.querySelectorAll('[required]').forEach(function(el){
        if(!el.value){ el.closest('.field-underline').classList.add('invalid'); ok = false; }
    });
    if(ok){
        document.getElementById('collapse-riwayat-nip').classList.remove('show');
        showAlert('Riwayat NIP berhasil dicatat.');
    }
}

function showAlert(msg){
    var d = document.createElement('div');
    d.className = 'alert alert-success alert-dismissible py-2 px-3 mb-3';
    d.style.cssText = 'border-left:4px solid #1B2F4B;font-size:.85rem;';
    d.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i>'+msg+
        '<button type="button" class="btn-close ms-2" data-bs-dismiss="alert"></button>';
    document.querySelector('.section-module').before(d);
    setTimeout(function(){ d.remove(); }, 4000);
}

document.addEventListener('DOMContentLoaded', function(){ loadPegawaiUserList(); });
</script>
@endpush
@endsection
