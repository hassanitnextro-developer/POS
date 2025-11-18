@extends('layouts.main')
@section('content')
<style>
    .page-wrapper {
        margin-left: 260px;
        padding-top: 80px;
        min-height: 100vh;
        background-color: #f8f9fa;
    }
    .card { border-radius: 12px; overflow: hidden; }
    .card-header { background: #ffffff; color: #212529; border-bottom: 1px solid #dee2e6; font-weight: 600; }
    .permission-box { background: #fff; border: 1px solid #dee2e6; border-radius: 8px; padding: 10px 14px; transition: all 0.2s ease-in-out; }
    .permission-box:hover { background: #f8f9fa; transform: scale(1.02); }
    .permission-list { max-height: 400px; overflow-y: auto; padding-right: 8px; }
    .permission-list::-webkit-scrollbar { width: 6px; }
    .permission-list::-webkit-scrollbar-thumb { background-color: #adb5bd; border-radius: 4px; }
    /* 🔍 Search bar styling */
    #permissionSearch {
        border-radius: 8px;
        border: 1px solid #ced4da;
        padding: 10px 14px;
        width: 100%;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        margin-bottom: 15px;
    }
</style>

<div class="page-wrapper">
    <div class="container mt-4">
        <div class="card shadow-lg border-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Assign Permissions</h4>
                {{-- <a href="{{ route('showPermission') }}" class="btn btn-outline-secondary px-4 ms-2">
                    <i class="bi bi-x-circle"></i> Create Permission
                </a> --}}
                <a href="{{ route('listRole') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>

            <div class="card-body p-4">
                <!-- Role Info -->
                <div class="mb-4">
                    <label for="roleName" class="form-label fw-bold">Role Name</label>
                    <input type="text" id="roleName" class="form-control shadow-sm" value="{{ $role->role }}" readonly>
                </div>

                <!-- ✅ Permissions + Full Access Form -->
                <form action="{{ route('storeAssign', $role->id) }}" method="POST">
                    @csrf

                    <!-- 💠 Full Access Toggle -->
                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="has_full_access"
                                name="has_full_access"
                                value="1"
                                {{ $role->has_full_access ? 'checked' : '' }}
                            >
                            <label class="form-check-label fw-semibold" for="has_full_access">
                                Allow this role to access all users’ (including admin) data
                            </label>
                        </div>
                        <small class="text-muted">
                            If enabled, this role can view and manage data of all users, not just their own.
                        </small>
                    </div>

                    <!-- ✅ Select All Checkbox -->
                    <div class="mb-3">
                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="selectAll">
                            <label class="form-check-label fw-bold text-primary" for="selectAll">Select All Permissions</label>
                        </div>

                        <!-- 🔍 Search Bar -->
                        <input type="text" id="permissionSearch" placeholder="Search permission..." />

                        <!-- ✅ Permission List -->
                        <div class="row g-3 permission-list" id="permissionList">
                            @foreach($permissions as $permission)
                                <div class="col-md-4 col-sm-6 permission-item">
                                    <div class="form-check permission-box shadow-sm h-100">
                                        <input
                                            class="form-check-input perm-checkbox me-2"
                                            type="checkbox"
                                            name="permissions[]"
                                            value="{{ $permission->id }}"
                                            id="perm{{ $permission->id }}"
                                            {{ in_array($permission->id, $assignedPermissions) ? 'checked' : '' }}
                                        >
                                        <label class="form-check-label" for="perm{{ $permission->id }}">
                                            {{ $permission->permission }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-check-circle"></i> Save Permissions
                        </button>
                        <a href="{{ route('listRole') }}" class="btn btn-outline-secondary px-4 ms-2">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ✅ JS -->
<script>
    // ✅ Select All Function
    document.getElementById('selectAll').addEventListener('change', function() {
        const isChecked = this.checked;
        document.querySelectorAll('.perm-checkbox').forEach(cb => cb.checked = isChecked);
    });

    // 🔍 Permission Search Filter
    document.getElementById('permissionSearch').addEventListener('keyup', function() {
        const filter = this.value.toLowerCase();
        document.querySelectorAll('.permission-item').forEach(item => {
            const text = item.textContent.toLowerCase();
            item.style.display = text.includes(filter) ? '' : 'none';
        });
    });
</script>
@endsection
