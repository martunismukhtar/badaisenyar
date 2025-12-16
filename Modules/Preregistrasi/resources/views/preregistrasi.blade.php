@extends('preregistrasi::layouts.master')

@section('page-title')
	Penerimaan Mahasiswa Baru USK <?php echo date("Y"); ?>
@endsection

@section('content')
<script src="{{ url('assets/ajax/preregistrasidev.js') }}"></script>
<div class="d-flex flex-column flex-root" id="kt_app_root">
			<!--begin::Page bg image-->
			<style>body { background-image: url('{{url("assets/metronic8/demo1/assets/media/auth/bg4.jpg")}}'); } [data-bs-theme="dark"] body { background-image: url('assets/media/auth/bg4-dark.jpg'); }</style>
			<!--end::Page bg image-->
			<!--begin::Authentication - Sign-in -->
			<div class="d-flex flex-column flex-column-fluid flex-lg-row">
				<!--begin::Aside-->
				<div class="d-flex flex-top w-lg-40 px-10" style="padding-top:10%!important">
					<!--begin::Aside-->
					<div class="d-flex flex-top flex-lg-start flex-column">
						<!--begin::Logo-->
						<a href="index.html" class="mb-1">
							<img alt="Logo" src="{{url("assets/metronic8/demo1/assets/media/logos/custom-3.png")}}" />
						</a>
						<!--end::Logo-->
						<!--begin::Title-->
						<h3 class="text-white fw-normal m-2">
							Penerimaan Mahasiswa Baru (PMB) Universitas Syiah Kuala <?php echo date("Y"); ?></h3>

							<div class="card" style="width: 38rem;">
								<div class="card-body">
								  <h5 class="card-title">PENGUMUMAN (
									@php 
									date_default_timezone_set("Asia/Jakarta");
									echo date("d-m-Y H:i:s") @endphp)
								</h5> 
								  <p class="card-text"><b>Jadwal pendaftaran sedang dibuka</b></p>
								  @php 
									 $now= AppHelper::sedang_dibuka();
									 $next= AppHelper::akan_dibuka();
									 //echo date("Y-m-d H:i:s");
									@endphp
									@if($now)
										@php $no=1;@endphp
										@foreach($now as $dt)
											<?php
												$tlg_mulai = date_format(date_create($dt->tgl_mulai_reg),"d-m-Y H:i:s");
												$tlg_akhir = date_format(date_create($dt->tgl_akhir_reg),"d-m-Y H:i:s");
											?>
											<ul class="list-group list-group-flush">
												<li class="list-group-item"> 
													{{$no++;}}. {{$dt->nama_jalur_penerimaan;}} 
													<b>{{$tlg_mulai}} 
													s/d {{$tlg_akhir}}</b></li>
										 	 </ul>
										@endforeach
									 @else
											<ul class="list-group list-group-flush">
												<li class="list-group-item">Tidak ada jadwal sedang di buka</li>
											</ul>
									@endif
								  <p class="card-text"><b>Jadwal pendaftaran akan dibuka</b></p>
								  @if($next)
										@php $no=1;@endphp
										@foreach($next as $dt)
											<?php
												$tlg_mulai = date_format(date_create($dt->tgl_mulai_reg),"d-m-Y H:i:s");
												$tlg_akhir = date_format(date_create($dt->tgl_akhir_reg),"d-m-Y H:i:s");
											?>
											<ul class="list-group list-group-flush">
												<li class="list-group-item"> 
													{{$no++;}}. {{$dt->nama_jalur_penerimaan;}} 
													<b>{{$tlg_mulai}} 
													s/d {{$tlg_akhir}}</b></li>
										 	 </ul>
										@endforeach
									@else
											<ul class="list-group list-group-flush">
												<li class="list-group-item">Tidak ada jadwal akan di buka</li>
											</ul>
									@endif
									<p class="card-text"><b>Klik <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#kt_modal_scrollable_2">
										INFO
									</button> untuk informasi tata cara pembayaran pendaftaran USK</b></p>
								</div>
							  </div>
						<!--end::Title-->
					</div>
					<!--begin::Aside-->
				</div>
				<!--begin::Aside-->
				<!--begin::Body-->
				<div class="d-flex flex-column-fluid flex-lg-row-auto justify-content-center justify-content-lg-end p-12 p-lg-20">
					<!--begin::Card-->
					<div class="bg-body d-flex flex-column align-items-stretch flex-center rounded-4 w-md-600px p-20">
						<!--begin::Wrapper-->
						<div class="d-flex flex-center flex-column flex-column-fluid px-lg-10 pb-15 pb-lg-20">
							<!--begin::Form-->
							<form class="form w-100 flogin" novalidate="novalidate" id="kt_sign_in_form" action="#" enctype="multipart/form-data">
								<!--begin::Heading-->
								<div class="text-center mb-11">
									<!--begin::Title-->
									<h1 class="text-gray-900 fw-bolder mb-3">Formulir Pendaftaran USK
										

									</h1>
									<!--end::Title-->
									<!--begin::Subtitle-->
									<div class="text-gray-500 fw-semibold fs-6">Mohon Isi Data Dengan Benar</div>
									<!--end::Subtitle=-->
								</div>
								<!--begin::Heading-->
								<!--begin::Input group=-->
								{{-- <div class="fv-row mb-3">
									<!--begin::Password-->
									<label for="exampleFormControlFile1">File KTP</label>
									<input type="file" class="form-control-file" id="file" name="file">
									<!--end::Password-->
								</div> --}}
								<div class="fv-row mb-3">
									<!--begin::Password-->
									<select class="form-select form-select-solid form-select-sm" aria-label="Select example" id="jalur_penerimaan" name="jalur_penerimaan">
										<option value="" selected>Pilih Jalur Penerimaan</option>
											@if($now)
												@php $no=1;@endphp
												@foreach($now as $dt)
													<?php
														$tlg_mulai = date_format(date_create($dt->tgl_mulai_reg),"d-m-Y H:i:s");
														$tlg_akhir = date_format(date_create($dt->tgl_akhir_reg),"d-m-Y H:i:s");
													?>
													<option value="{{$dt->id;}}" data-semester="{{$dt->semester;}}" data-idjalur="{{$dt->id_jalur_penerimaan;}}">
														{{$no++;}}. {{$dt->nama_jalur_penerimaan;}}</b>
													</option>
												@endforeach	
											@endif
									</select>
								</div>
									<!--end::Password-->
								{{-- </div>
								<div class="fv-row mb-3">
									<!--begin::Password-->
									<select class="form-select form-select-solid form-select-sm" aria-label="Select example" id="fakultas" name="fakultas">
										<option value="" selected>Pilih Fakultas</option>
										@php
											// echo AppHelper::get_jenis_kelamin("");
											@endphp
									</select>
									<!--end::Password-->
								</div> --}}
								<div class="fv-row mb-3">
									<!--begin::Password-->
									<select class="form-select form-select-solid form-select-sm" aria-label="Select example" id="prodi_a" name="prodi_a">
										<option value="" selected>Prodi Pilihan 1</option>
										@php
											// echo AppHelper::get_jenis_kelamin("");
											@endphp
									</select>
									<!--end::Password-->
								</div>
								<div class="fv-row mb-3">
									<!--begin::Password-->
									<select class="form-select form-select-solid form-select-sm" aria-label="Select example" id="prodi_b" name="prodi_b">
										<option value="" selected>Prodi Pilihan 2</option>
										@php
											// echo AppHelper::get_jenis_kelamin("");
											@endphp
									</select>
									<!--end::Password-->
								</div>
								<div class="fv-row mb-3">
									<!--begin::Password-->
									<input type="text" placeholder="Nomor Induk kependudukan" name="nik" id="nik" autocomplete="off" class="form-control form-control-sm bg-transparent" maxlength="16" onkeypress="return checkIt(event);"/>
									<!--end::Password-->
								</div>
								<div class="fv-row mb-3">
									<!--begin::Password-->
									<input type="text" placeholder="Konfirmasi Nomor Induk kependudukan" name="konfirmasi_nik" id="konfirmasi_nik" autocomplete="off" class="form-control form-control-sm bg-transparent" maxlength="16" onkeypress="return checkIt(event);" />
									<!--end::Password-->
								</div>
								<div class="fv-row mb-3">
									<!--begin::Password-->
									<input type="text" placeholder="Nama peserta sesuai dengan ijazah" name="nama_siswa" id="nama_siswa" autocomplete="off" class="form-control form-control-sm bg-transparent"  maxlength="50"/>
									<!--end::Password-->
								</div>
								<div class="fv-row mb-3">
									<!--begin::Password-->
									<input type="text" placeholder="Nomor Induk Siswa Nasional (NISN)" name="nisn" id="nisn" maxlength="10" autocomplete="off" class="form-control form-control-sm bg-transparent"  maxlength="10" onkeypress="return checkIt(event);"/>
									<i><code>Wajib diisi dengan benar</code></i>
									<!--end::Password-->
								</div>
								<div class="fv-row mb-3">
									<!--begin::Password-->
									<input type="text" placeholder="Alamat (Sesuai KTP)" name="alamat_siswa" id="alamat_siswa" maxlength="100" autocomplete="off" class="form-control form-control-sm bg-transparent"/>
									<i><code>Maksimum 50 karakter dengan spasi</code></i>
									<!--end::Password-->
								</div>
								<div class="fv-row mb-3">
									<!--begin::Password-->
									<select class="form-select form-select-solid form-select-sm" aria-label="Select example" id="propinsi_siswa" name="propinsi_siswa">
										<option value="" selected>Propinsi Tinggal (Sesuai KTP)</option>
										@php
											echo AppHelper::get_select_propinsi("");
										@endphp
									</select>
									<!--end::Password-->
								</div>
								<div class="fv-row mb-3">
									<!--begin::Password-->
									<select class="form-select form-select-solid form-select-sm" aria-label="Select example" id="kabkota_siswa" name="kabkota_siswa">
										<option value="" selected>Kabupaten Tinggal (Sesuai KTP)</option>
									</select>
									<!--end::Password-->
								</div>
								<div class="fv-row mb-3">
									<!--begin::Password-->
									<input type="text" placeholder="Kode Pos" id="kodepos" name="kodepos" value="" maxlength="5" onkeypress="return checkIt(event);" autocomplete="off" class="form-control form-control-sm bg-transparent"/>
									<!--end::Password-->
								</div>
								<div class="fv-row mb-3">
									<!--begin::Password-->
									<input type="text" placeholder="Telepon (HP WA)" id="telp_siswa" name="telp_siswa" value="" maxlength="15" onkeypress="return checkIt(event);" autocomplete="off" class="form-control form-control-sm bg-transparent"/>
									<!--end::Password-->
								</div>
								<div class="fv-row mb-3">
									<!--begin::Password-->
									<input type="text" placeholder="Email" id="email" name="email" autocomplete="off" class="form-control form-control-sm bg-transparent"  maxlength="50"/>
									<!--end::Password-->
								</div>
								<div class="fv-row mb-3">
									<!--begin::Password-->
									<select class="form-select form-select-solid form-select-sm" aria-label="Select example" id="propinsi_lahir" name="propinsi_lahir">
										<option value="" selected>Propinsi Tempat Lahir 
											@php
											echo AppHelper::get_select_propinsi("");
											@endphp
										</option>
										
									</select>
									<!--end::Password-->
								</div>
								<div class="fv-row mb-3">
									<!--begin::Password-->
									<select class="form-select form-select-solid form-select-sm" aria-label="Select example" id="kabkota_lahir" name="kabkota_lahir">
										<option value="" selected>Kabupaten Tempat Lahir 
											{{-- {{ 
											AppHelper::name_app(); 
											}} --}}
											</option>
									</select>
									<!--end::Password-->
								</div>
								<div class="fv-row mb-3">
									<!--begin::Password-->
									<input type="date" placeholder="dd-mm-yyyy" id="datepicker" name="tanggal_lahir" min="2002-01-01" max="2008-12-31" autocomplete="off" class="form-control form-control-sm bg-transparent" onkeypress="return false"/>
									<i><code>Klik icon kalender untuk mengisi tanggal lahir</code></i>
									<!--end::Password-->
								</div>
								<div class="fv-row mb-3">
									<!--begin::Password-->
									<select class="form-select form-select-solid form-select-sm" aria-label="Select example" id="jenis_kelamin" name="jenis_kelamin">
										<option value="" selected>Jenis Kelamin</option>
										@php
											echo AppHelper::get_jenis_kelamin("");
											@endphp
									</select>
									<!--end::Password-->
								</div>
								
								<!--end::Input group=-->
								<!--begin::Submit button-->
								<div class="d-grid mb-10">
									<button type="button"  class="btn btn-primary prosesdaftar">
										<!--begin::Indicator label-->
										<span class="indicator-label">Daftar</span>
										<!--end::Indicator label-->
										<!--begin::Indicator progress-->
										<span class="indicator-progress">Please wait... 
										<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
										<!--end::Indicator progress-->
									</button>
								</div>
								<!--end::Submit button-->
								<!--begin::Sign up-->
								{{-- <div class="text-gray-500 text-center fw-semibold fs-6">Sudah Memiliki ID Bayar dan PIN? 
								<a href="/" class="link-primary">LOGIN</a></div> --}}
								<div class="text-gray-500 text-center fw-semibold fs-6">Lupa ID Bayar dan PIN? 
									<a href="/preregistrasi/cekIDBayar" class="link-primary">Cek ID Bayar</a></div>
								
								<div class="text-gray-500 text-center fw-semibold fs-6">Butuh informasi id bayar berhasil melakukan pembayaran di bank? 
										<a href="/preregistrasi/cekSudahBayar" class="link-primary">Cek Pembayaran ID Bayar</a></div>
								<!--end::Sign up-->
							</form>
							<!--end::Form-->
						</div>
						<!--end::Wrapper-->
					</div>
					<!--end::Card-->
				</div>
				<!--end::Body-->
			</div>
			<!--end::Authentication - Sign-in-->
		</div>
		<div class="modal fade" tabindex="-1" id="kt_modal_scrollable_2">
			<div class="modal-dialog modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">Informasi Tata Cara Pembayaran Pendaftaran USK</h5>
		
						<!--begin::Close-->
						<div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
							<i class="ki-duotone ki-cross fs-2x"><span class="path1"></span><span class="path2"></span></i>
						</div>
						<!--end::Close-->
					</div>
		
					<div class="modal-body">
						<img src="{{url("assets/logo/tata_cara.jpg")}}" class="img-fluid" alt="...">
					</div>
				</div>
			</div>
		</div>
@endsection
