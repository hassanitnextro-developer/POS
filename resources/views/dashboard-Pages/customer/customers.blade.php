@extends('layouts.main')
@section('content')
<!-- Main Wrapper -->
<div class="main-wrapper">
    <div class="page-wrapper">
        <div class="content">
            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <h4>Customer List</h4>
                        <h6>Manage your warehouse</h6>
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
                    <a href="#" class="btn btn-added" data-bs-toggle="modal" data-bs-target="#add-units"><i data-feather="plus-circle" class="me-2"></i>Add New Customer</a>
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
                                        <i data-feather="user" class="info-img"></i>
                                        <select class="select">
                                            <option>Choose Customer Name</option>
                                            <option>Benjamin</option>
                                            <option>Ellen</option>
                                            <option>Freda</option>
                                            <option>Kaitlin</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-12">
                                    <div class="input-blocks">
                                        <i data-feather="globe" class="info-img"></i>
                                        <select class="select">
                                            <option>Choose Country</option>
                                            <option>India</option>
                                            <option>USA</option>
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
                                    <th>Customer  Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>City</th>
                                    <th>Address</th>
                                    <th>Customer Under</th>
                                    <th class="no-sort">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($customer as $item)
                                <tr>
                                    <td>
                                        <label class="checkboxs">
                                            <input type="checkbox">
                                            <span class="checkmarks"></span>
                                        </label>
                                    </td>
                                    <td>
                                        <div class="userimgname cust-imgname">
                                            <a href="javascript:void(0);" class="product-img">
                                                <img src="{{asset($item->image ?? 'N/A')}}" alt="product">
                                            </a>
                                            <a href="javascript:void(0);">{{$item->customer_name}}</a>
                                        </div>
                                    </td>
                                    <td>{{$item->email ?? 'N/A'}}</td>
                                    <td>{{$item->phone ?? 'N/A'}}</td>
                                    <td>{{$item->city ??'N/A'}}</td>
                                    <td>{{$item->address ?? 'N/A'}}</td>
                                    <td>{{$item->user->email ??'N/A'}}</td>
                                    <td class="action-table-data">
                                        <div class="edit-delete-action">
                                            <a class="me-2 p-2" href="{{route('detailCustomer',$item->id)}}">
                                                <i data-feather="eye" class="feather-eye"></i>
                                            </a>
                                            <a class="me-2 p-2 edit-customer" href="#"
                                               data-bs-toggle="modal"
                                               data-bs-target="#edit-units"
                                               data-id="{{$item->id}}"
                                               data-name="{{$item->customer_name}}"
                                               data-email="{{$item->email}}"
                                               data-phone="{{$item->phone}}"
                                               data-address="{{$item->address}}"
                                               data-city="{{$item->city}}"
                                               data-description="{{$item->description}}"
                                               data-image="{{asset($item->image)}}">
                                                <i data-feather="edit" class="feather-edit"></i>
                                            </a>
                                            <form action="{{route('deleteCustomer',$item->id)}}" method="POST">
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

<!-- Add Customer -->
<div class="modal fade" id="add-units">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <form action="{{route('addCustomer')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="content">
                        <div class="modal-header border-0 custom-modal-header">
                            <div class="page-title">
                                <h4>Add Customer</h4>
                            </div>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body custom-modal-body">
                            <div class="modal-title-head people-cust-avatar">
                                <h6>Avatar</h6>
                            </div>
                            <div class="new-employee-field">
                                <div class="profile-pic-upload">
                                    <div class="profile-pic" id="add-profile-pic">
                                        <span><i data-feather="plus-circle" class="plus-down-add"></i> Add Image</span>
                                    </div>
                                    <div class="mb-3">
                                        <div class="image-upload mb-0">
                                            <input type="file" name="image" id="add-customer-image" accept="image/*">
                                            <div class="image-uploads">
                                                <h4>Change Image</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 pe-0">
                                    <div class="mb-3">
                                        <label class="form-label">Customer Name</label>
                                        <input type="text" class="form-control" name="customer_name">
                                    </div>
                                </div>
                                <div class="col-lg-4 pe-0">
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email">
                                    </div>
                                </div>
                                <div class="col-lg-4 pe-0">
                                    <div class="input-blocks">
                                        <label class="mb-2">Phone</label>
                                        <input class="form-control form-control-lg group_formcontrol" id="phone" name="phone" type="text">
                                    </div>
                                </div>
                                <div class="col-lg-12 pe-0">
                                    <div class="mb-3">
                                        <label class="form-label">Address</label>
                                        <input type="text" class="form-control" name="address">
                                    </div>
                                </div>
                                <div class="col-lg-6 pe-0">
                                    <div class="mb-3">
                                        <label class="form-label">City</label>
                                        <input type="text" class="form-control" name="city">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-3 input-blocks">
                                        <label class="form-label">Descriptions</label>
                                        <textarea class="form-control mb-1" name="description"></textarea>
                                        <p>Maximum 60 Characters</p>
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer-btn">
                                <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-submit">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- /Add Customer -->

<!-- Edit Customer -->
<div class="modal fade" id="edit-units">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Edit Customer</h4>
                        </div>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body custom-modal-body">
                        <form id="edit-customer-form" action="{{route('updateCustomer')}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <input type="hidden" id="edit-customer-id" name="id">

                            <div class="modal-title-head people-cust-avatar">
                                <h6>Avatar</h6>
                            </div>
                            <div class="new-employee-field">
                                <div class="profile-pic-upload">
                                    <div class="profile-pic people-profile-pic" id="edit-profile-pic">
                                        <img id="edit-customer-image" src="" alt="Customer Image">
                                        <a href="#" id="remove-edit-image"><i data-feather="x-square" class="x-square-add"></i></a>
                                    </div>
                                    <div class="mb-3">
                                        <div class="image-upload mb-0">
                                            <input type="file" name="image" id="edit-image-input" accept="image/*">
                                            <div class="image-uploads">
                                                <h4>Change Image</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 pe-0">
                                    <div class="mb-3">
                                        <label class="form-label">Customer Name</label>
                                        <input type="text" class="form-control" id="edit-customer-name" name="customer_name">
                                    </div>
                                </div>
                                <div class="col-lg-4 pe-0">
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" id="edit-customer-email" name="email">
                                    </div>
                                </div>
                                <div class="col-lg-4 pe-0">
                                    <div class="input-blocks">
                                        <label class="mb-2">Phone</label>
                                        <input class="form-control form-control-lg group_formcontrol" id="edit-customer-phone" name="phone" type="text">
                                    </div>
                                </div>
                                <div class="col-lg-12 pe-0">
                                    <div class="mb-3">
                                        <label class="form-label">Address</label>
                                        <input type="text" class="form-control" id="edit-customer-address" name="address">
                                    </div>
                                </div>
                                <div class="col-lg-6 pe-0">
                                    <div class="mb-3">
                                        <label class="form-label">City</label>
                                        <input type="text" class="form-control" id="edit-customer-city" name="city">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-0 input-blocks">
                                        <label class="form-label">Descriptions</label>
                                        <textarea class="form-control mb-1" id="edit-customer-description" name="description"></textarea>
                                        <p>Maximum 60 Characters</p>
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
<!-- /Edit Customer -->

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

<!-- JavaScript for Edit Functionality and Image Preview -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit customer functionality
    const editButtons = document.querySelectorAll('.edit-customer');

    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Get data attributes
            const customerId = this.getAttribute('data-id');
            const customerName = this.getAttribute('data-name');
            const customerEmail = this.getAttribute('data-email');
            const customerPhone = this.getAttribute('data-phone');
            const customerAddress = this.getAttribute('data-address');
            const customerCity = this.getAttribute('data-city');
            const customerDescription = this.getAttribute('data-description');
            const customerImage = this.getAttribute('data-image');

            // Populate the edit form
            document.getElementById('edit-customer-id').value = customerId;
            document.getElementById('edit-customer-name').value = customerName;
            document.getElementById('edit-customer-email').value = customerEmail;
            document.getElementById('edit-customer-phone').value = customerPhone;
            document.getElementById('edit-customer-address').value = customerAddress;
            document.getElementById('edit-customer-city').value = customerCity;
            document.getElementById('edit-customer-description').value = customerDescription;
            document.getElementById('edit-customer-image').src = customerImage;
        });
    });

    // Image preview for Add Customer form
    const addImageInput = document.getElementById('add-customer-image');
    const addProfilePic = document.getElementById('add-profile-pic');

    addImageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Replace the text with the image preview
                addProfilePic.innerHTML = `
                    <img src="${e.target.result}" alt="Preview Image" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    <a href="#" id="remove-add-image" style="position: absolute; top: -8px; right: -8px; background: #ff5b5b; color: white; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                        <i data-feather="x" style="width: 14px; height: 14px;"></i>
                    </a>
                `;

                // Re-initialize feather icons for the new icon
                feather.replace();

                // Add event listener for remove button
                document.getElementById('remove-add-image').addEventListener('click', function(e) {
                    e.preventDefault();
                    addProfilePic.innerHTML = '<span><i data-feather="plus-circle" class="plus-down-add"></i> Add Image</span>';
                    addImageInput.value = '';
                    feather.replace();
                });
            };
            reader.readAsDataURL(file);
        }
    });

    // Image preview for Edit Customer form
    const editImageInput = document.getElementById('edit-image-input');
    const editProfilePic = document.getElementById('edit-profile-pic');

    editImageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Update the image preview
                document.getElementById('edit-customer-image').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    // Remove image functionality for Edit form
    document.getElementById('remove-edit-image').addEventListener('click', function(e) {
        e.preventDefault();
        // You can set a default image or clear the current one
        document.getElementById('edit-customer-image').src = 'assets/img/profiles/avatar-default.jpg';
        editImageInput.value = '';
    });

    // Reset Add form when modal is closed
    const addModal = document.getElementById('add-units');
    addModal.addEventListener('hidden.bs.modal', function () {
        // Reset the profile pic to default state
        addProfilePic.innerHTML = '<span><i data-feather="plus-circle" class="plus-down-add"></i> Add Image</span>';
        feather.replace();
    });

    // Reset Edit form when modal is closed (optional)
    const editModal = document.getElementById('edit-units');
    editModal.addEventListener('hidden.bs.modal', function () {
        // You can add reset logic here if needed
    });
});

// Initialize feather icons
feather.replace();
</script>

@endsection