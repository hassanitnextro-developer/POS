@extends('layouts.main')
@section('content')		<!-- Main Wrapper -->
        <div class="main-wrapper">
			<div class="page-wrapper">
				<div class="content">
					<div class="page-header d-flex justify-content-between align-items-center">
                        <div class="page-title">
                            <h4>Product Details</h4>
                            <h6>Full details of a product</h6>
                        </div>
                        <div class="page-btn">
                            <a href="{{ route('product') }}" class="btn btn-secondary">
                                <i data-feather="arrow-left" class="me-2"></i>Back
                            </a>
                        </div>
                    </div>
					<!-- /add -->
					<div class="row">
						<div class="col-lg-8 col-sm-12">
							<div class="card">
								<div class="card-body">
									<div class="bar-code-view" style="text-align: center;">
                                        <div style="display: inline-block;">
                                            {!! DNS1D::getBarcodeHTML($product->barcodeNumber, 'C128') !!}
                                            <p style="margin: 0; text-align: center; font-weight: bold;">{{$product->barcodeNumber}}</p>
                                        </div>
                                        <a class="printimg" style="display: block; margin-top: 5px;">
                                            <img src="{{asset('assets/img/icons/printer.svg')}}" alt="print">
                                        </a>
                                    </div>
									<div class="productdetails">
										<ul class="product-bar">
											<li>
												<h4>Product</h4>
												<h6>{{$product->pName}}	</h6>
											</li>
											<li>
												<h4>Category</h4>
												<h6>{{$product->category->category}}</h6>
											</li>
											<li>
												<h4>Sub Category</h4>
												<h6>{{$product->subcategory->sub_name}}</h6>
											</li>
											<li>
												<h4>Brand</h4>
												<h6>{{$product->brand->brand_name}}</h6>
											</li>
											<li>
												<h4>Unit</h4>
												<h6>{{$product->unit->shortName}}</h6>
											</li>
											<li>
												<h4>SKU</h4>
												<h6>{{$product->sku}}</h6>
											</li>
											<li>
												<h4>Minimum Qty</h4>
												<h6>{{$product->price_and_stock->quantity_alert}}</h6>
											</li>
											<li>
												<h4>Quantity</h4>
												<h6>{{$product->price_and_stock->quantity}}</h6>
											</li>
											<li>
												<h4>Tax Type</h4>
												<h6>{{$product->price_and_stock->tax_type}}</h6>
											</li>
											<li>
												<h4>Discount Type</h4>
												<h6>{{$product->price_and_stock->discount_type}}</h6>
											</li>
											<li>
												<h4>Price</h4>
												<h6>{{$product->price_and_stock->price}}</h6>
											</li>
											<li>
												<h4>Description</h4>
												<h6>{{$product->description}}</h6>
											</li>
										</ul>
									</div>
								</div>
							</div>
						</div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="card">
                                <div class="card-header text-center">
                                    <h5 class="mb-0">Product Images</h5>
                                </div>
                                <div class="card-body">
                                    <div class="slider-product-details">
                                        <div class="owl-carousel owl-theme product-slide">
                                            @if(!empty($product->productImages) && $product->productImages->count() > 0)
                                                @foreach ($product->productImages as $img)
                                                    <div class="slider-product text-center">
                                                        <img src="{{ asset($img->image) }}"
                                                             alt="product"
                                                             style="width: 100%; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.15);">
                                                        <h5 class="mt-2 text-muted">{{ $product->pName }}</h5>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="slider-product text-center">
                                                    <img src="{{ asset('upload/no-image.png') }}"
                                                         alt="no image"
                                                         style="width: 100%; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.15);">
                                                    <h6 class="mt-2 text-muted">No Image Found</h6>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


					</div>

					<!-- /add -->
				</div>
			</div>
        </div>
		<!-- /Main Wrapper -->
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


@endsection