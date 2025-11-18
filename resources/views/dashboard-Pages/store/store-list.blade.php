	@extends('layouts.main')
    @section('content')

		<!-- Main Wrapper -->
        <div class="main-wrapper">

			<div class="page-wrapper">
				<div class="content">
					<div class="page-header">
						<div class="add-item d-flex">
							<div class="page-title">
								<h4>Store List</h4>
								<h6>Manage your Store</h6>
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
							<a href="#" class="btn btn-added" data-bs-toggle="modal" data-bs-target="#add-stores"><i data-feather="plus-circle" class="me-2"></i> Add Store</a>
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
													<option>Choose Stores</option>
													<option>Thomas</option>
													<option>Rasmussen</option>
													<option>Benjamin</option>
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
											<th>Store name </th>
                                            <th>Warehouse</th>
											<th>Contact </th>
											<th>Address</th>
											<th>Owner Name</th>
											<th>Store Owner Email</th>
                                            <th>Description</th>
											<th class="no-sort">Action</th>
										</tr>
									</thead>
									<tbody>
                                        @foreach ($store as $item)
                                        <tr>
											<td>
												<label class="checkboxs">
													<input type="checkbox">
													<span class="checkmarks"></span>
												</label>
											</td>
											<td>{{$item->store_name}}</td>
                                            <td>{{$item->warehouse->warehouse_name}}</td>
											<td>{{$item->phone}}</td>
											<td>{{$item->address}}</td>
											<td>{{$item->user->fname}}</td>
                                            <td>{{$item->user->email}}</td>
                                            <td>{{$item->description}}</td>
											<td class="action-table-data">
												<div class="edit-delete-action">
													<a class="me-2 p-2 edit-btn"
                                                        href="#"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#edit-stores"
                                                        data-id="{{ $item->id }}"
                                                        data-store_name="{{ $item->store_name }}"
                                                        data-phone="{{ $item->phone }}"
                                                        data-address="{{ $item->address }}"
                                                        data-description="{{ $item->description }}"
                                                        data-warehouse="{{ $item->warehouse_id }}">
                                                            <i data-feather="edit" class="feather-edit"></i>
                                                    </a>
                                                    <form action="{{route('deleteStore',$item->id)}}" method="post">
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
<!-- Add Store -->
<div class="modal fade" id="add-stores">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Create Store</h4>
                        </div>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body custom-modal-body">
                        <form action="{{route('addStore')}}" method="post">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Store Name</label>
                                <input type="text" class="form-control" name="store_name">
                            </div>
                            <div class="mb-3">
                                <label for="warehouse" class="form-label">Select Warehouse</label>
                                <select name="warehouse_id" class="form-control" required>
                                    <option value="">Choose Warehouse</option>
                                    @foreach($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}">{{ $warehouse->warehouse_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="input-blocks mb-3">
                                <label>Address</label>
                                <div class="pass-group">
                                    <input type="text" class="form-control" name="address">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Contact Phone</label>
                                <input type="text" class="form-control" name="phone" >
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" id="" cols="6" rows="6" class="form-control"></textarea>
                            </div>
                            <div class="modal-footer-btn">
                                <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-submit">Create</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Add Store -->

		<!-- Edit Store -->
		<!-- Edit Store -->
<div class="modal fade" id="edit-stores">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Edit Store</h4>
                        </div>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body custom-modal-body">
                        <form action="{{ route('updateStore') }}" method="POST">
                            @csrf
                            @method('put')
                            <input type="hidden" name="id" id="edit_id">

                            <div class="mb-3">
                                <label class="form-label">Store Name</label>
                                <input type="text" class="form-control" name="store_name" id="edit_store_name">
                            </div>

                            <div class="mb-3">
                                <label for="warehouse" class="form-label">Select Warehouse</label>
                                <select name="warehouse_id" class="form-control" id="edit_warehouse_id" required>
                                    <option value="">Choose Warehouse</option>
                                    @foreach($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}">{{ $warehouse->warehouse_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="input-blocks mb-3">
                                <label>Address</label>
                                <input type="text" class="form-control" name="address" id="edit_address">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Contact Phone</label>
                                <input type="text" class="form-control" name="phone" id="edit_phone">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" cols="6" rows="6" class="form-control" id="edit_description"></textarea>
                            </div>

                            <div class="modal-footer-btn">
                                <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-submit">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Edit Store -->

		<!-- /Edit Store -->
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
                document.querySelectorAll('.edit-btn').forEach(button => {
                    button.addEventListener('click', function() {
                        // Get data from button attributes
                        const id = this.dataset.id;
                        const store_name = this.dataset.store_name;
                        const phone = this.dataset.phone;
                        const address = this.dataset.address;
                        const description = this.dataset.description;
                        const warehouse = this.dataset.warehouse;

                        // Set values into modal form
                        document.getElementById('edit_id').value = id;
                        document.getElementById('edit_store_name').value = store_name;
                        document.getElementById('edit_phone').value = phone;
                        document.getElementById('edit_address').value = address;
                        document.getElementById('edit_description').value = description;
                        document.getElementById('edit_warehouse_id').value = warehouse;
                    });
                });
            });
            </script>


		@endsection