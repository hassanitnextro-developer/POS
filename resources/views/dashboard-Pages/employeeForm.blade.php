@extends('layouts.main')
@section('content')
    <!-- Main Wrapper -->

        <div class="main-wrapper">
			<div class="page-wrapper">
				<div class="content settings-content">
								<div class="settings-page-wrap">
									<form action="{{route('storeEmp')}}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
										<div class="setting-title">
											<h4>Profile Settings</h4>
										</div>
										<div class="card-title-head">
											<h6><span><i data-feather="user" class="feather-chevron-up"></i></span>Employee Information</h6>
										</div>
                                        <div class="profile-pic-upload">
                                            <div class="profile-pic"
                                                 style="width:130px; height:130px; border:1px solid #ddd; border-radius:8px; overflow:hidden; display:flex; align-items:center; justify-content:center;">

                                                <!-- Default Placeholder -->
                                                <img id="imagePreview"
                                                     src="https://via.placeholder.com/130x130?text=Photo"

                                                     style="width:100%; height:100%; object-fit:cover;">
                                            </div>

                                            <div class="new-employee-field">
                                                <div class="mb-0">
                                                    <div class="image-upload mb-0">
                                                        <input type="file" name="image" id="imageInput" accept="image/*">
                                                        <div class="image-uploads">
                                                            <h4>Add Image</h4>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


										<div class="row">
											<div class="col-md-4">
												<div class="mb-3">
													<label class="form-label">First Name</label>
													<input type="text" name="fname" class="form-control">
												</div>
											</div>
											<div class="col-md-4">
												<div class="mb-3">
													<label class="form-label">Last Name</label>
													<input type="text" name="lname" class="form-control">
												</div>
											</div>
											<div class="col-md-4">
												<div class="mb-3">
													<label class="form-label">User Name</label>
													<input type="text" name="Uname" class="form-control">
												</div>
											</div>
											<div class="col-md-4">
												<div class="mb-3">
													<label class="form-label">Phone Number</label>
													<input type="number" name="phone" class="form-control">
												</div>
											</div>
											<div class="col-md-4">
												<div class="mb-3">
													<label class="form-label">Email</label>
													<input type="email" name="email" class="form-control">
												</div>
											</div>
										</div>
										<div class="card-title-head">
											<h6><span><i data-feather="map-pin" class="feather-chevron-up"></i></span>Our Address</h6>
										</div>
										<div class="row">
											<div class="col-md-12">
												<div class="mb-3">
													<label class="form-label">Address</label>
													<input type="text" name="address" class="form-control">
												</div>
											</div>
											<div class="col-xl-3 col-lg-4 col-md-3">
												<div class="mb-3">
													<label class="form-label">Country</label>
													<input type="text" name="country" class="form-control">
												</div>
											</div>
											<div class="col-xl-3 col-lg-4 col-md-3">
												<div class="mb-3">
													<label class="form-label">State / Province</label>
													<input type="text" name="state" class="form-control">
												</div>
											</div>
											<div class="col-xl-3 col-lg-4 col-md-3">
												<div class="mb-3">
													<label class="form-label">City</label>
													<input type="text" name="city" class="form-control">
												</div>
											</div>
											<div class="col-xl-3 col-lg-4 col-md-3">
												<div class="mb-3">
													<label class="form-label">Postal Code</label>
													<input type="text" name="postal" class="form-control">
												</div>
											</div>
										</div>
										<div class="text-end settings-bottom-btn">
											<button type="submit" class="btn btn-submit">Add Employee</button>
										</div>
									</form>
								</div>
							</div>

						</div>
					</div>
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


        <script>
            const imageInput = document.getElementById('imageInput');
            const imagePreview = document.getElementById('imagePreview');

            imageInput.addEventListener('change', function(){
                const file = this.files[0];
                if(file){
                    const reader = new FileReader();

                    reader.addEventListener("load", function(){
                        imagePreview.setAttribute("src", this.result);
                    });

                    reader.readAsDataURL(file);
                }
            });
        </script>
	@endsection