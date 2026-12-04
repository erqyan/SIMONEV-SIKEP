@extends('layouts.app')

@section('title', 'Profil Pegawai')

@section('content')
<div class="container-fluid px-0">

    <!-- Big Navy Profile Banner -->
    <div class="profile-banner">
        <div class="pb-wrap">
            <div class="pb-photo">
                @if(isset($foto))
                    <img src="{{ $foto }}" alt="Foto Profil" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                @else
                    ND
                @endif
                <span class="pb-badge">2</span>
            </div>
            <div style="min-width:0;">
                <h1 class="pb-name">Novita Diastuti, S.Kom</h1>
                <div class="pb-detail">
                    Penata Layanan Operasional, Subbagian Kepegawaian, Organisasi, dan Tata Laksana
                    Pengadilan Negeri Yogyakarta Kelas IA<br>
                    Penata Muda Tingkat I (III/b)<br>
                    198911262015032003<br>
                    Kab. Solok, 26 November 1989
                </div>
                <a href="#" class="pb-unggah">[unggah foto]</a>
            </div>
            <div class="pb-right">
                <div><i class="bi bi-telephone"></i> 081325151283</div>
                <div><i class="bi bi-envelope"></i> novita.diastuti@mahkamahagung.go.id</div>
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
            <a class="module-item" href="#tab-biodata" onclick="event.preventDefault(); openModuleView('#tab-biodata'); history.pushState(null, '', '#tab-biodata');">
                <div class="mi-icon"><i class="bi bi-file-earmark-person"></i><span class="mi-badge">2</span></div>
                <div class="mi-label">Biodata</div>
            </a>
            <a class="module-item" href="#tab-alamat" onclick="event.preventDefault(); openModuleView('#tab-alamat'); history.pushState(null, '', '#tab-alamat');">
                <div class="mi-icon"><i class="bi bi-house-heart"></i></div>
                <div class="mi-label">Alamat</div>
            </a>
            <a class="module-item" href="#tab-kartu" onclick="event.preventDefault(); openModuleView('#tab-kartu'); history.pushState(null, '', '#tab-kartu');">
                <div class="mi-icon"><i class="bi bi-clipboard2-pulse"></i></div>
                <div class="mi-label">Kartu</div>
            </a>
            <a class="module-item" href="#tab-pasangan" onclick="event.preventDefault(); openModuleView('#tab-pasangan'); history.pushState(null, '', '#tab-pasangan');">
                <div class="mi-icon"><i class="bi bi-people-fill"></i></div>
                <div class="mi-label">Pasangan</div>
            </a>
            <a class="module-item" href="#tab-anak" onclick="event.preventDefault(); openModuleView('#tab-anak'); history.pushState(null, '', '#tab-anak');">
                <div class="mi-icon"><i class="bi bi-people"></i></div>
                <div class="mi-label">Anak</div>
            </a>
            <a class="module-item" href="#tab-orangtua" onclick="event.preventDefault(); openModuleView('#tab-orangtua'); history.pushState(null, '', '#tab-orangtua');">
                <div class="mi-icon"><i class="bi bi-person-lines-fill"></i></div>
                <div class="mi-label">Orang Tua</div>
            </a>
            <a class="module-item" href="#tab-saudara" onclick="event.preventDefault(); openModuleView('#tab-saudara'); history.pushState(null, '', '#tab-saudara');">
                <div class="mi-icon"><i class="bi bi-diagram-3-fill"></i></div>
                <div class="mi-label">Saudara</div>
            </a>
            <a class="module-item" href="#tab-perubahan-nip" onclick="event.preventDefault(); openModuleView('#tab-perubahan-nip'); history.pushState(null, '', '#tab-perubahan-nip');">
                <div class="mi-icon"><i class="bi bi-credit-card-2-front"></i></div>
                <div class="mi-label">Perubahan NIP</div>
            </a>
            <a class="module-item" href="#tab-perubahan-nama" onclick="event.preventDefault(); openModuleView('#tab-perubahan-nama'); history.pushState(null, '', '#tab-perubahan-nama');">
                <div class="mi-icon"><i class="bi bi-person-badge"></i></div>
                <div class="mi-label">Perubahan Nama</div>
            </a>
        </div>
    </div>

    <!-- Riwayat Pekerjaan -->
    <div class="section-module" id="module-riwayat">
        <h2>Riwayat Pekerjaan</h2>
        <div class="module-grid">
            <a class="module-item" href="#tab-cpns" onclick="event.preventDefault(); openModuleView('#tab-cpns'); history.pushState(null, '', '#tab-cpns');">
                <div class="mi-icon"><i class="bi bi-person-vcard"></i></div>
                <div class="mi-label">CPNS</div>
            </a>
            <a class="module-item" href="#tab-pns" onclick="event.preventDefault(); openModuleView('#tab-pns'); history.pushState(null, '', '#tab-pns');">
                <div class="mi-icon"><i class="bi bi-person-check"></i></div>
                <div class="mi-label">PNS</div>
            </a>
            <a class="module-item" href="#tab-pangkat" onclick="event.preventDefault(); openModuleView('#tab-pangkat'); history.pushState(null, '', '#tab-pangkat');">
                <div class="mi-icon"><i class="bi bi-person-bounding-box"></i></div>
                <div class="mi-label">Pangkat</div>
            </a>
            <a class="module-item" href="#tab-jabatan" onclick="event.preventDefault(); openModuleView('#tab-jabatan'); history.pushState(null, '', '#tab-jabatan');">
                <div class="mi-icon"><i class="bi bi-person-lines-fill" style="position:relative;"><span class="mi-badge" style="position:absolute;top:-8px;left:100%;margin-left:-4px;">2</span></i></div>
                <div class="mi-label">Jabatan</div>
            </a>
            <a class="module-item" href="#tab-pmk" onclick="event.preventDefault(); openModuleView('#tab-pmk'); history.pushState(null, '', '#tab-pmk');">
                <div class="mi-icon"><i class="bi bi-calendar-month-fill"></i></div>
                <div class="mi-label">PMK</div>
            </a>
            <a class="module-item" href="#tab-kgb" onclick="event.preventDefault(); openModuleView('#tab-kgb'); history.pushState(null, '', '#tab-kgb');">
                <div class="mi-icon"><i class="bi bi-cash-stack" style="color:#0EA5E9;"></i></div>
                <div class="mi-label">KGB</div>
            </a>
            <a class="module-item" href="#tab-ppn" onclick="event.preventDefault(); openModuleView('#tab-ppn'); history.pushState(null, '', '#tab-ppn');">
                <div class="mi-icon"><i class="bi bi-clipboard2-check"></i></div>
                <div class="mi-label">Persetujuan Menjadi Tenaga Teknis</div>
            </a>
            <a class="module-item" href="#tab-pensiun" onclick="event.preventDefault(); openModuleView('#tab-pensiun'); history.pushState(null, '', '#tab-pensiun');">
                <div class="mi-icon"><i class="bi bi-person-walking"></i></div>
                <div class="mi-label">Pensiun/Berhenti</div>
            </a>
        </div>
    </div>

    <div class="section-module" id="module-pengembangan">
        <h2>Pengembangan Kompetensi</h2>
        <div class="module-grid">
            <a class="module-item" href="#tab-riwayat-pengembangan" onclick="event.preventDefault(); openModuleView('#tab-riwayat-pengembangan'); history.pushState(null, '', '#tab-riwayat-pengembangan');">
                <div class="mi-icon"><i class="bi bi-graph-up-arrow"></i></div>
                <div class="mi-label">Pengembangan Kompetensi</div>
            </a>
        </div>
    </div>

    <!-- Sub-panels: shown by clicking module-item. Default hidden. -->
    <div id="tab-biodata" class="module-view d-none">
        <div class="mini-toolbar mb-3">
            <button class="mt-btn" id="btn-perbarui" type="button" onclick="showBiodataDetail()"><i class="bi bi-pencil"></i> Perbarui</button>
            <button class="mt-btn" onclick="cetakDRH()"><i class="bi bi-clipboard2-check"></i> DRH</button>
            <button class="mt-btn"><i class="bi bi-monitor"></i> Monitoring</button>
            <button class="mt-btn" onclick="aksiLog('Detail Biodata')"><i class="bi bi-journal-text"></i> Log</button>
            <button class="mt-btn"><i class="bi bi-arrow-repeat"></i> Refresh</button>
        </div>

        <div id="biodata-photos">
        <div class="detail-cols">
            <div class="detail-panel">
                <div class="dp-head">BIO DATA</div>
                <div class="dp-body">
                    <div class="bd-photo-grid">
                        <div class="bd-photo-tile">
                            <div class="bdt-label">Foto Profil</div>
                            <div class="bdt-media">
                                <div class="bdt-frame bdt-frame-yellow">ND</div>
                                <div class="bdt-actions">
                                    <button type="button" class="bdt-btn"><i class="bi bi-plus"></i></button>
                                    <button type="button" class="bdt-btn"><i class="bi bi-search"></i></button>
                                </div>
                            </div>
                        </div>

                        <div class="bd-photo-tile">
                            <div class="bdt-label">Foto Formal</div>
                            <div class="bdt-media">
                                <div class="bdt-placeholder">[unggah foto]</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="detail-panel">
                <div class="dp-head">KELAHIRAN</div>
                <div class="dp-body">
                    <div class="bd-photo-grid">
                        <div class="bd-photo-tile">
                            <div class="bdt-label">Foto Korpi</div>
                            <div class="bdt-media">
                                <div class="bdt-frame bdt-frame-bluebg">ND</div>
                                <div class="bdt-actions">
                                    <button type="button" class="bdt-btn"><i class="bi bi-plus"></i></button>
                                    <button type="button" class="bdt-btn"><i class="bi bi-search"></i></button>
                                </div>
                            </div>
                        </div>

                        <div class="bd-photo-tile">
                            <div class="bdt-label">Akta Lahir</div>
                            <div class="bdt-media">
                                <div class="bdt-placeholder">[unggah dokumen]</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div><!-- /#biodata-photos -->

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
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Bukan</td>
                            <td>Milik Pribadi yang Bersangkutan</td>
                            <td>KARANGANOM</td>
                            <td>Bantul (Bantul)</td>
                            <td><span class="badge-terverifikasi">Terverifikasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-eye" title="Lihat" onclick="showAlamatDetail()"></i><i class="bi bi-pencil" title="Ubah" onclick="showAlamatForm()"></i><i class="bi bi-trash" title="Hapus"></i><i class="bi bi-person" title="Profil"></i></td>
                        </tr>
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
                                <input type="text" placeholder="" aria-label="Home Base" data-edit-col="1">
                                <button type="button" class="active">Bukan</button>
                            </div>
                        </div>
                        <div class="af-field">
                            <label>Jenis Alamat <span class="required">*</span></label>
                            <select required data-edit-col="2">
                                <option value="" selected>Pilih Jenis Alamat</option>
                                <option>Milik Pribadi yang Bersangkutan</option>
                                <option>Keluarga</option>
                                <option>Lainnya</option>
                            </select>
                        </div>
                    </div>
                    <div class="af-field">
                        <label>Propinsi</label>
                        <select><option value="" selected>Pilih Propinsi</option><option>DI Yogyakarta</option><option>Jawa Barat</option><option>Jawa Timur</option></select>
                    </div>
                    <div class="af-field">
                        <label>Kabupaten</label>
                        <select data-edit-col="4"><option value="" selected>Pilih Kabupaten</option><option>Bantul (Bantul)</option><option>Yogyakarta (Kota)</option></select>
                    </div>
                    <div class="af-field">
                        <label>Kecamatan</label>
                        <select><option value="" selected>Pilih Kecamatan</option><option>Sewon</option><option>Depok</option></select>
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
                <div class="dh-right">SHOWING <strong>1-7</strong> OF <strong>7</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="showKartuForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh"><i class="bi bi-arrow-repeat"></i></button>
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
                    <tbody>
                        <tr><td>1</td><td>ASKES/BPJS Kesehatan</td><td>0000197588891</td><td><span class="not-set">(tidak diset)</span></td><td><span class="badge-terverifikasi">Terverifikasi</span></td><td class="aksi" style="white-space:nowrap;"><i class="bi bi-file-earmark-text" title="Dokumen"></i><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i><i class="bi bi-person" title="Profil"></i></td></tr>
                        <tr><td>2</td><td>NPWP</td><td>99.984.707.2-543.000</td><td><span class="not-set">(tidak diset)</span></td><td><span class="badge-terverifikasi">Terverifikasi</span></td><td class="aksi" style="white-space:nowrap;"><i class="bi bi-file-earmark-text" title="Dokumen"></i><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i><i class="bi bi-person" title="Profil"></i></td></tr>
                        <tr><td>3</td><td>KTP</td><td>3402136611890002</td><td><span class="not-set">(tidak diset)</span></td><td><span class="badge-terverifikasi">Terverifikasi</span></td><td class="aksi" style="white-space:nowrap;"><i class="bi bi-file-earmark-text" title="Dokumen"></i><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i><i class="bi bi-person" title="Profil"></i></td></tr>
                        <tr><td>4</td><td>KORPRI</td><td>-</td><td><span class="not-set">(tidak diset)</span></td><td><span class="badge-terverifikasi">Terverifikasi</span></td><td class="aksi" style="white-space:nowrap;"><i class="bi bi-file-earmark-text" title="Dokumen"></i><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i><i class="bi bi-person" title="Profil"></i></td></tr>
                        <tr><td>5</td><td>TASPEN</td><td>891126150320030</td><td><span class="not-set">(tidak diset)</span></td><td><span class="badge-terverifikasi">Terverifikasi</span></td><td class="aksi" style="white-space:nowrap;"><i class="bi bi-file-earmark-text" title="Dokumen"></i><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i><i class="bi bi-person" title="Profil"></i></td></tr>
                        <tr><td>6</td><td>Kartu Istri/Suami</td><td>BB 01029984</td><td><span class="not-set">(tidak diset)</span></td><td><span class="badge-terverifikasi">Terverifikasi</span></td><td class="aksi" style="white-space:nowrap;"><i class="bi bi-file-earmark-text" title="Dokumen"></i><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i><i class="bi bi-person" title="Profil"></i></td></tr>
                        <tr><td>7</td><td>Kartu Pegawai</td><td>B01028573</td><td><span class="not-set">(tidak diset)</span></td><td><span class="badge-terverifikasi">Terverifikasi</span></td><td class="aksi" style="white-space:nowrap;"><i class="bi bi-file-earmark-text" title="Dokumen"></i><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i><i class="bi bi-person" title="Profil"></i></td></tr>
                    </tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#kartu-list -->

        <div id="kartu-form" class="d-none">
            <div class="kartu-form-wrap">
                <div class="alamat-card">
                    <div class="af-field">
                        <label>Jenis Kartu <span class="required">*</span></label>
                        <select required data-edit-col="1" style="border:1px solid #D1D5DB; border-bottom:1px solid #D1D5DB; border-radius:3px; padding:0.45rem 2rem 0.45rem 0.6rem;">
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
                        <input type="text" data-edit-col="2">
                    </div>
                    <div class="af-field">
                        <label>Keterangan</label>
                        <textarea rows="1" placeholder="Ketikkan keterangan" data-edit-col="3"></textarea>
                    </div>
                    <div class="af-field" style="margin-bottom:0;">
                        <label>File Kartu</label>
                        <div class="file-edoc-box">
                            <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-upload"></i></button>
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
                <div class="dh-right">SHOWING <strong>1-1</strong> OF <strong>1</strong> ITEM.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="showPasanganForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh"><i class="bi bi-arrow-repeat"></i></button>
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
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>NAFI'UDDIN,SH</td>
                            <td>Bantul</td>
                            <td>01 Desember 1983</td>
                            <td>ASN Instansi Luar</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-file-earmark-pdf text-danger" title="Dokumen"></i><i class="bi bi-file-earmark-image" title="Foto"></i><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i><i class="bi bi-person" title="Profil"></i></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#pasangan-list -->

        <div id="pasangan-form" class="d-none">
            <div class="alamat-form-cols">
                <div class="alamat-card">
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Tanggal Menikah</label>
                            <input type="text" placeholder="Pilih Tanggal">
                        </div>
                        <div class="af-field">
                            <label>Pekerjaan</label>
                            <select data-edit-col="4">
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
                    <div class="af-field">
                        <label>Nama <span class="required">*</span></label>
                        <input type="text" data-edit-col="1">
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Nomor Kartu Suami</label>
                            <input type="text">
                        </div>
                        <div class="af-field">
                            <label>Pasangan Ke</label>
                            <input type="text">
                        </div>
                    </div>
                    <div class="af-grid cols-3">
                        <div class="af-field">
                            <label>Status Perkawinan <span class="required">*</span></label>
                            <select required><option selected>Kawin</option><option>Belum Kawin</option><option>Cerai</option><option>Meninggal</option></select>
                        </div>
                        <div class="af-field">
                            <label>Masih Hidup <span class="required">*</span></label>
                            <select required><option selected>Ya</option><option>Tidak</option></select>
                        </div>
                        <div class="af-field">
                            <label>Berhak Tunjangan <span class="required">*</span></label>
                            <select required><option selected>Ya</option><option>Tidak</option></select>
                        </div>
                    </div>
                    <div class="af-field" style="margin-bottom:0;">
                        <label>Buku Nikah</label>
                        <div style="border:1px solid #D1D5DB; border-top:1px solid #1B2F4B; min-height:110px; background:#fff;"></div>
                    </div>
                </div>
                <div class="alamat-card">
                    <div class="af-field">
                        <label>Foto</label>
                        <div style="border:1px solid #D1D5DB; border-top:1px solid #1B2F4B; min-height:110px; background:#fff;"></div>
                    </div>
                    <div class="file-edoc-box" style="margin-bottom:1rem;">
                        <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                        <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Tempat Lahir</label>
                            <input type="text" placeholder="Ketik Tempat" data-edit-col="2">
                        </div>
                        <div class="af-field">
                            <label>Tanggal Lahir</label>
                            <input type="text" placeholder="Pilih Tanggal" data-edit-col="3">
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>No HP</label>
                            <input type="text">
                        </div>
                        <div class="af-field">
                            <label>NIK</label>
                            <input type="text">
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Agama</label>
                            <select><option value="" selected>Pilih Agama</option><option>Islam</option><option>Kristen</option><option>Katolik</option><option>Hindu</option><option>Buddha</option></select>
                        </div>
                        <div class="af-field">
                            <label>Pendidikan Terakhir</label>
                            <select><option value="" selected>Pilih Pendidikan Terakhir</option><option>SD</option><option>SMP</option><option>SMA</option><option>S1</option><option>S2</option><option>S3</option></select>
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
                <div class="dh-right">SHOWING <strong>1-1</strong> OF <strong>1</strong> ITEM.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="showAnakForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh"><i class="bi bi-arrow-repeat"></i></button>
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
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>NAFI'UDDIN,SH</td>
                            <td>Bantul</td>
                            <td>01 Desember 1983</td>
                            <td>ASN Instansi Luar</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-file-earmark-pdf text-danger" title="Dokumen"></i><i class="bi bi-file-earmark-image" title="Foto"></i><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i><i class="bi bi-person" title="Profil"></i></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#anak-list -->

        <div id="anak-form" class="d-none">
            <div class="alamat-form-cols">
                <div class="alamat-card">
                    <div class="af-field">
                        <label>Hubungan Keluarga <span class="required">*</span></label>
                        <select required><option selected>Anak Kandung</option><option>Anak Sambung</option><option>Anak Angkat</option><option>Anak Tiri</option></select>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Anak Ke</label>
                            <input type="text">
                        </div>
                        <div class="af-field">
                            <label>Pekerjaan</label>
                            <select data-edit-col="4">
                                <option selected>Belum Bekerja</option>
                                <option>Pilih Pekerjaan</option>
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
                        <input type="text" data-edit-col="1">
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Berhak Tunjangan <span class="required">*</span></label>
                            <select required><option selected>Ya</option><option>Tidak</option></select>
                        </div>
                        <div class="af-field">
                            <label>Status Perkawinan <span class="required">*</span></label>
                            <select required><option selected>Belum Kawin</option><option>Kawin</option><option>Cerai</option><option>Meninggal</option></select>
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Masih Hidup <span class="required">*</span></label>
                            <select required><option selected>Ya</option><option>Tidak</option></select>
                        </div>
                        <div class="af-field" style="margin-bottom:0;">
                            <label>Akta Lahir</label>
                            <div style="border:1px solid #D1D5DB; border-top:1px solid #1B2F4B; min-height:110px; background:#fff;"></div>
                            <div class="file-edoc-box">
                                <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                                <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="alamat-card">
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Tempat Lahir</label>
                            <input type="text" placeholder="Ketik Tempat" data-edit-col="2">
                        </div>
                        <div class="af-field">
                            <label>Tanggal Lahir</label>
                            <input type="text" placeholder="Pilih Tanggal" data-edit-col="3">
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Jenis Kelamin <span class="required">*</span></label>
                            <select required><option value="" selected>Pilih Jenis Kelamin</option><option>Laki-Laki</option><option>Perempuan</option></select>
                        </div>
                        <div class="af-field">
                            <label>Agama</label>
                            <select><option value="" selected>Pilih Agama</option><option>Islam</option><option>Kristen</option><option>Katolik</option><option>Hindu</option><option>Buddha</option></select>
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>NIK</label>
                            <input type="text">
                        </div>
                        <div class="af-field">
                            <label>Pendidikan Terakhir</label>
                            <select><option value="" selected>Pilih Pendidikan Terakhir</option><option>SD</option><option>SMP</option><option>SMA</option><option>S1</option><option>S2</option><option>S3</option></select>
                        </div>
                    </div>
                    <div class="af-field" style="margin-bottom:0;">
                        <label>Foto Anak</label>
                        <div style="border:1px solid #D1D5DB; border-top:1px solid #1B2F4B; min-height:110px; background:#fff;"></div>
                        <div class="file-edoc-box">
                            <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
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
                <div class="dh-right">SHOWING <strong>1-4</strong> OF <strong>4</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="showOrtuForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh"><i class="bi bi-arrow-repeat"></i></button>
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
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Bapak Mertua</td>
                            <td>SUKAMTO</td>
                            <td><span class="not-set">(tidak diset)</span></td>
                            <td>09 Januari 1947</td>
                            <td><span class="not-set">(tidak diset)</span></td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-file-earmark-pdf text-danger" title="Dokumen"></i><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i><i class="bi bi-person" title="Profil"></i></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Ibu Mertua</td>
                            <td>SITI AISYAH</td>
                            <td><span class="not-set">(tidak diset)</span></td>
                            <td>04 Oktober 1955</td>
                            <td><span class="not-set">(tidak diset)</span></td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-file-earmark-pdf text-danger" title="Dokumen"></i><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i><i class="bi bi-person" title="Profil"></i></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Bapak Kandung</td>
                            <td>BUDI SUROSO</td>
                            <td><span class="not-set">(tidak diset)</span></td>
                            <td>23 Oktober 1965</td>
                            <td><span class="not-set">(tidak diset)</span></td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-file-earmark-pdf text-danger" title="Dokumen"></i><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i><i class="bi bi-person" title="Profil"></i></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>Ibu Kandung</td>
                            <td>SRI MULYATI</td>
                            <td><span class="not-set">(tidak diset)</span></td>
                            <td>17 Maret 1967</td>
                            <td><span class="not-set">(tidak diset)</span></td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-file-earmark-pdf text-danger" title="Dokumen"></i><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i><i class="bi bi-person" title="Profil"></i></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#ortu-list -->

        <div id="ortu-form" class="d-none">
            <div class="alamat-form-cols">
                <div class="alamat-card">
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Hubungan Keluarga <span class="required">*</span></label>
                            <select required data-edit-col="1"><option value="" selected>Pilih Hubungan Keluarga</option><option>Bapak Kandung</option><option>Ibu Kandung</option><option>Bapak Mertua</option><option>Ibu Mertua</option></select>
                        </div>
                        <div class="af-field">
                            <label>Pekerjaan</label>
                            <select data-edit-col="5">
                                <option selected>Bapak/Ibu Rumah Tangga</option>
                                <option>Pilih Pekerjaan</option>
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
                        <input type="text" data-edit-col="2">
                    </div>
                    <div class="af-grid cols-3">
                        <div class="af-field">
                            <label>Masih Hidup <span class="required">*</span></label>
                            <select required><option selected>Ya</option><option>Tidak</option></select>
                        </div>
                        <div class="af-field">
                            <label>Status Perkawinan <span class="required">*</span></label>
                            <select required><option selected>Kawin</option><option>Belum Kawin</option><option>Cerai</option><option>Meninggal</option></select>
                        </div>
                        <div class="af-field" style="margin-bottom:0;">
                            <label>Tanggal Menikah</label>
                            <input type="text" placeholder="Pilih Tanggal">
                        </div>
                    </div>
                </div>
                <div class="alamat-card">
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Tempat Lahir</label>
                            <input type="text" placeholder="Ketik Tempat" data-edit-col="3">
                        </div>
                        <div class="af-field">
                            <label>Tanggal Lahir</label>
                            <input type="text" placeholder="Pilih Tanggal" data-edit-col="4">
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>No HP</label>
                            <input type="text">
                        </div>
                        <div class="af-field">
                            <label>NIK</label>
                            <input type="text">
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Agama</label>
                            <select><option value="" selected>Pilih Agama</option><option>Islam</option><option>Kristen</option><option>Katolik</option><option>Hindu</option><option>Buddha</option></select>
                        </div>
                        <div class="af-field" style="margin-bottom:0;">
                            <label>Foto</label>
                            <div style="border:1px solid #D1D5DB; border-top:1px solid #1B2F4B; min-height:110px; background:#fff;"></div>
                            <div class="file-edoc-box">
                                <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                                <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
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
                <div class="dh-right">SHOWING <strong>1-1</strong> OF <strong>1</strong> ITEM.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="showSaudaraForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh"><i class="bi bi-arrow-repeat"></i></button>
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
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Saudara Kandung</td>
                            <td>RIDHO DWI SAPUTRA</td>
                            <td>Pria</td>
                            <td>TNI/POLRI</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-file-earmark-pdf text-danger" title="Dokumen"></i><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i><i class="bi bi-person" title="Profil"></i></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#saudara-list -->

        <div id="saudara-form" class="d-none">
            <div class="alamat-form-cols">
                <div class="alamat-card">
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Hubungan Keluarga <span class="required">*</span></label>
                            <select required data-edit-col="1">
                                <option selected>Saudara Kandung</option>
                                <option>Saudara Tiri</option>
                                <option>Saudara Ipar</option>
                                <option>Saudara Mertua</option>
                            </select>
                        </div>
                        <div class="af-field">
                            <label>Pekerjaan</label>
                            <select data-edit-col="4">
                                <option>Pilih Pekerjaan</option>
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
                        <input type="text" data-edit-col="2">
                    </div>
                    <div class="af-grid cols-3">
                        <div class="af-field">
                            <label>Masih Hidup <span class="required">*</span></label>
                            <select required><option selected>Ya</option><option>Tidak</option></select>
                        </div>
                        <div class="af-field">
                            <label>Status Perkawinan <span class="required">*</span></label>
                            <select required><option selected>Kawin</option><option>Belum Kawin</option><option>Cerai</option><option>Meninggal</option></select>
                        </div>
                        <div class="af-field" style="margin-bottom:0;">
                            <label>Tanggal Menikah</label>
                            <input type="text" placeholder="Pilih Tanggal">
                        </div>
                    </div>
                </div>
                <div class="alamat-card">
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Tempat Lahir</label>
                            <input type="text" placeholder="Ketik Tempat">
                        </div>
                        <div class="af-field">
                            <label>Tanggal Lahir</label>
                            <input type="text" placeholder="Pilih Tanggal">
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Jenis Kelamin <span class="required">*</span></label>
                            <select required data-edit-col="3"><option value="" selected>Pilih Jenis Kelamin</option><option>Pria</option><option>Wanita</option></select>
                        </div>
                        <div class="af-field">
                            <label>Agama</label>
                            <select><option value="" selected>Pilih Agama</option><option>Islam</option><option>Kristen</option><option>Katolik</option><option>Hindu</option><option>Buddha</option></select>
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>No HP</label>
                            <input type="text">
                        </div>
                        <div class="af-field">
                            <label>NIK</label>
                            <input type="text">
                        </div>
                    </div>
                    <div class="af-field" style="margin-bottom:0;">
                        <label>Foto</label>
                        <div style="border:1px solid #D1D5DB; border-top:1px solid #1B2F4B; min-height:110px; background:#fff;"></div>
                        <div class="file-edoc-box">
                            <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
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
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="showPerubahanNipForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh"><i class="bi bi-arrow-repeat"></i></button>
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
                    <tbody>
                        <tr>
                            <td colspan="9">Tidak ada data yang ditemukan.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#perubahan-nip-list -->

        <div id="perubahan-nip-form" class="d-none">
            <div class="alamat-form-cols">
                <div class="alamat-card">
                    <div class="af-field">
                        <label>NIP Baru <span class="required">*</span></label>
                        <input type="text" placeholder="Ketik NIP" maxlength="18">
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Tanggal SK</label>
                            <div class="af-dategroup">
                                <input type="text" placeholder="DD/MM/YYYY">
                                <button type="button" class="dg-x" title="Hapus"><i class="bi bi-x"></i></button>
                                <div class="dg-sep"></div>
                                <button type="button" class="dg-cal" title="Pilih Tanggal"><i class="bi bi-calendar3"></i></button>
                            </div>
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
                        <textarea rows="3" placeholder="Ketikkan keterangan"></textarea>
                    </div>
                </div>
                <div class="alamat-card">
                    <div class="af-field">
                        <label>No SK</label>
                        <input type="text" placeholder="Nomor Surat Keputusan">
                    </div>
                    <div class="af-field">
                        <label>TMT NIP Baru</label>
                        <div class="af-dategroup">
                            <input type="text" placeholder="DD/MM/YYYY">
                            <button type="button" class="dg-x" title="Hapus"><i class="bi bi-x"></i></button>
                            <div class="dg-sep"></div>
                            <button type="button" class="dg-cal" title="Pilih Tanggal"><i class="bi bi-calendar3"></i></button>
                        </div>
                    </div>
                    <div class="af-field">
                        <label>SK</label>
                        <div class="nip-sk-box"></div>
                        <div class="file-edoc-box mt-2">
                            <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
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
                <div class="dh-right">SHOWING <strong>1-2</strong> OF <strong>2</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="showPerubahanNamaForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh"><i class="bi bi-arrow-repeat"></i></button>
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
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>NOVITA DIASTUTI</td>
                            <td>NOVITA DIASTUTI, S.Kom</td>
                            <td><span class="not-set">(tidak diset)</span></td>
                            <td>01 Juni 2020</td>
                            <td>01 Juni 2020</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-file-earmark-text" title="Dokumen"></i><i class="bi bi-eye" title="Lihat" onclick="aksiLihat('Perubahan Nama', 0)"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus" onclick="aksiHapus('Perubahan Nama', this)"></i><i class="bi bi-person" title="Profil"></i></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>NOVITA DIASTUTI</td>
                            <td>NOVITA DIASTUTI, S.Kom</td>
                            <td>125/A.III/2018</td>
                            <td>12 Juni 2018</td>
                            <td>12 Juni 2018</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-file-earmark-text" title="Dokumen"></i><i class="bi bi-eye" title="Lihat" onclick="aksiLihat('Perubahan Nama', 1)"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus" onclick="aksiHapus('Perubahan Nama', this)"></i><i class="bi bi-person" title="Profil"></i></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#perubahan-nama-list -->

        <div id="perubahan-nama-form" class="d-none">
            <div class="alamat-form-cols">
                <div class="alamat-card">
                    <div class="af-field">
                        <label>Nama Lama <span class="required">*</span></label>
                        <input type="text" data-edit-col="1">
                    </div>
                    <div class="af-field">
                        <label>Nama Baru <span class="required">*</span></label>
                        <input type="text" data-edit-col="2">
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>No SK</label>
                            <input type="text" data-edit-col="3">
                        </div>
                        <div class="af-field">
                            <label>Tanggal SK</label>
                            <input type="text" placeholder="DD/MM/YYYY">
                        </div>
                    </div>
                </div>
                <div class="alamat-card">
                    <div class="af-field">
                        <label>TMT Nama Baru</label>
                        <input type="text" placeholder="DD/MM/YYYY" data-edit-col="5">
                    </div>
                    <div class="af-field" style="margin-bottom:0;">
                        <label>SK Perubahan Nama</label>
                        <div class="file-edoc-box">
                            <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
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
                <div class="dh-right">SHOWING <strong>1-1</strong> OF <strong>1</strong> ITEM.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="showCpnsForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh"><i class="bi bi-arrow-repeat"></i></button>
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
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>NIP CPNS</td>
                            <td>198911262015032003</td>
                            <td>2015</td>
                            <td>03 Mar</td>
                            <td><span class="badge-terverifikasi">Selesai</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-eye" title="Lihat" onclick="showCpnsView(0)"></i><i class="bi bi-pencil" title="Ubah" onclick="showCpnsEdit(0)"></i><i class="bi bi-trash" title="Hapus" onclick="aksiHapus('CPNS', this)"></i></td>
                        </tr>
                    </tbody>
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
                <button class="mt-btn" onclick="simpanCpnsEdit()"><i class="bi bi-save"></i> Simpan Perubahan</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-person-vcard"></i> Edit CPNS</div>
                </div>

                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-person-vcard"></i> Edit Riwayat CPNS</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">JENIS NIP</td><td>
                                    <select class="bd-input bd-select" style="width:100%;">
                                        <option>NIP CPNS</option>
                                        <option>NIP PNS</option>
                                    </select>
                                </td></tr>
                                <tr><td class="md-view-label">NIP</td><td><input type="text" class="bd-input" style="width:100%;" value="198911262015032003"></td></tr>
                                <tr><td class="md-view-label">TAHUN</td><td><input type="text" class="bd-input" style="width:100%;" value="2015"></td></tr>
                                <tr><td class="md-view-label">TMT</td><td><input type="text" class="bd-input" style="width:100%;" value="03 Mar 2015"></td></tr>
                                <tr><td class="md-view-label">STATUS</td><td>
                                    <select class="bd-input bd-select" style="width:100%;">
                                        <option>Selesai</option>
                                        <option>Belum Selesai</option>
                                    </select>
                                </td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-pdf text-danger"></i> EDOC</div>
                    <div class="mdp-edoc-body">(Tidak ada edoc)</div>
                </div>
            </div>
        </div><!-- /#cpns-edit -->

        <div id="cpns-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="simpanCpns()"><i class="bi bi-plus"></i> Tambah</button>
                <button class="mt-btn" onclick="aksiLog('Detail CPNS')"><i class="bi bi-journal-text"></i> Log</button>
                <button class="mt-btn" onclick="aksiLihat('CPNS')"><i class="bi bi-eye"></i> Lihat</button>
                <button class="mt-btn" onclick="aksiEkspor('CPNS')"><i class="bi bi-download"></i> Export</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-person-vcard"></i> Tambah CPNS</div>
                </div>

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
                            <input type="text" class="cpns-field" data-field="tmt" placeholder="DD/MM/YYYY">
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
                        <div class="af-field" style="margin-bottom:0;">
                            <label>SURAT KEPUTUSAN</label>
                            <div class="nip-sk-box"></div>
                            <div class="file-edoc-box mt-2">
                                <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                                <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
                            </div>
                        </div>
                    </div>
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
                <div class="dh-right">SHOWING <strong>1-1</strong> OF <strong>1</strong> ITEM.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="showPnsForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh"><i class="bi bi-arrow-repeat"></i></button>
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
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>NIP PNS</td>
                            <td>198911262015032003</td>
                            <td>2015</td>
                            <td>01 Sep 2016</td>
                            <td><span class="badge-terverifikasi">Selesai</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-eye" title="Lihat" onclick="showPnsView(0)"></i><i class="bi bi-pencil" title="Ubah" onclick="showPnsEdit(0)"></i><i class="bi bi-trash" title="Hapus" onclick="aksiHapus('PNS', this)"></i></td>
                        </tr>
                    </tbody>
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
                                <tr><td class="md-view-label">TMT SPMT</td><td><span class="text-danger fst-italic">(tidak diset)</span></td></tr>
                                <tr><td class="md-view-label">Nomor SPMT</td><td><span class="text-danger fst-italic">(tidak diset)</span></td></tr>
                                <tr><td class="md-view-label">Tanggal SPMT</td><td><span class="text-danger fst-italic">(tidak diset)</span></td></tr>
                                <tr><td class="md-view-label">Pejabat SPMT</td><td><span class="text-danger fst-italic">(tidak diset)</span></td></tr>
                            </tbody>
                        </table>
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
            </div>
        </div><!-- /#pns-view -->

        <div id="pns-edit" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showPnsView(0)"><i class="bi bi-eye"></i> Batal</button>
                <button class="mt-btn" onclick="simpanPnsEdit()"><i class="bi bi-save"></i> Simpan Perubahan</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-person-check"></i> Edit PNS</div>
                </div>

                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-person-check"></i> Edit Riwayat PNS</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">JENIS NIP</td><td>
                                    <select class="bd-input bd-select" style="width:100%;">
                                        <option>NIP PNS</option>
                                    </select>
                                </td></tr>
                                <tr><td class="md-view-label">NIP</td><td><input type="text" class="bd-input" style="width:100%;" value="198911262015032003"></td></tr>
                                <tr><td class="md-view-label">TAHUN</td><td><input type="text" class="bd-input" style="width:100%;" value="2015"></td></tr>
                                <tr><td class="md-view-label">TMT</td><td><input type="text" class="bd-input" style="width:100%;" value="01 Sep 2016"></td></tr>
                                <tr><td class="md-view-label">STATUS</td><td>
                                    <select class="bd-input bd-select" style="width:100%;">
                                        <option>Selesai</option>
                                        <option>Belum Selesai</option>
                                    </select>
                                </td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-pdf text-danger"></i> EDOC</div>
                    <div class="mdp-edoc-body">(Tidak ada edoc)</div>
                </div>
            </div>
        </div><!-- /#pns-edit -->

        <div id="pns-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="simpanPns()"><i class="bi bi-plus"></i> Tambah</button>
                <button class="mt-btn" onclick="aksiLog('Detail PNS')"><i class="bi bi-journal-text"></i> Log</button>
                <button class="mt-btn" onclick="aksiLihat('PNS')"><i class="bi bi-eye"></i> Lihat</button>
                <button class="mt-btn" onclick="aksiEkspor('PNS')"><i class="bi bi-download"></i> Export</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-person-check"></i> Tambah PNS</div>
                </div>

                <div class="alamat-form-cols">
                    <div class="alamat-card">
                        <div class="af-field">
                            <label>JENIS NIP <span class="required">*</span></label>
                            <select class="pns-field" data-field="jenis_nip" required>
                                <option value="" selected>Pilih Jenis NIP</option>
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
                            <input type="text" class="pns-field" data-field="tmt" placeholder="DD/MM/YYYY">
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
                        <div class="af-field" style="margin-bottom:0;">
                            <label>SURAT KEPUTUSAN</label>
                            <div class="nip-sk-box"></div>
                            <div class="file-edoc-box mt-2">
                                <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                                <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
                            </div>
                        </div>
                    </div>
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
                <div class="dh-right">SHOWING <strong>14</strong> OF <strong>4</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="showPangkatForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh"><i class="bi bi-arrow-repeat"></i></button>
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
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>III/b - Penata Muda Tingkat I</td>
                            <td>KETUA PENGADILAN TINGGI YOGYAKARTA</td>
                            <td>01 April 2026</td>
                            <td>55/KPT.W13-U/SK.KP.2.1.III/2026</td>
                            <td>Regular</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-pencil" title="Ubah" onclick="showPangkatEdit(0)"></i></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>III/a - Penata Muda</td>
                            <td>KPT YOGYAKARTA</td>
                            <td>01 April 2022</td>
                            <td>W13-U/74/SK/KPT/IV/2022</td>
                            <td>Penyesuaian Ijazah</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-pencil" title="Ubah" onclick="showPangkatEdit(1)"></i></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>II/d - Pengatur Tingkat I</td>
                            <td>KETUA PENGADILAN TINGGI YOGYAKARTA</td>
                            <td>01 April 2019</td>
                            <td>W13-U/39/SK/KPT/III/2019</td>
                            <td>Regular</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-pencil" title="Ubah" onclick="showPangkatEdit(2)"></i></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>II/c - Pengatur</td>
                            <td>Sekretariat Mahkamah Agung RI</td>
                            <td>02 Maret 2015</td>
                            <td>253/SEK/CPNS.04.1/2/2015</td>
                            <td>Pengangkatan CPNS</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-pencil" title="Ubah" onclick="showPangkatEdit(3)"></i></td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td>II/c - Pengatur</td>
                            <td>Sekretariat Mahkamah Agung RI</td>
                            <td>03 Mar 2015</td>
                            <td>253/SEK/CPNS.04.1/2/2015</td>
                            <td>Pengangkatan CPNS</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-pencil" title="Ubah" onclick="showPangkatEdit(4)"></i></td>
                        </tr>
                        <tr>
                            <td>6</td>
                            <td>II/c - Pengatur</td>
                            <td>Sekretariat Mahkamah Agung RI</td>
                            <td>02 Mar 2015</td>
                            <td>253/SEK/CPNS.04.1/2/2015</td>
                            <td>Pengangkatan CPNS</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-pencil" title="Ubah" onclick="showPangkatEdit(5)"></i></td>
                        </tr>
                        <tr>
                            <td>7</td>
                            <td>II/c - Pengatur</td>
                            <td>Sekretariat Mahkamah Agung RI</td>
                            <td>02 Mar 2015</td>
                            <td>253/SEK/CPNS.04.1/2/2015</td>
                            <td>Pengangkatan CPNS</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-pencil" title="Ubah" onclick="showPangkatEdit(6)"></i></td>
                        </tr>
                        <tr>
                            <td>8</td>
                            <td>II/c - Pengatur</td>
                            <td>Sekretariat Mahkamah Agung RI</td>
                            <td>02 Mar 2015</td>
                            <td>253/SEK/CPNS.04.1/2/2015</td>
                            <td>Pengangkatan CPNS</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-pencil" title="Ubah" onclick="showPangkatEdit(7)"></i></td>
                        </tr>
                        <tr>
                            <td>9</td>
                            <td>II/c - Pengatur</td>
                            <td>Sekretariat Mahkamah Agung RI</td>
                            <td>02 Mar 2015</td>
                            <td>253/SEK/CPNS.04.1/2/2015</td>
                            <td>Pengangkatan CPNS</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-pencil" title="Ubah" onclick="showPangkatEdit(8)"></i></td>
                        </tr>
                        <tr>
                            <td>10</td>
                            <td>II/c - Pengatur</td>
                            <td>Sekretariat Mahkamah Agung RI</td>
                            <td>02 Mar 2015</td>
                            <td>253/SEK/CPNS.04.1/2/2015</td>
                            <td>Pengangkatan CPNS</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-pencil" title="Ubah" onclick="showPangkatEdit(9)"></i></td>
                        </tr>
                        <tr>
                            <td>11</td>
                            <td>II/c - Pengatur</td>
                            <td>Sekretariat Mahkamah Agung RI</td>
                            <td>02 Mar 2015</td>
                            <td>253/SEK/CPNS.04.1/2/2015</td>
                            <td>Pengangkatan CPNS</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-pencil" title="Ubah" onclick="showPangkatEdit(10)"></i></td>
                        </tr>
                        <tr>
                            <td>12</td>
                            <td>II/c - Pengatur</td>
                            <td>Sekretariat Mahkamah Agung RI</td>
                            <td>02 Mar 2015</td>
                            <td>253/SEK/CPNS.04.1/2/2015</td>
                            <td>Pengangkatan CPNS</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-pencil" title="Ubah" onclick="showPangkatEdit(11)"></i></td>
                        </tr>
                        <tr>
                            <td>13</td>
                            <td>II/c - Pengatur</td>
                            <td>Sekretariat Mahkamah Agung RI</td>
                            <td>02 Mar 2015</td>
                            <td>253/SEK/CPNS.04.1/2/2015</td>
                            <td>Pengangkatan CPNS</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-pencil" title="Ubah" onclick="showPangkatEdit(12)"></i></td>
                        </tr>
                        <tr>
                            <td>14</td>
                            <td>II/c - Pengatur</td>
                            <td>Sekretariat Mahkamah Agung RI</td>
                            <td>02 Mar 2015</td>
                            <td>253/SEK/CPNS.04.1/2/2015</td>
                            <td>Pengangkatan CPNS</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-pencil" title="Ubah" onclick="showPangkatEdit(13)"></i></td>
                        </tr>
                        <tr>
                            <td class="text-center" colspan="8"><a href="#tab-cpns" style="color:#DC2626; font-weight:600; text-decoration:none;" onclick="event.preventDefault(); openModuleView('tab-cpns');">Menu CPNS</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#pangkat-list -->

        <div id="pangkat-edit" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="showPangkatList()"><i class="bi bi-arrow-left"></i> Batal</button>
                <button class="mt-btn" onclick="simpanPangkatEdit()"><i class="bi bi-save"></i> Simpan Perubahan</button>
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
                            <label>SK PANGKAT</label>
                            <div class="file-edoc-box mt-2">
                                <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                                <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /#pangkat-edit -->

        <div id="pangkat-form" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="simpanPangkat()"><i class="bi bi-plus"></i> Tambah</button>
                <button class="mt-btn" onclick="aksiLog('Detail Pangkat')"><i class="bi bi-journal-text"></i> Log</button>
                <button class="mt-btn" onclick="aksiLihat('Detail Pangkat', 0)"><i class="bi bi-eye"></i> Lihat</button>
                <button class="mt-btn" onclick="aksiEkspor('Pangkat')"><i class="bi bi-download"></i> Export</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-person-bounding-box"></i> Tambah Riwayat Pangkat</div>
                </div>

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
                            <div class="datagroup">
                                <input type="number" class="dg-input" data-dg="hari" min="0" max="31">
                                <input type="number" class="dg-input" data-dg="bulan" min="0" max="12">
                                <input type="number" class="dg-input" data-dg="tahun" min="0">
                            </div>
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
                            <div class="datagroup">
                                <input type="number" class="dg-input" data-dg="hari" min="0" max="31">
                                <input type="number" class="dg-input" data-dg="bulan" min="0" max="12">
                                <input type="number" class="dg-input" data-dg="tahun" min="0">
                            </div>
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
                            <div class="datagroup">
                                <input type="number" class="dg-input" data-dg="hari" min="0" max="31">
                                <input type="number" class="dg-input" data-dg="bulan" min="0" max="12">
                                <input type="number" class="dg-input" data-dg="tahun" min="0">
                            </div>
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
                                <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                                <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
                            </div>
                        </div>
                        <div class="af-field" style="margin-bottom:0;">
                            <label>SK PANGKAT</label>
                            <div class="file-edoc-box mt-2">
                                <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                                <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /#pangkat-form -->

    </div>

    <!-- Jabatan -->
    <div id="tab-jabatan" class="module-view d-none">

        <div id="jabatan-view" class="d-none">
            <div class="mini-toolbar mb-3">
                <button class="mt-btn" onclick="aksiLog('Detail Jabatan')"><i class="bi bi-journal-text"></i> Log</button>
                <button class="mt-btn" onclick="aksiLihat('Detail Jabatan', 0)"><i class="bi bi-eye"></i> Lihat</button>
                <button class="mt-btn" onclick="aksiEkspor('Jabatan')"><i class="bi bi-download"></i> Export</button>
            </div>

            <div class="module-detail-panel">
                <div class="mdp-toolbar">
                    <div class="mdp-title"><i class="bi bi-briefcase"></i> Detail Jabatan</div>
                </div>

                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-person-lines-fill"></i> INFORMASI JABATAN</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">JENIS PANGKAT</td><td>PERJABATAN</td></tr>
                                <tr><td class="md-view-label">JABATAN</td><td>KASIE PERDATAAN DAN KEPUSTAKAAN</td></tr>
                                <tr><td class="md-view-label">TMT JABATAN</td><td>2026-03-02</td></tr>
                                <tr><td class="md-view-label">PANGKAT/GOLONGAN</td><td>III/b - Penata Muda Tingkat I</td></tr>
                                <tr><td class="md-view-label">INSTANSI</td><td>Pengadilan Negeri Yogyakarta</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-text"></i> INFORMASI SK</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">NOMOR SK</td><td>157/KPT.W13-U/IV/2026</td></tr>
                                <tr><td class="md-view-label">TANGGAL SK</td><td>04/04/2026</td></tr>
                                <tr><td class="md-view-label">PEJABAT PENANDA TANGAN</td><td>KETUA PENGADILAN NGERI YOGYAKARTA</td></tr>
                                <tr><td class="md-view-label">TMT SK</td><td>03/04/2026</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mdp-edoc">
                    <div class="mdp-edoc-head"><i class="bi bi-file-earmark-pdf text-danger"></i> EDOC SK</div>
                    <div class="mdp-edoc-body">SK Pergerakan Jabatan.pdf</div>
                </div>

                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-file-earmark-text"></i> INFORMASI SPMT</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">TMT SPMT</td><td><span class="not-set">(tidak diset)</span></td></tr>
                                <tr><td class="md-view-label">NOMOR SPMT</td><td><span class="not-set">(tidak diset)</span></td></tr>
                                <tr><td class="md-view-label">TANGGAL SPMT</td><td><span class="not-set">(tidak diset)</span></td></tr>
                                <tr><td class="md-view-label">PEJABAT PENANDA TANGAN</td><td><span class="not-set">(tidak diset)</span></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mdp-edoc-group">
                    <div class="mdp-edoc-group-head"><i class="bi bi-images"></i> EDOC</div>
                    <div class="mdp-edoc-grid">
                        <div class="mdp-photo-tile" data-edoc="Foto Profil" onclick="bukaEdoc(this)">
                            <div class="mpt-media mpt-yellow">ND</div>
                            <div class="mpt-label">Foto Profil</div>
                        </div>
                        <div class="mdp-photo-tile" data-edoc="Foto Formal" onclick="bukaEdoc(this)">
                            <div class="mpt-media mpt-plain">[unggah foto]</div>
                            <div class="mpt-label">Foto Formal</div>
                        </div>
                        <div class="mdp-photo-tile" data-edoc="Foto Korpri" onclick="bukaEdoc(this)">
                            <div class="mpt-media mpt-blue">ND</div>
                            <div class="mpt-label">Foto Korpri</div>
                        </div>
                        <div class="mdp-photo-tile" data-edoc="File Akta Pegawai" onclick="bukaEdoc(this)">
                            <div class="mpt-media mpt-plain"><i class="bi bi-file-earmark-pdf"></i></div>
                            <div class="mpt-label">File Akta Pegawai</div>
                        </div>
                    </div>
                </div>

                <div class="mdp-section">
                    <div class="mdp-section-head"><i class="bi bi-arrow-left-right"></i> INFORMASI TMT</div>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <tbody>
                                <tr><td class="md-view-label">JENIS MUTASI</td><td>Mutasi Jabatan Struktural</td></tr>
                                <tr><td class="md-view-label">TMT SK</td><td>03/04/2026</td></tr>
                                <tr><td class="md-view-label">KPPN</td><td>KPPN YOGYAKARTA</td></tr>
                                <tr><td class="md-view-label">LOKASI TASPEL</td><td>YOGYAKARTA</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div><!-- /#jabatan-view -->

        <div id="jabatan-detail">
        <div class="mini-toolbar mb-3">
            <button class="mt-btn" onclick="aksiTambah()"><i class="bi bi-plus"></i> Tambah</button>
            <button class="mt-btn" onclick="aksiLog('Detail Jabatan')"><i class="bi bi-journal-text"></i> Log</button>
            <button class="mt-btn" onclick="aksiLihat('Detail Jabatan', 0)"><i class="bi bi-eye"></i> Lihat</button>
            <button class="mt-btn" onclick="aksiEkspor('Jabatan')"><i class="bi bi-download"></i> Export</button>
        </div>

        <div class="module-detail-panel">
            <div class="mdp-toolbar">
                <div class="mdp-title"><i class="bi bi-person-lines-fill"></i> Detail Jabatan</div>
            </div>

            <div class="mdp-section">
                <div class="mdp-section-head"><i class="bi bi-person-lines-fill"></i> Riwayat Jabatan</div>
                <div class="md-table-wrap">
                    <table class="md-table">
                        <thead>
                            <tr>
                                <th style="width:48px;">NO</th>
                                <th style="width:140px;">JABATAN</th>
                                <th>INSTANSI</th>
                                <th style="width:100px;">TANGGAL</th>
                                <th style="width:90px;">TMT</th>
                                <th style="width:100px;">STATUS</th>
                                <th style="width:80px;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Penata Layanan Operasional</td>
                                <td>Pengadilan Negeri Yogyakarta</td>
                                <td>02 Okt 2023</td>
                                <td>02 Okt</td>
                                <td><span class="badge-mdp done">Selesai</span></td>
                                <td class="aksi" style="white-space:nowrap;"><i class="bi bi-eye" title="Lihat" onclick="aksiLihat('Detail Jabatan', 0)"></i><i class="bi bi-pencil" title="Ubah" onclick="aksiUbah('Detail Jabatan', 0)"></i><i class="bi bi-trash" title="Hapus" onclick="aksiHapus('Detail Jabatan', this)"></i></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Analis Tata Laksana</td>
                                <td>Pengadilan Negeri Yogyakarta</td>
                                <td>01 Agu 2022</td>
                                <td>01 Agu</td>
                                <td><span class="badge-mdp done">Selesai</span></td>
                                <td class="aksi" style="white-space:nowrap;"><i class="bi bi-eye" title="Lihat" onclick="aksiLihat('Detail Jabatan', 1)"></i><i class="bi bi-pencil" title="Ubah" onclick="aksiUbah('Detail Jabatan', 1)"></i><i class="bi bi-trash" title="Hapus" onclick="aksiHapus('Detail Jabatan', this)"></i></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mdp-edoc-group">
                <div class="mdp-edoc-group-head"><i class="bi bi-images"></i> EDOC</div>
                <div class="mdp-edoc-grid">
                    <div class="mdp-photo-tile" data-edoc="Foto Profil" onclick="bukaEdoc(this)">
                        <div class="mpt-media mpt-yellow">ND</div>
                        <div class="mpt-label">Foto Profil</div>
                    </div>
                    <div class="mdp-photo-tile" data-edoc="Foto Formal" onclick="bukaEdoc(this)">
                        <div class="mpt-media mpt-plain">[unggah foto]</div>
                        <div class="mpt-label">Foto Formal</div>
                    </div>
                    <div class="mdp-photo-tile" data-edoc="Foto Korpri" onclick="bukaEdoc(this)">
                        <div class="mpt-media mpt-blue">ND</div>
                        <div class="mpt-label">Foto Korpri</div>
                    </div>
                    <div class="mdp-photo-tile" data-edoc="File Akta Pegawai" onclick="bukaEdoc(this)">
                        <div class="mpt-media mpt-plain"><i class="bi bi-file-earmark-pdf"></i></div>
                        <div class="mpt-label">File Akta Pegawai</div>
                    </div>
                </div>
            </div>

            <div class="mdp-masa-kerja">
                <div class="mdp-masa-kerja-head"><i class="bi bi-calendar-check"></i> Masa Kerja</div>
                <div class="mdp-masa-kerja-body">
                    <div class="mjk-stat"><div class="label">Total Masa Kerja</div><div class="value">11 Thn 08 Bln</div></div>
                    <div class="mjk-stat"><div class="label">Masa Kerja CPNS</div><div class="value">0 Thn 09 Bln</div></div>
                    <div class="mjk-stat"><div class="label">Masa Kerja PNS</div><div class="value">10 Thn 11 Bln</div></div>
                </div>
            </div>

            <div class="mdp-section">
                <div class="mdp-section-head"><i class="bi bi-briefcase"></i> Riwayat Tugas</div>
                <div class="md-table-wrap">
                    <table class="md-table">
                        <thead>
                            <tr>
                                <th style="width:48px;">NO</th>
                                <th style="width:140px;">JENIS TUGAS</th>
                                <th>URAIAN</th>
                                <th style="width:90px;">TAHUN</th>
                                <th style="width:100px;">STATUS</th>
                                <th style="width:80px;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>UTAMA</td>
                                <td>Penyusunan Data Kepegawaian dan Organisasi</td>
                                <td>2024</td>
                                <td><span class="badge-mdp done">Selesai</span></td>
                                <td class="aksi" style="white-space:nowrap;"><i class="bi bi-eye" title="Lihat" onclick="aksiLihat('Riwayat Tugas', 0)"></i><i class="bi bi-pencil" title="Ubah" onclick="aksiUbah('Riwayat Tugas', 0)"></i><i class="bi bi-trash" title="Hapus" onclick="aksiHapus('Riwayat Tugas', this)"></i></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mdp-section">
                <div class="mdp-section-head"><i class="bi bi-mortarboard"></i> Riwayat Pendidikan</div>
                <div class="md-table-wrap">
                    <table class="md-table">
                        <thead>
                            <tr>
                                <th style="width:48px;">NO</th>
                                <th style="width:120px;">TINGK PENDIDIKAN</th>
                                <th>URAIAN</th>
                                <th style="width:90px;">TAHUN</th>
                                <th style="width:100px;">STATUS</th>
                                <th style="width:80px;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>S-1</td>
                                <td>S-1 Manajemen, STMIK AKAKOM</td>
                                <td>2020</td>
                                <td><span class="badge-mdp done">Selesai</span></td>
                                <td class="aksi" style="white-space:nowrap;"><i class="bi bi-eye" title="Lihat" onclick="aksiLihat('Riwayat Pendidikan', 0)"></i><i class="bi bi-pencil" title="Ubah" onclick="aksiUbah('Riwayat Pendidikan', 0)"></i><i class="bi bi-trash" title="Hapus" onclick="aksiHapus('Riwayat Pendidikan', this)"></i></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        </div><!-- /#jabatan-detail -->

    </div>

    <!-- PMK -->
    <div id="tab-pmk" class="module-view d-none">
        <div class="mini-toolbar mb-3">
            <button class="mt-btn" onclick="aksiTambah()"><i class="bi bi-plus"></i> Tambah</button>
            <button class="mt-btn" onclick="aksiLog('Detail PMK')"><i class="bi bi-journal-text"></i> Log</button>
            <button class="mt-btn" onclick="aksiLihat('Detail PMK', 0)"><i class="bi bi-eye"></i> Lihat</button>
            <button class="mt-btn" onclick="aksiEkspor('Detail PMK')"><i class="bi bi-download"></i> Export</button>
        </div>

        <div class="module-detail-panel">
            <div class="mdp-toolbar">
                <div class="mdp-title"><i class="bi bi-calendar-month-fill"></i> Detail PMK</div>
            </div>

            <div class="mdp-section">
                <div class="mdp-section-head"><i class="bi bi-calendar-month-fill"></i> Riwayat PMK</div>
                <div class="md-table-wrap">
                    <table class="md-table">
                        <thead>
                            <tr>
                                <th style="width:48px;">NO</th>
                                <th>URAIAN</th>
                                <th style="width:100px;">PERIODE</th>
                                <th style="width:100px;">TANGGAL</th>
                                <th style="width:100px;">STATUS</th>
                                <th style="width:80px;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="6">Tidak ada data yang ditemukan.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mdp-masa-kerja">
                <div class="mdp-masa-kerja-head"><i class="bi bi-calendar-check"></i> Masa Kerja</div>
                <div class="mdp-masa-kerja-body">
                    <div class="mjk-stat"><div class="label">Total Masa Kerja</div><div class="value">11 Thn 08 Bln</div></div>
                    <div class="mjk-stat"><div class="label">Masa Kerja CPNS</div><div class="value">0 Thn 09 Bln</div></div>
                    <div class="mjk-stat"><div class="label">Masa Kerja PNS</div><div class="value">10 Thn 11 Bln</div></div>
                </div>
            </div>

            <div class="mdp-edoc">
                <div class="mdp-edoc-head"><i class="bi bi-file-earmark-pdf text-danger"></i> EDOC</div>
                <div class="mdp-edoc-body">(Tidak ada edoc)</div>
            </div>
        </div>
    </div>

    <!-- KGB -->
    <div id="tab-kgb" class="module-view d-none">
        <div class="mini-toolbar mb-3">
            <button class="mt-btn" onclick="aksiTambah()"><i class="bi bi-plus"></i> Tambah</button>
            <button class="mt-btn" onclick="aksiLog('Detail KGB')"><i class="bi bi-journal-text"></i> Log</button>
            <button class="mt-btn" onclick="aksiLihat('Detail KGB', 0)"><i class="bi bi-eye"></i> Lihat</button>
            <button class="mt-btn" onclick="aksiEkspor('Detail KGB')"><i class="bi bi-download"></i> Export</button>
        </div>

        <div class="module-detail-panel">
            <div class="mdp-toolbar">
                <div class="mdp-title"><i class="bi bi-cash-stack" style="color:#0EA5E9;"></i> Detail KGB</div>
            </div>

            <div class="mdp-section">
                <div class="mdp-section-head"><i class="bi bi-cash-stack"></i> Riwayat KGB</div>
                <div class="md-table-wrap">
                    <table class="md-table">
                        <thead>
                            <tr>
                                <th style="width:48px;">NO</th>
                                <th style="width:120px;">JENIS KGB</th>
                                <th>URAIAN</th>
                                <th style="width:100px;">TAHUN</th>
                                <th style="width:100px;">STATUS</th>
                                <th style="width:80px;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>KGB</td>
                                <td>Kursi Gaji Bulanan Tahun 2025</td>
                                <td>2025</td>
                                <td><span class="badge-mdp done">Selesai</span></td>
                                <td class="aksi" style="white-space:nowrap;"><i class="bi bi-eye" title="Lihat" onclick="aksiLihat('Detail KGB', 0)"></i><i class="bi bi-pencil" title="Ubah" onclick="aksiUbah('Detail KGB', 0)"></i><i class="bi bi-trash" title="Hapus" onclick="aksiHapus('Detail KGB', this)"></i></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mdp-masa-kerja">
                <div class="mdp-masa-kerja-head"><i class="bi bi-calendar-check"></i> Masa Kerja</div>
                <div class="mdp-masa-kerja-body">
                    <div class="mjk-stat"><div class="label">Total Masa Kerja</div><div class="value">11 Thn 08 Bln</div></div>
                    <div class="mjk-stat"><div class="label">Masa Kerja CPNS</div><div class="value">0 Thn 09 Bln</div></div>
                    <div class="mjk-stat"><div class="label">Masa Kerja PNS</div><div class="value">10 Thn 11 Bln</div></div>
                </div>
            </div>

            <div class="mdp-edoc">
                <div class="mdp-edoc-head"><i class="bi bi-file-earmark-pdf text-danger"></i> EDOC</div>
                <div class="mdp-edoc-body">(Tidak ada edoc)</div>
            </div>
        </div>
    </div>

    <!-- Persetujuan Menjadi Tenaga Teknis -->
    <div id="tab-ppn" class="module-view d-none">
        <div class="mini-toolbar mb-3">
            <button class="mt-btn" onclick="aksiTambah()"><i class="bi bi-plus"></i> Tambah</button>
            <button class="mt-btn" onclick="aksiLog('Detail PPN')"><i class="bi bi-journal-text"></i> Log</button>
            <button class="mt-btn" onclick="aksiLihat('Detail PPN', 0)"><i class="bi bi-eye"></i> Lihat</button>
            <button class="mt-btn" onclick="aksiEkspor('Detail PPN')"><i class="bi bi-download"></i> Export</button>
        </div>

        <div class="module-detail-panel">
            <div class="mdp-toolbar">
                <div class="mdp-title"><i class="bi bi-clipboard2-check"></i> Persetujuan Menjadi Tenaga Teknis</div>
            </div>

            <div class="mdp-section">
                <div class="mdp-section-head"><i class="bi bi-clipboard2-check"></i> Riwayat PPN</div>
                <div class="md-table-wrap">
                    <table class="md-table">
                        <thead>
                            <tr>
                                <th style="width:48px;">NO</th>
                                <th style="width:160px;">JENIS KEPUTUSAN</th>
                                <th>URAIAN</th>
                                <th style="width:100px;">TAHUN</th>
                                <th style="width:100px;">STATUS</th>
                                <th style="width:80px;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="empty-row"><td colspan="6">Belum ada data</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mdp-edoc">
                <div class="mdp-edoc-head"><i class="bi bi-file-earmark-pdf text-danger"></i> EDOC</div>
                <div class="mdp-edoc-body">(Tidak ada edoc)</div>
            </div>
        </div>
    </div>

    <!-- Pensiun/Berhenti -->
    <div id="tab-pensiun" class="module-view d-none">
        <div class="mini-toolbar mb-3">
            <button class="mt-btn" onclick="aksiTambah()"><i class="bi bi-plus"></i> Tambah</button>
            <button class="mt-btn" onclick="aksiLog('Detail Pensiun')"><i class="bi bi-journal-text"></i> Log</button>
            <button class="mt-btn" onclick="aksiLihat('Detail Pensiun', 0)"><i class="bi bi-eye"></i> Lihat</button>
            <button class="mt-btn" onclick="aksiEkspor('Detail Pensiun')"><i class="bi bi-download"></i> Export</button>
        </div>

        <div class="module-detail-panel">
            <div class="mdp-toolbar">
                <div class="mdp-title"><i class="bi bi-person-walking"></i> Pensiun/Berhenti</div>
            </div>

            <div class="mdp-section">
                <div class="mdp-section-head"><i class="bi bi-person-walking"></i> Riwayat Pensiun/Berhenti</div>
                <div class="md-table-wrap">
                    <table class="md-table">
                        <thead>
                            <tr>
                                <th style="width:48px;">NO</th>
                                <th style="width:140px;">JENIS</th>
                                <th>ALASAN</th>
                                <th style="width:100px;">TMT</th>
                                <th style="width:100px;">STATUS</th>
                                <th style="width:80px;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="empty-row"><td colspan="6">Belum ada data</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mdp-edoc">
                <div class="mdp-edoc-head"><i class="bi bi-file-earmark-pdf text-danger"></i> EDOC</div>
                <div class="mdp-edoc-body">(Tidak ada edoc)</div>
            </div>
        </div>
    </div>

    <!-- Riwayat Penghargaan -->
    <div id="tab-riwayat-penghargaan" class="module-view d-none">
        <div id="riwayat-penghargaan-list">
        <div class="daftar-panel">
            <div class="daftar-head">
                <div class="dh-left"><i class="bi bi-list-ul"></i> RIWAYAT PENGHARGAAN</div>
                <div class="dh-right">SHOWING <strong>1-3</strong> OF <strong>3</strong> ITEMS.</div>
            </div>
            <div class="daftar-note">
                <span></span>
                <div class="dn-actions">
                    <button type="button" class="daftar-btn primary" title="Tambah" onclick="showRiwayatPenghargaanForm()"><i class="bi bi-plus"></i></button>
                    <button type="button" class="daftar-btn" title="Refresh"><i class="bi bi-arrow-repeat"></i></button>
                    <button type="button" class="daftar-btn" title="Export"><i class="bi bi-download"></i></button>
                </div>
            </div>
            <div class="daftar-table-wrap">
                <table class="daftar-table">
                    <thead>
                        <tr>
                            <th style="width:48px;">NO</th>
                            <th>ASAL PENGHARGAAN</th>
                            <th>NAMA PENGHARGAAN</th>
                            <th>NO SK <i class="bi bi-arrow-down-up" style="font-size:0.7rem; margin-left:4px;"></i></th>
                            <th>TAHUN PENETAPAN</th>
                            <th>STATUS VALIDASI</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Mahkamah Agung RI</td>
                            <td>Dharma Karya Satya</td>
                            <td>07/A/KP.02.01/2023</td>
                            <td>2023</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-file-earmark-text" title="Dokumen"></i><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i><i class="bi bi-person" title="Profil"></i></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Kementerian Sekretariat Negara</td>
                            <td>Medali Satyalancana Dharma Karya Satya 10 Tahun</td>
                            <td>02/TK.03.01/2018</td>
                            <td>2018</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-file-earmark-text" title="Dokumen"></i><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i><i class="bi bi-person" title="Profil"></i></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Pengadilan Negeri Yogyakarta</td>
                            <td>Pegawai Terbaik Tahun 2024</td>
                            <td>125/KEP/2024</td>
                            <td>2024</td>
                            <td><span class="badge-terverifikasi">Tervalidasi</span></td>
                            <td class="aksi" style="white-space:nowrap;"><i class="bi bi-file-earmark-text" title="Dokumen"></i><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i><i class="bi bi-person" title="Profil"></i></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="daftar-empty"></div>
        </div>
        </div><!-- /#riwayat-penghargaan-list -->

        <div id="riwayat-penghargaan-form" class="d-none">
            <div class="alamat-form-cols">
                <div class="alamat-card">
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Nama Penghargaan <span class="required">*</span></label>
                            <input type="text" placeholder="Nama Penghargaan" data-edit-col="2">
                        </div>
                        <div class="af-field">
                            <label>Asal Penghargaan <span class="required">*</span></label>
                            <select required data-edit-col="1">
                                <option value="" selected>Pilih Asal Penghargaan</option>
                                <option>Pemerintah (Pusat)</option>
                                <option>Pemerintah (Daerah)</option>
                                <option>Mahkamah Agung RI</option>
                                <option>Kementerian Sekretariat Negara</option>
                                <option>Instansi</option>
                                <option>Lainnya</option>
                            </select>
                        </div>
                    </div>
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>No SK <span class="required">*</span></label>
                            <input type="text" placeholder="No SK" data-edit-col="3">
                        </div>
                        <div class="af-field">
                            <label>Tahun Penetapan <span class="required">*</span></label>
                            <input type="text" placeholder="Tahun Penetapan" data-edit-col="4">
                        </div>
                    </div>
                    <div class="af-field" style="margin-bottom:0;">
                        <label>Keterangan</label>
                        <textarea rows="2" placeholder="Ketikkan keterangan"></textarea>
                    </div>
                </div>
                <div class="alamat-card">
                    <div class="af-grid cols-2">
                        <div class="af-field">
                            <label>Tanggal Penetapan</label>
                            <input type="date">
                        </div>
                        <div class="af-field">
                            <label>Valid Sampai</label>
                            <input type="date">
                        </div>
                    </div>
                    <div class="af-field">
                        <label>Sertifikat</label>
                        <div class="file-edoc-box">
                            <span class="edoc-empty"><i class="bi bi-file-earmark-text"></i>(Tidak ada edoc)</span>
                            <button type="button" class="edoc-upload" title="Unggah"><i class="bi bi-folder2-open"></i></button>
                        </div>
                    </div>
                    <div class="af-field" style="margin-bottom:0;">
                        <label>Sekolah / Asal Pemberi</label>
                        <input type="text" placeholder="Opsional">
                    </div>
                </div>
            </div>
            <button type="button" class="btn-simpan-green" onclick="simpanRiwayatPenghargaan()"><i class="bi bi-save"></i> Simpan</button>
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
        <div class="mini-toolbar mb-3">
            <button class="mt-btn"><i class="bi bi-search"></i> Cari</button>
            <button class="mt-btn" onclick="aksiTambah()"><i class="bi bi-plus"></i> Tambah</button>
            <button class="mt-btn" onclick="aksiLog('Riwayat Pengembangan')"><i class="bi bi-journal-text"></i> Log</button>
            <button class="mt-btn"><i class="bi bi-arrow-repeat"></i> Refresh</button>
        </div>

        <div class="module-detail-panel" id="riwayat-pengembangan-list">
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
                                <th style="width:120px;">JENIS KEGIATAN</th>
                                <th>URAIAN</th>
                                <th style="width:90px;">TAHUN</th>
                                <th style="width:100px;">ANGKA KREDIT</th>
                                <th style="width:100px;">STATUS</th>
                                <th style="width:80px;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>PAK</td>
                                <td>Penetapan Angka Kredit Tahun 2025</td>
                                <td>2025</td>
                                <td>40</td>
                                <td><span class="badge-mdp done">Selesai</span></td>
                                <td class="aksi" style="white-space:nowrap;"><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>PAK</td>
                                <td>Penetapan Angka Kredit Tahun 2024</td>
                                <td>2024</td>
                                <td>35</td>
                                <td><span class="badge-mdp done">Selesai</span></td>
                                <td class="aksi" style="white-space:nowrap;"><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>PAK</td>
                                <td>Penetapan Angka Kredit Tahun 2023</td>
                                <td>2023</td>
                                <td>40</td>
                                <td><span class="badge-mdp pending">Belum Selesai</span></td>
                                <td class="aksi" style="white-space:nowrap;"><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mdp-section">
                <div class="mdp-section-head"><i class="bi bi-person-badge"></i> Riwayat Tugas</div>
                <div class="md-table-wrap">
                    <table class="md-table">
                        <thead>
                            <tr>
                                <th style="width:48px;">NO</th>
                                <th style="width:120px;">JENIS TUGAS</th>
                                <th>URAIAN</th>
                                <th style="width:90px;">TAHUN</th>
                                <th style="width:100px;">STATUS</th>
                                <th style="width:80px;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>BIMTEK</td>
                                <td>Bimbingan Teknis Administrasi Perkara</td>
                                <td>2024</td>
                                <td><span class="badge-mdp done">Selesai</span></td>
                                <td class="aksi" style="white-space:nowrap;"><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mdp-section">
                <div class="mdp-section-head"><i class="bi bi-file-earmark-text"></i> Riwayat Pendidikan</div>
                <div class="md-table-wrap">
                    <table class="md-table">
                        <thead>
                            <tr>
                                <th style="width:48px;">NO</th>
                                <th style="width:120px;">TINGK PENDIDIKAN</th>
                                <th>URAIAN</th>
                                <th style="width:90px;">TAHUN</th>
                                <th style="width:100px;">STATUS</th>
                                <th style="width:80px;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>S-1</td>
                                <td>S-1 Manajemen, STMIK AKAKOM</td>
                                <td>2020</td>
                                <td><span class="badge-mdp done">Selesai</span></td>
                                <td class="aksi" style="white-space:nowrap;"><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mdp-section">
                <div class="mdp-section-head"><i class="bi bi-award"></i> Riwayat Pelatihan</div>
                <div class="md-table-wrap">
                    <table class="md-table">
                        <thead>
                            <tr>
                                <th style="width:48px;">NO</th>
                                <th style="width:120px;">NAMA PELATIHAN</th>
                                <th>URAIAN</th>
                                <th style="width:90px;">TAHUN</th>
                                <th style="width:100px;">STATUS</th>
                                <th style="width:80px;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Pelatihan</td>
                                <td>Pelatihan Sistem Informasi Peradilan</td>
                                <td>2023</td>
                                <td><span class="badge-mdp done">Selesai</span></td>
                                <td class="aksi" style="white-space:nowrap;"><i class="bi bi-eye" title="Lihat"></i><i class="bi bi-pencil" title="Ubah"></i><i class="bi bi-trash" title="Hapus"></i></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mdp-edoc-group">
                <div class="mdp-edoc-group-head"><i class="bi bi-images"></i> EDOC</div>
                <div class="mdp-edoc-grid">
                    <div class="mdp-photo-tile" data-edoc="Foto Profil" onclick="bukaEdoc(this)">
                        <div class="mpt-media mpt-yellow">ND</div>
                        <div class="mpt-label">Foto Profil</div>
                    </div>
                    <div class="mdp-photo-tile" data-edoc="Foto Formal" onclick="bukaEdoc(this)">
                        <div class="mpt-media mpt-plain">[unggah foto]</div>
                        <div class="mpt-label">Foto Formal</div>
                    </div>
                    <div class="mdp-photo-tile" data-edoc="Foto Korpri" onclick="bukaEdoc(this)">
                        <div class="mpt-media mpt-blue">ND</div>
                        <div class="mpt-label">Foto Korpri</div>
                    </div>
                    <div class="mdp-photo-tile" data-edoc="File Akta Pegawai" onclick="bukaEdoc(this)">
                        <div class="mpt-media mpt-plain"><i class="bi bi-file-earmark-pdf"></i></div>
                        <div class="mpt-label">File Akta Pegawai</div>
                    </div>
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
        'tab-pmk': 'Detail PMK',
        'tab-kgb': 'Detail KGB',
        'tab-riwayat-penghargaan': 'Detail Riwayat Penghargaan',
        'tab-riwayat-prestasi': 'Detail Riwayat Prestasi',
        'tab-riwayat-pengembangan': 'Detail Riwayat Pengembangan',
        'tab-ppn': 'Detail PPN',
        'tab-pensiun': 'Detail Pensiun'
    };
    var id = target.replace('#','');
    setCrumbDetail(labels[id] || '');
    if(id === 'tab-biodata'){ showBiodataPhotos(); }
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
    if(id === 'tab-jabatan'){
        var jview = document.getElementById('jabatan-view');
        var jdetail = document.getElementById('jabatan-detail');
        if(jview && jdetail){ jview.classList.remove('d-none'); jdetail.classList.add('d-none'); }
    }
    if(id === 'tab-pmk'){ showDetailPanel('pmk', true); }
    if(id === 'tab-kgb'){ showDetailPanel('kgb', true); }
    if(id === 'tab-riwayat-penghargaan'){ showRiwayatPenghargaanList(true); }
    if(id === 'tab-riwayat-prestasi'){ showRiwayatPrestasiList(true); }
    if(id === 'tab-riwayat-pengembangan'){ showRiwayatPengembanganList(true); }
    if(id === 'tab-ppn'){ showDetailPanel('ppn', true); }
    if(id === 'tab-pensiun'){ showDetailPanel('pensiun', true); }
    window.scrollTo({top: 0, behavior:'smooth'});
}

function showDetailPanel(slug, silent){
    var tab = document.getElementById('tab-' + slug);
    if(!tab) return;
    if(!silent) setCrumbDetail((tab.querySelector('.mdp-title') ? tab.querySelector('.mdp-title').innerText.trim() : 'Detail'));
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

function showAlamatForm(){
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

function showAlamatList(silent){
    var list = document.getElementById('alamat-list');
    var form = document.getElementById('alamat-form');
    var det = document.getElementById('alamat-detail');
    if(list) list.classList.remove('d-none');
    if(form) form.classList.add('d-none');
    if(det) det.classList.add('d-none');
    if(!silent) setCrumbDetail('Daftar Alamat');
}

function simpanAlamat(){
    var form = document.getElementById('alamat-form');
    if(isEditForm(form)){
        applyEditFormToRow(form);
        resetEditForm(form);
        showAlamatList();
        showAlert('Perubahan daftar alamat berhasil disimpan.');
    } else {
        showAlamatList();
        showAlert('Daftar alamat baru berhasil disimpan.');
    }
}

function showKartuForm(){
    var list = document.getElementById('kartu-list');
    var form = document.getElementById('kartu-form');
    if(list) list.classList.add('d-none');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Kartu</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">Tambah Kartu</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function showKartuList(silent){
    var list = document.getElementById('kartu-list');
    var form = document.getElementById('kartu-form');
    if(list) list.classList.remove('d-none');
    if(form) form.classList.add('d-none');
    if(!silent) setCrumbDetail('Kartu');
}

function simpanKartu(){
    var form = document.getElementById('kartu-form');
    if(isEditForm(form)){
        applyEditFormToRow(form);
        resetEditForm(form);
        showKartuList();
        showAlert('Perubahan kartu berhasil disimpan.');
    } else {
        showKartuList();
        showAlert('Kartu baru berhasil disimpan.');
    }
}

function showPasanganForm(){
    var list = document.getElementById('pasangan-list');
    var form = document.getElementById('pasangan-form');
    if(list) list.classList.add('d-none');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Pasangan</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">Tambah Pasangan</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function showPasanganList(silent){
    var list = document.getElementById('pasangan-list');
    var form = document.getElementById('pasangan-form');
    if(list) list.classList.remove('d-none');
    if(form) form.classList.add('d-none');
    if(!silent) setCrumbDetail('Pasangan');
}

function simpanPasangan(){
    var form = document.getElementById('pasangan-form');
    if(isEditForm(form)){
        applyEditFormToRow(form);
        resetEditForm(form);
        showPasanganList();
        showAlert('Perubahan pasangan berhasil disimpan.');
    } else {
        showPasanganList();
        showAlert('Pasangan baru berhasil disimpan.');
    }
}

function showAnakForm(){
    var list = document.getElementById('anak-list');
    var form = document.getElementById('anak-form');
    if(list) list.classList.add('d-none');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Anak</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">Tambah Anak</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function showAnakList(silent){
    var list = document.getElementById('anak-list');
    var form = document.getElementById('anak-form');
    if(list) list.classList.remove('d-none');
    if(form) form.classList.add('d-none');
    if(!silent) setCrumbDetail('Anak');
}

function simpanAnak(){
    var form = document.getElementById('anak-form');
    if(isEditForm(form)){
        applyEditFormToRow(form);
        resetEditForm(form);
        showAnakList();
        showAlert('Perubahan data anak berhasil disimpan.');
    } else {
        showAnakList();
        showAlert('Anak baru berhasil disimpan.');
    }
}

function showOrtuForm(){
    var list = document.getElementById('ortu-list');
    var form = document.getElementById('ortu-form');
    if(list) list.classList.add('d-none');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Orang Tua</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">Tambah Orang Tua</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function showOrtuList(silent){
    var list = document.getElementById('ortu-list');
    var form = document.getElementById('ortu-form');
    if(list) list.classList.remove('d-none');
    if(form) form.classList.add('d-none');
    if(!silent) setCrumbDetail('Orang Tua');
}

function simpanOrtu(){
    var form = document.getElementById('ortu-form');
    if(isEditForm(form)){
        applyEditFormToRow(form);
        resetEditForm(form);
        showOrtuList();
        showAlert('Perubahan data orang tua berhasil disimpan.');
    } else {
        showOrtuList();
        showAlert('Orang tua baru berhasil disimpan.');
    }
}

function showSaudaraList(silent){
    var list = document.getElementById('saudara-list');
    var form = document.getElementById('saudara-form');
    if(list) list.classList.remove('d-none');
    if(form) form.classList.add('d-none');
    if(!silent) setCrumbDetail('Daftar Saudara');
}

function showSaudaraForm(){
    var list = document.getElementById('saudara-list');
    var form = document.getElementById('saudara-form');
    if(list) list.classList.add('d-none');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Daftar Saudara</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">Tambah Daftar Saudara</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function simpanSaudara(){
    var form = document.getElementById('saudara-form');
    if(isEditForm(form)){
        applyEditFormToRow(form);
        resetEditForm(form);
        showSaudaraList();
        showAlert('Perubahan daftar saudara berhasil disimpan.');
    } else {
        showSaudaraList();
        showAlert('Saudara baru berhasil disimpan.');
    }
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

function showPerubahanNamaList(silent){
    var list = document.getElementById('perubahan-nama-list');
    var form = document.getElementById('perubahan-nama-form');
    if(list) list.classList.remove('d-none');
    if(form) form.classList.add('d-none');
    if(!silent) setCrumbDetail('Riwayat Perubahan Nama');
}

function showPerubahanNamaForm(){
    var list = document.getElementById('perubahan-nama-list');
    var form = document.getElementById('perubahan-nama-form');
    if(list) list.classList.add('d-none');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Perubahan Nama</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">Tambah Perubahan Nama</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function simpanPerubahanNama(){
    var form = document.getElementById('perubahan-nama-form');
    if(isEditForm(form)){
        applyEditFormToRow(form);
        resetEditForm(form);
        showPerubahanNamaList();
        showAlert('Perubahan nama berhasil disimpan.');
    } else {
        showPerubahanNamaList();
        showAlert('Perubahan nama baru berhasil disimpan.');
    }
}

function showRiwayatPenghargaanList(silent){
    var list = document.getElementById('riwayat-penghargaan-list');
    var form = document.getElementById('riwayat-penghargaan-form');
    if(list) list.classList.remove('d-none');
    if(form) form.classList.add('d-none');
    if(!silent) setCrumbDetail('Riwayat Penghargaan');
}

function showRiwayatPenghargaanForm(){
    var list = document.getElementById('riwayat-penghargaan-list');
    var form = document.getElementById('riwayat-penghargaan-form');
    if(list) list.classList.add('d-none');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Riwayat Penghargaan</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">Tambah Riwayat Penghargaan</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function simpanRiwayatPenghargaan(){
    var form = document.getElementById('riwayat-penghargaan-form');
    if(isEditForm(form)){
        applyEditFormToRow(form);
        resetEditForm(form);
        showRiwayatPenghargaanList();
        showAlert('Perubahan riwayat penghargaan berhasil disimpan.');
    } else {
        showRiwayatPenghargaanList();
        showAlert('Riwayat penghargaan baru berhasil disimpan.');
    }
}

function showRiwayatPrestasiList(silent){
    var list = document.getElementById('riwayat-prestasi-list');
    var form = document.getElementById('riwayat-prestasi-form');
    if(list) list.classList.remove('d-none');
    if(form) form.classList.add('d-none');
    if(!silent) setCrumbDetail('Riwayat Prestasi');
}

function showRiwayatPrestasiForm(){
    var list = document.getElementById('riwayat-prestasi-list');
    var form = document.getElementById('riwayat-prestasi-form');
    if(list) list.classList.add('d-none');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Riwayat Prestasi</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">Tambah Riwayat Prestasi</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function simpanRiwayatPrestasi(){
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

function showRiwayatPengembanganList(silent){
    var panel = document.getElementById('tab-riwayat-pengembangan');
    if(panel) panel.classList.remove('d-none');
    if(!silent) setCrumbDetail('Detail Riwayat Pengembangan');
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

function showCpnsList(silent){
    ['cpns-view','cpns-edit','cpns-form'].forEach(function(id){
        var el = document.getElementById(id);
        if(el) el.classList.add('d-none');
    });
    var list = document.getElementById('cpns-list');
    if(list) list.classList.remove('d-none');
    if(!silent) setCrumbDetail('Riwayat CPNS');
}

function showCpnsView(idx){
    ['cpns-list','cpns-edit','cpns-form'].forEach(function(id){
        var el = document.getElementById(id);
        if(el) el.classList.add('d-none');
    });
    var view = document.getElementById('cpns-view');
    if(view) view.classList.remove('d-none');
    setCrumbDetail('Detail CPNS');
}

function showCpnsEdit(idx){
    ['cpns-list','cpns-view','cpns-form'].forEach(function(id){
        var el = document.getElementById(id);
        if(el) el.classList.add('d-none');
    });
    var edit = document.getElementById('cpns-edit');
    if(edit) edit.classList.remove('d-none');
    setCrumbDetail('Detail CPNS');
}

function showCpnsForm(){
    ['cpns-list','cpns-view','cpns-edit'].forEach(function(id){
        var el = document.getElementById(id);
        if(el) el.classList.add('d-none');
    });
    var form = document.getElementById('cpns-form');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = '<span class="cg-seg">CPNS</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">Tambah CPNS</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function simpanCpns(){
    var form = document.getElementById('cpns-form');
    var ok = true;
    form.querySelectorAll('.cpns-field[required]').forEach(function(f){
        var field = f.closest('.af-field');
        if(!f.value){
            field.classList.add('invalid-field');
            ok = false;
        } else {
            field.classList.remove('invalid-field');
        }
    });
    if(!ok) return;
    showCpnsList();
    showAlert('CPNS baru berhasil disimpan.');
}

function simpanCpnsEdit(){
    showCpnsView(0);
    showAlert('Perubahan CPNS berhasil disimpan.');
}

function showPnsList(silent){
    ['pns-view','pns-edit','pns-form'].forEach(function(id){
        var el = document.getElementById(id);
        if(el) el.classList.add('d-none');
    });
    var list = document.getElementById('pns-list');
    if(list) list.classList.remove('d-none');
    if(!silent) setCrumbDetail('Riwayat PNS');
}

function showPnsView(idx){
    ['pns-list','pns-edit','pns-form'].forEach(function(id){
        var el = document.getElementById(id);
        if(el) el.classList.add('d-none');
    });
    var view = document.getElementById('pns-view');
    if(view) view.classList.remove('d-none');
    setCrumbDetail('Detail PNS');
}

function showPnsEdit(idx){
    ['pns-list','pns-view','pns-form'].forEach(function(id){
        var el = document.getElementById(id);
        if(el) el.classList.add('d-none');
    });
    var edit = document.getElementById('pns-edit');
    if(edit) edit.classList.remove('d-none');
    setCrumbDetail('Detail PNS');
}

function showPnsForm(){
    ['pns-list','pns-view','pns-edit'].forEach(function(id){
        var el = document.getElementById(id);
        if(el) el.classList.add('d-none');
    });
    var form = document.getElementById('pns-form');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = '<span class="cg-seg">PNS</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">Tambah PNS</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function simpanPns(){
    var form = document.getElementById('pns-form');
    var ok = true;
    form.querySelectorAll('.pns-field[required]').forEach(function(f){
        var field = f.closest('.af-field');
        if(!f.value){
            field.classList.add('invalid-field');
            ok = false;
        } else {
            field.classList.remove('invalid-field');
        }
    });
    if(!ok) return;
    showPnsList();
    showAlert('PNS baru berhasil disimpan.');
}

function simpanPnsEdit(){
    showPnsView(0);
    showAlert('Perubahan PNS berhasil disimpan.');
}

function showPangkatList(silent){
    ['pangkat-edit','pangkat-form'].forEach(function(id){
        var el = document.getElementById(id);
        if(el) el.classList.add('d-none');
    });
    var list = document.getElementById('pangkat-list');
    if(list) list.classList.remove('d-none');
    if(!silent) setCrumbDetail('Detail Pangkat');
}

function showPangkatEdit(idx){
    ['pangkat-list','pangkat-form'].forEach(function(id){
        var el = document.getElementById(id);
        if(el) el.classList.add('d-none');
    });
    var edit = document.getElementById('pangkat-edit');
    if(edit) edit.classList.remove('d-none');
    var crumb = document.getElementById('crumb-detail');
    if(crumb) crumb.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Riwayat Pangkat</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">Ubah Riwayat Pangkat</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function simpanPangkatEdit(){
    showPangkatList();
    showAlert('Perubahan Riwayat Pangkat berhasil disimpan.');
}

function showPangkatForm(){
    ['pangkat-list','pangkat-edit'].forEach(function(id){
        var el = document.getElementById(id);
        if(el) el.classList.add('d-none');
    });
    var form = document.getElementById('pangkat-form');
    if(form) form.classList.remove('d-none');
    var crumb = document.getElementById('crumb-detail');
    if(crumb) crumb.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Riwayat Pangkat</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">Tambah Riwayat Pangkat</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function simpanPangkat(){
    var form = document.getElementById('pangkat-form');
    var ok = true;
    form.querySelectorAll('.pangkat-field[required]').forEach(function(f){
        if(!f.value){
            f.closest('.af-field').classList.add('invalid-field');
            ok = false;
        } else {
            f.closest('.af-field').classList.remove('invalid-field');
        }
    });
    if(!ok) return;
    form.querySelectorAll('.pangkat-field').forEach(function(f){
        if(f.tagName === 'SELECT') f.selectedIndex = 0;
        else f.value = '';
    });
    showPangkatList();
    showAlert('Riwayat Pangkat baru berhasil disimpan.');
}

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

function showPerubahanNipList(silent){
    var list = document.getElementById('perubahan-nip-list');
    var form = document.getElementById('perubahan-nip-form');
    if(list) list.classList.remove('d-none');
    if(form) form.classList.add('d-none');
    if(!silent) setCrumbDetail('Riwayat Perubahan NIP');
}

function showPerubahanNipForm(){
    var list = document.getElementById('perubahan-nip-list');
    var form = document.getElementById('perubahan-nip-form');
    if(list) list.classList.add('d-none');
    if(form) form.classList.remove('d-none');
    var el = document.getElementById('crumb-detail');
    if(el) el.innerHTML = ' &nbsp;&gt;&gt;&nbsp; <span class="cg-seg">Riwayat Perubahan NIP</span> &nbsp;&gt;&gt;&nbsp; <span class="cg-seg-strong">Tambah Riwayat Perubahan NIP</span>';
    window.scrollTo({top: 0, behavior:'smooth'});
}

function simpanPerubahanNIP(){
    var sel = document.getElementById('form-jenis-nip');
    var oldErr = document.getElementById('form-jenis-nip-error');
    if(oldErr) oldErr.remove();
    if(sel && sel.value === ''){
        sel.classList.add('invalid');
        var err = document.createElement('div');
        err.className = 'ferror-red';
        err.id = 'form-jenis-nip-error';
        err.textContent = 'Jenis NIP tidak boleh kosong.';
        sel.after(err);
        sel.focus();
        return;
    }
    if(sel) sel.classList.remove('invalid');
    showPerubahanNipList();
    showAlert('Riwayat Perubahan NIP berhasil disimpan.');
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
        '<script>window.onload = function(){ setTimeout(function(){ window.print(); }, 200); };<\/script>' +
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
    showRiwayatPengembanganList(true);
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
        var open = document.querySelector('.module-view:not(.d-none)');
        if(open){ closeModuleView(e); }
    });
}

// Show sub-view when a module-item is clicked (single-page toggle)
document.querySelectorAll('.module-item').forEach(function(item){
    item.addEventListener('click', function(e){
        var target = this.getAttribute('href');
        var panel = document.querySelector(target);
        if(panel){
            e.preventDefault();
            openModuleView(target);
            // Update hash without scroll
            history.pushState(null, '', target);
        }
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
handleHash();
// Listen for hash changes (back/forward, direct links)
window.addEventListener('hashchange', handleHash);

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
</script>
@endpush
@endsection
