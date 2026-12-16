<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Khám phá sự kiện') · HUIT EventPass</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-huit.png') }}">
</head>
<body class="{{ request()->is('/') || auth()->guest() ? 'public-experience' : 'app-experience' }}">
<a class="skip-link" href="#main-content">Bỏ qua đến nội dung chính</a>
<aside class="sidebar">
    <a class="brand" href="/">
        <img class="brand-logo" src="{{ asset('images/logo-huit.png') }}" alt="Logo HUIT">
        <div class="brand-text">
            <span class="brand-title">HUIT <b>EventPass</b></span>
            <small>KẾT NỐI & TRẢI NGHIỆM</small>
        </div>
    </a>
    
    @auth
        <!-- Mini Profile Pill -->
        <div class="sidebar-user-pill">
            <div class="sidebar-user-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="sidebar-user-info">
                <span class="sidebar-user-name">{{ auth()->user()->name }}</span>
                <div class="sidebar-user-role">
                    @if(auth()->user()->role === 'admin')
                        <span class="badge-tag badge-tag--admin">Ban Quản trị</span>
                    @else
                        <span class="badge-tag">{{ auth()->user()->student_code ?? 'Sinh viên' }}</span>
                    @endif
                </div>
            </div>
        </div>
    @endauth

    <small class="nav-label">KHÔNG GIAN SINH VIÊN</small>
    <nav>
        <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
            Khám phá sự kiện
        </a>
        @auth
            <a href="/my-registrations" class="{{ request()->is('my-registrations*') || request()->is('registrations*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                </svg>
                Đăng ký của tôi
            </a>
            <a href="/my-points" class="{{ request()->is('my-points*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                </svg>
                Điểm rèn luyện
            </a>
            <a href="/my-disputes" class="{{ request()->is('my-disputes*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                </svg>
                Phản hồi sai sót
            </a>
            <a href="/profile" class="{{ request()->is('profile*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                </svg>
                Hồ sơ cá nhân
            </a>

            @if(!empty($hasStaffRole))
                <a href="/staff/events" class="{{ request()->is('staff*') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                    </svg>
                    Sự kiện tôi phụ trách (BTC)
                </a>
            @endif

            @if(auth()->user()->role === 'admin')
                <small class="nav-label">QUẢN TRỊ HỆ THỐNG</small>
                <a href="/admin" class="{{ request()->is('admin') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                    </svg>
                    Tổng quan sự kiện
                </a>
                <a href="/admin/categories" class="{{ request()->is('admin/categories*') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.386a10.874 10.874 0 0 0 3.325-3.325c.486-.827.313-1.908-.386-2.607L9.568 3Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                    </svg>
                    Danh mục sự kiện
                </a>
                <a href="/admin/semesters" class="{{ request()->is('admin/semesters*') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                    Quản lý học kỳ
                </a>
                <a href="/admin/criterias" class="{{ request()->is('admin/criterias*') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v17.25m0 0c-1.472 0-2.882.265-4.185.75M12 20.25c1.472 0 2.882.265 4.185.75M18.75 4.97A48.416 48.416 0 0 0 12 4.5c-2.291 0-4.545.16-6.75.47m13.5 0c1.01.143 2.01.317 3 .52m-3-.52 2.62 10.726c.122.499-.106 1.028-.589 1.202a5.988 5.988 0 0 1-2.031.352 5.988 5.988 0 0 1-2.031-.352c-.483-.174-.711-.703-.59-1.202L18.75 4.971Zm-16.5.52c.99-.203 1.99-.377 3-.52m0 0 2.62 10.726c.122.499-.106 1.028-.589 1.202a5.989 5.989 0 0 1-2.031.352 5.989 5.989 0 0 1-2.031-.352c-.483-.174-.711-.703-.59-1.202L5.25 4.971Z" />
                    </svg>
                    Tiêu chí rèn luyện
                </a>
                <a href="/admin/disputes" class="{{ request()->is('admin/disputes*') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                    </svg>
                    Xử lý khiếu nại
                </a>
                <a href="/admin/users" class="{{ request()->is('admin/users*') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                    Quản lý tài khoản
                </a>
                <a href="/admin/reports" class="{{ request()->is('admin/reports*') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                    </svg>
                    Báo cáo thống kê
                </a>
            @endif
        @endauth
    </nav>

    <!-- Chuyên đề sự kiện nhanh -->
    @if(isset($sidebarCategories) && $sidebarCategories->isNotEmpty())
        <small class="nav-label">CHUYÊN ĐỀ SỰ KIỆN</small>
        <div class="sidebar-cat-list">
            @foreach($sidebarCategories as $cat)
                <a href="/?category={{ $cat->id }}" class="sidebar-cat-link {{ request('category') == $cat->id ? 'active' : '' }}">
                    <span class="sidebar-cat-left">
                        <span class="sidebar-cat-bullet"></span>
                        <span class="sidebar-cat-title">{{ $cat->name }}</span>
                    </span>
                    <span class="sidebar-cat-badge">{{ $cat->events_count }}</span>
                </a>
            @endforeach
        </div>
    @endif

    <!-- Mini Stepper: Quy trình 3 bước khép kín -->
    <div class="sidebar-workflow">
        <div class="workflow-title">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 13px; height: 13px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />
            </svg>
            QUY TRÌNH THAM GIA
        </div>
        <div class="workflow-steps">
            <div class="workflow-step">
                <span class="step-num">1</span>
                <div class="step-content">
                    <strong>Đăng ký giữ chỗ</strong>
                    <span>Nhận mã vé QR điện tử</span>
                </div>
            </div>
            <div class="workflow-step">
                <span class="step-num">2</span>
                <div class="step-content">
                    <strong>Quét QR cuối giờ</strong>
                    <span>Xác nhận hiện diện thực tế</span>
                </div>
            </div>
            <div class="workflow-step">
                <span class="step-num">3</span>
                <div class="step-content">
                    <strong>Tích lũy Điểm RL</strong>
                    <span>Duyệt & ghi nhận tự động</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Hỗ trợ sinh viên & Đoàn Hội -->
    <div class="sidebar-support-box">
        <div class="support-title">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 0 0 1.5-.189m-1.5.189a6.01 6.01 0 0 1-1.5-.189m3.75 7.478a12.06 12.06 0 0 1-4.5 0m3.75 2.383a14.406 14.406 0 0 1-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 1 0-7.516 0c.85.493 1.508 1.333 1.508 2.316V18" />
            </svg>
            HỖ TRỢ ĐOÀN - HỘI
        </div>
        <div class="support-row">
            <span class="support-label">Địa điểm:</span>
            <span class="support-val">VP Đoàn Tòa B</span>
        </div>
        <div class="support-row">
            <span class="support-label">Hotline:</span>
            <a href="tel:02838161673" class="support-val support-link">028 3816 1673</a>
        </div>
    </div>
    
    <div class="sidebar-footer-text">
        HUIT EventPass · Đại học Công Thương TP.HCM
    </div>
</aside>

<div class="shell">
    <header>
        <div class="topbar-portal">
            @if(request()->is('/') || auth()->guest())
                <img src="{{ asset('images/logo-huit.png') }}" alt="Logo HUIT" style="width:34px;height:34px;object-fit:contain;">
                <strong style="margin-left:-4px;color:#102a50;">HUIT EventPass</strong>
            @endif
            <span class="live-indicator"></span>
            <span>Cổng hoạt động sinh viên HUIT</span>
        </div>

        <div class="account">
            @auth
                <!-- Trung tâm thông báo nghiệp vụ -->
                <div class="notif-dropdown-wrapper">
                    <button type="button" class="notif-bell-btn" id="notif-toggle-btn" aria-label="Thông báo">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                        </svg>
                        @if(($unreadNotifCount ?? 0) > 0)
                            <span class="notif-badge">{{ $unreadNotifCount > 9 ? '9+' : $unreadNotifCount }}</span>
                        @endif
                    </button>

                    <div class="notif-dropdown" id="notif-dropdown-menu">
                        <div class="notif-header">
                            <strong>Thông báo nghiệp vụ</strong>
                            @if(($unreadNotifCount ?? 0) > 0)
                                <form method="POST" action="/notifications/read-all" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="notif-readall-btn">Đánh dấu tất cả đã đọc</button>
                                </form>
                            @endif
                        </div>

                        <div class="notif-list">
                            @forelse($recentNotifs ?? [] as $notif)
                                <div class="notif-item {{ $notif->is_read ? 'read' : 'unread' }}">
                                    <div class="notif-icon-box">
                                        @if($notif->icon === 'ticket') 🎟️
                                        @elseif($notif->icon === 'star') ⭐
                                        @elseif($notif->icon === 'check') ✓
                                        @elseif($notif->icon === 'alert') ⚠️
                                        @else 🔔
                                        @endif
                                    </div>
                                    <div class="notif-body">
                                        <form method="POST" action="/notifications/{{ $notif->id }}/read" style="margin: 0; display: inline;">
                                            @csrf
                                            <button type="submit" class="notif-link-btn">
                                                <span class="notif-title">{{ $notif->title }}</span>
                                                <p class="notif-text">{{ $notif->message }}</p>
                                            </button>
                                        </form>
                                        <small class="notif-time">{{ $notif->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            @empty
                                <div class="notif-empty">
                                    <p>Chưa có thông báo nào.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="user-profile-badge">
                    <div class="user-avatar">
                        {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="user-info">
                        <span class="user-name">{{ auth()->user()->name }}</span>
                        <span class="user-code">
                            {{ auth()->user()->student_code ? auth()->user()->student_code : auth()->user()->email }}
                        </span>
                    </div>
                    @if(auth()->user()->role === 'admin')
                        <span class="badge purple" style="margin-left: 4px;">Admin</span>
                    @endif
                </div>

                <form method="POST" action="/logout">
                    @csrf
                    <button class="btn-logout" title="Đăng xuất khỏi tài khoản">
                        <svg style="width: 15px; height: 15px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                        </svg>
                        Đăng xuất
                    </button>
                </form>
            @else
                <a class="btn secondary" href="/login">Đăng nhập</a>
                <a class="btn" href="/register">Tạo tài khoản</a>
            @endauth
        </div>
    </header>

    <main id="main-content">
        @if(session('success'))
            <div class="alert success" role="status">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert error" role="alert">
                <strong>Vui lòng kiểm tra lại</strong>
                <ul style="margin: 6px 0 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        <div>
            <strong>HUIT EventPass</strong> · Cổng hoạt động & Điểm rèn luyện sinh viên độc lập (Laravel & MySQL).
        </div>
        <div>
            Trường Đại học Công Thương TP. Hồ Chí Minh
        </div>
    </footer>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('notif-toggle-btn');
    const menu = document.getElementById('notif-dropdown-menu');
    if (btn && menu) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            menu.classList.toggle('show');
        });
        document.addEventListener('click', function (e) {
            if (!menu.contains(e.target) && e.target !== btn) {
                menu.classList.remove('show');
            }

            const stage = document.getElementById('event-pass-stage');
            const pass = document.getElementById('event-pass-3d');
            if (stage && pass && window.matchMedia('(pointer: fine)').matches) {
                stage.addEventListener('mousemove', function (event) {
                    const rect = stage.getBoundingClientRect();
                    const x = (event.clientX - rect.left) / rect.width - 0.5;
                    const y = (event.clientY - rect.top) / rect.height - 0.5;
                    pass.style.transform = `rotate(-9deg) rotateY(${(-12 + x * 16).toFixed(2)}deg) rotateX(${(4 - y * 12).toFixed(2)}deg)`;
                });
                stage.addEventListener('mouseleave', function () {
                    pass.style.transform = 'rotate(-9deg) rotateY(-12deg) rotateX(4deg)';
                });
            }
        });
    }
});
</script>
</body>
</html>
