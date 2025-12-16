@extends('layouts.master')

@section('content')

<script src="{{ url('assets/ajax/registrasi.js') }}"></script>
	<!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack">
                <!--begin::Page title-->
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <!--begin::Title-->
                    <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">Formulir Biodata</h1>
                    <!--end::Title-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="index.html" class="text-muted text-hover-primary">Registrasi</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-500 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">Pengisian Formulir Biodata</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
            </div>
            <!--end::Toolbar container-->
        </div>
        <!--end::Toolbar-->
    </div>
    <!--end::Content wrapper-->
    	<!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                <!--begin::About card-->
                <div class="card">
                    <!--begin::Body-->
                    <div class="card-body p-lg-17">
                        <!--begin::About-->
                        <div class="mb-18">
                            <!--begin::Wrapper-->
                            <div class="mb-10">
                                <!--begin::Top-->
                                <div class="text-left mb-5">
                                    <div class="fs-5 text-muted fw-semibold">
                                        Mohon pengisian formulir biodata dilakukan dengan benar    
                                    </div>
                                    <!--end::Text-->
                                </div>
                                <!--end::Top-->
                                <!--end::Container-->
                            </div>
                            <!--end::Wrapper-->
                            @php
                                     if(!empty($datasiswa->pilihan1)) {
                                            $uk1 =  substr($datasiswa->pilihan1,0,3);
                                     }
                                     else {
                                            $uk1 = "";
                                     }

                                     if(!empty($datasiswa->pilihan2)) {
                                            $uk2 =  substr($datasiswa->pilihan2,0,3);
                                     }
                                     else {
                                            $uk2 = "";
                                     }

                                     if(!empty($datasiswa->pilihan3)) {
                                            $uk3 =  substr($datasiswa->pilihan3,0,3);
                                     }
                                     else {
                                            $uk3 = "";
                                     }

                                     if(!empty($datasiswa->pilihan4)) {
                                            $uk4 =  substr($datasiswa->pilihan4,0,3);
                                     }
                                     else {
                                            $uk4 = "";
                                     }
                            @endphp
                    
                            <form id="form1">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <h5 class="subtitle mb5">INFORMASI DATA DIRI</h5>
                                    </div>   
                                 </div>
                                <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Nomor Induk Kependudukan (NIK)</label>
                                        <div class="col-sm-8">
                                                <input type="text" class="form-control form-control-sm" value="{{$datasiswa->nik}}" id="nik" name="nik" maxlength="16" onkeypress="return checkIt(event);" readonly>
                                        </div>
                                  </div>
                                  <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Nama peserta sesuai dengan ijazah</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control form-control-sm" value="{{$datasiswa->nama_siswa}}" id="nama_siswa" name="nama_siswa" maxlength="50" readonly>
                                            <input type="hidden" class="form-control form-control-sm" value="{{$datasiswa->no_register}}" id="no_register" name="no_register">    
                                        </div>
                                  </div>
                                  <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Nomor Induk Siswa Nasional (NISN)</label>
                                        <div class="col-sm-4">
                                            <input type="text" class="form-control form-control-sm" id="nisn" name="nisn" value="{{$datasiswa->nisn}}" 
                                            maxlength="10" onkeypress="return checkIt(event);" readonly>
                                        </div>
                                        <div class="col-sm-4" style="padding-top:12px !important">
                                            <i><code>Wajib diisi dengan benar</code></i>
                                            </div>
                                   </div>
                                   <div class="row mb-1">
                                            <label class="col-sm-4 col-form-label">Alamat tetap</label>
                                            <div class="col-sm-4">
                                                <input type="text" class="form-control form-control-sm" id="alamat_siswa" name="alamat_siswa" value="{{$datasiswa->alamat_siswa}}" 
                                                maxlength="50">
                                            </div>
                                            <span class="col-sm-4" style="margin-top:10px;!important;">

                                                <i><code>Maksimum 50 karakter dengan spasi</code></i>
                                                </span>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Propinsi</label>
                                        <div class="col-sm-8">
                                            <select class="form-control form-control-sm" id="propinsi_siswa" name="propinsi_siswa">
                                                <option value="">Pilih</option>
                                                @php
											        echo AppHelper::get_select_propinsi($datasiswa->propinsi_siswa);
										        @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Kabupaten</label>
                                        <div class="col-sm-8">
                                            <select class="form-control form-control-sm" id="kabkota_siswa" name="kabkota_siswa">
                                                <option value="">Pilih</option>
                                                @php
                                                if(!empty($datasiswa->kabkota_siswa))
                                                {
                                                    echo AppHelper::selected_kabupaten($datasiswa->propinsi_siswa,$datasiswa->kabkota_siswa);
                                                }

                                                @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                            <label class="col-sm-4 col-form-label">Kode pos</label>
                                            <div class="col-sm-4">
                                                <input type="text" class="form-control form-control-sm" id="kodepos" name="kodepos" value="{{$datasiswa->kodepos}}" maxlength="5" onkeypress="return checkIt(event);">
                                            </div>
                                            <span class="col-sm-4" style="margin-top:10px;!important;">

                                                <i><code>Harus 5 angka</code></i>
                                            </span>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Telepon</label>
                                        <div class="col-sm-8">
                                                <input type="text" class="form-control form-control-sm" value="{{$datasiswa->telp_siswa}}" id="telp_siswa" name="telp_siswa" maxlength="18" onkeypress="return checkIt(event);">
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                            <label class="col-sm-4 col-form-label">Propinsi tempat lahir</label>
                                            <div class="col-sm-8">
                                                <select class="form-control form-control-sm" id="propinsi_lahir" name="propinsi_lahir">
                                                    <option value="">Pilih</option>
                                                    @php
											             echo AppHelper::get_select_propinsi($datasiswa->propinsi_lahir);
										            @endphp
                                                </select>
                                            </div>
                                    </div>
                                    <div class="row mb-1">
                                            <label class="col-sm-4 col-form-label">Kabupaten tempat lahir</label>
                                            <div class="col-sm-8">
                                                <select class="form-control form-control-sm" id="kabkota_lahir" name="kabkota_lahir">
                                                    <option value="">Pilih</option>
                                                    @php
                                                    if(!empty($datasiswa->kabkota_lahir))
                                                    {
                                                        echo AppHelper::selected_kabupaten($datasiswa->propinsi_lahir,$datasiswa->kabkota_lahir);
                                                    }
                                                    @endphp
                                                </select>
                                            </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Tanggal lahir</label>
                                        <div class="col-sm-4">
                                            <input type="date" class="form-control form-control-sm" id="datepicker" name="tanggal_lahir" value="{{$datasiswa->tanggal_lahir}}" min="2002-01-01" max="2008-12-31" onkeypress="return false">
                                        </div>
                                        <span class="col-sm-4" style="margin-top:10px;!important;">
                                            <i><code>Silahkan klik untuk mengisi tanggal lahir</code></i>
                                        </span>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Jenis kelamin</label>
                                        <div class="col-sm-8">
                                            <select class="form-control form-control-sm" id="jenis_kelamin" name="jenis_kelamin">
                                                <option value="">Pilih</option>
                                                @php
                                                echo AppHelper::get_jenis_kelamin($datasiswa->jenis_kelamin);
                                                @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Agama</label>
                                        <div class="col-sm-8">
                                            <select class="form-control form-control-sm" id="agama" name="agama">
                                                <option value="">Pilih</option>
                                                @php
                                                echo AppHelper::get_agama($datasiswa->agama);
                                                @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Kewarganegaraan</label>
                                        <div class="col-sm-8">
                                            <select class="form-control form-control-sm" id="warga_negara" name="warga_negara">
                                                <option value="">Pilih</option>
                                                @php
                                                echo AppHelper::get_warga_negara($datasiswa->warga_negara);
                                                @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                            <label class="col-sm-4 col-form-label">Jumlah saudara</label>
                                            <div class="col-sm-2">
                                                <select class="form-control form-control-sm" id="jumlah_adik" name="jumlah_adik">
                                                    <option value="">Pilih Jumlah Adik</option>
                                                    @php
                                                    echo AppHelper::jumlah_saudara($datasiswa->jumlah_adik);
                                                    @endphp
                                                </select>
                                            </div>
                                            <div class="col-sm-2">
                                                <select class="form-control form-control-sm" id="jumlah_kakak" name="jumlah_kakak">
                                                    <option value="">Pilih Jumlah Kakak</option>
                                                    @php
                                                    echo AppHelper::jumlah_saudara($datasiswa->jumlah_kakak);
                                                    @endphp
                                                </select>
                                            </div>
                                            <div class="col-sm-2">
                                                <i><code>Jika tidak ada, pilih angka 0</i></code>
                                            </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Nama ayah/wali</label>
                                        <div class="col-sm-8">
                                                <input type="text" class="form-control form-control-sm" id="nama_ayah" name="nama_ayah" maxlength="50" value="{{$datasiswa->nama_ayah}}">
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Nama ibu</label>
                                        <div class="col-sm-8">
                                                <input type="text" class="form-control form-control-sm" id="nama_ibu" name="nama_ibu" maxlength="50" value="{{$datasiswa->nama_ibu}}">
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Status hidup ayah/wali dan ibu</label>
                                        <div class="col-sm-4">
                                            <select class="form-control form-control-sm" id="status_hidup_ayah" name="status_hidup_ayah">
                                                <option value="">Ayah/Wali</option>
                                                @php
                                                echo AppHelper::get_status_hidup($datasiswa->status_hidup_ayah);
                                                @endphp
                                            </select>
                                        </div>
                                        <div class="col-sm-4">
                                            <select class="form-control form-control-sm" id="status_hidup_ibu" name="status_hidup_ibu">
                                                <option value="">Ibu</option>
                                                @php
                                                echo AppHelper::get_status_hidup($datasiswa->status_hidup_ibu);
                                                @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Pendidikan orang tua/wali</label>
                                        <div class="col-sm-4">
                                            <select class="form-control form-control-sm" id="pendidikan_ayah" name="pendidikan_ayah">
                                                <option value="">Ayah/wali</option>
                                                @php
                                                echo AppHelper::get_pendidikan_ortu($datasiswa->pendidikan_ayah);
                                                @endphp
                                            </select>
                                        </div>
                                        <div class="col-sm-4">
                                            <select class="form-control form-control-sm" id="pendidikan_ibu" name="pendidikan_ibu">
                                                <option value="">Ibu</option>
                                                @php
                                                echo AppHelper::get_pendidikan_ortu($datasiswa->pendidikan_ibu);
                                                @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Pekerjaan orang tua/wali</label>
                                        <div class="col-sm-4">
                                            <select class="form-control form-control-sm" id="pekerjaan_ayah" name="pekerjaan_ayah">
                                                <option value="">Ayah/wali</option>
                                                @php
                                                echo AppHelper::get_pekerjaan_ortu($datasiswa->pekerjaan_ayah);
                                                @endphp
                                            </select>
                                        </div>
                                        <div class="col-sm-4">
                                            <select class="form-control form-control-sm" id="pekerjaan_ibu" name="pekerjaan_ibu">
                                                <option value="">Ibu</option>
                                                @php
                                                echo AppHelper::get_pekerjaan_ortu($datasiswa->pekerjaan_ibu);
                                                @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Penghasilan orang tua/wali</label>
                                        <div class="col-sm-4">
                                            <select class="form-control form-control-sm" id="penghasilan_ayah" name="penghasilan_ayah">
                                                <option value="">Ayah/wali</option>
                                                @php
                                                echo AppHelper::get_penghasilan($datasiswa->penghasilan_ayah);
                                                @endphp
                                            </select>
                                        </div>
                                        <div class="col-sm-4">
                                            <select class="form-control form-control-sm" id="penghasilan_ibu" name="penghasilan_ibu">
                                                <option value="">Ibu</option>
                                                @php
                                                echo AppHelper::get_penghasilan($datasiswa->penghasilan_ibu);
                                                @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Kebutuhan fasilitas khusus</label>
                                        <div class="col-sm-4">
                                            <select class="form-control form-control-sm" id="kebutuhan_khusus" name="kebutuhan_khusus">
                                                    <option value="">Pilih</option>
                                                    @php
                                                    echo AppHelper::get_kebutuhan_khusus($datasiswa->kebutuhan_khusus);
                                                    @endphp
                                            </select>
                                        </div>
                                        <div class="col-sm-4" style="padding-top:12px !important">
                                            <i><code>Jangan dipilih jika tidak dibutuhkan</code></i>
                                            </div>
                                    </div>

                                    <div class="row">
                                            <div class="col-sm-12">
                                                <h5 class="subtitle mb5">INFORMASI SLTA</h5>
                                            </div>   
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Propinsi tempat SLTA</label>
                                        <div class="col-sm-8">
                                            <select class="form-control form-control-sm" id="propinsi_sekolah" name="propinsi_sekolah">
                                                    <option value="">Pilih</option>
                                                    @php
                                                    echo AppHelper::get_select_propinsi($datasiswa->propinsi_sekolah);
                                                    @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Kabupaten/kota tempat SLTA</label>
                                        <div class="col-sm-8">
                                            <select class="form-control form-control-sm" id="kabkota_sekolah" name="kabkota_sekolah">
                                                <option value="">Pilih</option>
                                                    @php
                                                    if(!empty($datasiswa->kabkota_sekolah))
                                                    {
                                                        echo AppHelper::selected_kabupaten($datasiswa->propinsi_sekolah,$datasiswa->kabkota_sekolah);
                                                    }
                                                @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Nama SLTA</label>
                                        <div class="col-sm-8">
                                            <select class="form-control form-control-sm" id="kd_sekolah" name="kd_sekolah">
                                                <option value="">Pilih</option>
                                                @php
                                                    echo AppHelper::get_selected_sekolah($datasiswa->kabkota_sekolah,$datasiswa->kd_sekolah);
                                                @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Jenis SLTA</label>
                                        <div class="col-sm-8">
                                            <select class="form-control form-control-sm" id="jenis_slta" name="jenis_slta">
                                                <option value="">Pilih</option>
                                                @php
                                                    echo AppHelper::jenis_slta($datasiswa->jenis_slta);
                                                @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Jurusan SLTA</label>
                                        <div class="col-sm-8">
                                            <select class="form-control form-control-sm" id="jurusan_sekolah" name="jurusan_sekolah">
                                                <option value="">Pilih</option>
                                                @php
                                                    echo AppHelper::jurusan_sekolah($datasiswa->jurusan_sekolah);
                                                 @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Tahun masuk SLTA</label>
                                        <div class="col-sm-2">
                                            <select class="form-control form-control-sm" id="tahun_masuk_sekolah" name="tahun_masuk_sekolah">
                                                <option value="">Tahun</option>
                                                @php
                                                    echo AppHelper::tahun_masuk($datasiswa->tahun_masuk_sekolah);
                                                 @endphp
                                            </select>
                                        </div>
                                        <div class="col-sm-2">
                                            <select class="form-control form-control-sm" id="kelas_masuk" name="kelas_masuk">
                                                <option value="">Kelas</option>
                                                @php
                                                     echo AppHelper::kelas($datasiswa->kelas_masuk);
                                                 @endphp
                                            </select>
                                        </div>
                                        <div class="col-sm-3">
                                            <i><code>ket(1=10,2=11,3=12)</i></code>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Tahun Lulus</label>
                                        <div class="col-sm-8">
                                            <select class="form-control form-control-sm" id="tahun_lulus_sekolah" name="tahun_lulus_sekolah">
                                                <option value="">Pilih</option>
                                                @php
                                                    echo AppHelper::tahun_lulus($datasiswa->tahun_lulus_sekolah);
                                                 @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Apakah anda lulusan paket C ?</label>
                                        <div class="col-sm-8">
                                            <select class="form-control form-control-sm" id="lulus_paket_c" name="lulus_paket_c">
                                                <option value="">Pilih</option>
                                                @php
                                                    echo AppHelper::lulus_paket_c($datasiswa->lulus_paket_c);
                                                 @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Nomor UTBK</label>
                                        <div class="col-sm-4">
                                            <input type="text" class="form-control form-control-sm" value="{{$datasiswa->nomor_ujian_sbmptn}}" id="nomor_ujian_sbmptn" name="nomor_ujian_sbmptn">
                                        </div>
                                        <span class="col-sm-4" style="margin-top:10px;!important;">
                                            <i><code>Jika tidak ada, silahkan kosongkan</code></i>
                                       </span>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Nomor pendaftaran KIP</label>
                                        <div class="col-sm-4">
                                            <input type="text" class="form-control form-control-sm" value="{{$datasiswa->nomor_pendaftaran_bidikmisi}}" id="nomor_pendaftaran_bidikmisi" name="nomor_pendaftaran_bidikmisi">
                                        </div>
                                        <span class="col-sm-4" style="margin-top:10px;!important;">
                                            <i><code>Jika tidak ada, silahkan kosongkan</code></i>
                                       </span>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label"> Nama Orang Tua/Wali Penanggung Jawab 
                                            Iuran pengembangan institusi (ISI)</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control form-control-sm" value="{{$datasiswa->penanggung_jawab_spi}}" id="penanggung_jawab_spi" name="penanggung_jawab_spi">
                                        </div>
                                    </div>

                                    
                                    

                                    <div class="row">
                                            <div class="col-sm-12">
                                                <h5 class="subtitle mb5">LOKASI UJIAN DAN PILIHAN PROGRAM STUDI</h5>
                                    </div>

                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Perguruan Tinggi Negeri lokasi ujian</label>
                                        <div class="col-sm-8">
                                            <select class="form-control form-control-sm" id="panlok_ujian" name="panlok_ujian">
                                                <option value="">Pilih</option>
                                                    @php
                                                           if(!empty($panlok_ujian))
                                                            {
                                                                echo AppHelper::ptn_lokasi_ujian_cama($datasiswa->panlok_ujian);
                                                            }
                                                            else
                                                            {
                                                                echo AppHelper::ptn_lokasi_ujian_cama("");
                                                            }
                                                @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Zona ujian</label>
                                        <div class="col-sm-8">
                                            <select class="form-control form-control-sm" id="lokasi_ujian" name="lokasi_ujian">
                                                <option value="">Pilih</option>
                                                @php
                                                if(!empty($datasiswa->lokasi_ujian) && !empty($pdatasiswa->panlok_ujian))
                                                    {
                                                        echo AppHelper::get_lokasi_selected($datasiswa->panlok_ujian,$datasiswa->lokasi_ujian);
                                                    }
                                                 @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Pilihan 1</label>
                                        <div class="col-sm-4">
                                            <input type="hidden" class="form-control input-sm" id="jenis_ps" name="jenis_ps" value="1">
                                            <select class="form-control form-control-sm" id="uk1" name="uk1">
                                                <option value="">PTN</option>
                                                @php
                                                if(!empty($uk1))
                                                 {
                                                     echo AppHelper::get_ptn_pilihan($uk1,$datasiswa->tahun_lulus_sekolah);
                                                 }
                                                @endphp
                                            </select>
                                        </div>
                                        <div class="col-sm-4">
                                            <input type="hidden" class="form-control input-sm" id="spi_pilihan1" name="spi_pilihan1" value="{{$datasiswa->spi_pilihan1}}">
                                            <select class="form-control form-control-sm" id="pilihan1" name="pilihan1">
                                                <option value="">Program Studi</option>
                                                @php
                                                    if(!empty($uk1))
                                                    {
                                                    echo AppHelper::get_pilihan_prodi($uk1,
                                                    $datasiswa->pilihan1,$datasiswa->jenis_ps,
                                                    $datasiswa->kategori_bayar,$datasiswa->syarat_slta,$datasiswa->lulus_paket_c);
                                                    }
                                                    
                                           @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Pilihan 2</label>
                                        <div class="col-sm-4">
                                            <select class="form-control form-control-sm" id="uk2" name="uk2">
                                                <option value="">PTN</option>
                                                @php
                                                    if(!empty($uk2))
                                                    {
                                                        echo AppHelper::get_ptn_pilihan(
                                                        $uk2,$datasiswa->tahun_lulus_sekolah);
                                                    }
                                                     
                                                @endphp
                                            </select>
                                        </div>
                                        <div class="col-sm-4">
                                            <input type="hidden" class="form-control input-sm" id="spi_pilihan2" name="spi_pilihan2" value="{{$datasiswa->spi_pilihan2}}">
                                            <select class="form-control form-control-sm" id="pilihan2" name="pilihan2">
                                                <option value="">Program Studi</option>
                                                @php
                                                    if(!empty($uk2))
                                                     {
                                                        echo AppHelper::get_pilihan_prodi($uk2,$datasiswa->pilihan2,$datasiswa->jenis_ps,
                                                        $datasiswa->$kategori_bayar,
                                                        $datasiswa->syarat_slta,$lulus_paket_c);
                                                     }
                                                @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Pilihan 3</label>
                                        <div class="col-sm-4">
                                            <select class="form-control form-control-sm" id="uk3" name="uk3">
                                                <option value="">PTN</option>
                                                @php
                                                if(!empty($uk3))
                                                    {
                                                        echo AppHelper::get_ptn_pilihan($uk3,
                                                        $datasiswa->tahun_lulus_sekolah);
                                                    }
                                                
                                           @endphp
                                            </select>
                                        </div>
                                        <div class="col-sm-4">
                                            <input type="hidden" class="form-control input-sm" id="spi_pilihan3" name="spi_pilihan3" value="{{$datasiswa->spi_pilihan3}}">
                                            <select class="form-control form-control-sm" id="pilihan3" name="pilihan3">
                                                <option value="">Program Studi</option>
                                                @php
                                                if(!empty($datasiswa->uk3))
                                                 {
                                                    echo AppHelper::get_pilihan_prodi($uk3,$datasiswa->pilihan3,$datasiswa->jenis_ps,
                                                    $datasiswa->kategori_bayar,
                                                    $datasiswa->syarat_slta,$datasiswa->lulus_paket_c);
                                                 }
                                            @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-sm-4 col-form-label">Pilihan 4</label>
                                        <div class="col-sm-4">
                                            <select class="form-control form-control-sm" id="uk4" name="uk4">
                                                <option value="">PTN</option>
                                                @php
                                                if(!empty($datasiswa->uk4))
                                                 {
                                                      echo AppHelper::get_ptn_pilihan($uk4,$datasiswa->tahun_lulus_sekolah);
                                                 }
                                                
                                           @endphp
                                            </select>
                                        </div>
                                        <div class="col-sm-4">
                                            <input type="hidden" class="form-control input-sm" id="spi_pilihan4" name="spi_pilihan4" value="{{$datasiswa->spi_pilihan4}}">
                                            <select class="form-control form-control-sm" id="pilihan4" name="pilihan4">
                                                <option value="">Program Studi</option>
                                                @php
                                                if(!empty($datasiswa->uk4))
                                                 {
                                                    echo AppHelper::get_pilihan_prodi($uk4,$datasiswa->pilihan4,
                                                    $datasiswa->jenis_ps,$datasiswa->kategori_bayar,
                                                    $datasiswa->syarat_slta,$datasiswa->lulus_paket_c);
                                                 }
                                            @endphp
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-sm-4">
                                            <button type="button" class="btn btn-primary btn-sm">SIMPAN</button>
                                        </div>
                                    </div>
                                </form>

                                
                        </div>
                        <!--end::About-->
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::About card-->
            </div>
            
        </div>
        <!--end::Content-->

@endsection
