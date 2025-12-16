@extends('manajemenuser::layouts.master')

@section('page-title')
	Pendaftaran SMMPTN Barat 2024
@endsection

@section('content')
<script src="{{ url('assets/ajax/manajemenUser.js') }}"></script>
<!--begin::Main-->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
	<!--begin::Content wrapper-->
	<div class="d-flex flex-column flex-column-fluid">
		<!--begin::Toolbar-->
		<div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
			<!--begin::Toolbar container-->
			<div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
				<!--begin::Page title-->
				<div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
					<!--begin::Title-->
					<h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">Users List</h1>
					<!--end::Title-->
					<!--begin::Breadcrumb-->
					<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
						<!--begin::Item-->
						<li class="breadcrumb-item text-muted">
							<a href="index.html" class="text-muted text-hover-primary">Home</a>
						</li>
						<!--end::Item-->
						<!--begin::Item-->
						<li class="breadcrumb-item">
							<span class="bullet bg-gray-500 w-5px h-2px"></span>
						</li>
						<!--end::Item-->
						<!--begin::Item-->
						<li class="breadcrumb-item text-muted">User Management</li>
						<!--end::Item-->
						<!--begin::Item-->
						<li class="breadcrumb-item">
							<span class="bullet bg-gray-500 w-5px h-2px"></span>
						</li>
						<!--end::Item-->
						<!--begin::Item-->
						<li class="breadcrumb-item text-muted">Users</li>
						<!--end::Item-->
					</ul>
					<!--end::Breadcrumb-->
				</div>
				<!--end::Page title-->
			</div>
			<!--end::Toolbar container-->
		</div>
		<!--end::Toolbar-->
		<!--begin::Content-->
		<div id="kt_app_content" class="app-content flex-column-fluid">
			<!--begin::Content container-->
			<div id="kt_app_content_container" class="app-container container-xxl">
				<!--begin::Card-->
				<div class="card">
					<!--begin::Card header-->
					<div class="card-header border-0 pt-6">
						<!--begin::Card title-->
						<div class="card-title">
							<!--begin::Search-->
							<div class="d-flex align-items-center position-relative my-1">
								<i class="ki-duotone ki-magnifier fs-3 position-absolute ms-5">
									<span class="path1"></span>
									<span class="path2"></span>
								</i>
								<input type="text" data-kt-user-table-filter="search" class="form-control form-control-solid w-250px ps-13" placeholder="Search user" />
							</div>
							<!--end::Search-->
						</div>
						<!--begin::Card title-->
						<!--begin::Card toolbar-->
						<div class="card-toolbar">
							<!--end::Group actions-->
							<div class="modal fade" tabindex="-1" id="kt_modal_delete_user_role">
							    <div class="modal-dialog">
							        <div class="modal-content">
							            <div class="modal-header">
							                <h3 class="modal-title">Konfirmasi Delete Role</h3>

							                <!--begin::Close-->
							                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
							                    <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
							                </div>
							                <!--end::Close-->
							            </div>

							            <div class="modal-body">
							                <p>Apakah anda yakin ingin menghapus role?</p>
							            </div>

							            <div class="modal-footer">
							                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tidak</button>
							                <button type="button" class="btn btn-primary" onclick="deleteConfirm()">Ya</button>
							            </div>
							        </div>
							    </div>
							</div>
							<!--begin::Modal - Add task-->
							<div class="modal fade" id="kt_modal_add_user_role" tabindex="-1" aria-hidden="true">
								<!--begin::Modal dialog-->
								<div class="modal-dialog modal-dialog-centered mw-650px">
									<!--begin::Modal content-->
									<div class="modal-content">
										<!--begin::Modal header-->
										<div class="modal-header" id="kt_modal_add_user_header">
											<!--begin::Modal title-->
											<h2 class="fw-bold">Tambahkan Level User</h2>
											<!--end::Modal title-->
											<!--begin::Close-->
											<div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
												<i class="ki-duotone ki-cross fs-1">
													<span class="path1"></span>
													<span class="path2"></span>
												</i>
											</div>
											<!--end::Close-->
										</div>
										<!--end::Modal header-->
										<!--begin::Modal body-->
										<div class="modal-body px-5 my-7">
											<!--begin::Form-->
											<form id="kt_modal_add_user_form" class="form" action="{{ route('manajemenuser.insertRoleUser')}}" method="POST">
												{{ csrf_field() }}
												<!--begin::Scroll-->
												<div class="d-flex flex-column scroll-y px-5 px-lg-10" id="kt_modal_add_user_scroll" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-max-height="auto" data-kt-scroll-dependencies="#kt_modal_add_user_header" data-kt-scroll-wrappers="#kt_modal_add_user_scroll" data-kt-scroll-offset="300px">
													<!--begin::Input group-->
													<div class="fv-row mb-7">
														<!--begin::Label-->
														<label class="required fw-semibold fs-6 mb-2" for="username">Full Name</label>
														<!--end::Label-->
														<!--begin::Input-->
														<input type="text" name="username" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="username" id="username" readonly/>
														<!--end::Input-->
													</div>
													<!--end::Input group-->
													<!--begin::Input group-->
													<div class="fv-row mb-7">
														<!--begin::Label-->
														<label class="required fw-semibold fs-6 mb-2">Role</label>
														<!--end::Label-->
														<!--begin::Input-->
														<select type="text" name="id_level" class="form-control form-control-solid mb-3 mb-lg-0"/>
														<option value="" selected id="username">Pilih role</option>
														@php
															echo \Modules\ManajemenUser\app\Models\ManajemenUser::userRoleAvailable('username', "");
														@endphp	
														</select>
														<!--end::Input-->
													</div>
													<!--end::Input group-->
												</div>
												<!--end::Scroll-->
												<!--begin::Actions-->
												<div class="text-center pt-10">
													<button type="reset" class="btn btn-light me-3" data-kt-users-modal-action="cancel">Discard</button>
													<button type="submit" class="btn btn-primary" data-kt-users-modal-action="submit">
														<span class="indicator-label">Submit</span>
														<span class="indicator-progress">Please wait... 
														<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
													</button>
												</div>
												<!--end::Actions-->
											</form>
											<!--end::Form-->
										</div>
										<!--end::Modal body-->
									</div>
									<!--end::Modal content-->
								</div>
								<!--end::Modal dialog-->
							</div>
							<!--end::Modal - Add task-->
						</div>
						<!--end::Card toolbar-->
					</div>
					<!--end::Card header-->
					<!--begin::Card body-->
					<div class="card-body py-4">
						<!--begin::Table-->
						<table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_users">
							<thead>
								<tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
									<!-- <th class="w-10px pe-2">
										<div class="form-check form-check-sm form-check-custom form-check-solid me-3">
											<input class="form-check-input" type="checkbox" data-kt-check="true" data-kt-check-target="#kt_table_users .form-check-input" value="1" />
										</div>
									</th> -->
									<th class="min-w-125px">User</th>
									<th class="min-w-125px">Role</th>
									<th class="text-end min-w-100px">Actions</th>
								</tr>
							</thead>
							<tbody class="text-gray-600 fw-semibold">
								@foreach($users as $user)
								<tr>
									<!-- <td>
										<div class="form-check form-check-sm form-check-custom form-check-solid">
											<input class="form-check-input" type="checkbox" value="1" />
										</div>
									</td> -->
									<td class="d-flex align-items-center">
										<!--begin:: Avatar -->
										<div class="symbol symbol-circle symbol-50px overflow-hidden me-3">
											<a href="apps/user-management/users/view.html">
												<div class="symbol-label fs-3 bg-light-danger text-danger">M</div>
											</a>
										</div>
										<!--end::Avatar-->
										<!--begin::User details-->
										<div class="d-flex flex-column">
											<a href="apps/user-management/users/view.html" class="text-gray-800 text-hover-primary mb-1">{{$user->username}}</a>
											<!-- <span>melody@altbox.com</span> -->
										</div>
										<!--begin::User details-->
									</td>
									<td>
										@php
											$roles = explode(',', $user->id_level);
										@endphp
										@foreach ($roles as $role)
										@if(!empty($role))
											<div class="badge badge-light-success fw-bold">
											@if ($role == 1)
												@php
													$roleNama = 'Admin';
												@endphp
											@elseif ($role == 2)
												@php
													$roleNama = 'Pimpinan';
												@endphp
											@endif	
											{{ $roleNama }}
												<div  class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_delete_user_role">
													<form id="deleteUserRole" action="{{ route('manajemenuser.deleteRole', ['username' => $user->username, 'id_level' => $role]) }}" method="POST">
														{{ csrf_field() }}
														<i class="ki-duotone ki-cross fs-1">
															<span class="path1"></span>
															<span class="path2"></span>
														</i>
													</form>	
												</div>
											</div>
										@endif
										@endforeach
									</td>
									<td class="text-end">
										<a href="#" class="btn btn-light btn-active-light-primary btn-flex btn-center btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions 
										<i class="ki-duotone ki-down fs-5 ms-1"></i></a>
										<!--begin::Menu-->
										<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">
											<!--begin::Menu item-->
											<div class="menu-item px-3">
												<div class="menu-link px-3 open-modal" data-bs-toggle="modal" data-bs-target="#kt_modal_add_user_role" data-bs-id="{{$user->id}}" data-bs-username="{{$user->username}}">Add Role</div>
											</div>
											<!--end::Menu item-->
										</div>
										<!--end::Menu-->
									</td>
								</tr>
								@endforeach
							</tbody>
						</table>
						<!--end::Table-->
					</div>
					<!--end::Card body-->
				</div>
				<!--end::Card-->
			</div>
			<!--end::Content container-->
		</div>
		<!--end::Content-->
	</div>
	<!--end::Content wrapper-->
</div>
<!--end:::Main-->
<script>
	$(document).ready(function(){
		$('.open-modal').click(function(){
			var id = $(this).data('bs-id');
			var username = $(this).data('bs-username');
			$('#id').val(id);
			$('#username').val(username);
		});
	});
</script>
@endsection
