@extends('preregistrasi::layouts.master')

@section('page-title')
	Penerimaan Mahasiswa Baru USK <?php echo date("Y"); ?>
@endsection

@section('content')
<script src="{{ url('assets/ajax/cekidbayar.js') }}"></script>
<div class="d-flex flex-column flex-root" id="kt_app_root">
			<!--begin::Page bg image-->
			<style>body { background-image: url('{{url("assets/metronic8/demo1/assets/media/auth/bg4.jpg")}}'); } [data-bs-theme="dark"] body { background-image: url('assets/media/auth/bg4-dark.jpg'); }</style>
			<!--end::Page bg image-->
			<!--begin::Authentication - Sign-in -->
			<div class="d-flex flex-column flex-column-fluid flex-lg-row">
				<!--begin::Aside-->
				<div class="d-flex flex-center w-lg-50 pt-15 pt-lg-0 px-10">
					<!--begin::Aside-->
					<div class="d-flex flex-center flex-lg-start flex-column">
						<!--begin::Logo-->
						<a href="index.html" class="mb-7">
							<img alt="Logo" src="{{url("assets/metronic8/demo1/assets/media/logos/custom-3.png")}}" />
						</a>
						<!--end::Logo-->
						<!--begin::Title-->
						<h3 class="text-white fw-normal m-0">
							Seleksi Mandiri Masuk Perguruan Tinggi Negeri Wilayah Barat Indonesia <?php echo date("Y"); ?>
						</h3>
						<!--end::Title-->
					</div>
					<!--begin::Aside-->
				</div>
				@php 
						$now= AppHelper::sedang_dibuka();
				//echo date("Y-m-d H:i:s");
			  	 @endphp
				<!--begin::Aside-->
				<!--begin::Body-->
				<div class="d-flex flex-column-fluid flex-lg-row-auto justify-content-center justify-content-lg-end p-12 p-lg-20">
					<!--begin::Card-->
					<div class="bg-body d-flex flex-column align-items-stretch flex-center rounded-4 w-md-600px p-20">
						<!--begin::Wrapper-->
						<div class="d-flex flex-center flex-column flex-column-fluid px-lg-10 pb-15 pb-lg-20">
							<!--begin::Form-->
							<form class="form w-100 flogin" novalidate="novalidate" id="kt_sign_in_form" action="#">
								<!--begin::Heading-->
								<div class="text-center mb-11">
									<!--begin::Title-->
									<h1 class="text-gray-900 fw-bolder mb-3">CEK ID BAYAR DAN PIN</h1>
									<!--end::Title-->
									<!--begin::Subtitle-->
									<div class="text-gray-500 fw-semibold fs-6">Masukkan NIK yang anda isi pada formulir preregistrasi</div>
									<!--end::Subtitle=-->
								</div>
								<!--begin::Heading-->
								<!--begin::Input group=-->
								<div class="fv-row mb-2">
									<select class="form-select form-select-solid form-select-sm" aria-label="Select example" id="jalur_penerimaan" name="jalur_penerimaan">
										<option value="" selected>Pilih Jalur Penerimaan</option>
											@if($now)
												@php $no=1;@endphp
												@foreach($now as $dt)
													<?php
														$tlg_mulai = date_format(date_create($dt->tgl_mulai_reg),"d-m-Y H:i:s");
														$tlg_akhir = date_format(date_create($dt->tgl_akhir_reg),"d-m-Y H:i:s");
													?>
													<option value="{{$dt->id;}}">
														{{$no++;}}. {{$dt->nama_jalur_penerimaan;}}</b>
													</option>
												@endforeach	
											@endif
									</select>
								</div>
								<div class="fv-row mb-2">
									<!--begin::Email-->
									<input type="text" placeholder="Nomor Induk Kependudukan" name="nik" id="nik" class="form-control form-control-sm bg-transparent nik" />
									<!--end::Email-->
								</div>
								<!--begin::Submit button-->
								<div class="d-grid mb-10">
									<button type="button"  class="btn btn-primary prosesCekIDBayar">
										<!--begin::Indicator label-->
										<span class="indicator-label">Proses</span>
										<!--end::Indicator label-->
										<!--begin::Indicator progress-->
										<span class="indicator-progress">Please wait... 
										<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
										<!--end::Indicator progress-->
									</button>
								</div>
								<!--end::Submit button-->
								<!--begin::Sign up-->
								<div class="text-gray-500 text-center fw-semibold fs-6">Anda Belum Memiliki ID Bayar dan PIN? 
								<a href="/preregistrasi" class="link-primary">Daftar</a></div>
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
@endsection
