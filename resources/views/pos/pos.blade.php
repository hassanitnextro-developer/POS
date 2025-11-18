@extends('pos.pos-main')
@section('content-pos')
    <style>
        .main-product-img {
            height: 116px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #e0e0e0;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: rgba(0, 0, 0, 0.6);
            border-radius: 50%;
            width: 30px;
            height: 30px;
        }

        .carousel-control-prev,
        .carousel-control-next {
            width: 10%;
        }

        .payment-method .default-cover.active {
            border: 2px solid #007bff;
            background-color: #f8f9fa;
        }
    </style>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <div class="page-wrapper pos-pg-wrapper ms-0">
            <div class="content pos-design p-0">
                <div class="btn-row d-sm-flex align-items-center">
                    <a href="javascript:void(0);" class="btn btn-secondary mb-xs-3" data-bs-toggle="modal"
                        data-bs-target="#orders">
                        <span class="me-1 d-flex align-items-center"><i data-feather="shopping-cart"
                                class="feather-16"></i></span>View Orders
                    </a>
                    <a href="javascript:void(0);" class="btn btn-info" id="resetBtn">
                        <span class="me-1 d-flex align-items-center"><i data-feather="rotate-cw"
                                class="feather-16"></i></span>Reset
                    </a>
                    <a href="javascript:void(0);" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#recents">
                        <span class="me-1 d-flex align-items-center"><i data-feather="refresh-ccw"
                                class="feather-16"></i></span>Transaction
                    </a>
                </div>
                <div class="row align-items-start pos-wrapper">
                    <div class="col-md-12 col-lg-8">
                        <div class="pos-categories tabs_wrapper">
                            <h5>Categories</h5>
                            <p>Select From Below Categories</p>
                            <ul class="tabs owl-carousel pos-category">
                                <li class="category-tab active" data-id="all">
                                    <a href="javascript:void(0);">
                                        <img src="{{ asset('assets/img/categories/category-01.png') }}"
                                            alt="All Categories">
                                    </a>
                                    <h6><a href="javascript:void(0);">All Categories</a></h6>
                                </li>

                                @foreach ($category as $item)
                                    <li class="category-tab" data-id="{{ $item->id }}">
                                        <a href="javascript:void(0);">
                                            <img src="{{ asset($item->image) }}" alt="Categories" height="80px"
                                                width="80px">
                                        </a>
                                        <h6><a href="javascript:void(0);">{{ $item->category }}</a></h6>
                                    </li>
                                @endforeach
                            </ul>
                            <div class="pos-products">
                                <div class="d-flex align-items-center justify-content-between">
                                    <h5 class="mb-3">Products</h5>
                                </div>

                                <div class="row g-3" id="products-container">
                                    <!-- Products will be loaded here via JavaScript -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 col-lg-4 ps-0">
                        <aside class="product-order-list">
                            <div class="head d-flex align-items-center justify-content-between w-100">
                                <div>
                                    <h5>Order List</h5>
                                    <button id="newTransactionBtn" class="btn btn-primary">New Transaction</button><br>
                                    <span>Transaction ID: <b id="transactionCode">---</b></span>
                                </div>
                                <div>
                                    <a class="confirm-text" href="javascript:void(0);" id="clearAllBtn">
                                        <i data-feather="trash-2" class="feather-16 text-danger"></i>
                                    </a>
                                    <a href="javascript:void(0);" class="text-default">
                                        <i data-feather="more-vertical" class="feather-16"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="customer-info block-section">
                                <h6>Customer Information</h6>
                                <div class="input-block d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <select class="select" id="customerSelect" name="customer_id">
                                            <option value="">Walk in Customer</option>
                                            @foreach ($customer as $item)
                                                <option value="{{ $item->id }}">{{ $item->customer_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <a href="#" class="btn btn-primary btn-icon" data-bs-toggle="modal"
                                        data-bs-target="#create">
                                        <i data-feather="user-plus" class="feather-16"></i>
                                    </a>
                                </div>
                                <div class="input-block">
                                    <select id="categoryDropdown" class="form-select">
                                        <option value="all">All Categories</option>
                                        @foreach ($category as $item)
                                            <option value="{{ $item->id }}">{{ $item->category }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="product-added block-section">
                                <div class="head-text d-flex align-items-center justify-content-between">
                                    <h6 class="d-flex align-items-center mb-0">
                                        Product Added <span class="count badge bg-primary ms-2">0</span>
                                    </h6>
                                    <a href="javascript:void(0);" id="clearCart"
                                        class="d-flex align-items-center text-danger">
                                        <span class="me-1"><i data-feather="x" class="feather-16"></i></span>Clear all
                                    </a>
                                </div>

                                <div class="product-wrap" style="max-height: 300px; overflow-y: auto;">
                                    <!-- Cart items will be rendered here -->
                                </div>
                            </div>

                            <div class="block-section">
                                <div class="selling-info">
                                    <div class="row">
                                        <div class="col-12 col-sm-4">
                                            <div class="input-block">
                                                <label>Order Tax</label>
                                                <select id="taxSelect" class="select">
                                                    <option value="0">GST 0%</option>
                                                    <option value="5">GST 5%</option>
                                                    <option value="10">GST 10%</option>
                                                    <option value="15">GST 15%</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div class="input-block">
                                                <label>Shipping</label>
                                                <select id="shippingSelect" class="select">
                                                    <option value="0">0</option>
                                                    <option value="15">15</option>
                                                    <option value="20">20</option>
                                                    <option value="25">25</option>
                                                    <option value="30">30</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div class="input-block">
                                                <label>Discount</label>
                                                <select id="discountSelect" class="select">
                                                    <option value="0">0%</option>
                                                    <option value="5">5%</option>
                                                    <option value="10">10%</option>
                                                    <option value="15">15%</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="order-total">
                                    <table class="table table-responsive table-borderless">
                                        <tr>
                                            <td>Sub Total</td>
                                            <td class="text-end" id="transactionSubtotal">Rs. 0.00</td>
                                        </tr>
                                        <tr>
                                            <td>Tax (<span id="taxPercent">0</span>%)</td>
                                            <td class="text-end" id="transactionTax">Rs. 0.00</td>
                                        </tr>
                                        <tr>
                                            <td>Shipping</td>
                                            <td class="text-end" id="transactionShipping">Rs. 0.00</td>
                                        </tr>
                                        <tr>
                                            <td class="text-danger">Discount (<span id="discountPercent">0</span>%)</td>
                                            <td class="text-end text-danger" id="transactionDiscount">Rs. 0.00</td>
                                        </tr>
                                        <tr class="border-top">
                                            <td><strong>Total</strong></td>
                                            <td class="text-end"><strong id="grandTotal">Rs. 0.00</strong></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <div class="block-section payment-method">
                                <h6>Payment Method</h6>
                                <div class="row d-flex align-items-center justify-content-center methods">
                                    <div class="col-md-6 col-lg-4 item">
                                        <div class="default-cover payment-option" data-method="Cash">
                                            <a href="javascript:void(0);">
                                                <img src="{{ asset('assets/img/icons/cash-pay.svg') }}"
                                                    alt="Payment Method">
                                                <span>Cash</span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4 item">
                                        <div class="default-cover payment-option" data-method="Debit Card">
                                            <a href="javascript:void(0);">
                                                <img src="{{ asset('assets/img/icons/credit-card.svg') }}"
                                                    alt="Payment Method">
                                                <span>Debit Card</span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4 item">
                                        <div class="default-cover payment-option" data-method="Scan">
                                            <a href="javascript:void(0);">
                                                <img src="{{ asset('assets/img/icons/qr-scan.svg') }}"
                                                    alt="Payment Method">
                                                <span>Scan</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid btn-block">
                                <a class="btn btn-secondary" href="" id="grandTotalBtn">
                                    Grand Total : Rs. 0.00
                                </a>
                            </div>

                            <div class="btn-row d-sm-flex align-items-center justify-content-between">
                                <a href="javascript:void(0);" class="btn btn-info btn-icon flex-fill"
                                    data-bs-toggle="modal" data-bs-target="#hold-order">
                                    <span class="me-1 d-flex align-items-center"><i data-feather="pause"
                                            class="feather-16"></i></span>Hold
                                </a>
                                <a href="javascript:void(0);" class="btn btn-danger btn-icon flex-fill" id="voidBtn">
                                    <span class="me-1 d-flex align-items-center"><i data-feather="trash-2"
                                            class="feather-16"></i></span>Void
                                </a>
                                <a href="javascript:void(0);" class="btn btn-success btn-icon flex-fill" id="paymentBtn">
                                    <span class="me-1 d-flex align-items-center"><i data-feather="credit-card"
                                            class="feather-16"></i></span>Payment
                                </a>
                            </div>
                        </aside>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Main Wrapper -->

    <!-- /Main Wrapper -->

    <!-- Payment Completed -->
    <!-- Payment Completed Modal -->
    <div class="modal fade modal-default" id="payment-completed" aria-labelledby="payment-completed">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <form>
                        <div class="icon-head">
                            <a href="javascript:void(0);">
                                <i data-feather="check-circle" class="feather-40"></i>
                            </a>
                        </div>
                        <h4>Payment Completed</h4>
                        <p class="mb-0">Do you want to Print Receipt for the Completed Order</p>
                        <div class="modal-footer d-sm-flex justify-content-between">
                            <button type="button" class="btn btn-primary flex-fill" data-bs-toggle="modal"
                                data-bs-target="#print-receipt">
                                Print Receipt<i class="feather-arrow-right-circle icon-me-5"></i>
                            </button>
                            <button type="button" class="btn btn-secondary flex-fill" id="nextOrderBtn">
                                Next Order<i class="feather-arrow-right-circle icon-me-5"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Payment Completed -->

    <!-- Print Receipt -->

<div class="modal fade modal-default" id="print-receipt" aria-labelledby="print-receipt">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="d-flex justify-content-end p-3">
                <button type="button" class="close p-0" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="icon-head text-center">
                    <a href="javascript:void(0);">
                        <img src="https://www.itnextro.com/uploads/websetting/1760609557_logo.png" width="100" height="30" alt="Receipt Logo">
                    </a>
                </div>
                <div class="text-center info text-center">
                    <h6>IT Nextro</h6>
                    <p class="mb-0">Phone Number: 03000000</p>
                    <p class="mb-0">Email: <a href="mailto:example@gmail.com">example@gmail.com</a></p>
                </div>
                <div class="tax-invoice">
                    <h6 class="text-center">Tax Invoice</h6>
                    <div class="row">
                        <div class="col-sm-12 col-md-6">
                            <div class="invoice-user-name"><span>Name: </span><span id="receiptCustomerName">Walk-in Customer</span></div>
                            <div class="invoice-user-name"><span>Invoice No: </span><span id="receiptInvoiceNo">---</span></div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="invoice-user-name"><span>Customer Id: </span><span id="receiptCustomerId">---</span></div>
                            <div class="invoice-user-name"><span>Date: </span><span id="receiptDate">---</span></div>
                        </div>
                    </div>
                </div>
                <table class="table-borderless w-100 table-fit mt-3">
                    <thead>
                        <tr>
                            <th># Item</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody id="receiptItemsBody">
                        <!-- Items will be dynamically inserted here -->
                    </tbody>
                </table>
                <div class="receipt-totals mt-3">
                    <table class="table-borderless w-100">
                        <tr>
                            <td>Sub Total :</td>
                            <td class="text-end" id="receiptSubtotal">Rs. 0.00</td>
                        </tr>
                        <tr>
                            <td>Discount (<span id="receiptDiscountPercent">0</span>%) :</td>
                            <td class="text-end" id="receiptDiscount">-Rs. 0.00</td>
                        </tr>
                        <tr>
                            <td>Shipping :</td>
                            <td class="text-end" id="receiptShipping">Rs. 0.00</td>
                        </tr>
                        <tr>
                            <td>Tax (<span id="receiptTaxPercent">0</span>%) :</td>
                            <td class="text-end" id="receiptTax">Rs. 0.00</td>
                        </tr>
                        <tr class="border-top">
                            <td><strong>Total Bill :</strong></td>
                            <td class="text-end"><strong id="receiptTotalBill">Rs. 0.00</strong></td>
                        </tr>
                        <tr>
                            <td>Total Quantity :</td>
                            <td class="text-end" id="receiptTotalQty">0</td>
                        </tr>
                        <tr class="border-top">
                            <td><strong>Total Payable :</strong></td>
                            <td class="text-end"><strong id="receiptGrandTotal">Rs. 0.00</strong></td>
                        </tr>
                    </table>
                </div>
                <div class="text-center invoice-bar mt-4">
                    <p>**VAT against this challan is payable through central registration. Thank you for your business!</p>
                    <a href="javascript:void(0);">
                        <img src="{{ asset('assets/img/barcode/barcode-03.jpg') }}" alt="Barcode">
                    </a>
                    <p>Sale 31</p>
                    <p>Thank You For Shopping With Us. Please Come Again</p>
                    <a href="javascript:void(0);" class="btn btn-primary" id="printReceiptBtn">Print Receipt</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Print Receipt -->
    <!-- /Print Receipt -->

    <!-- Products -->
    {{-- <div class="modal fade modal-default pos-modal" id="products" aria-labelledby="products">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header p-4 d-flex align-items-center justify-content-between">
						<div class="d-flex align-items-center">
							<h5 class="me-4">Products</h5>
							<span class="badge bg-info d-inline-block mb-0">Order ID : #666614</span>
						</div>
						<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">×</span>
						</button>
					</div>
					<div class="modal-body p-4">
						<form action="pos.html">
							<div class="product-wrap">
								<div class="product-list d-flex align-items-center justify-content-between">
									<div class="d-flex align-items-center flex-fill">
										<a href="javascript:void(0);" class="img-bg me-2">
											<img src="assets/img/products/pos-product-16.png" alt="Products">
										</a>
										<div class="info d-flex align-items-center justify-content-between flex-fill">
											<div>
												<span>PT0005</span>
												<h6><a href="javascript:void(0);">Red Nike Laser</a></h6>
											</div>
											<p>$2000</p>
										</div>
									</div>

								</div>
								<div class="product-list d-flex align-items-center justify-content-between">
									<div class="d-flex align-items-center flex-fill">
										<a href="javascript:void(0);" class="img-bg me-2">
											<img src="assets/img/products/pos-product-17.png" alt="Products">
										</a>
										<div class="info d-flex align-items-center justify-content-between flex-fill">
											<div>
												<span>PT0235</span>
												<h6><a href="javascript:void(0);">Iphone 14</a></h6>
											</div>
											<p>$3000</p>
										</div>
									</div>
								</div>
								<div class="product-list d-flex align-items-center justify-content-between">
									<div class="d-flex align-items-center flex-fill">
										<a href="javascript:void(0);" class="img-bg me-2">
											<img src="assets/img/products/pos-product-16.png" alt="Products">
										</a>
										<div class="info d-flex align-items-center justify-content-between flex-fill">
											<div>
												<span>PT0005</span>
												<h6><a href="javascript:void(0);">Red Nike Laser</a></h6>
											</div>
											<p>$2000</p>
										</div>
									</div>
								</div>
								<div class="product-list d-flex align-items-center justify-content-between">
									<div class="d-flex align-items-center flex-fill">
										<a href="javascript:void(0);" class="img-bg me-2">
											<img src="assets/img/products/pos-product-17.png" alt="Products">
										</a>
										<div class="info d-flex align-items-center justify-content-between flex-fill">
											<div>
												<span>PT0005</span>
												<h6><a href="javascript:void(0);">Red Nike Laser</a></h6>
											</div>
											<p>$2000</p>
										</div>
									</div>
								</div>
							</div>
							<div class="modal-footer d-sm-flex justify-content-end">
								<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
								<button type="submit" class="btn btn-primary">Submit</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div> --}}
    <!-- /Products -->

    {{-- <div class="modal fade" id="create" tabindex="-1" aria-labelledby="create"  aria-hidden="true">
			<div class="modal-dialog modal-lg modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header">
						 <h5 class="modal-title" >Create</h5>
						<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">×</span>
						</button>
					</div>
					<div class="modal-body">
						<form action="{{route('addCustomer')}}" method="post">
                            @csrf
							<div class="row">
								<div class="col-lg-6 col-sm-12 col-12">
									<div class="input-blocks">
										<label>Customer Name</label>
										<input type="text" class="form-control" name="customer_name">
									</div>
								</div>
								<div class="col-lg-6 col-sm-12 col-12">
									<div class="input-blocks">
										<label>Email</label>
										<input type="email" class="form-control" name="email">
									</div>
								</div>
								<div class="col-lg-6 col-sm-12 col-12">
									<div class="input-blocks">
										<label>Phone</label>
										<input type="text" class="form-control" name="phone">
									</div>
								</div>
								<div class="col-lg-6 col-sm-12 col-12">
									<div class="input-blocks">
										<label>City</label>
										<input type="text" name="city" >
									</div>
								</div>
								<div class="col-lg-6 col-sm-12 col-12">
									<div class="input-blocks">
										<label>Address</label>
										<input type="text" name="address" >
									</div>
								</div>
							</div>
							<div class="modal-footer d-sm-flex justify-content-end">
								<button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Cancel</button>
								<button type="submit" class="btn btn-submit me-2">Submit</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div> --}}

    <!-- Hold -->
    {{-- <div class="modal fade modal-default pos-modal" id="hold-order" aria-labelledby="hold-order">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header p-4">
						<h5>Hold order</h5>
						<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">×</span>
						</button>
					</div>
					<div class="modal-body p-4">
						<form action="pos.html">
							<h2 class="text-center p-4">4500.00</h2>
							<div class="input-block">
								<label>Order Reference</label>
								<input class="form-control" type="text" value="" placeholder="">
							</div>
							<p>The current order will be set on hold. You can retreive this order from the pending order button. Providing a reference to it might help you to identify the order more quickly.</p>
							<div class="modal-footer d-sm-flex justify-content-end">
								<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
								<button type="submit" class="btn btn-primary">Confirm</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div> --}}
    <!-- /Hold -->

    {{-- <!-- Edit Product -->
		<div class="modal fade modal-default pos-modal" id="edit-product" aria-labelledby="edit-product">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header p-4">
						<h5>Red Nike Laser</h5>
						<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">×</span>
						</button>
					</div>
					<div class="modal-body p-4">
						<form action="pos.html">
							<div class="row">
								<div class="col-lg-6 col-sm-12 col-12">
									<div class="input-blocks add-product">
										<label>Product Name <span>*</span></label>
										<input type="text" placeholder="45">
									</div>
								</div>
								<div class="col-lg-6 col-sm-12 col-12">
									<div class="input-blocks add-product">
										<label>Tax Type <span>*</span></label>
										<select class="select">
											<option>Exclusive</option>
											<option>Inclusive</option>
										</select>
									</div>
								</div>
								<div class="col-lg-6 col-sm-12 col-12">
									<div class="input-blocks add-product">
										<label>Tax <span>*</span></label>
										<input type="text" placeholder="% 15">
									</div>
								</div>
								<div class="col-lg-6 col-sm-12 col-12">
									<div class="input-blocks add-product">
										<label>Discount Type <span>*</span></label>
										<select class="select">
											<option>Percentage</option>
											<option>Early payment discounts</option>
										</select>
									</div>
								</div>
								<div class="col-lg-6 col-sm-12 col-12">
									<div class="input-blocks add-product">
										<label>Discount <span>*</span></label>
										<input type="text" placeholder="15">
									</div>
								</div>
								<div class="col-lg-6 col-sm-12 col-12">
									<div class="input-blocks add-product">
										<label>Sale Unit <span>*</span></label>
										<select class="select">
											<option>Kilogram</option>
											<option>Grams</option>
										</select>
									</div>
								</div>
							</div>

							<div class="modal-footer d-sm-flex justify-content-end">
								 <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
	        					<button type="submit" class="btn btn-primary">Submit</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div> --}}
    <!-- /Edit Product -->

    <!-- Recent Transactions -->
     <div class="modal fade pos-modal" id="recents" tabindex="-1"    aria-hidden="true">
			<div class="modal-dialog modal-lg modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header p-4">
						 <h5 class="modal-title" >Recent Transactions</h5>
						<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">×</span>
						</button>
					</div>
					<div class="modal-body p-4">
						<div class="tabs-sets">
							  <div class="tab-content" >
								<div class="tab-pane fade show active" id="purchase" role="tabpanel" aria-labelledby="purchase-tab">
									<div class="table-top">
										<div class="search-set">
											<div class="search-input">
												<a class="btn btn-searchset d-flex align-items-center h-100"><img src="assets/img/icons/search-white.svg" alt="img"></a>
											</div>
										</div>
										<div class="wordset">
											<ul>
												<li>
													<a class="d-flex align-items-center justify-content-center" data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img src="assets/img/icons/pdf.svg" alt="img"></a>
												</li>
												<li>
													<a class="d-flex align-items-center justify-content-center" data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img src="assets/img/icons/excel.svg" alt="img"></a>
												</li>
												<li>
													<a class="d-flex align-items-center justify-content-center" data-bs-toggle="tooltip" data-bs-placement="top" title="Print"><i data-feather="printer" class="feather-rotate-ccw"></i></a>
												</li>
											</ul>
										</div>
									</div>
									<div class="table-responsive">
										<table class="table datanew">
											<thead>
                                                <tr>
													<th>Date</th>
													<th>Transaction Code</th>
													<th>Customer</th>
													<th>Amount</th>
                                                    <th>User</th>
                                                    <th>Payment Method</th>
												</tr>
											</thead>
											<tbody>
                                                @foreach ($transactionMethod as $item)
                                                <tr>
													<td>{{$item->created_at}}</td>
													<td>{{$item->transaction->transaction_code}}</td>
													<td>{{$item->transaction->customer_id->customer_name ?? "Walking Customer"}}</td>
													<td>{{$item->amount}}</td>
                                                    <td>{{$item->transaction->user->email}}</td>
                                                    <td>{{$item->method}}</td>
												</tr>

                                                @endforeach
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
    <!-- /Recent Transactions -->

    <!-- Recent Transactions -->
    {{-- <div class="modal fade pos-modal" id="orders" tabindex="-1"  aria-hidden="true">
			<div class="modal-dialog modal-md modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header p-4">
						 <h5 class="modal-title" >Orders</h5>
						<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">×</span>
						</button>
					</div>
					<div class="modal-body p-4">
						<div class="tabs-sets">
							<ul class="nav nav-tabs" id="myTabs" role="tablist">
								<li class="nav-item" role="presentation">
								  <button class="nav-link active" id="onhold-tab" data-bs-toggle="tab" data-bs-target="#onhold" type="button"   aria-controls="onhold" aria-selected="true" role="tab">Onhold</button>
								</li>
								<li class="nav-item" role="presentation">
								  <button class="nav-link" id="unpaid-tab" data-bs-toggle="tab" data-bs-target="#unpaid" type="button"   aria-controls="unpaid" aria-selected="false" role="tab">Unpaid</button>
								</li>
								<li class="nav-item" role="presentation">
								  <button class="nav-link" id="paid-tab" data-bs-toggle="tab" data-bs-target="#paid" type="button"   aria-controls="paid" aria-selected="false" role="tab">Paid</button>
								</li>
							  </ul>
							  <div class="tab-content" >
								<div class="tab-pane fade show active" id="onhold" role="tabpanel" aria-labelledby="onhold-tab">
									<div class="table-top">
										<div class="search-set w-100 search-order">
											<div class="search-input w-100">
												<a class="btn btn-searchset d-flex align-items-center h-100"><img src="assets/img/icons/search-white.svg" alt="img"></a>
											</div>
										</div>
									</div>
									<div class="order-body">
										<div class="default-cover p-4 mb-4">
											<span class="badge bg-secondary d-inline-block mb-4">Order ID : #666659</span>
											<div class="row">
												<div class="col-sm-12 col-md-6 record mb-3">
													<table>
														<tr class="mb-3">
															<td>Cashier</td>
															<td class="colon">:</td>
															<td class="text">admin</td>
														</tr>
														<tr>
															<td>Customer</td>
															<td class="colon">:</td>
															<td class="text">Botsford</td>
														</tr>
													</table>
												</div>
												<div class="col-sm-12 col-md-6 record mb-3">
													<table>
														<tr>
															<td>Total</td>
															<td class="colon">:</td>
															<td class="text">$900</td>
														</tr>
														<tr>
															<td>Date</td>
															<td class="colon">:</td>
															<td class="text">29-08-2023 13:39:11</td>
														</tr>
													</table>
												</div>
											</div>
											<p class="p-4">Customer need to recheck the product once</p>
											<div class="btn-row d-sm-flex align-items-center justify-content-between">
												<a href="javascript:void(0);" class="btn btn-info btn-icon flex-fill">Open</a>
												<a href="javascript:void(0);" class="btn btn-danger btn-icon flex-fill">Products</a>
												<a href="javascript:void(0);" class="btn btn-success btn-icon flex-fill">Print</a>
											</div>
										</div>
										<div class="default-cover p-4 mb-4">
											<span class="badge bg-secondary d-inline-block mb-4">Order ID : #666660</span>
											<div class="row">
												<div class="col-sm-12 col-md-6 record mb-3">
													<table>
														<tr class="mb-3">
															<td>Cashier</td>
															<td class="colon">:</td>
															<td class="text">admin</td>
														</tr>
														<tr>
															<td>Customer</td>
															<td class="colon">:</td>
															<td class="text">Smith</td>
														</tr>
													</table>
												</div>
												<div class="col-sm-12 col-md-6 record mb-3">
													<table>
														<tr>
															<td>Total</td>
															<td class="colon">:</td>
															<td class="text">$15000</td>
														</tr>
														<tr>
															<td>Date</td>
															<td class="colon">:</td>
															<td class="text">30-08-2023 15:59:11</td>
														</tr>
													</table>
												</div>
											</div>
											<p class="p-4">Customer need to recheck the product once</p>
											<div class="btn-row d-flex align-items-center justify-content-between">
												<a href="javascript:void(0);" class="btn btn-info btn-icon flex-fill">Open</a>
												<a href="javascript:void(0);" class="btn btn-danger btn-icon flex-fill">Products</a>
												<a href="javascript:void(0);" class="btn btn-success btn-icon flex-fill">Print</a>
											</div>
										</div>
										<div class="default-cover p-4">
											<span class="badge bg-secondary d-inline-block mb-4">Order ID : #666661</span>
											<div class="row">
												<div class="col-sm-12 col-md-6 record mb-3">
													<table>
														<tr class="mb-3">
															<td>Cashier</td>
															<td class="colon">:</td>
															<td class="text">admin</td>
														</tr>
														<tr>
															<td>Customer</td>
															<td class="colon">:</td>
															<td class="text">John David</td>
														</tr>
													</table>
												</div>
												<div class="col-sm-12 col-md-6 record mb-3">
													<table>
														<tr>
															<td>Total</td>
															<td class="colon">:</td>
															<td class="text">$2000</td>
														</tr>
														<tr>
															<td>Date</td>
															<td class="colon">:</td>
															<td class="text">01-09-2023 13:15:00</td>
														</tr>
													</table>
												</div>
											</div>
											<p class="p-4 mb-4">Customer need to recheck the product once</p>
											<div class="btn-row d-flex align-items-center justify-content-between">
												<a href="javascript:void(0);" class="btn btn-info btn-icon flex-fill">Open</a>
												<a href="javascript:void(0);" class="btn btn-danger btn-icon flex-fill">Products</a>
												<a href="javascript:void(0);" class="btn btn-success btn-icon flex-fill">Print</a>
											</div>
										</div>
									</div>

								</div>
								<div class="tab-pane fade" id="unpaid" role="tabpanel" >
									<div class="table-top">
										<div class="search-set w-100 search-order">
											<div class="search-input">
												<a class="btn btn-searchset d-flex align-items-center h-100"><img src="assets/img/icons/search-white.svg" alt="img"></a>
											</div>
										</div>

									</div>
									<div class="order-body">
										<div class="default-cover p-4 mb-4">
											<span class="badge bg-info d-inline-block mb-4">Order ID : #666662</span>
											<div class="row">
												<div class="col-sm-12 col-md-6 record mb-3">
													<table>
														<tr class="mb-3">
															<td>Cashier</td>
															<td class="colon">:</td>
															<td class="text">admin</td>
														</tr>
														<tr>
															<td>Customer</td>
															<td class="colon">:</td>
															<td class="text">Anastasia</td>
														</tr>
													</table>
												</div>
												<div class="col-sm-12 col-md-6 record mb-3">
													<table>
														<tr>
															<td>Total</td>
															<td class="colon">:</td>
															<td class="text">$2500</td>
														</tr>
														<tr>
															<td>Date</td>
															<td class="colon">:</td>
															<td class="text">10-09-2023 17:15:11</td>
														</tr>
													</table>
												</div>
											</div>
											<p class="p-4">Customer need to recheck the product once</p>
											<div class="btn-row d-flex align-items-center justify-content-between">
												<a href="javascript:void(0);" class="btn btn-info btn-icon flex-fill">Open</a>
												<a href="javascript:void(0);" class="btn btn-danger btn-icon flex-fill">Products</a>
												<a href="javascript:void(0);" class="btn btn-success btn-icon flex-fill">Print</a>
											</div>
										</div>
										<div class="default-cover p-4 mb-4">
											<span class="badge bg-info d-inline-block mb-4">Order ID : #666663</span>
											<div class="row">
												<div class="col-sm-12 col-md-6 record mb-3">
													<table>
														<tr class="mb-3">
															<td>Cashier</td>
															<td class="colon">:</td>
															<td class="text">admin</td>
														</tr>
														<tr>
															<td>Customer</td>
															<td class="colon">:</td>
															<td class="text">Lucia</td>
														</tr>
													</table>
												</div>
												<div class="col-sm-12 col-md-6 record mb-3">
													<table>
														<tr>
															<td>Total</td>
															<td class="colon">:</td>
															<td class="text">$1500</td>
														</tr>
														<tr>
															<td>Date</td>
															<td class="colon">:</td>
															<td class="text">11-09-2023 14:50:11</td>
														</tr>
													</table>
												</div>
											</div>
											<p class="p-4">Customer need to recheck the product once</p>
											<div class="btn-row d-flex align-items-center justify-content-between">
												<a href="javascript:void(0);" class="btn btn-info btn-icon flex-fill">Open</a>
												<a href="javascript:void(0);" class="btn btn-danger btn-icon flex-fill">Products</a>
												<a href="javascript:void(0);" class="btn btn-success btn-icon flex-fill">Print</a>
											</div>
										</div>
										<div class="default-cover p-4 mb-4">
											<span class="badge bg-info d-inline-block mb-4">Order ID : #666664</span>
											<div class="row">
												<div class="col-sm-12 col-md-6 record mb-3">
													<table>
														<tr class="mb-3">
															<td>Cashier</td>
															<td class="colon">:</td>
															<td class="text">admin</td>
														</tr>
														<tr>
															<td>Customer</td>
															<td class="colon">:</td>
															<td class="text">Diego</td>
														</tr>
													</table>
												</div>
												<div class="col-sm-12 col-md-6 record mb-3">
													<table>
														<tr>
															<td>Total</td>
															<td class="colon">:</td>
															<td class="text">$30000</td>
														</tr>
														<tr>
															<td>Date</td>
															<td class="colon">:</td>
															<td class="text">12-09-2023 17:22:11</td>
														</tr>
													</table>
												</div>
											</div>
											<p class="p-4 mb-4">Customer need to recheck the product once</p>
											<div class="btn-row d-flex align-items-center justify-content-between">
												<a href="javascript:void(0);" class="btn btn-info btn-icon flex-fill">Open</a>
												<a href="javascript:void(0);" class="btn btn-danger btn-icon flex-fill">Products</a>
												<a href="javascript:void(0);" class="btn btn-success btn-icon flex-fill">Print</a>
											</div>
										</div>
									</div>
								</div>
								<div class="tab-pane fade" id="paid" role="tabpanel" >
									<div class="table-top">
										<div class="search-set w-100 search-order">
											<div class="search-input">
												<a class="btn btn-searchset d-flex align-items-center h-100"><img src="assets/img/icons/search-white.svg" alt="img"></a>
											</div>
										</div>
									</div>
									<div class="order-body">
										<div class="default-cover p-4 mb-4">
											<span class="badge bg-primary d-inline-block mb-4">Order ID : #666665</span>
											<div class="row">
												<div class="col-sm-12 col-md-6 record mb-3">
													<table>
														<tr class="mb-3">
															<td>Cashier</td>
															<td class="colon">:</td>
															<td class="text">admin</td>
														</tr>
														<tr>
															<td>Customer</td>
															<td class="colon">:</td>
															<td class="text">Hugo</td>
														</tr>
													</table>
												</div>
												<div class="col-sm-12 col-md-6 record mb-3">
													<table>
														<tr>
															<td>Total</td>
															<td class="colon">:</td>
															<td class="text">$5000</td>
														</tr>
														<tr>
															<td>Date</td>
															<td class="colon">:</td>
															<td class="text">13-09-2023 19:39:11</td>
														</tr>
													</table>
												</div>
											</div>
											<p class="p-4">Customer need to recheck the product once</p>
											<div class="btn-row d-flex align-items-center justify-content-between">
												<a href="javascript:void(0);" class="btn btn-info btn-icon flex-fill">Open</a>
												<a href="javascript:void(0);" class="btn btn-danger btn-icon flex-fill">Products</a>
												<a href="javascript:void(0);" class="btn btn-success btn-icon flex-fill">Print</a>
											</div>
										</div>
										<div class="default-cover p-4 mb-4">
											<span class="badge bg-primary d-inline-block mb-4">Order ID : #666666</span>
											<div class="row">
												<div class="col-sm-12 col-md-6 record mb-3">
													<table>
														<tr class="mb-3">
															<td>Cashier</td>
															<td class="colon">:</td>
															<td class="text">admin</td>
														</tr>
														<tr>
															<td>Customer</td>
															<td class="colon">:</td>
															<td class="text">Antonio</td>
														</tr>
													</table>
												</div>
												<div class="col-sm-12 col-md-6 record mb-3">
													<table>
														<tr>
															<td>Total</td>
															<td class="colon">:</td>
															<td class="text">$7000</td>
														</tr>
														<tr>
															<td>Date</td>
															<td class="colon">:</td>
															<td class="text">15-09-2023 18:39:11</td>
														</tr>
													</table>
												</div>
											</div>
											<p class="p-4">Customer need to recheck the product once</p>
											<div class="btn-row d-flex align-items-center justify-content-between">
												<a href="javascript:void(0);" class="btn btn-info btn-icon flex-fill">Open</a>
												<a href="javascript:void(0);" class="btn btn-danger btn-icon flex-fill">Products</a>
												<a href="javascript:void(0);" class="btn btn-success btn-icon flex-fill">Print</a>
											</div>
										</div>
										<div class="default-cover p-4 mb-4">
											<span class="badge bg-primary d-inline-block mb-4">Order ID : #666667</span>
											<div class="row">
												<div class="col-sm-12 col-md-6 record mb-3">
													<table>
														<tr class="mb-3">
															<td>Cashier</td>
															<td class="colon">:</td>
															<td class="text">admin</td>
														</tr>
														<tr>
															<td>Customer</td>
															<td class="colon">:</td>
															<td class="text">MacQuoid</td>
														</tr>
													</table>
												</div>
												<div class="col-sm-12 col-md-6 record mb-3">
													<table>
														<tr>
															<td>Total</td>
															<td class="colon">:</td>
															<td class="text">$7050</td>
														</tr>
														<tr>
															<td>Date</td>
															<td class="colon">:</td>
															<td class="text">17-09-2023 19:39:11</td>
														</tr>
													</table>
												</div>
											</div>
											<p class="p-4 mb-4">Customer need to recheck the product once</p>
											<div class="btn-row d-flex align-items-center justify-content-between">
												<a href="javascript:void(0);" class="btn btn-info btn-icon flex-fill">Open</a>
												<a href="javascript:void(0);" class="btn btn-danger btn-icon flex-fill">Products</a>
												<a href="javascript:void(0);" class="btn btn-success btn-icon flex-fill">Print</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div> --}}
    <!-- /Recent Transactions -->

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
    <!-- Add SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        let currentTransaction = {
            id: null,
            code: '---'
        };
        let selectedPaymentMethod = 'Cash';
        let lastCompletedTransaction = null;

        // ====================== INITIALIZATION ======================
        $(document).ready(function() {
            initializeApplication();
        });

        async function initializeApplication() {
            try {
                await initializeTransaction(false);
                initializeCategoryFiltering();
                initializeProductClickEvents();
                initializePaymentMethods();
                initializeEventListeners();
                await loadProductsByCategory('all');
                console.log('POS System initialized successfully');
            } catch (error) {
                console.error('Failed to initialize application:', error);
                showAlert('error', 'Failed to initialize POS system');
            }
        }

        // ====================== TRANSACTION MANAGEMENT ======================
        async function initializeTransaction(forceNew = false) {
            try {
                if (!forceNew && currentTransaction.id) {
                    const cartResponse = await fetch(`/dashboard/pos/cart?transaction_id=${currentTransaction.id}`);
                    const cartResult = await cartResponse.json();

                    if (cartResult.status && cartResult.transaction_id) {
                        $('#transactionCode').text(cartResult.transaction_code);
                        renderCart(cartResult.cart);
                        updateTotals(cartResult.subtotal, cartResult.cart_count);
                        return;
                    }
                }

                $('#transactionCode').text('Loading...');
                const response = await fetch('/dashboard/pos/active-transaction');
                const result = await response.json();

                if (result.status) {
                    currentTransaction.id = result.transaction_id;
                    currentTransaction.code = result.transaction_code;
                    $('#transactionCode').text(currentTransaction.code);

                    if (!result.exists && forceNew) {
                        showAlert('success', 'New transaction started!');
                    }

                    await loadCartFromDatabase();
                } else {
                    $('#transactionCode').text('Error');
                    showAlert('error', result.message);
                }
            } catch (error) {
                console.error('Transaction initialization failed:', error);
                $('#transactionCode').text('OFFLINE');
                showAlert('error', 'Failed to initialize transaction');
            }
        }

        // ====================== CATEGORY FILTERING ======================
        function initializeCategoryFiltering() {
            $('.category-tab').on('click', function() {
                const categoryId = $(this).data('id');
                $('.category-tab').removeClass('active');
                $(this).addClass('active');
                $('#categoryDropdown').val(categoryId);
                loadProductsByCategory(categoryId);
            });

            $('#categoryDropdown').on('change', function() {
                const categoryId = $(this).val();
                $('.category-tab').removeClass('active');
                $(`.category-tab[data-id="${categoryId}"]`).addClass('active');
                loadProductsByCategory(categoryId);
            });
        }

        async function loadProductsByCategory(categoryId) {
            try {
                showLoader();
                const response = await fetch(`/dashboard/pos/get-products/${categoryId}`);
                const result = await response.json();

                console.log('Products API Response:', result);

                if (result.status && result.products) {
                    renderProducts(result.products);
                } else {
                    showAlert('error', result.message || 'Failed to load products');
                    renderProducts([]);
                }
            } catch (error) {
                console.error('Error loading products:', error);
                showAlert('error', 'Failed to load products');
                renderProducts([]);
            } finally {
                hideLoader();
            }
        }

        function renderProducts(products) {
            console.log('Rendering products:', products);
            let html = '';

            if (!products || products.length === 0) {
                html = `
            <div class="col-12 text-center p-4">
                <div class="alert alert-info">
                    <i data-feather="package" class="feather-24 mb-2"></i>
                    <p class="mb-0">No products found in this category</p>
                </div>
            </div>`;
            } else {
                products.forEach(product => {
                    const productData = JSON.stringify(product)
                        .replace(/'/g, "&#39;")
                        .replace(/"/g, "&quot;");

                    const productImage = getProductImage(product);
                    const categoryName = product.category?.category || 'N/A';
                    const productName = product.pName || 'Unknown Product';
                    const price = product.price_and_stock?.price || product.price_and_stock?.selling_price || 0;
                    const quantity = product.price_and_stock?.quantity || 0;

                    html += `
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="product-info default-cover card p-2 text-center"
                         data-product='${productData}'
                         style="cursor: pointer; border: 1px solid #e0e0e0;">
                        <div class="product-image-container mb-2">
                            ${productImage}
                        </div>
                        <h6 class="cat-name mt-2 small text-muted">
                            <a href="javascript:void(0);">${categoryName}</a>
                        </h6>
                        <h6 class="product-name small fw-bold">
                            <a href="javascript:void(0);">${productName}</a>
                        </h6>
                        <div class="d-flex align-items-center justify-content-between price small">
                            <span class="badge bg-${quantity > 0 ? 'primary' : 'danger'}">
                                ${quantity} in stock
                            </span>
                            <p class="mb-0 text-primary fw-bold">Rs. ${price.toLocaleString()}</p>
                        </div>
                    </div>
                </div>`;
                });
            }

            $('#products-container').html(html);
            initializeProductClickEvents();

            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        }

        function getProductImage(product) {
            try {
                if (product.productImages && product.productImages.length > 0) {
                    let imageUrl = product.productImages[0].image;
                    imageUrl = imageUrl.replace(/^\/+/, '');
                    const finalUrl = '/' + imageUrl;

                    console.log('Final image URL:', finalUrl);
                    return `<img src="${finalUrl}" class="main-product-img" alt="${product.pName || 'Product Image'}"
                        style="height: 120px; object-fit: cover; border-radius: 8px;"
                        onerror="this.onerror=null; this.src='/upload/no-image.png'">`;
                }
                return getDefaultProductImage();
            } catch (e) {
                console.error('getProductImage error:', e);
                return getDefaultProductImage();
            }
        }

        function getDefaultProductImage() {
            return `
        <div class="default-image-placeholder" style="height: 120px; background: #f8f9fa; border-radius: 8px; display: flex; align-items: center; justify-content: center; border: 1px dashed #dee2e6;">
            <div class="text-center text-muted">
                <i data-feather="image" class="feather-24 mb-1"></i>
                <div class="small">No Image</div>
            </div>
        </div>`;
        }

        // ====================== PRODUCT CLICK EVENTS ======================
        function initializeProductClickEvents() {
            $('.product-info').off('click');
            $('.product-info').on('click', function() {
                const productJson = $(this).data('product');
                if (productJson) {
                    try {
                        const productData = typeof productJson === 'string' ?
                            JSON.parse(productJson.replace(/&apos;/g, "'").replace(/&quot;/g, '"')) :
                            productJson;
                        addToCart(productData);
                    } catch (error) {
                        console.error('Error parsing product data:', error);
                        showAlert('error', 'Error adding product to cart');
                    }
                }
            });
        }

        // ====================== CART MANAGEMENT ======================
        async function addToCart(productData) {
            try {
                if (!currentTransaction.id) {
                    await initializeTransaction(false);
                }

                if (!currentTransaction.id) {
                    showAlert('error', 'No active transaction. Please try again.');
                    return;
                }

                const response = await fetch('/dashboard/pos/cart/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        product_id: productData.id,
                        transaction_id: currentTransaction.id
                    })
                });

                const result = await response.json();

                if (result.status) {
                    renderCart(result.cart);
                    updateTotals(result.subtotal, result.cart_count);
                    showAlert('success', 'Product added to cart');
                } else {
                    showAlert('error', result.message);
                }
            } catch (error) {
                console.error('Error adding to cart:', error);
                showAlert('error', 'Failed to add product to cart');
            }
        }

        async function loadCartFromDatabase() {
            try {
                if (!currentTransaction.id) return;

                const response = await fetch(`/dashboard/pos/cart?transaction_id=${currentTransaction.id}`);
                const result = await response.json();

                if (result.status) {
                    renderCart(result.cart);
                    updateTotals(result.subtotal, result.cart_count);
                    if (result.transaction_code) {
                        $('#transactionCode').text(result.transaction_code);
                    }
                }
            } catch (error) {
                console.error('Error loading cart:', error);
                renderCart([]);
                updateTotals(0, 0);
            }
        }

        async function updateCartItem(productId, newQty) {
            try {
                if (newQty < 1) {
                    await removeCartItem(productId);
                    return;
                }

                const response = await fetch('/dashboard/pos/cart/update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        transaction_id: currentTransaction.id,
                        product_id: productId,
                        quantity: newQty
                    })
                });

                const result = await response.json();

                if (result.status) {
                    renderCart(result.cart);
                    updateTotals(result.subtotal, result.cart_count);
                } else {
                    showAlert('error', result.message);
                }
            } catch (error) {
                console.error('Error updating cart:', error);
                showAlert('error', 'Failed to update cart');
            }
        }

        async function removeCartItem(productId) {
            try {
                const confirmed = await sweetConfirm('Remove this item from cart?');
                if (!confirmed) return;

                const response = await fetch('/dashboard/pos/cart/remove', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        transaction_id: currentTransaction.id,
                        product_id: productId
                    })
                });

                const result = await response.json();

                if (result.status) {
                    renderCart(result.cart);
                    updateTotals(result.subtotal, result.cart_count);
                    showAlert('success', 'Item removed from cart');
                } else {
                    showAlert('error', result.message);
                }
            } catch (error) {
                console.error('Error removing item:', error);
                showAlert('error', 'Failed to remove item from cart');
            }
        }

        function renderCart(cartItems) {
            let html = '';
            const count = cartItems.length;

            if (count === 0) {
                html = '<div class="text-center p-3 text-muted">No products added to cart</div>';
            } else {
                cartItems.forEach((item) => {
                    const price = parseFloat(item.price) || 0;
                    const quantity = parseInt(item.qty) || 0;
                    const itemTotal = price * quantity;
                    const imagePath = item.image ?
                        (item.image.startsWith('/') ? item.image.substring(1) : item.image) :
                        'upload/no-image.png';

                    html += `
                <div class="product-list d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center product-info flex-fill">
                        <div class="img-bg me-2">
                            <img src="/${imagePath}" alt="${item.name}" width="50" height="50" style="object-fit: cover; border-radius: 5px;" onerror="this.src='/upload/no-image.png'">
                        </div>
                        <div class="info flex-fill">
                            <span class="small text-muted d-block">${item.code || 'N/A'}</span>
                            <h6 class="mb-0 small text-truncate">${item.name || 'Unknown Product'}</h6>
                            <p class="mb-0 small">Rs. ${price.toFixed(2)}</p>
                        </div>
                    </div>
                    <div class="qty-item text-center mx-2">
                        <div class="input-group input-group-sm" style="width: 120px;">
                            <button class="btn btn-outline-secondary" type="button" onclick="updateCartItem(${item.id}, ${quantity - 1})">-</button>
                            <input type="number" class="form-control text-center" value="${quantity}" min="1" onchange="updateCartItem(${item.id}, parseInt(this.value) || 1)" style="width: 50px;">
                            <button class="btn btn-outline-secondary" type="button" onclick="updateCartItem(${item.id}, ${quantity + 1})">+</button>
                        </div>
                        <small class="text-muted d-block mt-1">Total: Rs. ${itemTotal.toFixed(2)}</small>
                    </div>
                    <div class="d-flex align-items-center action">
                        <a class="btn-icon delete-icon text-danger" href="javascript:void(0);" onclick="removeCartItem(${item.id})">
                            <i data-feather="trash-2" class="feather-16"></i>
                        </a>
                    </div>
                </div>`;
                });
            }

            $('.product-wrap').html(html);
            $('.count').text(count);

            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        }

        // ====================== PAYMENT METHODS ======================
        function initializePaymentMethods() {
            $('.payment-option[data-method="Cash"]').addClass('active');
            $('.payment-option').on('click', function(e) {
                e.preventDefault();
                $('.payment-option').removeClass('active');
                $(this).addClass('active');
                selectedPaymentMethod = $(this).data('method');
            });
        }

        // ====================== CALCULATIONS & TOTALS ======================
        function updateTotals(subtotal, cartCount) {
            const taxPercent = parseFloat($('#taxSelect').val()) || 0;
            const discountPercent = parseFloat($('#discountSelect').val()) || 0;
            const shipping = parseFloat($('#shippingSelect').val()) || 0;

            const taxAmount = subtotal * (taxPercent / 100);
            const discountAmount = subtotal * (discountPercent / 100);
            const total = subtotal + taxAmount + shipping - discountAmount;

            $('#transactionSubtotal').text('Rs. ' + subtotal.toFixed(2));
            $('#transactionTax').text('Rs. ' + taxAmount.toFixed(2));
            $('#transactionShipping').text('Rs. ' + shipping.toFixed(2));
            $('#transactionDiscount').text('Rs. ' + discountAmount.toFixed(2));
            $('#grandTotal').text('Rs. ' + total.toFixed(2));

            $('#taxPercent').text(taxPercent);
            $('#discountPercent').text(discountPercent);
            $('#grandTotalBtn').text('Grand Total : Rs. ' + total.toFixed(2));
        }
// ====================== RECEIPT FUNCTIONALITY ======================
function initializePrintReceipt() {
    // Print Receipt Button in print modal
    $('#printReceiptBtn').on('click', function() {
        printReceipt();
    });

    // When print receipt modal is shown, update with transaction data
    $('#print-receipt').on('show.bs.modal', function() {
        if (lastCompletedTransaction) {
            updateReceiptContent(lastCompletedTransaction);
        }
    });

    // When print receipt modal is closed, go back to payment completed modal
    $('#print-receipt').on('hidden.bs.modal', function() {
        $('#payment-completed').modal('show');
    });
}

function updateReceiptContent(transactionData) {
    console.log('Updating receipt with:', transactionData);

    // Get customer information
    const customerSelect = document.getElementById('customerSelect');
    const selectedOption = customerSelect.options[customerSelect.selectedIndex];
    const customerName = selectedOption ? selectedOption.text : 'Walk-in Customer';
    const customerId = $('#customerSelect').val() || 'N/A';

    // Update customer information
    $('#receiptCustomerName').text(customerName);
    $('#receiptInvoiceNo').text(transactionData.transaction_code || currentTransaction.code || '---');
    $('#receiptCustomerId').text(customerId);

    // Update date and time
    const now = new Date();
    const date = now.toLocaleDateString();
    const time = now.toLocaleTimeString();
    $('#receiptDate').text(date + ' ' + time);

    // Update items in receipt
    updateReceiptItems(transactionData.items || []);

    // Update totals
    updateReceiptTotals(transactionData);
}


function updateReceiptItems(items) {
    const tbody = $('#receiptItemsBody');
    tbody.empty(); // Clear existing items

    if (items.length === 0) {
        tbody.append(`
            <tr>
                <td colspan="4" class="text-center text-muted">No items</td>
            </tr>
        `);
    } else {
        items.forEach((item, index) => {
            const itemTotal = (parseFloat(item.price) * parseInt(item.quantity)).toFixed(2);
            tbody.append(`
                <tr>
                    <td>${index + 1}. ${item.name}</td>
                    <td>Rs. ${parseFloat(item.price).toFixed(2)}</td>
                    <td>${item.quantity}</td>
                    <td class="text-end">Rs. ${itemTotal}</td>
                </tr>
            `);
        });
    }
}


function updateReceiptTotals(transactionData) {
    const subtotal = parseFloat(transactionData.subtotal) || 0;
    const taxAmount = parseFloat(transactionData.tax_amount) || 0;
    const discountAmount = parseFloat(transactionData.discount_amount) || 0;
    const shipping = parseFloat(transactionData.shipping) || 0;
    const grandTotal = parseFloat(transactionData.grand_total) || 0;
    const taxPercent = parseFloat($('#taxSelect').val()) || 0;
    const discountPercent = parseFloat($('#discountSelect').val()) || 0;

    // Calculate total quantity
    const totalQty = transactionData.items ?
        transactionData.items.reduce((sum, item) => sum + parseInt(item.quantity), 0) : 0;

    // Update receipt totals
    $('#receiptSubtotal').text('Rs. ' + subtotal.toFixed(2));
    $('#receiptDiscountPercent').text(discountPercent);
    $('#receiptDiscount').text('-Rs. ' + discountAmount.toFixed(2));
    $('#receiptShipping').text('Rs. ' + shipping.toFixed(2));
    $('#receiptTaxPercent').text(taxPercent);
    $('#receiptTax').text('Rs. ' + taxAmount.toFixed(2));
    $('#receiptTotalBill').text('Rs. ' + grandTotal.toFixed(2));
    $('#receiptTotalQty').text(totalQty);
    $('#receiptGrandTotal').text('Rs. ' + grandTotal.toFixed(2));
}
function printReceipt() {
    const receiptContent = document.getElementById('print-receipt');
    const printContents = receiptContent.innerHTML;

    const printWindow = window.open('', '_blank', 'width=400,height=600');

    const printableContent = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Receipt - ${lastCompletedTransaction?.transaction_code || 'Transaction'}</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    font-size: 12px;
                    margin: 0;
                    padding: 15px;
                    color: #000;
                    background: white;
                    width: 100%;
                }
                .receipt-header {
                    text-align: center;
                    margin-bottom: 15px;
                    border-bottom: 1px solid #000;
                    padding-bottom: 10px;
                }
                .receipt-info {
                    margin: 10px 0;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin: 10px 0;
                }
                th, td {
                    padding: 4px 2px;
                    text-align: left;
                    border-bottom: 1px solid #ddd;
                }
                .text-end {
                    text-align: right;
                }
                .text-center {
                    text-align: center;
                }
                .border-top {
                    border-top: 2px solid #000;
                }
                .thank-you {
                    text-align: center;
                    margin-top: 15px;
                    font-style: italic;
                    border-top: 1px dashed #000;
                    padding-top: 10px;
                }
                .invoice-bar {
                    margin-top: 20px;
                }
                .invoice-bar img {
                    max-width: 200px;
                    height: auto;
                }
                @media print {
                    body {
                        margin: 0;
                        padding: 10px;
                    }
                    .modal-content {
                        box-shadow: none;
                        border: none;
                    }
                    .btn { display: none; }
                    .close { display: none; }
                }
            </style>
        </head>
        <body>
            <div class="receipt-content">
                ${printContents}
            </div>
            <script>
                window.onload = function() {
                    window.print();
                    setTimeout(function() {
                        window.close();
                    }, 1000);
                };
            <\/script>
        </body>
        </html>`;

    printWindow.document.write(printableContent);
    printWindow.document.close();
}

        // ====================== EVENT LISTENERS ======================
        function initializeEventListeners() {
            // Tax, Discount, Shipping changes
            $('#taxSelect, #discountSelect, #shippingSelect').on('change', function() {
                if (currentTransaction.id) {
                    loadCartFromDatabase();
                }
            });

            // New Transaction Button
            $('#newTransactionBtn').on('click', async function() {
                const confirmed = await sweetConfirm('Start a new transaction? Current cart will be cleared.');
                if (confirmed) {
                    await initializeTransaction(true);
                }
            });

            // Clear Cart Button
            $('#clearCart').on('click', async function() {
                const confirmed = await sweetConfirm('Clear all items from cart?');
                if (confirmed && currentTransaction.id) {
                    const response = await fetch('/dashboard/pos/cart/clear', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            transaction_id: currentTransaction.id
                        })
                    });

                    const result = await response.json();

                    if (result.status) {
                        renderCart(result.cart);
                        updateTotals(result.subtotal, result.cart_count);
                        showAlert('success', 'Cart cleared successfully');
                    }
                }
            });

// Grand Total Button - PAYMENT PROCESS ONLY
$('#grandTotalBtn').on('click', async function(e) {
    e.preventDefault();

    if (!currentTransaction.id) {
        showAlert('error', 'No active transaction found');
        return;
    }

    // Check if cart is empty
    const cartCount = parseInt($('.count').text());
    if (cartCount === 0) {
        showAlert('error', 'Cart is empty. Please add products before payment.');
        return;
    }

    // Validate payment method
    if (!selectedPaymentMethod) {
        showAlert('error', 'Please select a payment method');
        return;
    }

    try {
        showLoader();

        const response = await fetch('/dashboard/transaction/complete', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                transaction_id: currentTransaction.id,
                tax_percent: parseFloat($('#taxSelect').val()) || 0,
                discount_percent: parseFloat($('#discountSelect').val()) || 0,
                shipping: parseFloat($('#shippingSelect').val()) || 0,
                payment_method: selectedPaymentMethod,
                customer_id: $('#customerSelect').val() || null
            })
        });

        const result = await response.json();

        if (result.status) {
            // Get current cart items for receipt
            const cartItems = await getCurrentCartItems();

            // Store the completed transaction data for receipt
            lastCompletedTransaction = {
                transaction_code: result.transaction_code || currentTransaction.code,
                customer_name: $('#customerSelect option:selected').text(),
                customer_id: $('#customerSelect').val() || 'N/A',
                subtotal: parseFloat($('#transactionSubtotal').text().replace('Rs. ', '').replace(',', '')),
                tax_amount: parseFloat($('#transactionTax').text().replace('Rs. ', '').replace(',', '')),
                discount_amount: parseFloat($('#transactionDiscount').text().replace('Rs. ', '').replace(',', '')),
                shipping: parseFloat($('#transactionShipping').text().replace('Rs. ', '').replace(',', '')),
                grand_total: parseFloat($('#grandTotal').text().replace('Rs. ', '').replace(',', '')),
                items: cartItems
            };

            // Show success modal
            $('#payment-completed').modal('show');
            showAlert('success', result.message || 'Transaction completed successfully!');

        } else {
            // Handle stock validation errors
            if (result.errors && result.errors.length > 0) {
                // Show detailed stock errors
                const errorMessages = result.errors.join('\n• ');
                Swal.fire({
                    icon: 'error',
                    title: 'Stock Validation Failed',
                    html: `
                        <div class="text-start">
                            <p>The following products have stock issues:</p>
                            <ul class="text-danger">
                                ${result.errors.map(error => `<li>${error}</li>`).join('')}
                            </ul>
                            <p class="mt-2">Please adjust quantities or remove out-of-stock items.</p>
                        </div>
                    `,
                    confirmButtonText: 'OK',
                    width: 600
                });

                // Reload cart to reflect any stock changes
                await loadCartFromDatabase();
            } else {
                showAlert('error', result.message || 'Payment failed');
            }
        }
    } catch (error) {
        console.error('Payment processing error:', error);
        showAlert('error', 'Failed to process payment');
    } finally {
        hideLoader();
    }
});            // Payment Button (Alternative)
            $('#paymentBtn').on('click', function(e) {
                e.preventDefault();
                $('#grandTotalBtn').click();
            });

            // Next Order Button in payment modal
            $('#nextOrderBtn').on('click', async function() {
                // Close the modal
                $('#payment-completed').modal('hide');

                // Wait for modal to close completely
                setTimeout(async () => {
                    await initializeTransaction(true);
                    showAlert('success', 'Ready for next order!');
                }, 500);
            });

            // Print Receipt Button in payment modal
            $('[data-bs-target="#print-receipt"]').on('click', function() {
                $('#payment-completed').modal('hide');
            });

            // Reset Button
            $('#resetBtn').on('click', async function() {
                const confirmed = await sweetConfirm('Reset everything and start fresh?');
                if (confirmed) {
                    await initializeTransaction(true);
                    showAlert('success', 'System reset successfully');
                }
            });

            // Void Button
            $('#voidBtn').on('click', async function() {
                const confirmed = await sweetConfirm('Void current transaction? This cannot be undone.');
                if (confirmed && currentTransaction.id) {
                    const response = await fetch('/dashboard/transaction/void', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            transaction_id: currentTransaction.id
                        })
                    });

                    const result = await response.json();

                    if (result.status) {
                        showAlert('success', 'Transaction voided successfully');
                        await initializeTransaction(true);
                    } else {
                        showAlert('error', result.message);
                    }
                }
            });

            // Prevent form submissions in payment modal
            $('#payment-completed form').on('submit', function(e) {
                e.preventDefault();
                return false;
            });

            // Initialize print receipt functionality
            initializePrintReceipt();
        }

        // Helper function to get current cart items for receipt
        async function getCurrentCartItems() {
            if (!currentTransaction.id) return [];

            try {
                const response = await fetch(`/dashboard/pos/cart?transaction_id=${currentTransaction.id}`);
                const result = await response.json();

                if (result.status) {
                    return result.cart.map(item => ({
                        name: item.name,
                        price: parseFloat(item.price),
                        quantity: parseInt(item.qty)
                    }));
                }
            } catch (error) {
                console.error('Error getting cart items:', error);
            }

            return [];
        }

        // ====================== HELPER FUNCTIONS ======================
        function showLoader() {
            $('.pos-products').append('<div class="loading-overlay"><div class="spinner-border text-primary"></div></div>');
        }

        function hideLoader() {
            $('.loading-overlay').remove();
        }

        function showAlert(type, message) {
            Swal.fire({
                icon: type,
                title: message,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true
            });
        }

        async function sweetConfirm(message) {
            const result = await Swal.fire({
                title: 'Are you sure?',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes',
                cancelButtonText: 'Cancel'
            });
            return result.isConfirmed;
        }

        // ====================== ERROR HANDLING ======================
        $(document).ajaxError(function(event, jqxhr, settings, thrownError) {
            console.error('AJAX Error:', settings.url, thrownError);
            showAlert('error', 'Network error occurred. Please check your connection.');
        });

        window.addEventListener('error', function(e) {
            console.error('Global error:', e.error);
            showAlert('error', 'Something went wrong. Please refresh the page.');
        });
    </script>
@endsection
