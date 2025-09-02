<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TumbleGym CRM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
            margin-left: 250px;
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

        /* Dashboard Cards */
        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .dashboard-card {
            background-color: #161b22;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #30363d;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .dashboard-card .card-content {
            z-index: 1;
        }

        .dashboard-card .card-title {
            font-size: 0.9rem;
            font-weight: 500;
            color: #c9d1d9;
        }

        .dashboard-card .card-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #e6edf3;
            margin-top: 5px;
            margin-bottom: 5px;
        }

        .dashboard-card .card-change {
            font-size: 0.8rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            color: #2ea043;
        }

        .dashboard-card .card-change i {
            margin-right: 5px;
        }

        .dashboard-card .card-icon {
            font-size: 4rem;
            opacity: 0.1;
            position: absolute;
            right: 15px;
            bottom: 10px;
            transition: opacity 0.3s ease;
        }

        .dashboard-card:hover .card-icon {
            opacity: 0.2;
        }

        .dashboard-card.members .card-icon {
            color: #58a6ff;
        }

        .dashboard-card.birthdays .card-icon {
            color: #f7a838;
        }

        .dashboard-card.revenue .card-icon {
            color: #2ea043;
        }

        .dashboard-card.inquiries .card-icon {
            color: #e76cff;
        }

        .dashboard-card.attendance .card-icon {
            color: #ff5f5f;
        }

        .dashboard-card.trials .card-icon {
            color: #388bfd;
        }

        /* Recent Inquiries & Today's Schedule Sections */
        .content-card-section {
            background-color: #161b22;
            padding: 25px;
            border-radius: 10px;
            border: 1px solid #30363d;
        }

        .content-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .content-card-header h4 {
            font-size: 1.2rem;
            font-weight: 600;
            margin: 0;
        }

        .content-card-header .btn-link {
            color: #388bfd;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .inquiry-list .list-item,
        .schedule-list .list-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #30363d;
        }

        .inquiry-list .list-item:last-child,
        .schedule-list .list-item:last-child {
            border-bottom: none;
        }

        .inquiry-list .list-item img,
        .schedule-list .list-item img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 15px;
            object-fit: cover;
        }

        .list-item .item-details {
            flex-grow: 1;
        }

        .list-item .item-details .name {
            font-weight: 600;
            font-size: 1rem;
        }

        .list-item .item-details .sub-info {
            font-size: 0.85rem;
            color: #8b949e;
        }

        .list-item .action-btn {
            background-color: #21262d;
            color: #c9d1d9;
            border: 1px solid #30363d;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
            margin-left: 10px;
            transition: background-color 0.2s ease;
        }

        .list-item .action-btn:hover {
            background-color: #30363d;
        }

        .schedule-list .list-item .schedule-time {
            font-size: 0.9rem;
            color: #8b949e;
            display: flex;
            align-items: center;
        }

        .schedule-list .list-item .schedule-time i {
            margin-right: 5px;
        }

        /* This Month's Birthdays Section */
        .birthdays-section {
            background-color: #161b22;
            padding: 25px;
            border-radius: 10px;
            border: 1px solid #30363d;
            margin-top: 20px;
        }

        .birthdays-section .card-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .birthdays-carousel {
            display: flex;
            overflow-x: auto;
            gap: 20px;
            padding-bottom: 10px;
            -webkit-overflow-scrolling: touch;
        }

        .birthdays-carousel::-webkit-scrollbar {
            height: 8px;
        }

        .birthdays-carousel::-webkit-scrollbar-thumb {
            background: #30363d;
            border-radius: 4px;
        }

        .birthdays-carousel::-webkit-scrollbar-track {
            background: #21262d;
            border-radius: 4px;
        }

        .birthday-card {
            min-width: 250px;
            background-color: #0d1117;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #30363d;
            display: flex;
            align-items: center;
        }

        .birthday-card img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            margin-right: 15px;
            object-fit: cover;
        }

        .birthday-card .details .name {
            font-weight: 600;
        }

        .birthday-card .details .sub-info {
            font-size: 0.85rem;
            color: #8b949e;
        }

        .birthday-card .action-buttons {
            margin-left: auto;
            display: flex;
            gap: 5px;
        }

        .birthday-card .action-buttons .btn {
            font-size: 0.8rem;
            padding: 5px 10px;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
                transform: translateX(0);
            }

            .sidebar-header h5,
            .sidebar-nav .nav-category,
            .sidebar-nav ul li a span {
                display: none;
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

            .main-content {
                margin-left: 80px;
            }

            .content-card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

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

            .dashboard-card .card-icon {
                font-size: 3rem;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div>
            <div class="sidebar-header">
                <img src="{{ asset('images/gym-logo.png') }}" alt="Logo" class="logo">
                <h5>TumbleGym</h5>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="{{ route('dashboard') }}" class="active"><i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span></a></li>
                    <li><a href="{{ route('clients.index') }}"><i class=" fas fa-users"></i> <span>Members</span></a>
                    </li>
                    <li><a href="#"><i class="fas fa-user-tie"></i> <span>Staff</span></a></li>
                    <li><a href="#"><i class="fas fa-calendar-alt"></i> <span>Attendance</span></a></li>
                    <li><a href="{{ route('invoices.index') }}" ><i class="fas fa-file-invoice"></i>
                            <span>Invoice</span></a></li>
                    <li><a href="#"><i class="fas fa-lightbulb"></i> <span>Leads</span></a></li>
                </ul>
                <div class="nav-category">Financials</div>
                <ul>
                    <li><a href="#"><i class="fas fa-chart-line"></i> <span>Analytics</span></a></li>
                    <li><a href="#"><i class="fas fa-store"></i> <span>Franchise</span></a></li>
                </ul>
                <div class="nav-category">Reports</div>
                <ul>
                    <li><a href="#"><i class="fas fa-chart-bar"></i> <span>Reports</span></a></li>
                    <li><a href="#"><i class="fas fa-tasks"></i> <span>Schedules</span></a></li>
                    <li><a href="#"><i class="fas fa-cog"></i> <span>Settings</span></a></li>
                </ul>
            </nav>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="main-content" id="mainContent">
        <!-- Header Bar -->
        <div class="header-bar">
            <div class="greeting">
               <h4>Hello, {{ auth()->user()->name }}</h4>
                <p>Welcome Back!</p>
            </div>
            <div class="header-icons">
                <button class="icon-btn"><i class="fas fa-bell"></i></button>
                <div class="dropdown text-end">
                    <a href="#" class="d-block link-body-emphasis text-decoration-none dropdown-toggle"
                        id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">

                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=random"
                            alt="Profile Picture" class="profile-pic">

                    </a>
                    <ul class="dropdown-menu dropdown-menu-end text-small" aria-labelledby="userDropdown">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </li>
                        <li><a class="dropdown-item" href="/support">Support</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <!-- Metric Cards -->
            <div class="card-container">
                <div class="dashboard-card members">
                    <div class="card-content">
                        <div class="card-title">Active Members</div>
                        <div class="card-value">1,234</div>
                        <div class="card-change"><i class="fas fa-caret-up"></i> +12% from last month</div>
                    </div>
                    <i class="fas fa-users card-icon"></i>
                </div>
                <div class="dashboard-card birthdays">
                    <div class="card-content">
                        <div class="card-title">Birthdays</div>
                        <div class="card-value">5</div>
                        <div class="card-change" style="color: #f7a838;">Upcoming today</div>
                    </div>
                    <i class="fas fa-birthday-cake card-icon"></i>
                </div>
                <div class="dashboard-card revenue">
                    <div class="card-content">
                        <div class="card-title">Monthly Revenue</div>
                        <div class="card-value">1,234</div>
                        <div class="card-change"><i class="fas fa-caret-up"></i> +6% from last month</div>
                    </div>
                    <i class="fas fa-rupee-sign card-icon"></i>
                </div>
                <div class="dashboard-card inquiries">
                    <div class="card-content">
                        <div class="card-title">Pending Inquiries</div>
                        <div class="card-value">18</div>
                        <div class="card-change" style="color: #ff5f5f;"><i class="fas fa-caret-up"></i> +8 from last
                            month</div>
                    </div>
                    <i class="fas fa-clipboard-list card-icon"></i>
                </div>
                <div class="dashboard-card attendance">
                    <div class="card-content">
                        <div class="card-title">Todays Attendance</div>
                        <div class="card-value">89%</div>
                        <div class="card-change" style="color: #ff5f5f;"><i class="fas fa-caret-down"></i> -3% from last
                            month</div>
                    </div>
                    <i class="fas fa-calendar-check card-icon"></i>
                </div>
                <div class="dashboard-card trials">
                    <div class="card-content">
                        <div class="card-title">Trial Classes</div>
                        <div class="card-value">12</div>
                        <div class="card-change"><i class="fas fa-caret-up"></i> +4 from last month</div>
                    </div>
                    <i class="fas fa-dumbbell card-icon"></i>
                </div>
            </div>

            <!-- Recent Inquiries and Today's Schedule -->
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="content-card-section">
                        <div class="content-card-header">
                            <h4>Recent Inquiries</h4>
                            <a href="#" class="btn-link">View All Inquiries</a>
                        </div>
                        <div class="inquiry-list">
                            <div class="list-item">
                                <img src="https://placehold.co/40x40/0d1117/e6edf3?text=CR"
                                    onerror="this.src='https://placehold.co/40x40/0d1117/e6edf3?text=Error'"
                                    alt="Profile Picture">
                                <div class="item-details">
                                    <div class="name">Chaitanya Rathi</div>
                                    <div class="sub-info">Trial Class</div>
                                </div>
                                <button class="action-btn btn-primary">Respond</button>
                                <div class="sub-info">2 hours ago</div>
                            </div>
                            <div class="list-item">
                                <img src="https://placehold.co/40x40/0d1117/e6edf3?text=HC"
                                    onerror="this.src='https://placehold.co/40x40/0d1117/e6edf3?text=Error'"
                                    alt="Profile Picture">
                                <div class="item-details">
                                    <div class="name">Hema Chaudhari</div>
                                    <div class="sub-info">Trial Class</div>
                                </div>
                                <button class="action-btn btn-primary">Respond</button>
                                <div class="sub-info">2 hours ago</div>
                            </div>
                            <div class="list-item">
                                <img src="https://placehold.co/40x40/0d1117/e6edf3?text=NM"
                                    onerror="this.src='https://placehold.co/40x40/0d1117/e6edf3?text=Error'"
                                    alt="Profile Picture">
                                <div class="item-details">
                                    <div class="name">Nagesh M</div>
                                    <div class="sub-info">Trial Class</div>
                                </div>
                                <button class="action-btn btn-primary">Respond</button>
                                <div class="sub-info">2 hours ago</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="content-card-section">
                        <div class="content-card-header">
                            <h4>Today's Schedule</h4>
                            <a href="#" class="btn-link">View All Schedule</a>
                        </div>
                        <div class="schedule-list">
                            <div class="list-item">
                                <img src="https://placehold.co/40x40/0d1117/e6edf3?text=FT"
                                    onerror="this.src='https://placehold.co/40x40/0d1117/e6edf3?text=Error'"
                                    alt="Profile Picture">
                                <div class="item-details">
                                    <div class="name">Toddler Tumbling</div>
                                    <div class="sub-info">Firoz Khan</div>
                                </div>
                                <div class="schedule-time"><i class="fas fa-clock"></i> 10:00 AM</div>
                            </div>
                            <div class="list-item">
                                <img src="https://placehold.co/40x40/0d1117/e6edf3?text=KG"
                                    onerror="this.src='https://placehold.co/40x40/0d1117/e6edf3?text=Error'"
                                    alt="Profile Picture">
                                <div class="item-details">
                                    <div class="name">Kids Gymnastics</div>
                                    <div class="sub-info">Kailash Chaurasia</div>
                                </div>
                                <div class="schedule-time"><i class="fas fa-clock"></i> 11:00 AM</div>
                            </div>
                            <div class="list-item">
                                <img src="https://placehold.co/40x40/0d1117/e6edf3?text=BP"
                                    onerror="this.src='https://placehold.co/40x40/0d1117/e6edf3?text=Error'"
                                    alt="Profile Picture">
                                <div class="item-details">
                                    <div class="name">Birthday Party</div>
                                    <div class="sub-info">Jayshri Tiwari</div>
                                </div>
                                <div class="schedule-time"><i class="fas fa-clock"></i> 12:00 AM</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- This Month's Birthdays -->
            <div class="birthdays-section">
                <div class="content-card-header">
                    <h4>This Month's Birthday's</h4>
                    <a href="#" class="btn-link">View All</a>
                </div>
                <div class="birthdays-carousel">
                    <div class="birthday-card">
                        <img src="https://placehold.co/45x45/0d1117/e6edf3?text=AK"
                            onerror="this.src='https://placehold.co/45x45/0d1117/e6edf3?text=Error'"
                            alt="Profile Picture">
                        <div class="details">
                            <div class="name">Aatish Kumar</div>
                            <div class="sub-info">Trial Class</div>
                        </div>
                        <div class="action-buttons">
                            <button class="btn btn-primary">Wish</button>
                        </div>
                    </div>
                    <div class="birthday-card">
                        <img src="https://placehold.co/45x45/0d1117/e6edf3?text=TA"
                            onerror="this.src='https://placehold.co/45x45/0d1117/e6edf3?text=Error'"
                            alt="Profile Picture">
                        <div class="details">
                            <div class="name">Tanuja Abhilash</div>
                            <div class="sub-info">Trial Class</div>
                        </div>
                        <div class="action-buttons">
                            <button class="btn btn-primary">After 10 Day</button>
                        </div>
                    </div>
                    <div class="birthday-card">
                        <img src="https://placehold.co/45x45/0d1117/e6edf3?text=AP"
                            onerror="this.src='https://placehold.co/45x45/0d1117/e6edf3?text=Error'"
                            alt="Profile Picture">
                        <div class="details">
                            <div class="name">Anurag Pal</div>
                            <div class="sub-info">Advanced Class</div>
                        </div>
                        <div class="action-buttons">
                            <button class="btn btn-primary">Wish</button>
                        </div>
                    </div>
                    <div class="birthday-card">
                        <img src="https://placehold.co/45x45/0d1117/e6edf3?text=SK"
                            onerror="this.src='https://placehold.co/45x45/0d1117/e6edf3?text=Error'"
                            alt="Profile Picture">
                        <div class="details">
                            <div class="name">Sheetal K</div>
                            <div class="sub-info">Beginner Class</div>
                        </div>
                        <div class="action-buttons">
                            <button class="btn btn-primary">Wish</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
