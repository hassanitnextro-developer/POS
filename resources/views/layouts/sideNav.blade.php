<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-inner">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <!-- Main Dashboard -->
                @if(auth()->user()->hasPermission('dashboard'))
                <li class="submenu">
                    <h6 class="submenu-hdr">Main</h6>
                    <a href="#" class="submenu-toggle">
                        <i data-feather="grid"></i>
                        <span>Dashboard</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="{{ route('adminPanel') }}"
                               class="{{ request()->routeIs('adminPanel') ? 'active' : '' }}">Admin Dashboard</a></li>
                        <li><a href="#">CMS</a></li>
                        <li><a href="#">Profile</a></li>
                    </ul>
                </li>
                @endif

                <!-- Employees -->
                {{-- @if(auth()->user()->hasPermission('employee') || auth()->user()->hasPermission('view-employee')) --}}
                <li class="submenu" style="margin-top: -44px">
                    <a href="#" class="submenu-toggle">
                        <i data-feather="users"></i>
                        <span>Employees</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        @if(auth()->user()->hasPermission(''))
                        <li><a href="{{ route('addEmp') }}">Add Employee</a></li>
                        @endif
                        @if(auth()->user()->hasPermission(''))
                        <li><a href="{{ route('listEmp') }}">View Employee</a></li>
                        @endif
                    </ul>
                </li>
                {{-- @endif --}}

                <!-- Inventory -->
                @if(auth()->user()->hasPermission('categories'))
                <li style="margin-top: -33px">
                    <h6 class="submenu-hdr">Inventory</h6>
                    <a href="{{ route('categoryList') }}"><i data-feather="folder"></i><span>Categories</span></a>
                </li>
                @endif
                @if(auth()->user()->hasPermission('subcategories'))
                <li style="margin-top: -44px"><a href="{{ route('subCategory') }}"><i
                        data-feather="folder"></i><span>SubCategories</span></a></li>
                @endif

                <!-- Products -->
                @if(auth()->user()->hasPermission('products'))
                <li style="margin-top: -44px"><a href="{{ route('product') }}"><i
                        class="fa-brands fa-product-hunt"></i><span style="margin-left: 13px">Products</span></a></li>
                @endif
                @if(auth()->user()->hasPermission('add-product'))
                <li style="margin-top: -44px"><a href="{{ route('addProduct') }}"><i
                        class="fa-regular fa-square-plus"></i><span style="margin-left: 13px">Create Product</span></a></li>
                @endif

                <!-- Brands & Units -->
                @if(auth()->user()->hasPermission('brands'))
                <li style="margin-top: -44px"><a href="{{ route('brand') }}"><i class="fa-solid fa-tag"></i><span
                        style="margin-left: 13px">Brands</span></a></li>
                @endif
                @if(auth()->user()->hasPermission('units'))
                <li style="margin-top: -44px"><a href="{{ route('unit') }}"><i class="fa-solid fa-cubes"></i><span
                        style="margin-left: 13px">Units</span></a></li>
                @endif

                <!-- Warranties -->
                @if(auth()->user()->hasPermission('warranties'))
                <li style="margin-top: -44px"><a href="{{ route('indexWarranty') }}"><i
                        class="fa-regular fa-bookmark"></i><span style="margin-left: 13px">Warranties</span></a></li>
                @endif

                <!-- Store & Warehouse -->
                @if(auth()->user()->hasPermission('store'))
                <li style="margin-top: -44px"><a href="{{ route('indexStore') }}"><i class="fa-solid fa-shop"></i><span
                        style="margin-left: 13px">Store</span></a></li>
                @endif
                @if(auth()->user()->hasPermission('warehouse'))
                <li style="margin-top: -44px"><a href="{{ route('warehouse') }}"><i
                        class="fa-solid fa-warehouse"></i><span style="margin-left: 13px">Warehouse</span></a></li>
                @endif

                <!-- User & Management -->
                @if(auth()->user()->hasPermission('user-management'))
                <li class="submenu" style="margin-top: -44px">
                    <a href="#" class="submenu-toggle">
                        <i data-feather="shield"></i>
                        <span>User & Management</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        {{-- @if(auth()->user()->hasPermission('view-roles')) --}}
                        <li><a href="{{ route('listRole') }}">Roles</a></li>
                        {{-- @endif --}}
                        {{-- @if(auth()->user()->hasPermission('view-permissions')) --}}
                        <li><a href="{{ route('showPermission') }}">Permissions</a></li>
                        {{-- @endif --}}
                        {{-- @if(auth()->user()->hasPermission('add-user')) --}}
                        <li><a href="{{ route('addUser') }}">Add Users</a></li>
                        {{-- @endif --}}
                        {{-- @if(auth()->user()->hasPermission('view-users')) --}}
                        <li><a href="{{ route('indexUser') }}">View Users</a></li>
                        {{-- @endif --}}
                    </ul>
                </li>
                @endif

                <!-- Suppliers -->
                @if(auth()->user()->hasPermission('suppliers'))
                <li style="margin-top: -44px"><a href="{{ route('listSupply') }}"><i
                        data-feather="truck"></i><span>Suppliers</span></a></li>
                @endif
                <li style="margin-top: -44px"><a href="{{ route('customer') }}"><i
                    data-feather="truck"></i><span>Customers</span></a></li>
                <!--Pos-->
                @if(auth()->user()->hasPermission('pos'))
                <li style="margin-top: -44px">
                    <a href="{{ route('posPage') }}">
                        <i data-feather="truck"></i>
                        <span>POS</span>
                    </a>
                </li>
                @endif



                <!-- Finance & Accounts -->
                @if(auth()->user()->hasPermission('expenses'))
                <li class="submenu" style="margin-top: -44px">
                    <hr>
                    <h6 class="submenu-hdr">Finance & Accounts</h6>
                    <a href="#" class="submenu-toggle">
                        <i data-feather="dollar-sign"></i><span>Expenses</span><span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="{{ route('expanCat') }}">Expenses Category</a></li>
                        <li><a href="{{ route('expanList') }}">Expenses</a></li>
                    </ul>
                </li>
                @endif
            </ul>
        </div>
    </div>
</div>

<!-- Sidebar Styles -->
<style>
    .sidebar-inner {
        overflow-y: auto;
        scrollbar-width: none;
        scrollbar-color: #888 transparent;
    }

    .sidebar-inner::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar-inner::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar-inner::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, #bbb, #666);
        border-radius: 10px;
        transition: all 0.3s;
    }

    .sidebar-inner::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(180deg, #888, #444);
    }

    .submenu ul {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        padding-left: 18px;
    }

    .submenu.submenu-open>ul {
        max-height: 1000px;
    }

    .menu-arrow {
        float: right;
        transition: transform 0.3s;
    }

    .submenu.submenu-open>a .menu-arrow {
        transform: rotate(90deg);
    }

    .sidebar-menu ul li {
        margin: 0;
        padding: 6px 0;
    }

    .active {
        font-weight: bold;
        color: #007bff;
    }

    .sidebar-menu ul li a {
        display: flex;
        align-items: center;
        padding: 6px 10px;
        border-radius: 6px;
        transition: all 0.2s ease;
        text-decoration: none;
        color: inherit;
    }

    .sidebar-menu ul li a:hover {
        background: #f0f0f0;
        color: #007bff;
    }
</style>
