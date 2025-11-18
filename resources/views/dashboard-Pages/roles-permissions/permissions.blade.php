@extends('layouts.main')
@section('content')
		<!-- Main Wrapper -->
        <div class="main-wrapper">
			<div class="page-wrapper">
				<div class="content">
					<div class="page-header">
						<div class="add-item d-flex">
							<div class="page-title">
								<h4>Permissions</h4>
								<h6>All permissions</h6>
							</div>
						</div>
						<div class="page-btn">
							<a href="#" class="btn btn-added" data-bs-toggle="modal" data-bs-target="#add-units"><i data-feather="plus-circle" class="me-2"></i> Add New Permission</a>
						</div>
					</div>
					<!-- /product list -->
					<div class="card table-list-card">
						<div class="card-body">
							<div class="table-top">
								<div class="search-set">
									<div class="search-input">
										<a href="" class="btn btn-searchset"><i data-feather="search" class="feather-search"></i></a>
									</div>
								</div>

							</div>
							<!-- /Filter -->
							{{-- <div class="card" id="filter_inputs">
								<div class="card-body pb-0">
									<div class="row">
										<div class="col-lg-3 col-sm-6 col-12">
											<div class="input-blocks">
												<i data-feather="zap" class="info-img"></i>
												<select class="select">
													<option>Choose Role</option>
													<option>Admin</option>
													<option>Shop Owner</option>
												</select>
											</div>
										</div>
										<div class="col-lg-3 col-sm-6 col-12">
											<div class="input-blocks">
												<i data-feather="calendar" class="info-img"></i>
												<div class="input-groupicon">
													<input type="text" class="datetimepicker" placeholder="Choose Date" >
												</div>
											</div>
										</div>
										<div class="col-lg-3 col-sm-6 col-12 ms-auto">
											<div class="input-blocks">
												<a class="btn btn-filters ms-auto"> <i data-feather="search" class="feather-search"></i> Search </a>
											</div>
										</div>
									</div>
								</div>
							</div> --}}
							<!-- /Filter -->
							<div class="table-responsive">
								<table class="table  datanew">
									<thead>
										<tr>
											<th class="no-sort">
												<label class="checkboxs">
													<input type="checkbox" id="select-all">
													<span class="checkmarks"></span>
												</label>
											</th>
											<th>Permission</th>
											<th class="no-sort">Action</th>
										</tr>
									</thead>
									<tbody>
                                        @foreach ($permission as $item)
                                        <tr>
											<td>
												<label class="checkboxs">
													<input type="checkbox">
													<span class="checkmarks"></span>
												</label>
											</td>
											<td>{{$item->permission}}</td>
                                            <td class="action-table-data">
                                                <div class="edit-delete-action d-flex align-items-center justify-content-start gap-2">

                                                    <!-- ✏️ Edit -->
                                                    {{-- <a href="#"
                                                       class="editPermissionBtn action-icon"
                                                       data-bs-toggle="modal"
                                                       data-bs-target="#edit-units"
                                                       data-id="{{ $item->id }}"
                                                       data-permission="{{ $item->permisison }}"
                                                       title="Edit Permission">
                                                       <i data-feather="edit" class="text-primary"></i>
                                                    </a> --}}
                                                    <!-- 🗑️ Delete -->
                                                    <form action="{{ route('deletePermission', $item->id) }}"
                                                          method="POST"
                                                          class="deleteForm d-inline-block">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button"
                                                                class="action-icon border-0 bg-transparent delete-btn"
                                                                title="Delete Role">
                                                            <i data-feather="trash-2" class="text-danger"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
										</tr>
                                        @endforeach
									</tbody>
								</table>
							</div>
						</div>
					</div>
					<!-- /product list -->
				</div>
			</div>
        </div>
		<!-- /Main Wrapper -->

		<!-- Add Role -->
		<div class="modal fade" id="add-units">
			<div class="modal-dialog modal-dialog-centered custom-modal-two">
				<div class="modal-content">
					<div class="page-wrapper-new p-0">
						<div class="content">
							<div class="modal-header border-0 custom-modal-header">
								<div class="page-title">
									<h4>Create Permission</h4>
								</div>
								<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body custom-modal-body">
								<form action="{{route('addPermission')}}" method="post">
                                    @csrf
									<div class="mb-0">
										<label class="form-label">Permission</label>
										<input type="text" class="form-control" name="permission">
									</div>
									<div class="modal-footer-btn">
										<button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
										<button type="submit" class="btn btn-submit">Create Permission</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- /Add Role -->

		<!-- Edit Role -->
		<div class="modal fade" id="edit-units">
			<div class="modal-dialog modal-dialog-centered custom-modal-two">
				<div class="modal-content">
					<div class="page-wrapper-new p-0">
						<div class="content">
							<div class="modal-header border-0 custom-modal-header">
								<div class="page-title">
									<h4>Edit Permission</h4>
								</div>
								<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body custom-modal-body">
                                <form id="editPermissionForm" method="POST" action="{{ route('updatePermission') }}">
                                    @csrf
                                    <input type="hidden" id="edit_permission_id" name="id">

                                    <div class="mb-0">
                                        <label class="form-label">Pemrission</label>
                                        <input type="text" class="form-control" id="edit_permission_name" name="permission">
                                    </div>

                                    <div class="modal-footer-btn">
                                        <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-submit">Save Changes</button>
                                    </div>
                                </form>

							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- /Edit Role -->
		<div class="customizer-links" id="setdata">
			<ul class="sticky-sidebar">
				<li class="sidebar-icons">
					<a href="#" class="navigation-add" data-bs-toggle="tooltip" data-bs-placement="left"
						data-bs-original-title="Theme">
						<i data-feather="settings" class="feather-five"></i>
					</a>
				</li>
			</ul>
		</div>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <script>
            $(document).on('click', '.editPermissionBtn', function () {
                let id = $(this).data('id');
                let permission = $(this).data('permission');

                $('#edit_permission_id').val(id);
                $('#edit_permission_name').val(permission);
            });
        </script>
@endsection