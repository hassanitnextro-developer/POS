@extends('layouts.main')
@section('content')
		<!-- Main Wrapper -->
        <div class="main-wrapper">

			<div class="page-wrapper">
				<div class="content">
					<div class="page-header">
						<div class="add-item d-flex">
							<div class="page-title">
								<h4>Supplier List</h4>
								<h6>Manage Your Supplier</h6>
							</div>
						</div>
						<ul class="table-top-head">
							<li>
								<a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i data-feather="chevron-up" class="feather-chevron-up"></i></a>
							</li>
						</ul>
						<div class="page-btn">
							<a href="#" class="btn btn-added" data-bs-toggle="modal" data-bs-target="#add-units"><i data-feather="plus-circle" class="me-2"></i>Add New Supplier</a>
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
							<div class="table-responsive">
								<table class="table datanew">
									<thead>
										<tr>
											<th class="no-sort">
												<label class="checkboxs">
													<input type="checkbox" id="select-all">
													<span class="checkmarks"></span>
												</label>
											</th>
											<th>Image</th>
											<th>Supplier Name</th>
                                            <th>Warehouse</th>
											<th>Email</th>
											<th>Phone</th>
											<th>Country</th>
                                            <th>City</th>
                                            <th>Owner Email</th>
                                            <th>Description</th>
											<th class="no-sort">Action</th>
										</tr>
									</thead>
									<tbody>
                                        @foreach ($supplier as $item)
                                        <tr>
											<td>
												<label class="checkboxs">
													<input type="checkbox">
													<span class="checkmarks"></span>
												</label>
											</td>
											<td>
												<div class="productimgname">
													<a href="javascript:void(0);" class="product-img supplier-img">
														<img src="{{asset($item->image)}}" height="60" width="60" alt="product" >
													</a>
													{{-- <div>
														<a href="javascript:void(0);" class="ms-2">Apex Computers</a>
													</div> --}}

												</div>
											</td>
											<td>{{$item->name}}</td>
                                            <td>{{$item->warehouse->warehouse_name}}</td>
											<td>{{$item->email}}</td>
                                            <td>{{$item->phone}}</td>
											<td>{{$item->city}}</td>
											<td>{{$item->country}}</td>
                                            <td>{{$item->user->email}}</td>
                                            <td>{{$item->description}}</td>
                                            <td class="action-table-data">
												<div class="edit-delete-action">
													<a class="me-2 p-2 mb-0" href="{{route('detailSupply',$item->id)}}">
														<i data-feather="eye" class="action-eye"></i>
													</a>
                                                    <a class="me-2 p-2 mb-0 editSupplierBtn"
                                                        href="javascript:void(0);"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#edit-units"
                                                        data-id="{{$item->id}}"
                                                        data-name="{{$item->name}}"
                                                        data-email="{{$item->email}}"
                                                        data-phone="{{$item->phone}}"
                                                        data-address="{{$item->address}}"
                                                        data-city="{{$item->city}}"
                                                        data-country="{{$item->country}}"
                                                        data-description="{{$item->description}}"
                                                        data-image="{{asset($item->image)}}"
                                                        data-warehouse_id="{{$item->warehouse_id}}">
                                                        <i data-feather="edit" class="feather-edit"></i>
                                                    </a>

                                                     <!-- 🗑️ Delete -->
                                                     <form action="{{ route('deleteSupply', $item->id) }}"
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

		<!-- Add Supplier -->
			<div class="modal fade" id="add-units">
				<div class="modal-dialog modal-dialog-centered custom-modal-two">
					<div class="modal-content">
						<div class="page-wrapper-new p-0">
							<div class="content">
								<div class="modal-header border-0 custom-modal-header">
									<div class="page-title">
										<h4>Add Supplier</h4>
									</div>
									<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
										<span aria-hidden="true">&times;</span>
									</button>
								</div>
								<div class="modal-body custom-modal-body">
									<form action="{{route('addSupply')}}" method="post" enctype="multipart/form-data">
                                        @csrf
										<div class="row">
											<div class="col-lg-12">
												<div class="new-employee-field">
													<span>Avatar</span>
													<div class="profile-pic-upload mb-2">
														<div class="profile-pic">
															<span><i data-feather="plus-circle" class="plus-down-add"></i> Profile Photo</span>
														</div>
														<div class="input-blocks mb-0">
															<div class="image-upload mb-0">
																<input type="file" name="image">
																<div class="image-uploads">
																	<h4>Add Image</h4>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="col-lg-6">
												<div class="input-blocks">
													<label>Supplier Name</label>
													<input type="text" class="form-control" name="name">
												</div>
											</div>
                                            <div class="col-lg-6">
                                                <label for="warehouse" class="form-label">Select Warehouse</label>
                                                <select name="warehouse_id" class="form-control" required>
                                                    <option value="">Choose Warehouse</option>
                                                    @foreach($warehouses as $warehouse)
                                                        <option value="{{ $warehouse->id }}">{{ $warehouse->warehouse_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
											<div class="col-lg-6">
												<div class="input-blocks">
													<label>Email</label>
													<input type="email" class="form-control" name="email">
												</div>
											</div>
											<div class="col-lg-6">
												<div class="input-blocks">
													<label>Phone</label>
													<input type="text" class="form-control" name="phone">
												</div>
											</div>
											<div class="col-lg-12">
												<div class="input-blocks">
													<label>Address</label>
													<input type="text" class="form-control" name="address">
												</div>
											</div>
											<div class="col-lg-6 col-sm-10 col-10">
												<div class="input-blocks">
													<label>City</label>
													<input type="text" name="city" class="form-control">
												</div>
											</div>
											<div class="col-lg-6 col-sm-10 col-10">
												<div class="input-blocks">
													<label>Country</label>
													<input type="text" name="country" class="form-control">
												</div>
											</div>
											<div class="col-md-12">
												<div class="mb-0 input-blocks">
													<label class="form-label">Descriptions</label>
													<textarea class="form-control mb-1" name="description"></textarea>
													<p>Maximum 600 Characters</p>
												</div>
											</div>
										</div>

										<div class="modal-footer-btn">
											<button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
											<button type="submit" class="btn btn-submit">Submit</button>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- /Add Supplier -->

		<!-- Edit Supplier -->
		<div class="modal fade" id="edit-units">
			<div class="modal-dialog modal-dialog-centered custom-modal-two">
				<div class="modal-content">
					<div class="page-wrapper-new p-0">
						<div class="content">
							<div class="modal-header border-0 custom-modal-header">
								<div class="page-title">
									<h4>Edit Supplier</h4>
								</div>
								<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body custom-modal-body">
                                <form id="editSupplierForm" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="id" id="edit_id">

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="new-employee-field">
                                                <span>Avatar</span>
                                                <div class="profile-pic-upload mb-2">
                                                    <div class="profile-pic">
                                                        <span><i data-feather="plus-circle" class="plus-down-add"></i> Profile Photo</span>
                                                    </div>
                                                    <div class="input-blocks mb-0">
                                                        <div class="image-upload mb-0">
                                                            <input type="file" name="image">
                                                            <div class="image-uploads">
                                                                <h4>Add Image</h4>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <input type="hidden" id="edit_id" name="id">
                                        <div class="col-lg-6">
                                            <div class="input-blocks">
                                                <label>Supplier Name</label>
                                                <input type="text" class="form-control" id="edit_name" name="name" >
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label for="warehouse" class="form-label">Select Warehouse</label>
                                            <select name="warehouse_id" id="edit_warehouse_id" class="form-control" required>
                                                <option value="">Choose Warehouse</option>
                                                @foreach($warehouses as $warehouse)
                                                    <option value="{{ $warehouse->id }}">{{ $warehouse->warehouse_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="input-blocks">
                                                <label>Email</label>
                                                <input type="email" class="form-control" id="edit_email" name="email">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="input-blocks">
                                                <label>Phone</label>
                                                <input type="text" class="form-control" id="edit_phone" name="phone">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="input-blocks">
                                                <label>Address</label>
                                                <input type="text" class="form-control" id="edit_address" name="address">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-10 col-10">
                                            <div class="input-blocks">
                                                <label>City</label>
                                                <input type="text" name="city" class="form-control" id="edit_city">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-10 col-10">
                                            <div class="input-blocks">
                                                <label>Country</label>
                                                <input type="text" name="country" class="form-control" id="edit_country">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-0 input-blocks">
                                                <label class="form-label">Descriptions</label>
                                                <textarea class="form-control mb-1" name="description" id="edit_description"></textarea>
                                                <p>Maximum 600 Characters</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer-btn">
                                        <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-submit">Submit</button>
                                    </div>
                                </form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- /Edit Supplier -->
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
            document.addEventListener('DOMContentLoaded', function() {

                const imageInput = document.querySelector('input[name="image"]');
                const profilePicDiv = document.querySelector('.profile-pic');

                imageInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            profilePicDiv.innerHTML = `
                                <div class="preview-container" style="
                                    position: relative;
                                    width: 100%;
                                    height: 123px;
                                    border-radius: 10px;
                                    overflow: hidden;
                                    border: 2px dashed #ccc;
                                    background: #f8f9fa;">
                                    <img src="${event.target.result}" alt="Preview"
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                    <button type="button" class="btn btn-sm btn-danger remove-image"
                                        style="position: absolute; top: 10px; right: 10px; border-radius: 50%;">
                                        &times;
                                    </button>
                                </div>
                            `;
                            // ✅ Remove button functionality
                            const removeBtn = document.querySelector('.remove-image');
                            removeBtn.addEventListener('click', function() {
                                profilePicDiv.innerHTML = `
                                    <span><i data-feather="plus-circle" class="plus-down-add"></i> Profile Photo</span>
                                `;
                                imageInput.value = "";
                                feather.replace();
                            });
                        };
                        reader.readAsDataURL(file);
                    }
                });

            });
            </script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {

                    // Edit supplier button click
                    $(document).on('click', '.editSupplierBtn', function () {
    let id = $(this).data('id');
    let name = $(this).data('name');
    let email = $(this).data('email');
    let phone = $(this).data('phone');
    let address = $(this).data('address');
    let city = $(this).data('city');
    let country = $(this).data('country');
    let description = $(this).data('description');
    let image = $(this).data('image');
    let warehouse_id = $(this).data('warehouse_id');

    // ✅ Set form action dynamically
    let updateUrl = "{{ route('updateSupply', ':id') }}";
    updateUrl = updateUrl.replace(':id', id);
    $('#editSupplierForm').attr('action', updateUrl);

    // ✅ Populate fields
    $('#edit_id').val(id);
    $('#edit_name').val(name);
    $('#edit_email').val(email);
    $('#edit_phone').val(phone);
    $('#edit_address').val(address);
    $('#edit_city').val(city);
    $('#edit_country').val(country);
    $('#edit_description').val(description);
    $('#edit_warehouse_id').val(warehouse_id);
    // ✅ Image preview
    let profilePicDiv = $('#edit-units .profile-pic');
    if (image) {
        profilePicDiv.html(`
            <div class="preview-container" style="
                position: relative;
                width: 100%;
                height: 123px;
                border-radius: 10px;
                overflow: hidden;
                border: 2px dashed #ccc;
                background: #f8f9fa;">
                <img src="${image}" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">
                <button type="button" class="btn btn-sm btn-danger remove-image"
                    style="position: absolute; top: 10px; right: 10px; border-radius: 50%;">&times;</button>
            </div>
        `);
    }

    // Remove image logic
    $(document).on('click', '.remove-image', function () {
        profilePicDiv.html(`
            <span><i data-feather="plus-circle" class="plus-down-add"></i> Profile Photo</span>
        `);
        feather.replace();
    });

    feather.replace();
});
});

                </script>


@endsection