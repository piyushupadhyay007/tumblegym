<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Members - TumbleGym CRM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0d1117;
            color: #e6edf3;
            margin: 0;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: #161b22;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-right: 1px solid #30363d;
            position: fixed;
            height: 100%;
            left: 0;
            top: 0;
            z-index: 1000;
            transition: transform 0.3s ease-in-out;
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            padding-left: 10px;
        }

        .sidebar-header img {
            width: 40px;
            height: 40px;
            margin-right: 10px;
            border-radius: 8px;
        }

        .sidebar-header h5 {
            font-weight: 600;
            color: #e6edf3;
            margin: 0;
            font-size: 1.1rem;
        }

        .sidebar-nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-nav ul li {
            margin-bottom: 5px;
        }

        .sidebar-nav ul li a {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            color: #c9d1d9;
            text-decoration: none;
            border-radius: 8px;
            transition: background-color 0.2s ease, color 0.2s ease;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .sidebar-nav ul li a i {
            margin-right: 12px;
            font-size: 1rem;
            width: 20px;
            text-align: center;
        }

        .sidebar-nav ul li a:hover,
        .sidebar-nav ul li a.active {
            background-color: #21262d;
            color: #388bfd;
        }

        .sidebar-nav .nav-category {
            font-size: 0.85rem;
            color: #8b949e;
            padding: 15px 15px 5px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .sidebar-footer {
            padding-top: 20px;
            border-top: 1px solid #30363d;
        }

        .sidebar-footer .logout-btn {
            background-color: #dc3545;
            color: #fff;
            padding: 10px 15px;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            display: block;
            font-weight: 600;
            transition: background-color 0.2s ease;
        }

        .sidebar-footer .logout-btn:hover {
            background-color: #c82333;
        }

        /* Main Content Styles */
        .main-content {
            flex-grow: 1;
            padding: 20px;
            transition: margin-left 0.3s ease-in-out;
        }

        /* Header Bar */
        .header-bar {
            background-image: linear-gradient(to right, #5a1f3c, #161a29);
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .header-bar .greeting h4 {
            font-size: 1.2rem;
            font-weight: 600;
            margin: 0;
            color: #e6edf3;
        }

        .header-bar .greeting p {
            font-size: 0.9rem;
            color: #8b949e;
            margin: 0;
        }

        .header-bar .header-icons {
            display: flex;
            align-items: center;
        }

        .header-bar .header-icons .icon-btn {
            background: none;
            border: none;
            color: #c9d1d9;
            font-size: 1.2rem;
            margin-left: 20px;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .header-bar .header-icons .icon-btn:hover {
            color: #388bfd;
        }

        .header-bar .header-icons .profile-pic {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
            margin-left: 20px;
            border: 2px solid #388bfd;
        }

        /* Members Specific Styles */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .page-header h4 {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
        }

        .page-header .btn-primary {
            background-color: #388bfd;
            border-color: #388bfd;
            padding: 8px 15px;
            border-radius: 8px;
            font-weight: 600;
        }

        .page-header .btn-primary i {
            margin-right: 8px;
        }

        .metric-cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .metric-card {
            background-color: #161b22;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #30363d;
        }

        .metric-card .title {
            font-size: 0.9rem;
            font-weight: 500;
            color: #c9d1d9;
        }

        .metric-card .value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #e6edf3;
            margin: 5px 0;
        }

        .metric-card .change {
            font-size: 0.8rem;
            font-weight: 500;
            display: flex;
            align-items: center;
        }

        .metric-card .change i {
            margin-right: 5px;
        }

        .metric-card .positive {
            color: #2ea043;
        }

        .metric-card .negative {
            color: #ff5f5f;
        }

        .metric-card .neutral {
            color: #8b949e;
        }

        .members-table-card {
            background-color: #161b22;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #30363d;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .table-header h5 {
            font-size: 1.2rem;
            font-weight: 600;
            margin: 0;
        }

        .table-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table-actions .search-box {
            position: relative;
        }

        .table-actions .search-box input,
        .table-actions .search-box select {
            background-color: #0d1117;
            border: 1px solid #30363d;
            padding: 8px 15px;
            padding-right: 40px;
            border-radius: 8px;
            color: #e6edf3;
            font-size: 0.9rem;
            width: 250px;
        }

        .table-actions .search-box .search-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #8b949e;
        }

        .table-actions .filter-btn {
            background-color: #21262d;
            border: 1px solid #30363d;
            color: #c9d1d9;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .table-actions .filter-btn i {
            margin-right: 5px;
        }

        .members-table {
            width: 100%;
            border-collapse: collapse;
        }

        .members-table th,
        .members-table td {
            padding: 15px;
            border-bottom: 1px solid #30363d;
            font-size: 0.9rem;
            text-align: left;
        }

        .members-table th {
            color: #8b949e;
            font-weight: 600;
            text-transform: uppercase;
        }

        .members-table td {
            color: #c9d1d9;
        }

        .members-table tbody tr:hover {
            background-color: #21262d;
        }

        .members-table .member-info {
            display: flex;
            align-items: center;
        }

        .members-table .member-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
            object-fit: cover;
        }

        .members-table .member-name {
            font-weight: 600;
            color: #e6edf3;
        }

        .members-table .member-email {
            font-size: 0.8rem;
            color: #8b949e;
        }

        .members-table .status-badge {
            padding: 5px 10px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .members-table .status-badge.active {
            background-color: #238636;
        }

        .members-table .status-badge.pending {
            background-color: #9a6700;
        }

        .members-table .status-badge.inactive {
            background-color: #6e7681;
        }

        .members-table .action-btn {
            background-color: #21262d;
            border: 1px solid #30363d;
            color: #388bfd;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            transition: background-color 0.2s ease;
        }

        .members-table .action-btn:hover {
            background-color: #30363d;
        }

        .pagination-container {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .pagination-custom .page-item .page-link {
            background-color: #161b22;
            border: 1px solid #30363d;
            color: #c9d1d9;
            margin: 0 2px;
            border-radius: 8px;
            transition: background-color 0.2s ease;
        }

        .pagination-custom .page-item.active .page-link {
            background-color: #388bfd;
            border-color: #388bfd;
            color: #fff;
        }

        .pagination-custom .page-item .page-link:hover {
            background-color: #21262d;
        }

        /* Responsive adjustments */
        @media (max-width: 992px),
        (max-width: 768px) {
            .sidebar {
                width: 200px;
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-nav {
                list-style: none;
                padding: 0;
                margin: 0;
                text-align: left;
            }

            .sidebar-nav li {
                display: flex;
                align-items: center;
                padding: 2px 10px;
                cursor: pointer;
            }

            .sidebar-nav li i {
                margin-right: 10px;
            }

            .sidebar-nav li:hover {
                background: #444;
            }

            .sidebar-header {
                margin-bottom: 5%;
                padding-left: 10px;
            }

            .sidebar-header h5,
            .sidebar-nav .nav-category,
            .sidebar-nav ul li a span {
                display: block;
            }

            .sidebar-nav ul li a {
                justify-content: center;
                padding: 10px 0;
            }

            .sidebar-nav ul li a i {
                margin-right: 0;
            }

            .sidebar-footer .logout-btn {
                padding: 10px 0;
                font-size: 0.8rem;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }

            .header-bar {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .header-bar .greeting,
            .header-bar .header-icons {
                width: 100%;
            }

            .header-bar .header-icons {
                justify-content: space-around;
            }

            .metric-cards-container {
                grid-template-columns: 1fr;
            }

            .table-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .table-actions .search-box input {
                width: 100%;
            }

            .members-table thead {
                display: none;
            }

            .members-table,
            .members-table tbody,
            .members-table tr,
            .members-table td {
                display: block;
                width: 100%;
            }

            .members-table tr {
                margin-bottom: 15px;
                border: 1px solid #30363d;
                border-radius: 8px;
            }

            .members-table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }

            .members-table td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: 50%;
                text-align: left;
                font-weight: 600;
                color: #8b949e;
            }

            .members-table td.member-name-cell {
                text-align: left;
            }
        }

        @media (min-width: 992px) {
            #mainContent {
                margin-left: 250px;
            }
        }

        @media (max-width: 991px) and (min-width: 769px) {
            #mainContent {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    @php
    use App\Models\RoleAccess;

    $role = auth()->user()->role;
    $roleAccess = RoleAccess::where('role', $role)->first();
    $allowedMenus = $roleAccess ? $roleAccess->menus : [];
    // dd($roleAccess , $allowedMenus,in_array('dashboard', $allowedMenus));
@endphp

    <!-- Sidebar -->
    <div class="sidebar overflow-auto" id="sidebar">
        <div>
            <div class="sidebar-header">
                <img src="{{ asset('images/gym-logo.png') }}" alt="Logo" class="logo">
                <h5>TumbleGym</h5>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    @if (in_array('dashboard', $allowedMenus))
                        <li><a href="{{ route('dashboard.index') }}"
                                class="{{ request()->is('dashboard*') ? 'active' : '' }}">
                                <i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
                        </li>
                    @endif

                    @if (in_array('members', $allowedMenus))
                        <li><a href="{{ route('members.index') }}"
                                class="{{ request()->is('members*') ? 'active' : '' }}">
                                <i class="fas fa-users"></i><span>Members</span></a>
                        </li>
                    @endif

                    @if (in_array('staff', $allowedMenus))
                        <li><a href="{{ route('staff.index') }}" class="{{ request()->is('staff*') ? 'active' : '' }}">
                                <i class="fas fa-user-tie"></i><span>Staff</span></a>
                        </li>
                    @endif

                    @if (in_array('invoices', $allowedMenus))
                        <li><a href="{{ route('invoices.index') }}"
                                class="{{ request()->is('invoices*') ? 'active' : '' }}">
                                <i class="fas fa-file-invoice"></i><span>Invoice</span></a>
                        </li>
                    @endif

                    @if (in_array('leads', $allowedMenus))
                        <li><a href="{{ route('lead.index') }}" class="{{ request()->is('lead*') ? 'active' : '' }}">
                                <i class="fas fa-lightbulb"></i><span>Leads</span></a>
                        </li>
                    @endif

                    @if (in_array('packages', $allowedMenus))
                        <li><a href="{{ route('packages.index') }}"
                                class="{{ request()->is('packages*') ? 'active' : '' }}">
                                <i class="fas fa-lightbulb"></i><span>Packages</span></a>
                        </li>
                    @endif
                </ul>

                <ul>
                    @if (in_array('franchise', $allowedMenus))
                        <li><a href="{{ route('franchise.index') }}"
                                class="{{ request()->is('franchise*') ? 'active' : '' }}">
                                <i class="fas fa-store"></i><span>Franchise</span></a>
                        </li>
                    @endif

                    @if (in_array('birthdays', $allowedMenus))
                        <li><a href="{{ route('birthday.index') }}"
                                class="{{ request()->is('birthday*') ? 'active' : '' }}">
                                <i class="fas fa-cake"></i><span>Birthdays</span></a>
                        </li>
                    @endif
                </ul>

                @if (collect($allowedMenus)->contains(fn($m) => in_array($m, ['collection_report', 'balance_report', 'balance_sheet_report', 'sales_report'])))
                    <div class="nav-category">Reports</div>
                    <ul>
                        @if (in_array('collection_report', $allowedMenus))
                            <li><a href="{{ route('collection_report.index') }}"
                                    class="{{ request()->is('collection_report*') ? 'active' : '' }}">
                                    <i class="fas fa-cog"></i><span>Collection Report</span></a>
                            </li>
                        @endif

                        @if (in_array('balance_report', $allowedMenus))
                            <li><a href="{{ route('balance_report.index') }}"
                                    class="{{ request()->is('balance_report*') ? 'active' : '' }}">
                                    <i class="fas fa-cog"></i><span>Balance Report</span></a>
                            </li>
                        @endif

                        @if (in_array('balance_sheet_report', $allowedMenus))
                            <li><a href="{{ route('balance_sheet_report.index') }}"
                                    class="{{ request()->is('balance_sheet_report*') ? 'active' : '' }}">
                                    <i class="fas fa-cog"></i><span>Balance Sheet Report</span></a>
                            </li>
                        @endif

                        @if (in_array('sales_report', $allowedMenus))
                            <li><a href="{{ route('sales_report.index') }}"
                                    class="{{ request()->is('sales_report*') ? 'active' : '' }}">
                                    <i class="fas fa-cog"></i><span>Sales Report</span></a>
                            </li>
                        @endif
                    </ul>
                @endif

                @if (in_array('settings', $allowedMenus))
                    <div class="nav-category">Settings</div>
                    <ul>
                        <li><a href="{{ route('packagetype.index') }}"
                                class="{{ request()->is('packagetype*') ? 'active' : '' }}">
                                <i class="fas fa-cog"></i><span>Package Type</span></a>
                        </li>
                        <li><a href="{{ route('role_access.index') }}"
                                class="{{ request()->is('role_access*') ? 'active' : '' }}">
                                <i class="fas fa-cog"></i><span>Access Level Setup
                                </span></a>
                        </li>
                        <li><a href="{{ route('days.index') }}" class="{{ request()->is('days*') ? 'active' : '' }}">
                                <i class="fas fa-calendar"></i><span>Days</span></a>
                        </li>
                        <li><a href="{{ route('times.index') }}"
                                class="{{ request()->is('times*') ? 'active' : '' }}">
                                <i class="fas fa-clock"></i><span>Time</span></a>
                        </li>
                        <li><a href="{{ route('paymentmodes.index') }}"
                                class="{{ request()->is('paymentmodes*') ? 'active' : '' }}">
                                <i class="fas fa-dollar"></i><span>Payment Modes</span></a>
                        </li>
                    </ul>
                @endif
            </nav>
        </div>
        <div class="sidebar-footer">
            <!--  <ul>
                <li><a href="#"><i class="fas fa-life-ring"></i> <span>Support</span></a></li>
            </ul> -->
            <a href="{{ route('logout') }}" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="container-fluid" id="mainContent">
        <!-- Header Bar -->
        <div class="header-bar">
            <div class="greeting">
                <h4>{{ strtoupper(auth()->user()->name) ?? 'TumbleGym' }}</h4>
                <p>Welcome Back!</p>
            </div>
            <div class="header-icons">
                <button class="icon-btn d-lg-none" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                {{-- <button class="icon-btn"><i class="fas fa-bell"></i></button> --}}

                <!-- Notifications Dropdown -->
                <div class="dropdown me-3">
                    <button class="icon-btn position-relative" id="notificationDropdown" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="fas fa-bell"></i>
                        @if (auth()->user()->unreadNotifications->count() > 0)
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ auth()->user()->unreadNotifications->count() }}
                            </span>
                        @endif
                    </button>
                    <div class="dropdown">
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg p-2" aria-labelledby="notificationDropdown"
                            style="width: 300px; max-height: 400px; overflow-y:auto;">
                            <li class="dropdown-header fw-bold">Notifications</li>

                            @forelse(auth()->user()->notifications as $notification)
                                <li class="mb-1">
                                    <a href="#"
                                        class="dropdown-item d-flex justify-content-between align-items-start {{ $notification->read_at ? '' : 'fw-bold' }}">
                                        <span
                                            style="display: block; white-space: normal; word-wrap: break-word; max-height: 3em; overflow: hidden; text-overflow: ellipsis;">
                                            {{ Str::limit($notification->data['message'] ?? 'No message', 50) }}
                                        </span>
                                        <small
                                            class="text-muted d-block">{{ $notification->created_at->diffForHumans() }}</small>
                                    </a>
                                </li>
                            @empty
                                <li>
                                    <span class="dropdown-item text-muted">No notifications</span>
                                </li>
                            @endforelse

                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a href="{{ route('birthday.index') }}" class="dropdown-item text-center">View All
                                    Birthdays</a></li>
                            <li><a href="{{ route('notifications.markRead') }}"
                                    class="dropdown-item text-center">Mark All as Read</a></li>
                        </ul>
                    </div>

                </div>


                <div class="dropdown text-end">
                    <a href="#" class="d-block link-body-emphasis text-decoration-none dropdown-toggle"
                        id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">

                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=random"
                            alt="Profile Picture" class="profile-pic">

                    </a>
                    <ul class="dropdown-menu dropdown-menu-end text-small" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="{{ route('logout') }}"><i
                                    class="fas fa-sign-out">&nbsp;</i>Logout</a></li>
                        <li><a class="dropdown-item" href="{{ route('password.change') }}"><i
                                    class="fas fa-key"></i>
                                Change Password</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            @yield('content')
        </div>
    </div>

    <div id="overlay" class="d-lg-none"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(0,0,0,0.5); z-index:999;">
    </div>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById("sidebar");
            const overlay = document.getElementById("overlay");

            sidebar.classList.toggle("show");

            if (sidebar.classList.contains("show")) {
                overlay.style.display = "block";
            } else {
                overlay.style.display = "none";
            }
        }

        // Jab overlay pe click kare → sidebar band ho jaye
        document.getElementById("overlay").addEventListener("click", function() {
            document.getElementById("sidebar").classList.remove("show");
            this.style.display = "none";
        });
    </script>
</body>

</html>
