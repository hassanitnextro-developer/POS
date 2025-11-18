@extends('layouts.main')
@section('content')

		<!-- Main Wrapper -->
        <div class="main-wrapper">
			<div class="page-wrapper">
				<div class="content">
					<div class="page-header">
						<div class="add-item d-flex">
							<div class="page-title">
								<h4>Expense List</h4>
								<h6>Manage Your Expenses</h6>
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
							<a href="#" class="btn btn-added" data-bs-toggle="modal" data-bs-target="#add-units"><i data-feather="plus-circle" class="me-2"></i> Add New Expense</a>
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
									<div class="d-flex align-items-center">
										<a class="btn btn-filter" id="filter_search">
											<i data-feather="filter" class="filter-icon"></i>
											<span><img src="assets/img/icons/closes.svg" alt="img"></span>
										</a>

									</div>

								</div>
								<div class="form-sort">
									<i data-feather="sliders" class="info-img"></i>
									<select class="select">
										<option>Sort by Date</option>
										<option>11 09 23</option>
										<option>20 09 23</option>
									</select>
								</div>
							</div>
							<!-- /Filter -->
							<div class="card" id="filter_inputs">
								<div class="card-body pb-0">
									<div class="row">
										<div class="col-lg-2 col-sm-6 col-12">
											<div class="input-blocks">
												<i data-feather="user" class="info-img"></i>
												<select class="select">
													<option>Choose Name</option>
													<option>Macbook pro</option>
													<option>Orange</option>
												</select>
											</div>
										</div>
										<div class="col-lg-2 col-sm-6 col-12">
											<div class="input-blocks">
												<i data-feather="stop-circle" class="info-img"></i>
												<select class="select">
													<option>Choose Status</option>
													<option>Computers</option>
													<option>Fruits</option>
												</select>
											</div>
										</div>
										<div class="col-lg-2 col-sm-6 col-12">
											<div class="input-blocks">
												<i data-feather="calendar" class="info-img"></i>
												<div class="input-groupicon">
													<input type="text" class="datetimepicker" placeholder="From Date - To Date" >
												</div>
											</div>
										</div>
										<div class="col-lg-2 col-sm-6 col-12">
											<div class="input-blocks">
												<i data-feather="file-text" class="info-img"></i>
												<div class="input-groupicon">
													<input type="text" class="datetimepicker" placeholder="Enter Reference" >
												</div>
											</div>
										</div>
										<div class="col-lg-4 col-sm-6 col-12">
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
											<th>Expense Category</th>
											<th>Date</th>
											<th>Amount</th>
                                            <th>Expense For</th>
											<th>Description</th>
                                            <th>Expense Added By</th>
											<th class="no-sort">Action</th>
										</tr>
									</thead>
									<tbody class="Expense-list-blk">
                                        @foreach ($expense as $item )
                                        <tr >
											<td>
												<label class="checkboxs">
													<input type="checkbox">
													<span class="checkmarks"></span>
												</label>
											</td>
											<td>{{$item->expenseCategories->expenseName}}</td>
											<td>{{$item->date}}</td>
											<td>{{$item->amount}}</td>
											<td>{{$item->expnFor}}</td>
                                            <td>{{$item->description}}</td>
                                            <td>{{$item->user->email}}</td>
											<td class="action-table-data">
												<div class="edit-delete-action">
													<a class="me-2 p-2 mb-0 editBtn"
                                                        href="javascript:void(0);"
                                                        data-id="{{ $item->id }}"
                                                        data-category="{{ $item->expCat_id }}"
                                                        data-date="{{ $item->date }}"
                                                        data-amount="{{ $item->amount }}"
                                                        data-expfor="{{ $item->expnFor }}"
                                                        data-description="{{ $item->description }}"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#edit-units">
                                                            <i data-feather="edit" class="feather-edit"></i>
                                                    </a>
                                                    @if (Auth::user()->hasPermission('delete-expense'))
                                                    <form action="{{route('deleteExp',$item->id)}}" method="post">
                                                        @csrf
                                                        @method('delete')
                                                        <button type="submit" class="btn btn-sm btn-danger delete-btn"><i class="fa-solid fa-trash"></i></button>
                                                    </form>
                                                    @endif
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
			<!-- Add Expense -->
			<div class="modal fade" id="add-units">
				<div class="modal-dialog modal-dialog-centered custom-modal-two">
					<div class="modal-content">
						<div class="page-wrapper-new p-0">
							<div class="content">
								<div class="modal-header border-0 custom-modal-header">
									<div class="page-title">
										<h4>Add Expense</h4>
									</div>
									<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
										<span aria-hidden="true">&times;</span>
									</button>
								</div>
								<div class="modal-body custom-modal-body">
                                    <form action="{{ route('addExp') }}" method="post">
                                        @csrf
                                        @if ($errors->any())
                                            @foreach ($errors->all() as $error)
                                                <div class="alert alert-danger">{{ $error }}</div>
                                            @endforeach
                                        @endif

                                        <div class="row">
                                            <div class="col-lg-6 mb-3" style="margin-top: 2px;">
                                                <label for="">Select Expense Category</label>
                                                <select name="expCat_id" id="" class="form-control">
                                                    <option value="">Select Category</option>
                                                    @foreach ($expCat as $item )
                                                        <option value="{{$item->id}}">{{$item->expenseName}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-lg-6">
                                                    <div class="input-groupicon">
                                                        <label for="">Date</label>
                                                        <input type="date" class="datetimepicker form-control" name="date" required>
                                                    </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Amount</label>
                                                    <input type="number" class="form-control" name="amount" required>
                                                </div>
                                            </div>

                                            <div class="col-lg-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Expense For</label>
                                                    <input type="text" class="form-control" name="expnFor" required>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="edit-add card">
                                                    <div class="edit-add">
                                                        <label class="form-label">Description</label>
                                                    </div>
                                                    <div class="card-body-list input-blocks mb-0">
                                                        <textarea class="form-control" name="description" required></textarea>
                                                    </div>
                                                    <p>Maximum 600 Characters</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ✅ Move buttons inside the form -->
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
			<!-- /Add Expense -->
        </div>
		<!-- /Main Wrapper -->



		<!-- Edit Expense -->
		<!-- Edit Expense -->
<div class="modal fade" id="edit-units">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Edit Expense</h4>
                        </div>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body custom-modal-body">
                        <form id="editExpenseForm" action="{{route('updateExp')}}"  method="POST" >
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="id" id="edit_id">

                            <div class="row">
                                <div class="col-lg-6">
                                    <label for="">Category</label>
                                        <select name="expCat_id" id="edit_expense_id" class="form-control">
                                            <option value="">Select Category</option>
                                            @foreach ($expCat as $item )
                                                <option value="{{$item->id}}">{{$item->expenseName}}</option>
                                            @endforeach
                                        </select>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-blocks date-group">
                                        <input type="date" class="form-control" name="date" id="edit_date" required>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">Amount</label>
                                        <input type="number" class="form-control" name="amount" id="edit_amount" required>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">Expense For</label>
                                        <input type="text" class="form-control" name="expnFor" id="edit_expfor" required>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="edit-add card">
                                        <div class="edit-add">
                                            <label class="form-label">Description</label>
                                        </div>
                                        <div class="card-body-list input-blocks mb-0">
                                            <textarea class="form-control" name="description" id="edit_description" required></textarea>
                                        </div>
                                        <p>Maximum 600 Characters</p>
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
<!-- /Edit Expense -->
		<!-- /Edit Expense -->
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
                document.querySelectorAll('.editBtn').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        // Get values from button
                        const id = this.getAttribute('data-id');
                        const category = this.getAttribute('data-category');
                        const date = this.getAttribute('data-date');
                        const amount = this.getAttribute('data-amount');
                        const expfor = this.getAttribute('data-expfor');
                        const description = this.getAttribute('data-description');

                        // Set values in modal form
                        document.getElementById('edit_id').value = id;
                        document.getElementById('edit_expense_id').value = category;
                        document.getElementById('edit_date').value = date;
                        document.getElementById('edit_amount').value = amount;
                        document.getElementById('edit_expfor').value = expfor;
                        document.getElementById('edit_description').value = description;
                    });
                });
            });
            </script>
@endsection