<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Karunadu Hotel</title>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/admin.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="admin-body">

<div class="admin-wrapper">
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-header">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Karunadu" class="sidebar-logo" onerror="this.style.display='none'">
            <div class="sidebar-brand">
                <h4>Karunadu</h4>
                <small>Admin Panel</small>
            </div>
            <button class="sidebar-toggle-btn" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <div class="sidebar-user">
            <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}" class="sidebar-user-img">
            <div class="sidebar-user-info">
                <strong>{{ auth()->user()->name }}</strong>
                <span>{{ ucfirst(auth()->user()->role) }}</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section">
                <span class="nav-section-label">Main</span>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </div>

            <div class="nav-section">
                <span class="nav-section-label">Hospitality</span>
                <a href="{{ route('admin.rooms.index') }}" class="nav-link {{ request()->routeIs('admin.rooms*') ? 'active' : '' }}">
                    <i class="fas fa-bed"></i>
                    <span>Rooms</span>
                </a>
                <a href="{{ route('admin.bookings.index') }}" class="nav-link {{ request()->routeIs('admin.bookings*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-check"></i>
                    <span>Bookings</span>
                    @php $pendingCount = \App\Models\Booking::where('status','pending')->count(); @endphp
                    @if($pendingCount > 0)
                        <span class="nav-badge">{{ $pendingCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.staff-calls.index') }}" class="nav-link {{ request()->routeIs('admin.staff-calls*') ? 'active' : '' }}">
                    <i class="fas fa-bell"></i>
                    <span>Staff Calls</span>
                    @php $callsCount = \App\Models\StaffCallRequest::where('status','pending')->count(); @endphp
                    @if($callsCount > 0)
                        <span class="nav-badge urgent">{{ $callsCount }}</span>
                    @endif
                </a>
            </div>

            <div class="nav-section">
                <span class="nav-section-label">People</span>
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i>
                    <span>Customers</span>
                </a>
                <a href="{{ route('admin.staff.index') }}" class="nav-link {{ request()->routeIs('admin.staff*') ? 'active' : '' }}">
                    <i class="fas fa-user-tie"></i>
                    <span>Staff</span>
                </a>
                <a href="{{ route('admin.staff.attendance') }}" class="nav-link {{ request()->routeIs('admin.staff.attendance') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-check"></i>
                    <span>Attendance</span>
                </a>
            </div>

            <div class="nav-section">
                <span class="nav-section-label">Content</span>
                <a href="{{ route('admin.reviews.index') }}" class="nav-link {{ request()->routeIs('admin.reviews*') ? 'active' : '' }}">
                    <i class="fas fa-star"></i>
                    <span>Reviews</span>
                    @php $reviewCount = \App\Models\Review::where('status','pending')->count(); @endphp
                    @if($reviewCount > 0)
                        <span class="nav-badge">{{ $reviewCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.reports') }}" class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reports</span>
                </a>
            </div>

            <div class="nav-section mt-auto">
                <a href="{{ route('home') }}" class="nav-link" target="_blank">
                    <i class="fas fa-external-link-alt"></i>
                    <span>View Website</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link nav-logout w-100 text-start border-0 bg-transparent">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="admin-content" id="adminContent">
        <!-- Top Bar -->
        <header class="admin-topbar">
            <button class="topbar-toggle" id="topbarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="topbar-title">
                <h5>@yield('page-title', 'Dashboard')</h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        @yield('breadcrumb')
                    </ol>
                </nav>
            </div>
            <div class="topbar-actions ms-auto d-flex align-items-center gap-3">
                <div class="topbar-time" id="topbarTime"></div>
                <div class="topbar-notif position-relative">
                    <button class="topbar-icon-btn" id="adminNotifBtn">
                        <i class="fas fa-bell"></i>
                        @php $pendingCalls = \App\Models\StaffCallRequest::where('status','pending')->count(); @endphp
                        @if($pendingCalls > 0)
                            <span class="notif-dot pulse"></span>
                        @endif
                    </button>
                    <!-- Notification dropdown -->
                    <div class="admin-notif-panel" id="adminNotifPanel" style="display:none;">
                        <div class="notif-panel-header">
                            <strong>Pending Staff Calls</strong>
                            <span class="badge bg-danger">{{ $pendingCalls }}</span>
                        </div>
                        <div id="notifPanelBody">
                            <div class="text-center py-3"><i class="fas fa-spinner fa-spin"></i></div>
                        </div>
                        <div class="notif-panel-footer">
                            <a href="{{ route('admin.staff-calls.index') }}">View All Requests</a>
                        </div>
                    </div>
                </div>
                <div class="dropdown">
                    <button class="topbar-user-btn dropdown-toggle" data-bs-toggle="dropdown">
                        <img src="{{ auth()->user()->profile_photo_url }}" alt="">
                        <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger"><i class="fas fa-sign-out-alt me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <div class="admin-page-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="{{ asset('assets/js/admin.js') }}"></script>
@stack('scripts')
</body>
</html>
