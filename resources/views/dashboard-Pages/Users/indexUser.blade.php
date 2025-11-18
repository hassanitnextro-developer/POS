@extends('layouts.main')
@section('content')
		<!-- Main Wrapper -->
        <div class="main-wrapper">

			<div class="page-wrapper">
				<div class="content">
					<div class="page-header">
                        <div class="page-title">
                            <h4>All Users</h4>
                            <h6>Manage system users and their roles</h6>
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
                                            <th>#</th>
                                            <th>Full Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Role</th>
                                            <th>Actions</th>
										</tr>
									</thead>
									<tbody>
                                        @foreach($users as $key => $user)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $user->fname }} {{ $user->lname }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td>{{ $user->phone }}</td>
                                            <td>{{ $user->role->role ?? 'N/A' }}</td>
                                            <td class="action-table-data">
												<div class="edit-delete-action">
                                                     <form action="{{route('deleteUser',$user->id)}}"
                                                        method="POST"
                                                        class="deleteForm d-inline-block">
                                                      @csrf
                                                      @method('DELETE')
                                                      <button type="button"
                                                              class="action-icon border-0 bg-transparent delete-btn"
                                                              title="Delete User">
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

@endsection