	@extends('layouts.main')
    @section('content')
			<!-- Main Wrapper -->
			<div class="main-wrapper">
			<div class="page-wrapper">
				<div class="content">
					<div class="page-header">
						<div class="add-item d-flex">
							<div class="page-title">
								<h4>Brand</h4>
								<h6>Manage your brands</h6>
							</div>
						</div>
						<ul class="table-top-head">
							<li>
								<a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img src="assets/img/icons/pdf.svg" alt="img"></a>
							</li>
							<li>
								<a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img src="assets/img/icons/excel.svg" alt="img"></a>
							</li>
							<li>
								<a data-bs-toggle="tooltip" data-bs-placement="top" title="Print"><i data-feather="printer" class="feather-rotate-ccw"></i></a>
							</li>
							<li>
								<a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i data-feather="rotate-ccw" class="feather-rotate-ccw"></i></a>
							</li>
							<li>
								<a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i data-feather="chevron-up" class="feather-chevron-up"></i></a>
							</li>
						</ul>
						<div class="page-btn">
							<a href="#" class="btn btn-added" data-bs-toggle="modal" data-bs-target="#add-brand"><i data-feather="plus-circle" class="me-2"></i>Add New Brand</a>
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
								<div class="search-path">
									<a class="btn btn-filter" id="filter_search">
										<i data-feather="filter" class="filter-icon"></i>
										<span><img src="assets/img/icons/closes.svg" alt="img"></span>
									</a>
								</div>
								<div class="form-sort">
									<i data-feather="sliders" class="info-img"></i>
									<select class="select">
										<option>Sort by Date</option>
										<option>Newest</option>
										<option>Oldest</option>
									</select>
								</div>
							</div>
							<!-- /Filter -->
							<div class="card" id="filter_inputs">
								<div class="card-body pb-0">
									<div class="row">
										<div class="col-lg-3 col-sm-6 col-12">
											<div class="input-blocks">
												<i data-feather="zap" class="info-img"></i>
												<select class="select">
													<option>Choose Brand</option>
													<option>Lenevo</option>
													<option>Boat</option>
													<option>Nike</option>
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
										<div class="col-lg-3 col-sm-6 col-12">
											<div class="input-blocks">
												<i data-feather="stop-circle" class="info-img"></i>
												<select class="select">
													<option>Choose Status</option>
													<option>Active</option>
													<option>Inactive</option>
												</select>
											</div>
										</div>
										<div class="col-lg-3 col-sm-6 col-12 ms-auto">
											<div class="input-blocks">
												<a class="btn btn-filters ms-auto"> <i data-feather="search" class="feather-search"></i> Search </a>
											</div>
										</div>
									</div>
								</div>
							</div>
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
											<th>Brand</th>
											<th>Logo</th>
											<th class="no-sort">Action</th>
										</tr>
									</thead>
									<tbody>
                                        @foreach ($brand as $item )
                                        <tr>
											<td>
												<label class="checkboxs">
													<input type="checkbox">
													<span class="checkmarks"></span>
												</label>
											</td>
											<td>{{$item->brand_name}}</td>
											<td><span class="d-flex"><img src="{{asset($item->brand_logo)}}" height="60" width="60"></span></td>
											<td class="action-table-data" style="margin-top: 11px">
												<div class="edit-delete-action">
													<a class="me-2 p-2 editBrandBtn"
                                                        href="javascript:void(0);"
                                                        data-id="{{ $item->id }}"
                                                        data-name="{{ $item->brand_name }}"
                                                        data-logo="{{ asset($item->brand_logo) }}"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#edit-brand">
                                                        <i data-feather="edit" class="feather-edit"></i>
                                                    </a>
                                                    <form action="{{route('deletebrand',$item->id)}}" method="POST">
                                                        @csrf
                                                        @method('delete')
                                                        <button type="submit" class="btn btn-sm btn-danger delete-btn"><i class="fa-solid fa-trash"></i></button>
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

			<!-- Add Brand -->
			<div class="modal fade" id="add-brand">
				<div class="modal-dialog modal-dialog-centered custom-modal-two">
					<div class="modal-content">
						<div class="page-wrapper-new p-0">
							<div class="content">
								<div class="modal-header border-0 custom-modal-header">
									<div class="page-title">
										<h4>Create Brand</h4>
									</div>
									<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
										<span aria-hidden="true">&times;</span>
									</button>
								</div>
								<div class="modal-body custom-modal-body new-employee-field">
									<form action="{{route('addbrand')}}" method="post" enctype="multipart/form-data">
                                        @csrf
										<div class="mb-3">
											<label class="form-label">Brand</label>
											<input type="text" class="form-control" name="brand_name">
										</div>
                                        <div class="mb-3">
                                            <label class="form-label">Logo</label><br>
                                            <input type="file" name="brand_logo" class="form-control">
                                        </div>
										<div class="modal-footer-btn">
											<button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
											<button type="submit" class="btn btn-submit">Create Brand</button>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- /Add Brand -->

			<!-- Edit Brand -->
			<div class="modal fade" id="edit-brand">
				<div class="modal-dialog modal-dialog-centered custom-modal-two">
					<div class="modal-content">
						<div class="page-wrapper-new p-0">
							<div class="content">
								<div class="modal-header border-0 custom-modal-header">
									<div class="page-title">
										<h4>Edit Brand</h4>
									</div>
									<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
										<span aria-hidden="true">&times;</span>
									</button>
								</div>
								<div class="modal-body custom-modal-body new-employee-field">
                                    <form id="editBrandForm" action="{{route('updatebrand')}}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="id" id="edit_brand_id">

                                        <div class="mb-3">
                                            <label class="form-label">Brand</label>
                                            <input type="text" class="form-control" name="brand_name" id="edit_brand_name">
                                        </div>

                                        <label class="form-label">Logo</label>
                                        <div class="profile-pic-upload mb-3">
                                            <div class="profile-pic brand-pic">
                                                <span><img id="edit_brand_logo_preview" src="" height="60" alt=""></span>
                                            </div>
                                            <div class="image-upload mb-0">
                                                <input type="file" name="brand_logo" id="edit_brand_logo">
                                                <div class="image-uploads">
                                                    <h4>Change Image</h4>
                                                </div>
                                            </div>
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
			<!-- Edit Brand -->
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
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    document.querySelectorAll('.editBrandBtn').forEach(button => {
                        button.addEventListener('click', function () {
                            const id = this.getAttribute('data-id');
                            const name = this.getAttribute('data-name');
                            const logo = this.getAttribute('data-logo');

                            // Populate modal fields
                            document.getElementById('edit_brand_id').value = id;
                            document.getElementById('edit_brand_name').value = name;
                            document.getElementById('edit_brand_logo_preview').src = logo;
                        });
                    });
                });
                </script>
@endsection

