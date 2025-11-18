@extends('layouts.main')
@section('content')
<style>
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        max-width: 100%;
        border: 1px solid #e0e3e8;
        border-radius: 8px;
    }

    .datanew {
        width: 100%;
        min-width: 900px; /* Fixed minimum width for horizontal scroll */
        margin-bottom: 0;
    }

    /* Ensure table cells have proper spacing */
    .datanew th,
    .datanew td {
        white-space: nowrap;
        padding: 12px 15px;
    }

    /* Fixed column widths for better control */
    .datanew th:nth-child(1),
    .datanew td:nth-child(1) {
        width: 50px; /* Checkbox column */
        text-align: center;
    }

    .datanew th:nth-child(2),
    .datanew td:nth-child(2) {
        width: 200px; /* Role Name column */
        min-width: 150px;
    }

    .datanew th:nth-child(3),
    .datanew td:nth-child(3) {
        width: 400px; /* Permissions column */
        min-width: 300px;
        white-space: normal; /* Allow wrapping for permissions */
    }

    .datanew th:nth-child(4),
    .datanew td:nth-child(4) {
        width: 150px; /* Action column */
        text-align: center;
    }

    /* Style the scrollbar */
    .table-responsive::-webkit-scrollbar {
        height: 8px;
    }

    .table-responsive::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 4px;
    }

    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    /* Badge styling for permissions */
    .badge {
        margin: 2px;
        font-size: 0.75em;
    }

    /* Action buttons styling */
    .action-table-data {
        text-align: center;
    }

    .edit-delete-action {
        justify-content: center;
    }
</style>

<!-- Main Wrapper -->
<div class="main-wrapper">
    <div class="page-wrapper">
        <div class="content">
            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <h4>Roles</h4>
                        <h6>Manage your roles</h6>
                    </div>
                </div>
                <div class="page-btn">
                    <a href="#" class="btn btn-added" data-bs-toggle="modal" data-bs-target="#add-units">
                        <i data-feather="plus-circle" class="me-2"></i> Add New Role
                    </a>
                </div>
            </div>

            <!-- Role List -->
            <div class="card table-list-card">
                <div class="card-body">
                    <div class="table-top">
                        <div class="search-set">
                            <div class="search-input">
                                <input type="text" placeholder="Search roles..." class="form-control">
                                <a href="" class="btn btn-searchset">
                                    <i data-feather="search" class="feather-search"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Table with Horizontal Scroll -->
                    <div class="table-responsive">
                        <table class="table datanew">
                            <thead>
                                <tr>
                                    <th class="no-sort">
                                        <label class="checkboxs">
                                            <input type="checkbox" id="select-all">
                                            <span class="checkmarks"></span>
                                        </label>
                                    </th>
                                    <th>Role Name</th>
                                    <th>Permission</th>
                                    <th class="no-sort">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($role as $item)
                                <tr>
                                    <td>
                                        <label class="checkboxs">
                                            <input type="checkbox">
                                            <span class="checkmarks"></span>
                                        </label>
                                    </td>
                                    <td>{{ $item->role }}</td>
                                    <td>
                                        @if($item->permissions->count() > 0)
                                            @foreach($item->permissions as $perm)
                                                <span class="badge bg-info text-dark mb-1">{{ $perm->permission }}</span>
                                            @endforeach
                                        @else
                                            <span class="text-muted">No Permissions Assigned</span>
                                        @endif
                                    </td>
                                    <td class="action-table-data">
                                        <div class="edit-delete-action d-flex align-items-center justify-content-center gap-2">
                                            <!-- Edit -->
                                            <a href="#"
                                               class="editRoleBtn action-icon"
                                               data-bs-toggle="modal"
                                               data-bs-target="#edit-units"
                                               data-id="{{ $item->id }}"
                                               data-role="{{ $item->role }}"
                                               title="Edit Role">
                                               <i data-feather="edit" class="text-primary"></i>
                                            </a>

                                            <!-- Assign Permissions -->
                                            <a href="{{ route('showAssign', $item->id) }}"
                                               class="action-icon"
                                               title="Assign Permissions">
                                               <i data-feather="shield" class="text-success"></i>
                                            </a>

                                            <!-- Delete -->
                                            <form action="{{ route('deleteRole', $item->id) }}"
                                                  method="POST"
                                                  class="deleteForm d-inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        class="action-icon border-0 bg-transparent delete-btn"
                                                        title="Delete Role">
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

<!-- Add Role Modal -->
<div class="modal fade" id="add-units">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Create Role</h4>
                        </div>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body custom-modal-body">
                        <form action="{{ route('addRole') }}" method="post">
                            @csrf
                            <div class="mb-0">
                                <label class="form-label">Role Name</label>
                                <input type="text" class="form-control" name="role" required>
                            </div>
                            <div class="modal-footer-btn">
                                <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-submit">Create Role</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Add Role Modal -->

<!-- Edit Role Modal -->
<div class="modal fade" id="edit-units">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Edit Role</h4>
                        </div>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body custom-modal-body">
                        <form id="editRoleForm" method="POST" action="{{ route('updateRole') }}">
                            @csrf
                            <input type="hidden" id="edit_role_id" name="id">
                            <div class="mb-0">
                                <label class="form-label">Role Name</label>
                                <input type="text" class="form-control" id="edit_role_name" name="role" required>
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
<!-- /Edit Role Modal -->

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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Edit Role functionality
        $(document).on('click', '.editRoleBtn', function () {
            let id = $(this).data('id');
            let role = $(this).data('role');

            $('#edit_role_id').val(id);
            $('#edit_role_name').val(role);
        });

        // Select all functionality
        $('#select-all').change(function() {
            $('tbody input[type="checkbox"]').prop('checked', this.checked);
        });

        // Delete confirmation
        $('.delete-btn').click(function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to delete this role?')) {
                $(this).closest('form').submit();
            }
        });

        // // Search functionality
        // $('.search-input input').on('keyup', function() {
        //     var value = $(this).val().toLowerCase();
        //     $('.datanew tbody tr').filter(function() {
        //         $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        //     });
        // });
    });
</script>
@endsection