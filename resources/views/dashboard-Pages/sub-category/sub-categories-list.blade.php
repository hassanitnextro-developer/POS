@extends('layouts.main')
@section('content')
<!-- Main Wrapper -->
        <div class="main-wrapper">
			<div class="page-wrapper">
				<div class="content">
					<div class="page-header">
						<div class="add-item d-flex">
							<div class="page-title">
								<h4>Sub Category list</h4>
								<h6>Manage your subcategories</h6>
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
							<a href="#" class="btn btn-added" data-bs-toggle="modal" data-bs-target="#add-category"><i data-feather="plus-circle" class="me-2"></i> Add Sub Category</a>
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
													<option>Choose Category</option>
													<option>Laptop</option>
													<option>Electronics</option>
													<option>Shoe</option>
												</select>
											</div>
										</div>
										<div class="col-lg-3 col-sm-6 col-12">
											<div class="input-blocks">
												<i data-feather="zap" class="info-img"></i>
												<select class="select">
													<option>Choose SubCategory</option>
													<option>Fruits</option>
												</select>
											</div>
										</div>
										<div class="col-lg-3 col-sm-6 col-12">
											<div class="input-blocks">
												<i data-feather="stop-circle" class="info-img"></i>
												<select class="select">
													<option>Category Code</option>
													<option>CT001</option>
													<option>CT002</option>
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
											<th>Image</th>
											<th>SubCategory</th>
											<th>Category</th>
                                            <th>SubCategory Slug</th>
											<th>Description</th>
											<th class="no-sort">Action</th>
										</tr>
									</thead>
									<tbody>
                                        @foreach ($subCategory as $item )
										<tr>
											<td>
												<label class="checkboxs">
													<input type="checkbox">
													<span class="checkmarks"></span>
												</label>
											</td>
											<td>
												<a class="product-img">
													<img src="{{asset($item->image)}}" height="60" width="60" alt="product">
												</a>
											</td>
											<td>{{$item->sub_name}}</td>
											<td>{{$item->category->category}}</td>
											<td>{{$item->slug}}</td>
											<td>{{$item->description}}</td>
											<td class="action-table-data">
												<div class="edit-delete-action" style="margin-top: 17px">
													<a href="javascript:void(0);"
                                                        class="editBtn"
                                                        data-id="{{ $item->id }}"
                                                        data-sub_name="{{ $item->sub_name }}"
                                                        data-category_id="{{ $item->category_id }}"
                                                        data-slug="{{ $item->slug }}"
                                                        data-description="{{ $item->description }}"
                                                        data-image="{{ asset($item->image) }}"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#edit-category">
                                                        <i data-feather="edit"></i>
                                                    </a>
                                                    <form action="{{route('deleteSub',$item->id)}}" method="POST">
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

		<!-- Add Category -->
		<div class="modal fade" id="add-category">
			<div class="modal-dialog modal-dialog-centered custom-modal-two">
				<div class="modal-content">
					<div class="page-wrapper-new p-0">
						<div class="content">
							<div class="modal-header border-0 custom-modal-header">
								<div class="page-title">
									<h4>Create Sub Category</h4>
								</div>
								<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body custom-modal-body">
								<form action="{{route('addSub')}}" method="post" enctype="multipart/form-data">
                                    @csrf
									<div class="col-lg-12">
                                        <label for="">Category</label>
                                        <select name="category_id" id="" class="form-control">
                                            <option value="">Select Category</option>
                                            @foreach ($category as $item )
                                                <option value="{{$item->id}}">{{$item->category}}</option>
                                            @endforeach
                                        </select>
                                    </div>
									<div class="mb-3">
										<label class="form-label">SubCategory Name</label>
										<input type="text" name="sub_name" class="form-control">
									</div>
                                    <div class="mb-3">
										<label class="form-label">Slug</label>
										<input type="text" name="slug" class="form-control">
									</div>
                                    <div class="mb-3">
										<label class="form-label">Image</label>
										<input type="file" name="image" class="form-control">
									</div>
									<div class="mb-3 input-blocks">
										<label class="form-label">Description</label>
										<textarea class="form-control" name="description"></textarea>
									</div>
									<div class="modal-footer-btn">
										<button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
										<button type="submit" class="btn btn-submit">Create Subcategory</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- /Add Category -->

		<!-- Edit Category -->
		<div class="modal fade" id="edit-category">
			<div class="modal-dialog modal-dialog-centered custom-modal-two">
				<div class="modal-content">
					<div class="page-wrapper-new p-0">
						<div class="content">
							<div class="modal-header border-0 custom-modal-header">
								<div class="page-title">
									<h4>Edit Sub Category</h4>
								</div>
								<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body custom-modal-body">
								<form action="{{route('updateSub')}}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('put')
                                    <input type="hidden" id="edit_id" name="id">

                                    <div class="mb-3">
                                        <label>Category</label>
                                        <select id="edit_category_id" name="category_id" class="form-control">
                                            <option value="">Select Category</option>
                                            @foreach ($category as $cat)
                                                <option value="{{ $cat->id }}">{{ $cat->category }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label>Subcategory Name</label>
                                        <input type="text" id="edit_sub_name" name="sub_name" class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label>Slug</label>
                                        <input type="text" id="edit_slug" name="slug" class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label>Description</label>
                                        <textarea id="edit_description" name="description" class="form-control"></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label>Current Image</label><br>
                                        <img id="edit_image_preview" src="" width="60" height="60">
                                    </div>

                                    <div class="mb-3">
                                        <label>Change Image</label>
                                        <input type="file" name="image" class="form-control">
                                    </div>

                                    <div class="modal-footer-btn">
                                        <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-submit">Update Subcategory</button>
                                    </div>
                                </form>


							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- /Edit Category -->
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
            document.addEventListener("DOMContentLoaded", function () {
                const editButtons = document.querySelectorAll(".editBtn");

                editButtons.forEach(button => {
                    button.addEventListener("click", () => {
                        const id = button.dataset.id;
                        const sub_name = button.dataset.sub_name;
                        const category_id = button.dataset.category_id;
                        const slug = button.dataset.slug;
                        const description = button.dataset.description;
                        const image = button.dataset.image;

                        // Set values inside modal form
                        document.getElementById("edit_id").value = id;
                        document.getElementById("edit_sub_name").value = sub_name;
                        document.getElementById("edit_category_id").value = category_id;
                        document.getElementById("edit_slug").value = slug;
                        document.getElementById("edit_description").value = description;
                        document.getElementById("edit_image_preview").src = image;
                    });
                });
            });
            </script>

@endsection