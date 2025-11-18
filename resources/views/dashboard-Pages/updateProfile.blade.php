@extends('layouts.main')
@section('content')
    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <div class="page-wrapper">
            <div class="content">
                <div class="page-header">
                    <div class="page-title">
                        <h4>Profile</h4>
                        <h6>Admin Profile</h6>
                    </div>
                </div>
                <!-- /product list -->
                <div class="card">
                    <div class="card-body">
                        <div class="profile-set">
                            <div class="profile-head">

                            </div>
                            <div class="profile-top">
                                <div class="profile-content">
                                    <div class="profile-contentimg">
                                        <img src="{{ asset($admin->image) }}" alt="img" id="blah">
                                        <div class="profileupload">
                                            <input type="file" id="imgInp">
                                            <a href="javascript:void(0);"><img
                                                    src="{{ asset('assets/img/icons/edit-set.svg') }}" alt="img"></a>
                                        </div>
                                    </div>
                                    <div class="profile-contentname">
                                        <h2>{{ $admin->fname }}</h2>
                                        <h4>Updates Your Photo and Personal Details.</h4>
                                    </div>
                                </div>
                                <!-- <div class="ms-auto">
                  <a href="javascript:void(0);" class="btn btn-submit me-2">Save</a>
                  <a href="javascript:void(0);" class="btn btn-cancel">Cancel</a>
                 </div> -->
                            </div>
                        </div>
                        <form action="{{ route('updateProfile') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('put')
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="row">
                                <div class="col-lg-6 col-sm-12">
                                    <div class="input-blocks">
                                        <label class="form-label">First Name</label>
                                        <input type="text" name="fname" class="form-control"
                                            value="{{ $admin->fname }}">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12">
                                    <div class="input-blocks">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" name="lname" class="form-control"
                                            value="{{ $admin->lname }}">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12">
                                    <div class="input-blocks">
                                        <label>Email</label>
                                        <input type="email" name="email" class="form-control"
                                            value="{{ $admin->email }}">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12">
                                    <div class="input-blocks">
                                        <label class="form-label">Phone</label>
                                        <input type="text" name="phone" value="{{ $admin->phone }}">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12">
                                    <div class="input-blocks">
                                        <label class="form-label">Image</label>
                                        <input type="file" name="image" class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12">
                                    <div class="input-blocks">
                                        <label class="form-label">Password<p>(If you dont enter password then your early
                                                password will be accepted)</p></label>
                                        <div class="pass-group">
                                            <input type="password" name="password" class="pass-input form-control">
                                            <span class="fas toggle-password fa-eye-slash"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-submit me-2">Submit</button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
                <!-- /product list -->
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
