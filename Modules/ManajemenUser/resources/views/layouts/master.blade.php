<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
	<!--begin::Head-->
	<head>
<base href="../../../" />
		<title>@yield('page-title')</title>
		<meta charset="utf-8" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="{{ $description ?? '' }}">
        <meta name="keywords" content="{{ $keywords ?? '' }}">
        <meta name="author" content="{{ $author ?? '' }}">
		
		{{-- <link rel="canonical" href="https://preview.keenthemes.com/metronic8" />
		<link rel="shortcut icon" href="assets/media/logos/favicon.ico" /> --}}
		<!--begin::Fonts(mandatory for all pages)-->
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
		<!--end::Fonts-->
		<!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
		<link href="{{ url('assets/metronic8/demo1/assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
		<link href="{{ url('assets/metronic8/demo1/assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
		<!--end::Global Stylesheets Bundle-->
		<script>// Frame-busting to prevent site from being loaded within a frame without permission (click-jacking) if (window.top != window.self) { window.top.location.replace(window.self.location.href); }</script>
		<script src="{{ url('assets/metronic8/demo1/assets/plugins/global/plugins.bundle.js') }}"></script>
		<script src="{{ url('assets/metronic8/demo1/assets/js/scripts.bundle.js') }}"></script>
		<script src="{{ url('assets/metronic8/demo1/assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
		<script src="{{ url('assets/metronic8/demo1/assets/js/widgets.bundle.js') }}"></script>
		<script src="{{ url('assets/metronic8/demo1/assets/js/custom/widgets.js') }}"></script>

		<link href="{{ url('assets/metronic8/demo1/assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
		<script src="{{ url('assets/ajax/lib.js') }}"></script>
	</head>

	<body id="kt_app_body" data-kt-app-layout="light-sidebar" data-kt-app-header-fixed="true" data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true" data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true" data-kt-app-sidebar-push-footer="true" data-kt-app-toolbar-enabled="true" class="app-default">
		<div class="d-flex flex-column flex-root app-root" id="kt_app_root">
			<!--begin::Page-->
			<div class="app-page flex-column flex-column-fluid" id="kt_app_page">

				@include('manajemenuser::layouts.header')
				<!--begin::Wrapper-->
				<div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
						@include('manajemenuser::layouts.sidebar')
					<!--begin::Main-->
						<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
						
									@yield('content')

									<div id="kt_app_footer" class="app-footer">
										<!--begin::Footer container-->
										<div class="app-container container-fluid d-flex flex-column flex-md-row flex-center flex-md-stack py-3">
											<!--begin::Copyright-->
											<div class="text-gray-900 order-2 order-md-1">
												<span class="text-muted fw-semibold me-1"><?php echo date("Y") ?>&copy;</span>
												<a href="https://smmptnbarat.id" target="_blank" class="text-gray-800 text-hover-primary">SMMPTN BARAT</a>
											</div>
											<!--end::Copyright-->
											
										</div>
										<!--end::Footer container-->
									</div>
								<!--end::Footer-->
						</div>
							<!--end:::Main-->
				</div>
				
			</div>
				<!--end::Wrapper-->
		</div>
		<!--end::Page-->
	</div>
	<!--end::App-->	
	</body>
	<!--end::Body-->
</html>
