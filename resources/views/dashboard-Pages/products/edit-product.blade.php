@extends('layouts.main')
@section('content')
	<div class="main-wrapper">
		<div class="page-wrapper">
			<div class="content">
				<div class="page-header">
					<div class="add-item d-flex">
						<div class="page-title">
							<h4>Edit Product</h4>
							<h6>Update product information</h6>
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

                <form action="{{ route('update.product', $product->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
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
                                                        <option value="{{ $warehouse->id }}" {{ old('warehouse_id', $product->warehouse_id) == $warehouse->id ? 'selected' : '' }}>{{ $warehouse->warehouse_name }}</option>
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
                                                    @foreach ($product->warehouse->stores as $store)
                                                        <option value="{{ $store->id }}" {{ old('store_id', $product->store_id) == $store->id ? 'selected' : '' }}>{{ $store->store_name }}</option>
                                                    @endforeach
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
                                                    <input type="text" class="form-control @error('pName') is-invalid @enderror" placeholder="Enter Product Name" name="pName" value="{{ old('pName', $product->pName) }}">
                                                    @error('pName')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-lg-4 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <label class="form-label">Slug</label>
                                                    <input type="text" class="form-control @error('slug') is-invalid @enderror" name="slug" placeholder="Slug" value="{{ old('slug', $product->slug) }}">
                                                    @error('slug')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
											<div class="col-lg-4 col-sm-6 col-12">
												<div class="input-blocks add-product list">
													<label>SKU</label>
													<input type="text" class="form-control @error('sku') is-invalid @enderror" placeholder="Enter SKU" name="sku" value="{{ old('sku', $product->sku) }}">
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
															<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#add-units-category"><i data-feather="plus-circle" class="plus-down-add"></i><span>Add New</span></a>
														</div>
														<select class="form-control select @error('category_id') is-invalid @enderror" name="category_id" id="category">
															<option value="">Select Category</option>
                                                            @foreach ($category as $item )
                                                            <option value="{{$item->id}}" {{ old('category_id', $product->category_id) == $item->id ? 'selected' : '' }}>{{$item->category}}</option>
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
                                                            @foreach ($product->category->subcategories as $subcategory)
                                                                <option value="{{ $subcategory->id }}" {{ old('subCategory_id', $product->subcategory_id) == $subcategory->id ? 'selected' : '' }}>{{ $subcategory->sub_name }}</option>
                                                            @endforeach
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
                                                                <option value="{{$item->id}}" {{ old('brand_id', $product->brand_id) == $item->id ? 'selected' : '' }}>{{$item->brand_name}}</option>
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
                                                                <option value="{{$item->id}}" {{ old('unit_id', $product->unit_id) == $item->id ? 'selected' : '' }}>{{$item->name}}</option>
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
															<option value="transactional" {{ old('selling_type', $product->selling_type) == 'transactional' ? 'selected' : '' }}>Transactional selling</option>
															<option value="solution" {{ old('selling_type', $product->selling_type) == 'solution' ? 'selected' : '' }}>Solution selling</option>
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
													<input type="text" name="barcode_number" class="form-control @error('barcode_number') is-invalid @enderror" value="{{ old('barcode_number', $product->barcodeNumber) }}">
                                                    @error('barcode_number')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
												</div>
											</div>
											<div class="col-lg-6 col-sm-6 col-12">
												<div class="input-blocks add-product list">
													<label>Item Code</label>
													<input type="text" class="form-control list @error('item_code') is-invalid @enderror"  placeholder="Please Enter Item Code" name="item_code" value="{{ old('item_code', $product->item_code) }}">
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
                                                <textarea class="form-control h-100 @error('description') is-invalid @enderror" rows="5" name="description">{{ old('description', $product->description) }}</textarea>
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
							<!-- Pricing & Stocks Section -->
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
                                                                        value="{{ old('color_code', $product->price_and_stock->color ?? '#000000') }}"
                                                                        readonly
                                                                        style="max-width: 150px;"
                                                                    >

                                                                    <!-- Color Picker Box (Right Side) -->
                                                                    <input
                                                                        type="color"
                                                                        class="form-control form-control-color border-0 p-0 @error('color') is-invalid @enderror"
                                                                        name="color"
                                                                        id="colorPicker"
                                                                        value="{{ old('color', $product->price_and_stock->color ?? '#000000') }}"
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
																<input type="number" class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $product->price_and_stock->quantity ?? '') }}">
                                                                @error('quantity')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
															</div>
														</div>
														<div class="col-lg-4 col-sm-6 col-12">
															<div class="input-blocks add-product">
																<label>Price</label>
																<input type="number" class="form-control @error('price') is-invalid @enderror" name="price" value="{{ old('price', $product->price_and_stock->price ?? '') }}">
                                                                @error('price')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
															</div>
														</div>
														<div class="col-lg-4 col-sm-6 col-12">
															<div class="input-blocks add-product">
																<label>Tax Type</label>
																<select class="select form-control @error('tax_type') is-invalid @enderror" name="tax_type">
																	<option value="0" {{ old('tax_type', $product->price_and_stock->tax_type ?? '') == '0' ? 'selected' : '' }}>Exclusive</option>
																	<option value="1" {{ old('tax_type', $product->price_and_stock->tax_type ?? '') == '1' ? 'selected' : '' }}>Sales Tax</option>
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
																	<option value="0" {{ old('discount_type', $product->price_and_stock->discount_type ?? '') == '0' ? 'selected' : '' }}>Percentage</option>
																	<option value="1" {{ old('discount_type', $product->price_and_stock->discount_type ?? '') == '1' ? 'selected' : '' }}>Cash</option>
																</select>
                                                                @error('discount_type')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
															</div>
														</div>
														<div class="col-lg-4 col-sm-6 col-12">
															<div class="input-blocks add-product">
																<label>Discount Value</label>
																<input type="number" placeholder="Choose" name="discount_value" class=" form-control @error('discount_value') is-invalid @enderror" value="{{ old('discount_value', $product->price_and_stock->discount_value ?? '') }}">
                                                                @error('discount_value')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
															</div>
														</div>
														<div class="col-lg-4 col-sm-6 col-12">
															<div class="input-blocks add-product">
																<label>Quantity Alert</label>
																<input type="number" class="form-control @error('quantity_alert') is-invalid @enderror" name="quantity_alert" value="{{ old('quantity_alert', $product->price_and_stock->quantity_alert ?? '') }}">
                                                                @error('quantity_alert')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
															</div>
														</div>
													</div>
													<!-- Images Section -->
												<!-- Images Section -->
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

                                                                                    <!-- Image Preview Container for NEW images -->
                                                                                    <div class="image-preview-container mt-3" id="imagePreviewContainer" style="display: flex; flex-wrap: wrap; gap: 10px;">
                                                                                        <!-- New images preview will appear here -->
                                                                                    </div>

                                                                                    <!-- Display existing images -->
                                                                                    @if($product->productImages && $product->productImages->count() > 0)
                                                                                    <div class="existing-images mt-3">
                                                                                        <h6>Existing Images:</h6>
                                                                                        <div class="d-flex flex-wrap gap-2" id="existingImagesContainer">
                                                                                            @foreach($product->productImages as $image)
                                                                                                <div class="phone-img position-relative existing-image" data-image-id="{{ $image->id }}">
                                                                                                    @if(file_exists(public_path($image->image)))
                                                                                                        <img src="{{ asset($image->image) }}"
                                                                                                            alt="Product Image"
                                                                                                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px;">
                                                                                                    @else
                                                                                                        <img src="{{ asset('upload/product/' . $image->image) }}"
                                                                                                            alt="Product Image"
                                                                                                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px;">
                                                                                                    @endif
                                                                                                    <a href="javascript:void(0);" class="remove-existing-image"
                                                                                                    data-image-id="{{ $image->id }}"
                                                                                                    style="position: absolute; top: -8px; right: -8px; background: red; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                                                                                                        <i data-feather="x" class="text-white" style="width: 14px; height: 14px;"></i>
                                                                                                    </a>
                                                                                                </div>
                                                                                            @endforeach
                                                                                        </div>
                                                                                    </div>
                                                                                    @endif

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
							<!-- Custom Fields Section -->
							<!-- Custom Fields Section -->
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
                                                                    <option value="{{$item->id}}"
                                                                        {{ old('warranty_id', $product->productCustom->warranty_id ?? '') == $item->id ? 'selected' : '' }}>
                                                                        {{$item->warranty_name}}
                                                                    </option>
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
                                                                <input type="date" class="form-control @error('manu_date') is-invalid @enderror"
                                                                    name="manu_date"
                                                                    value="{{ old('manu_date', $product->productCustom->manu_date ?? '') }}">
                                                            </div>
                                                            @error('manu_date')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-sm-6 col-12">
                                                        <div class="input-blocks">
                                                            <label>Expiry On</label>
                                                            <div class="input-groupicon calender-input">
                                                                <i data-feather="calendar" class="info-img"></i>
                                                                <input type="date" class="form-control @error('exp_date') is-invalid @enderror"
                                                                    name="exp_date"
                                                                    value="{{ old('exp_date', $product->productCustom->exp_date ?? '') }}">
                                                            </div>
                                                            @error('exp_date')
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
							<button type="submit" class="btn btn-submit">Update Product</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        console.log('✅ Edit Product JS Loaded');

        // ================== INITIALIZATION ==================
        function initializeForm() {
            console.log('Initializing form...');

            // Category aur Subcategory initialize karo
            let currentCategory = "{{ $product->category_id }}";
            let currentSubCategory = "{{ $product->subcategory_id }}";

            if (currentCategory) {
                $('select[name="category_id"]').val(currentCategory);
                loadSubcategories(currentCategory, currentSubCategory);
            }

            // Warehouse aur Store initialize karo
            let currentWarehouse = "{{ $product->warehouse_id }}";
            let currentStore = "{{ $product->store_id }}";

            if (currentWarehouse) {
                $('#warehouse').val(currentWarehouse);
                loadStores(currentWarehouse, currentStore);
            }

            // Feather icons refresh karo
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        }

        // ================== CATEGORY → SUBCATEGORY ==================
        function loadSubcategories(categoryId, selectedSubId = null) {
            if (categoryId) {
                $.ajax({
                    url: '/dashboard/getSubcategories/' + categoryId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#subCategory').empty().append('<option value="">Select SubCategory</option>');
                        $.each(data, function(_, value) {
                            let selected = (selectedSubId && value.id == selectedSubId) ? 'selected' : '';
                            $('#subCategory').append('<option value="' + value.id + '" ' + selected + '>' + value.sub_name + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading subcategories:', error);
                        $('#subCategory').empty().append('<option value="">Select SubCategory</option>');
                    }
                });
            } else {
                $('#subCategory').empty().append('<option value="">Select SubCategory</option>');
            }
        }

        $('select[name="category_id"]').on('change', function() {
            let category_id = $(this).val();
            loadSubcategories(category_id);
        });

        // ================== WAREHOUSE → STORE ==================
        function loadStores(warehouseId, selectedStoreId = null) {
            if (warehouseId) {
                $.ajax({
                    url: '/dashboard/getStores/' + warehouseId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#store').empty().append('<option value="">Select Store</option>');
                        $.each(data, function(_, value) {
                            let selected = (selectedStoreId && value.id == selectedStoreId) ? 'selected' : '';
                            $('#store').append('<option value="' + value.id + '" ' + selected + '>' + value.store_name + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading stores:', error);
                        $('#store').empty().append('<option value="">Select Store</option>');
                    }
                });
            } else {
                $('#store').empty().append('<option value="">Select Store</option>');
            }
        }

        $('#warehouse').on('change', function() {
            let warehouse_id = $(this).val();
            loadStores(warehouse_id);
        });

        // ================== IMAGE PREVIEW (for NEW uploads) ==================
        $('#imageUpload').on('change', function(e) {
            const files = e.target.files;
            const previewContainer = $('#imagePreviewContainer');
            previewContainer.empty().show();

            console.log('Files selected:', files.length);

            if (!files.length) {
                console.log('No files selected');
                previewContainer.hide();
                return;
            }

            Array.from(files).forEach(file => {
                if (!file.type.match('image.*')) {
                    alert('Please select only image files (jpg, png, gif)');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(event) {
                    const imgSrc = event.target.result;

                    const wrapper = $('<div>')
                        .addClass('phone-img position-relative new-image-preview')
                        .css({
                            width: '100px',
                            height: '100px',
                            border: '2px solid #28a745',
                            borderRadius: '8px',
                            overflow: 'hidden',
                            margin: '5px',
                            background: '#f8f9fa'
                        });

                    const img = $('<img>')
                        .attr('src', imgSrc)
                        .attr('alt', 'Preview')
                        .css({
                            width: '100%',
                            height: '100%',
                            objectFit: 'cover'
                        });

                    const removeBtn = $('<a>')
                        .attr('href', 'javascript:void(0);')
                        .addClass('remove-preview')
                        .html('<i data-feather="x" class="text-white"></i>')
                        .css({
                            position: 'absolute',
                            top: '-8px',
                            right: '-8px',
                            background: 'red',
                            borderRadius: '50%',
                            width: '24px',
                            height: '24px',
                            display: 'flex',
                            alignItems: 'center',
                            justifyContent: 'center',
                            cursor: 'pointer',
                            fontSize: '12px'
                        })
                        .on('click', function() {
                            wrapper.remove();
                            // Agar koi preview nahi bacha toh container hide karo
                            if (previewContainer.children().length === 0) {
                                previewContainer.hide();
                            }
                        });

                    wrapper.append(img).append(removeBtn);
                    previewContainer.append(wrapper);

                    // Feather icons refresh karo
                    if (typeof feather !== 'undefined') {
                        feather.replace();
                    }
                };
                reader.readAsDataURL(file);
            });
        });

        // ================== DELETE EXISTING IMAGE ==================
        $(document).on('click', '.remove-existing-image', function(e) {
            e.preventDefault();

            const imageId = $(this).data('image-id');
            const imageElement = $(this).closest('.existing-image');
            const productId = "{{ $product->id }}";

            if (!confirm('Are you sure you want to remove this image?')) return;

            console.log('Removing image ID:', imageId);

            $.ajax({
                url: '/dashboard/remove-product-image/' + imageId,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}',
                    product_id: productId
                },
                success: function(response) {
                    console.log('Remove response:', response);
                    if (response.success) {
                        imageElement.fadeOut(300, function() {
                            $(this).remove();
                            // Agar koi existing image nahi bachi toh section hide karo
                            if (!$('#existingImagesContainer .existing-image').length) {
                                $('.existing-images').hide();
                            }
                        });
                        alert('Image removed successfully!');
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    alert('Error removing image! Please try again.');
                }
            });
        });

        // ================== COLOR PICKER SYNC ==================
        $('#colorPicker').on('input', function() {
            $('#colorCode').val($(this).val());
        });

        $('#colorCode').on('input', function() {
            $('#colorPicker').val($(this).val());
        });

        // ================== FORM INITIALIZATION ==================
        initializeForm();

        // Initial preview container hide karo
        $('#imagePreviewContainer').hide();
    });
    </script>

@endsection