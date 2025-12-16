@extends('preregistrasi::layouts.master')

@section('page-title')
Penerimaan Mahasiswa Baru USK <?php echo date("Y"); ?>
@endsection

@section('content')
<script src="{{ url('assets/ajax/preregistrasi.js') }}"></script>
<div class="d-flex flex-column flex-root" id="kt_app_root">
			<!--begin::Page bg image-->
			<style>body { background-image: url('{{url("assets/metronic8/demo1/assets/media/auth/bg4.jpg")}}'); } [data-bs-theme="dark"] body { background-image: url('{{url("assets/media/auth/bg4-dark.jpg")}}'); }</style>
			<!--end::Page bg image-->
			<!--begin::Authentication - Sign-in -->
			<div class="d-flex flex-column flex-column-fluid flex-lg-row">
				<!--begin::Aside-->
				<div class="d-flex flex-top w-lg-40 px-10" style="padding-top:25%!important">
					<!--begin::Aside-->
					<div class="d-flex flex-top flex-lg-start flex-column">
						<!--begin::Logo-->
						<a href="index.html" class="mb-1">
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
				<!--begin::Aside-->
				<!--begin::Body-->
				<div class="d-flex flex-column-fluid flex-lg-row-auto justify-content-center justify-content-lg-end p-12 p-lg-20">
					<!--begin::Card-->
					<div class="bg-body d-flex flex-column align-items-stretch flex-center rounded-4 w-md-600px p-20">
						<!--begin::Wrapper-->
						<div class="d-flex flex-center flex-column flex-column-fluid px-lg-10 pb-5 pb-lg-20" style="align-items:normal!important">
							<!--begin::Form-->
							<h3 class="text-gray-900 fw-bolder mb-3">Cetak Formulir Pembelian ID Bayar Dan PIN</h3>
								@if ($datasiswa)
									<ol class="list-group mb-3">
										<li class="list-group-item d-flex justify-content-between align-items-start">
											<div class="ms-2 me-auto">
											<div class="fw-bold">Nama Jalur Penerimaan</div>
											{{$periode->nama_jalur_penerimaan}}
											</div>
										</li>
										<li class="list-group-item d-flex justify-content-between align-items-start">
											<div class="ms-2 me-auto">
											<div class="fw-bold">Periode Pendaftaran</div>
											<?php
												echo "Mulai ".date_format(date_create($periode->tgl_mulai_reg),"d-m-Y H:i:s")." s/d ".date_format(date_create($periode->tgl_akhir_reg),"d-m-Y H:i:s");
											?>
											</div>
										</li>
										{{-- <li class="list-group-item d-flex justify-content-between align-items-start">
											<div class="ms-2 me-auto">
											<div class="fw-bold">Fakultas</div>
											{{$nama_fakultas}}
											</div>
										</li> --}}
										<li class="list-group-item d-flex justify-content-between align-items-start">
											<div class="ms-2 me-auto">
											<div class="fw-bold">Pilihan Prodi Pertama</div>
											{{$nama_pil1}}
											</div>
										</li>
										<li class="list-group-item d-flex justify-content-between align-items-start">
											<div class="ms-2 me-auto">
											<div class="fw-bold">Pilihan Prodi Kedua</div>
											{{$nama_pil2}}
											</div>
										</li>
										<li class="list-group-item d-flex justify-content-between align-items-start">
											<div class="ms-2 me-auto">
											<div class="fw-bold">NIK</div>
											{{$nik}}
											</div>
										</li>
										@if($periode->id_jalur_penerimaan=="9")
											<li class="list-group-item d-flex justify-content-between align-items-start">
												<div class="ms-2 me-auto">
												<div class="fw-bold">NISN</div>
												{{$nisn}}
												</div>
											</li>
										@endif
										<li class="list-group-item d-flex justify-content-between align-items-start">
											<div class="ms-2 me-auto">
											<div class="fw-bold">Nama</div>
											{{$nama_siswa}}
											</div>
										</li>
										<li class="list-group-item d-flex justify-content-between align-items-start">
											<div class="ms-2 me-auto">
											<div class="fw-bold">Alamat Siswa</div>
											{{$alamat_siswa}}
											</div>
										</li>
										<li class="list-group-item d-flex justify-content-between align-items-start">
											<div class="ms-2 me-auto">
											<div class="fw-bold">Jenis Kelamin</div>
											{{$jenis_kelamin}}
											</div>
										</li>
										<li class="list-group-item d-flex justify-content-between align-items-start">
											<div class="ms-2 me-auto">
											<div class="fw-bold">Tanggal Lahir</div>
											{{$tanggal_lahir}}
											</div>
										</li>
										<li class="list-group-item d-flex justify-content-between align-items-start">
											<div class="ms-2 me-auto">
												<div class="fw-bold">Jumlah Pembayaran</div>
												{{$jumlah_bayar}}
											</div>
											</li>
											<li class="list-group-item d-flex justify-content-between align-items-start">
											<div class="ms-2 me-auto">
												<div class="fw-bold">ID BAYAR</div>
												{{$id_bayar}}
											</div>
											</li>
											<li class="list-group-item d-flex justify-content-between align-items-start">
											<div class="ms-2 me-auto">
												<div class="fw-bold">PIN</div>
												{{$pin}}
											</div>
											</li>
									</ol>
									<!--begin::Alert-->
										<div class="alert alert-dismissible bg-light-primary d-flex flex-column flex-sm-row p-5 mb-10">
											<!--begin::Icon-->
											
											<!--end::Icon-->

											<!--begin::Wrapper-->
											<div class="d-flex flex-column pe-0 pe-sm-2">
												<!--begin::Title-->
												
												<!--end::Title-->

												<!--begin::Content-->
												<span><p>Silahkan klik <a href="/preregistrasi/pdfCetakIDbayar/{{$regno;}}" target="_blank"><img src="{{url("assets/metronic8/demo1/assets/media/svg/files/pdf.svg")}}" class="theme-light-show" title="Cetak Formulir ID Bayar dan PIN"></a>
													untuk mencetak formulir pembelian ID Bayar dan PIN. Mohon lakukan pembayaran di bank agar ID Bayar dan PIN diaktifkan, sehingga dapat melanjutkan pengisian pendaftaran secara lengkap.</p></span>
												<!--end::Content-->
											</div>
											<!--end::Wrapper-->

											<!--begin::Close-->
											<!--end::Close-->
										</div>
										<!--end::Alert-->
									<!--end::Form-->
								@else
									<div class="alert alert-danger d-flex align-items-center" role="alert">
										<svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:"><use xlink:href="#exclamation-triangle-fill"/></svg>
										<div>
											NIK yang anda masukkan tidak terdaftar
										</div>
									</div>
								@endif

								<div class="text-gray-500 text-center fw-semibold fs-6">Lupa ID Bayar dan PIN? 
									<a href="/preregistrasi/cekIDBayar" class="link-primary">Cek ID Bayar</a></div>
								<div class="text-gray-500 text-center fw-semibold fs-6">Anda Belum Memiliki ID Bayar dan PIN? 
										<a href="/preregistrasi" class="link-primary">Daftar</a></div>
								{{-- <div class="text-gray-500 text-center fw-semibold fs-6">Sudah Memiliki  ID Bayar dan PIN? 
										<a href="/login" class="link-primary">Login</a></div> --}}

						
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
