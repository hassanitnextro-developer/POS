@extends('layouts.main')
@section('content')
	<div class="main-wrapper">
		<div class="page-wrapper">
			<div class="content">
				<div class="page-header">
					<div class="add-item d-flex">
						<div class="page-title">
							<h4>New Product</h4>
							<h6>Create new product</h6>
						</div>
					</div>
					<ul class="table-top-head">
						<li>
							<div class="page-btn">
								<a href="{{route('product')}}" class="btn btn-secondary"><i data-feather="arrow-left" class="me-2"></i>Back to Product</a>
							</div>
						</li>
						<li>
							<a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i data-feather="chevron-up" class="feather-chevron-up"></i></a>
						</li>
					</ul>
				</div>

				<form action="{{route('storeProduct')}}" method="post" enctype="multipart/form-data">
                    @csrf
					<div class="card">
						<div class="card-body add-product pb-0">
							<div class="accordion-card-one accordion" id="accordionExample">
								<div class="accordion-item">
									<div class="accordion-header" id="headingOne">
										<div class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapseOne"  aria-controls="collapseOne">
											<div class="addproduct-icon">
												<h5><i data-feather="info" class="add-info"></i><span>Product Information</span></h5>
												<a href="javascript:void(0);"><i data-feather="chevron-down" class="chevron-down-add"></i></a>
											</div>
										</div>
									</div>
									<div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
									<div class="accordion-body">
										<div class="row">
											<div class="form-group col-lg-6">
                                                <label for="warehouse_id">Warehouse</label>
                                                <select name="warehouse_id" id="warehouse" class="form-control @error('warehouse_id') is-invalid @enderror">
                                                    <option value="">Select Warehouse</option>
                                                    @foreach ($warehouses as $warehouse)
                                                        <option value="{{ $warehouse->id }}" {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>{{ $warehouse->warehouse_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('warehouse_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group col-lg-6">
                                                <label for="store_id">Store</label>
                                                <select name="store_id" id="store" class="form-control @error('store_id') is-invalid @enderror">
                                                    <option value="">Select Store</option>
                                                    @if(old('warehouse_id'))
                                                        @php
                                                            $stores = \App\Models\Store::where('warehouse_id', old('warehouse_id'))->get();
                                                        @endphp
                                                        @foreach($stores as $store)
                                                            <option value="{{ $store->id }}" {{ old('store_id') == $store->id ? 'selected' : '' }}>{{ $store->store_name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                @error('store_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
										</div>
										<div class="row">
											<div class="col-lg-4 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <label class="form-label">Product Name</label>
                                                    <input type="text" class="form-control @error('pName') is-invalid @enderror" placeholder="Enter Product Name" name="pName" value="{{ old('pName') }}">
                                                    @error('pName')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-lg-4 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <label class="form-label">Slug</label>
                                                    <input type="text" class="form-control @error('slug') is-invalid @enderror" name="slug" placeholder="Slug" value="{{ old('slug') }}">
                                                    @error('slug')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
											<div class="col-lg-4 col-sm-6 col-12">
												<div class="input-blocks add-product list">
													<label>SKU</label>
													<input type="text" class="form-control @error('sku') is-invalid @enderror" placeholder="Enter SKU" name="sku" value="{{ old('sku') }}">
													<button type="button" class="btn btn-primaryadd" id="generateSku">
														Generate Code
													</button>
                                                    @error('sku')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
												</div>
											</div>
										</div>
										<div class="addservice-info">
											<div class="row">
												<div class="col-lg-6 col-sm-6 col-12">
													<div class="mb-3 add-product">
														<div class="add-newplus">
															<label class="form-label">Category</label>
															<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#add-units-category"><i data-feather="plus-circle" class="plus-down-add"></i><span>Add
																	New</span></a>
														</div>
														<select class="form-control select @error('category_id') is-invalid @enderror" name="category_id" id="category">
															<option value="">Select Category</option>
                                                            @foreach ($category as $item )
                                                            <option value="{{$item->id}}" {{ old('category_id') == $item->id ? 'selected' : '' }}>{{$item->category}}</option>
                                                            @endforeach
														</select>
                                                        @error('category_id')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
													</div>
												</div>
												<div class="col-lg-6 col-sm-6 col-12">
													<div class="mb-3 add-product">
														<label class="form-label">Sub Category</label>
														<select name="subCategory_id" id="subCategory" class="form-control @error('subCategory_id') is-invalid @enderror">
                                                            <option value="">Select SubCategory</option>
                                                            @if(old('category_id'))
                                                                @php
                                                                    $subcategories = \App\Models\SubCategory::where('category_id', old('category_id'))->get();
                                                                @endphp
                                                                @foreach($subcategories as $subcategory)
                                                                    <option value="{{ $subcategory->id }}" {{ old('subCategory_id') == $subcategory->id ? 'selected' : '' }}>{{ $subcategory->sub_name }}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                        @error('subCategory_id')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
													</div>
												</div>
											</div>
										</div>
										<div class="add-product-new">
											<div class="row">
												<div class="col-lg-4 col-sm-6 col-12">
													<div class="mb-3 add-product">
														<div class="add-newplus">
															<label class="form-label">Brand</label>
															<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#add-units-brand"><i data-feather="plus-circle" class="plus-down-add"></i><span>Add New</span></a>
														</div>
														<select class="select form-control @error('brand_id') is-invalid @enderror" name="brand_id">
															<option value="">Choose</option>
                                                            @foreach ($brand as $item)
                                                                <option value="{{$item->id}}" {{ old('brand_id') == $item->id ? 'selected' : '' }}>{{$item->brand_name}}</option>
                                                            @endforeach
														</select>
                                                        @error('brand_id')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
													</div>
												</div>
												<div class="col-lg-4 col-sm-6 col-12">
													<div class="mb-3 add-product">
														<div class="add-newplus">
															<label class="form-label">Unit</label>
															<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#add-unit"><i data-feather="plus-circle" class="plus-down-add"></i><span>Add New</span></a>
														</div>
														<select class="select form-control @error('unit_id') is-invalid @enderror" name="unit_id">
															<option value="">Choose</option>
                                                            @foreach ($unit as $item)
                                                                <option value="{{$item->id}}" {{ old('unit_id') == $item->id ? 'selected' : '' }}>{{$item->name}}</option>
                                                            @endforeach
														</select>
                                                        @error('unit_id')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
													</div>
												</div>
												<div class="col-lg-4 col-sm-6 col-12">
													<div class="mb-3 add-product">
														<label class="form-label">Selling Type</label>
														<select class="select form-control @error('selling_type') is-invalid @enderror" name="selling_type">
															<option value="">Choose</option>
															<option value="transactional" {{ old('selling_type') == 'transactional' ? 'selected' : '' }}>Transactional selling</option>
															<option value="solution" {{ old('selling_type') == 'solution' ? 'selected' : '' }}>Solution selling</option>
														</select>
                                                        @error('selling_type')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
													</div>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-lg-6 col-sm-6 col-12">
												<div class="mb-3 add-product">
													<label class="form-label">Barcode Number</label>
													<input type="text" name="barcode_number" class="form-control @error('barcode_number') is-invalid @enderror" value="{{ old('barcode_number') }}">
                                                    @error('barcode_number')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
												</div>
											</div>
											<div class="col-lg-6 col-sm-6 col-12">
												<div class="input-blocks add-product list">
													<label>Item Code</label>
													<input type="text" class="form-control list @error('item_code') is-invalid @enderror"  placeholder="Please Enter Item Code" name="item_code" value="{{ old('item_code') }}">
													<button type="button" class="btn btn-primaryadd" id="generateItemCode">
														Generate Code
													</button>
                                                    @error('item_code')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
												</div>
											</div>
										</div>
										<!-- Editor -->
                                        <div class="col-lg-12">
                                            <div class="input-blocks summer-description-box transfer mb-3">
                                                <label>Description</label>
                                                <textarea class="form-control h-100 @error('description') is-invalid @enderror" rows="5" name="description">{{ old('description') }}</textarea>
                                                <p class="mt-1">Maximum 2000 Characters</p>
                                                @error('description')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <!-- /Editor -->
									</div>
									</div>
								</div>
							</div>
							<!-- Rest of your form remains the same -->
							<div class="accordion-card-one accordion" id="accordionExample2">
								<div class="accordion-item">
									<div class="accordion-header" id="headingTwo">
									<div class="accordion-button"  data-bs-toggle="collapse" data-bs-target="#collapseTwo"  aria-controls="collapseTwo">
										<div class="text-editor add-list">
											<div class="addproduct-icon list icon">
												<h5><i data-feather="life-buoy" class="add-info"></i><span>Pricing & Stocks</span></h5>
												<a href="javascript:void(0);"><i data-feather="chevron-down" class="chevron-down-add"></i></a>
											</div>
										</div>
									</div>
									</div>
									<div id="collapseTwo" class="accordion-collapse collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample2">
										<div class="accordion-body">
											<div class="tab-content" id="pills-tabContent">
												<div class="tab-pane fade show active" id="pills-home" role="tabpanel"
													aria-labelledby="pills-home-tab">
													<div class="row">
                                                        <div class="col-lg-12 col-sm-6 col-lg-12">
                                                            <div class="mb-3 add-product">
                                                                <label class="form-label">Product Color</label>
                                                                <div class="d-flex align-items-center">
                                                                    <!-- Color Code Input -->
                                                                    <input
                                                                        type="text"
                                                                        class="form-control me-2 @error('color_code') is-invalid @enderror"
                                                                        id="colorCode"
                                                                        name="color_code"
                                                                        value="{{ old('color_code', '#000000') }}"
                                                                        readonly
                                                                        style="max-width: 150px;"
                                                                    >

                                                                    <!-- Color Picker Box (Right Side) -->
                                                                    <input
                                                                        type="color"
                                                                        class="form-control form-control-color border-0 p-0 @error('color') is-invalid @enderror"
                                                                        name="color"
                                                                        id="colorPicker"
                                                                        value="{{ old('color', '#000000') }}"
                                                                        title="Choose your color"
                                                                        style="width: 40px; height: 40px; cursor: pointer;"
                                                                    >
                                                                </div>
                                                                @error('color_code')
                                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                @enderror
                                                                @error('color')
                                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>

														<div class="col-lg-4 col-sm-6 col-12">
															<div class="input-blocks add-product">
																<label>Quantity</label>
																<input type="number" class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity') }}">
                                                                @error('quantity')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
															</div>
														</div>
														<div class="col-lg-4 col-sm-6 col-12">
															<div class="input-blocks add-product">
																<label>Price</label>
																<input type="number" class="form-control @error('price') is-invalid @enderror" name="price" value="{{ old('price') }}">
                                                                @error('price')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
															</div>
														</div>
														<div class="col-lg-4 col-sm-6 col-12">
															<div class="input-blocks add-product">
																<label>Tax Type</label>
																<select class="select form-control @error('tax_type') is-invalid @enderror" name="tax_type">
																	<option value="0" {{ old('tax_type') == '0' ? 'selected' : '' }}>Exclusive</option>
																	<option value="1" {{ old('tax_type') == '1' ? 'selected' : '' }}>Sales Tax</option>
																</select>
                                                                @error('tax_type')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-lg-4 col-sm-6 col-12">
															<div class="input-blocks add-product">
																<label>Discount Type</label>
																<select class="select form-control @error('discount_type') is-invalid @enderror" name="discount_type">
																	<option value="">Choose</option>
																	<option value="0" {{ old('discount_type') == '0' ? 'selected' : '' }}>Percentage</option>
																	<option value="1" {{ old('discount_type') == '1' ? 'selected' : '' }}>Cash</option>
																</select>
                                                                @error('discount_type')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
															</div>
														</div>
														<div class="col-lg-4 col-sm-6 col-12">
															<div class="input-blocks add-product">
																<label>Discount Value</label>
																<input type="number" placeholder="Choose" name="discount_value" class=" form-control @error('discount_value') is-invalid @enderror" value="{{ old('discount_value') }}">
                                                                @error('discount_value')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
															</div>
														</div>
														<div class="col-lg-4 col-sm-6 col-12">
															<div class="input-blocks add-product">
																<label>Quantity Alert</label>
																<input type="number" class="form-control @error('quantity_alert') is-invalid @enderror" name="quantity_alert" value="{{ old('quantity_alert') }}">
                                                                @error('quantity_alert')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
															</div>
														</div>
													</div>
													<!-- Images Section -->
                                                    <div class="accordion-card-one accordion" id="accordionExample3">
                                                        <div class="accordion-item">
                                                            <div class="accordion-header" id="headingThree">
                                                                <div class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-controls="collapseThree">
                                                                    <div class="addproduct-icon list">
                                                                        <h5><i data-feather="image" class="add-info"></i><span>Images</span></h5>
                                                                        <a href="javascript:void(0);"><i data-feather="chevron-down" class="chevron-down-add"></i></a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="collapseThree" class="accordion-collapse collapse show" aria-labelledby="headingThree" data-bs-parent="#accordionExample3">
                                                                <div class="accordion-body">
                                                                    <div class="text-editor add-list add">
                                                                        <div class="col-lg-12">
                                                                            <div class="add-choosen">
                                                                                <div class="input-blocks">
                                                                                    <div class="image-upload">
                                                                                        <input type="file" name="images[]" multiple id="imageUpload"
                                                                                            class="@error('images') is-invalid @enderror @error('images.*') is-invalid @enderror"
                                                                                            accept="image/*">
                                                                                        <div class="image-uploads">
                                                                                            <i data-feather="plus-circle" class="plus-down-add me-0"></i>
                                                                                            <h4>Add Images</h4>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <!-- Image Preview Container -->
                                                                                <div class="image-preview-container mt-3" id="imagePreviewContainer" style="display: flex; flex-wrap: wrap; gap: 10px;">
                                                                                    <!-- New images preview will appear here -->
                                                                                </div>

                                                                                @error('images')
                                                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                                @enderror
                                                                                @error('images.*')
                                                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                                @enderror
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="accordion-card-one accordion" id="accordionExample4">
								<div class="accordion-item">
									<div class="accordion-header" id="headingFour">
										<div class="accordion-button"  data-bs-toggle="collapse" data-bs-target="#collapseFour"  aria-controls="collapseFour">
										<div class="text-editor add-list">
											<div class="addproduct-icon list">
												<h5><i data-feather="list" class="add-info"></i><span>Custom Fields</span></h5>
												<a href="javascript:void(0);"><i data-feather="chevron-down" class="chevron-down-add"></i></a>
											</div>
										</div>
										</div>
									</div>
									<div id="collapseFour" class="accordion-collapse collapse show" aria-labelledby="headingFour" data-bs-parent="#accordionExample4">
										<div class="accordion-body">
											<div class="text-editor add-list add">
												<div class="row">
                                                    <div class="col-lg-4 col-sm-6 col-12">
                                                        <div class="mb-3 add-product">
                                                            <label class="form-label">Warranty</label>
                                                            <select class="select form-control @error('warranty_id') is-invalid @enderror" name="warranty_id">
                                                                <option value="">Choose</option>
                                                                @foreach ($warranty as $item)
                                                                    <option value="{{$item->id}}" {{ old('warranty_id') == $item->id ? 'selected' : '' }}>{{$item->warranty_name}}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('warranty_id')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
													<div class="col-lg-4 col-sm-6 col-12">
														<div class="input-blocks">
															<label>Manufactured Date</label>
															<div class="input-groupicon calender-input">
																<i data-feather="calendar" class="info-img"></i>
																<input type="date" class="datetimepicker form-control @error('manufactured_date') is-invalid @enderror" placeholder="Choose Date" name="manu_date" value="{{ old('manufactured_date') }}">
															</div>
                                                            @error('manufactured_date')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
														</div>
													</div>
													<div class="col-lg-4 col-sm-6 col-12">
														<div class="input-blocks">
															<label>Expiry On</label>
															<div class="input-groupicon calender-input">
																<i data-feather="calendar" class="info-img"></i>
																<input type="date" class="datetimepicker form-control @error('expiry_date') is-invalid @enderror" placeholder="Choose Date" name="exp_date" value="{{ old('expiry_date') }}">
															</div>
                                                            @error('expiry_date')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-12">
						<div class="btn-addproduct mb-4">
							<a href="{{ route('product') }}" class="btn btn-cancel me-2">Cancel</a>
							<button type="submit" class="btn btn-submit">Save Product</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>


	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Category change event for subcategories
            $('select[name="category_id"]').on('change', function() {
                var category_id = $(this).val();

                if (category_id) {
                    $.ajax({
                        url: '/dashboard/getSubcategories/' + category_id,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#subCategory').empty();
                            // $('#subCategory').append('<option value="">Select SubCategory</option>');
                            $.each(data, function(key, value) {
                                $('#subCategory').append('<option value="' + value.id + '">' + value.sub_name + '</option>');
                            });

                            // Set old value after populating
                            var oldSubCategory = "{{ old('subCategory_id') }}";
                            if (oldSubCategory) {
                                $('#subCategory').val(oldSubCategory);
                            }
                        }
                    });
                } else {
                    $('#subCategory').empty();
                    $('#subCategory').append('<option value="">Select SubCategory</option>');
                }
            });

            // Warehouse change event for stores
            $('#warehouse').on('change', function() {
                var warehouse_id = $(this).val();

                if (warehouse_id) {
                    $.ajax({
                        url: '/dashboard/getStores/' + warehouse_id,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            console.log(data);
                            $('#store').empty();
                            // $('#store').append('<option value="">Select Store</option>');
                            $.each(data, function(key, value) {
                                $('#store').append('<option value="' + value.id + '">' + value.store_name + '</option>');
                            });

                            // Set old value after populating
                            var oldStore = "{{ old('store_id') }}";
                            if (oldStore) {
                                $('#store').val(oldStore);
                            }
                        }
                    });
                } else {
                    $('#store').empty();
                    $('#store').append('<option value="">Select Store</option>');
                }
            });

            // Product Name to Slug conversion
            $('input[name="pName"]').on('keyup', function() {
                let productName = $(this).val();

                let slug = productName
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');

                $('input[name="slug"]').val(slug);
            });

            // Generate SKU
            $('#generateSku').on('click', function() {
                let sku = 'SKU-' + Math.random().toString(36).substr(2, 9).toUpperCase();
                $('input[name="sku"]').val(sku);
            });

            // Generate Item Code
            $('#generateItemCode').on('click', function() {
                let itemCode = Math.floor(1000000000 + Math.random() * 9000000000);
                $('input[name="item_code"]').val(itemCode);
            });

            // Preselect values if there are old inputs (after validation error)
            @if(old('category_id'))
                $('select[name="category_id"]').trigger('change');
            @endif

            @if(old('warehouse_id'))
                $('#warehouse').trigger('change');
            @endif
        });
    </script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const picker = document.getElementById('colorPicker');
        const code = document.getElementById('colorCode');

        // Set initial values from old input
        const oldColor = "{{ old('color', '#000000') }}";
        const oldColorCode = "{{ old('color_code', '#000000') }}";

        picker.value = oldColor;
        code.value = oldColorCode;

        picker.addEventListener('input', function() {
            code.value = picker.value;
        });
    });
</script>
<script>
    $(document).ready(function() {
        // Image Preview Functionality
        $('#imageUpload').on('change', function() {
            const files = this.files;
            const previewContainer = $('#imagePreviewContainer');

            // Clear previous previews
            previewContainer.empty();

            if (files.length > 0) {
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];

                    // Check if file is an image
                    if (file.type.match('image.*')) {
                        const reader = new FileReader();

                        reader.onload = function(e) {
                            // Create preview container
                            const previewDiv = $('<div>').addClass('phone-img position-relative');
                            previewDiv.css({
                                'width': '100px',
                                'height': '100px',
                                'border': '2px solid #ddd',
                                'border-radius': '8px',
                                'overflow': 'hidden',
                                'margin': '5px'
                            });

                            // Create image element
                            const img = $('<img>').attr({
                                'src': e.target.result,
                                'alt': 'Preview Image'
                            }).css({
                                'width': '100%',
                                'height': '100%',
                                'object-fit': 'cover'
                            });

                            // Create remove button
                            const removeBtn = $('<a>').attr({
                                'href': 'javascript:void(0);',
                                'class': 'remove-preview'
                            }).html('<i data-feather="x" class="text-white"></i>')
                            .css({
                                'position': 'absolute',
                                'top': '-8px',
                                'right': '-8px',
                                'background': '#ff0000',
                                'border-radius': '50%',
                                'width': '24px',
                                'height': '24px',
                                'display': 'flex',
                                'align-items': 'center',
                                'justify-content': 'center',
                                'cursor': 'pointer',
                                'font-size': '12px'
                            });

                            // Add click event to remove button
                            removeBtn.on('click', function() {
                                previewDiv.remove();
                                // Remove the file from input
                                removeFileFromInput(file);
                            });

                            // Append elements to preview container
                            previewDiv.append(img).append(removeBtn);
                            previewContainer.append(previewDiv);

                            // Initialize Feather Icons for new buttons
                            feather.replace();
                        }

                        reader.readAsDataURL(file);
                    }
                }
            }
        });

        // Function to remove file from input
        function removeFileFromInput(fileToRemove) {
            const input = $('#imageUpload')[0];
            const files = Array.from(input.files);
            const updatedFiles = files.filter(file => file !== fileToRemove);

            // Create new FileList using DataTransfer
            const dt = new DataTransfer();
            updatedFiles.forEach(file => dt.items.add(file));
            input.files = dt.files;
        }

        // Initialize Feather Icons
        feather.replace();
    });
</script>
@endsection