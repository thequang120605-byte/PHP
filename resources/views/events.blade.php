@extends('layout')

@section('content')
<section class="hero editorial-hero">
    <div class="hero-content">
        <div class="hero-badge-pill">
            <span class="pulse-dot"></span>
            <span>HỌC KỲ II · 2025–2026</span>
        </div>
        <p class="hero-kicker">TRƯỜNG ĐẠI HỌC CÔNG THƯƠNG TP.HCM</p>
        <h1>Một tấm vé.<br><em>Ngàn trải nghiệm.</em></h1>
        <p class="hero-description">Khám phá hoạt động, giữ chỗ tham dự và tích lũy điểm rèn luyện trong một hành trình duy nhất.</p>
        <div class="hero-actions">
            <a class="btn-hero" href="#events">Khám phá sự kiện
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
            @auth
                <a class="btn-hero-secondary" href="/my-registrations">Vé của tôi</a>
            @else
                <a class="btn-hero-secondary" href="/login">Đăng nhập MSSV</a>
            @endauth
        </div>
    </div>
    <div class="event-pass-stage" id="event-pass-stage" aria-label="Mẫu vé điện tử minh họa">
        <div class="pass-shadow"></div>
        <div class="event-pass-3d" id="event-pass-3d">
            <div class="event-pass-main">
                <div class="event-pass-brand">
                    <img src="{{ asset('images/logo-huit.png') }}" alt="Logo HUIT">
                    <span>HUIT EVENTPASS</span>
                </div>
                <div class="event-pass-copy">
                    <small>THẺ TRẢI NGHIỆM</small>
                    <strong>BEYOND<br>THE CLASSROOM</strong>
                </div>
                <div class="event-pass-code">
                    <span>MINH HỌA · KHÔNG DÙNG ĐIỂM DANH</span>
                    <b>HUIT · 2026</b>
                </div>
            </div>
            <div class="event-pass-stub">
                <div class="stub-qr" aria-hidden="true">
                    <svg viewBox="0 0 72 72">
                        <rect width="72" height="72" rx="4" fill="#fff"/>
                        <rect x="5" y="5" width="20" height="20" rx="2" fill="#111827"/>
                        <rect x="9" y="9" width="12" height="12" fill="#fff"/>
                        <rect x="47" y="5" width="20" height="20" rx="2" fill="#111827"/>
                        <rect x="51" y="9" width="12" height="12" fill="#fff"/>
                        <rect x="5" y="47" width="20" height="20" rx="2" fill="#111827"/>
                        <rect x="9" y="51" width="12" height="12" fill="#fff"/>
                        <path d="M31 7h8v8h-8zm12 10h8v8h-8zM31 29h10v10H31zm16 14h8v8h-8zM31 51h8v8h-8zm16 10h16v6H47z" fill="#111827"/>
                    </svg>
                </div>
                <span>MẪU · 000000</span>
            </div>
        </div>
    </div>
</section>

<!-- Hàng thẻ số liệu (Thống kê - 16px Border Radius + Soft Shadow + Icons) -->
<div class="stats">
    <div class="stat-card">
        <div class="stat-icon blue">
            <svg style="width: 26px; height: 26px;" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
            </svg>
        </div>
        <div class="stat-info">
            <strong>{{ $events->total() }}</strong>
            <span>Sự kiện phù hợp</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">
            <svg style="width: 26px; height: 26px;" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
            </svg>
        </div>
        <div class="stat-info">
            <strong>01</strong>
            <span>Tài khoản tích hợp MSSV</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon cyan">
            <svg style="width: 26px; height: 26px;" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
        </div>
        <div class="stat-info">
            <strong>24/7</strong>
            <span>Minh chứng & Tra cứu điểm</span>
        </div>
    </div>
</div>

@if($events->isNotEmpty())
@php $featured = $events->first(); @endphp
<section class="featured-editorial" id="featured">
    <div class="featured-copy">
        <span class="eyebrow">SỰ KIỆN NỔI BẬT</span>
        <h2>{{ $featured->title }}</h2>
        <p>{{ \Illuminate\Support\Str::limit(strip_tags($featured->description), 150) }}</p>
        <div class="featured-meta">
            <span>{{ $featured->starts_at->timezone('Asia/Ho_Chi_Minh')->format('d/m · H:i') }}</span>
            <span>{{ $featured->venue }}</span>
            <strong>+{{ $featured->proposed_points }} ĐRL</strong>
        </div>
        <a class="btn" href="/events/{{ $featured->id }}">Xem chi tiết sự kiện →</a>
    </div>
    <a class="featured-poster c{{ $featured->category_id % 4 }}" href="/events/{{ $featured->id }}">
        @if($featured->poster_url)
            <img src="{{ $featured->poster_url }}" alt="Poster {{ $featured->title }}" loading="lazy" onerror="this.remove()">
        @else
            <div class="featured-poster-fallback">
                <span>{{ mb_substr($featured->category->name, 0, 1) }}</span>
                <strong>{{ $featured->category->name }}</strong>
                <small>HUIT EVENTPASS</small>
            </div>
        @endif
        <span class="featured-date">
            <strong>{{ $featured->starts_at->timezone('Asia/Ho_Chi_Minh')->format('d') }}</strong>
            <small>THÁNG {{ $featured->starts_at->timezone('Asia/Ho_Chi_Minh')->format('m') }}</small>
        </span>
    </a>
</section>
@endif

<!-- Phần Tìm kiếm & Danh sách sự kiện -->
<div class="heading" id="events">
    <div>
        <small class="eyebrow" style="color: #f97316;">ĐỪNG BỎ LỠ</small>
        <h2>Sự kiện dành cho bạn</h2>
    </div>
    <span class="muted">Thời gian hiển thị theo giờ Việt Nam (UTC+7)</span>
</div>

<!-- Hàng Thẻ Lọc Nhanh (Category Quick Pills) -->
<div class="category-pills">
    <a href="/" class="pill {{ !request('category') ? 'active' : '' }}">
        🌟 Tất cả hoạt động
    </a>
    @foreach($categories as $c)
        <a href="/?category={{ $c->id }}" class="pill {{ request('category') == $c->id ? 'active' : '' }}">
            @if(str_contains(mb_strtolower($c->name), 'học thuật') || str_contains(mb_strtolower($c->name), 'ai')) 💻
            @elseif(str_contains(mb_strtolower($c->name), 'kỹ năng') || str_contains(mb_strtolower($c->name), 'khởi nghiệp')) 🎤
            @elseif(str_contains(mb_strtolower($c->name), 'tình nguyện')) 🤝
            @elseif(str_contains(mb_strtolower($c->name), 'thể thao') || str_contains(mb_strtolower($c->name), 'văn hóa')) ⚽
            @else 📌
            @endif
            {{ $c->name }}
        </a>
    @endforeach
</div>

<form class="filters-bar" method="GET">
    <div class="search-input-wrap">
        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
        </svg>
        <input name="q" value="{{ request('q') }}" placeholder="Tìm kiếm tên sự kiện…" aria-label="Tên sự kiện">
    </div>

    <div class="select-wrap">
        <select name="category" aria-label="Danh mục">
            <option value="">Tất cả danh mục</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>

    <label class="check-label">
        <input type="checkbox" name="open" value="1" @checked(request('open') === '1')>
        <span>Chỉ xem sự kiện đang mở</span>
    </label>

    <button class="btn-filter-search">
        <svg style="width: 15px; height: 15px;" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
        </svg>
        Tìm kiếm
    </button>

    <a href="/" class="btn-filter-reset">Đặt lại</a>
</form>

<!-- Bộ Chuyển Đổi Chế Độ Xem (View Switcher: Dạng thẻ vs Dạng Lịch) -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; flex-wrap: wrap; gap: 12px;">
    <span class="muted" style="font-size: 13.5px;">Hiển thị <strong>{{ $events->count() }}</strong> hoạt động phù hợp</span>
    
    <div class="view-switcher">
        <button type="button" class="btn-toggle-view active" id="btn-view-grid" onclick="switchView('grid')">
            ⊞ Dạng thẻ lưới
        </button>
        <button type="button" class="btn-toggle-view" id="btn-view-calendar" onclick="switchView('calendar')">
            📅 Lịch hoạt động
        </button>
    </div>
</div>

<!-- CHẾ ĐỘ 1: DẠNG LƯỚI THẺ (GRID VIEW) -->
<div class="grid" id="grid-view">
    @forelse($events as $e)
        <article class="card">
            <a class="cover c{{ $e->category_id % 4 }}" href="/events/{{ $e->id }}">
                @if($e->poster_url)
                    <img src="{{ $e->poster_url }}" alt="Poster {{ $e->title }}" loading="lazy" onerror="this.remove()">
                @else
                    <span class="cover-fallback" aria-hidden="true">{{ mb_substr($e->category->name, 0, 1) }}</span>
                @endif
                <div class="cover-gradient-mask"></div>
                <b class="cover-category">{{ $e->category->name }}</b>

                <div class="date-pill">
                    <strong>{{ $e->starts_at->timezone('Asia/Ho_Chi_Minh')->format('d') }}</strong>
                    THÁNG {{ $e->starts_at->timezone('Asia/Ho_Chi_Minh')->format('m') }}
                </div>

                @if($e->isOpen() && now()->lt($e->closes_at))
                    <div class="countdown-tag" title="Hạn đóng đăng ký">
                        ⏱️ Đóng sau {{ $e->closes_at->diffForHumans(now(), \Carbon\CarbonInterface::DIFF_ABSOLUTE) }}
                    </div>
                @endif
            </a>

            <div class="card-body">
                <div class="meta">
                    <span class="badge {{ $e->isOpen() ? 'green' : '' }}">
                        @if($e->isOpen()) <span class="live-pulse-dot"></span> @endif
                        {{ $e->label() }}
                    </span>
                    @if($e->criteria)
                        <span class="card-criteria-pill" title="{{ $e->criteria->name }}">
                            🏷️ {{ $e->criteria->code }}
                        </span>
                    @endif
                    <span class="points-chip">+{{ $e->proposed_points }} ĐRL</span>
                </div>

                <h3><a href="/events/{{ $e->id }}">{{ $e->title }}</a></h3>

                <div class="card-venue">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                    <span>Địa điểm: {{ $e->venue }}</span>
                </div>

                <!-- Thanh tiến trình sức chứa chỗ -->
                @php
                    $pct = min(100, round(($e->confirmed_count / max(1, $e->capacity)) * 100));
                @endphp
                <div class="capacity-bar-wrap" title="Đã kín {{ $pct }}% số lượng chỗ">
                    <div class="capacity-bar" style="width: {{ $pct }}%; background: {{ $pct >= 90 ? '#dc2626' : ($pct >= 70 ? '#f59e0b' : '#10b981') }};"></div>
                </div>

                <div class="card-foot">
                    <span class="capacity-tag">{{ $e->confirmed_count }}/{{ $e->capacity }} chỗ ({{ $pct }}%)</span>
                    <a class="detail-link" href="/events/{{ $e->id }}">
                        {{ $e->isOpen() ? 'Đăng ký giữ chỗ →' : 'Chi tiết ↗' }}
                    </a>
                </div>
            </div>
        </article>
    @empty
        <div class="empty-state-card" style="grid-column: 1 / -1;">
            <div class="empty-state-badge">
                <img src="{{ asset('images/logo-huit.png') }}" alt="Logo HUIT">
            </div>
            <div class="empty-state-watermark">
                <img src="{{ asset('images/logo-huit.png') }}" alt="HUIT Watermark">
            </div>
            <span class="eyebrow" style="color: #2563eb;">TRƯỜNG ĐẠI HỌC CÔNG THƯƠNG TP. HỒ CHÍ MINH</span>
            <h3>Hiện chưa có sự kiện nào trong danh sách hiển thị</h3>
            <p>Hiện tại chưa có hoạt động nào phù hợp với từ khóa hoặc bộ lọc đang chọn. Bạn hãy thử xóa bộ lọc để khám phá toàn bộ sự kiện sắp diễn ra.</p>
            <div class="empty-state-actions">
                <a href="/" class="btn">
                    <svg style="width: 16px; height: 16px;" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    Xem tất cả sự kiện
                </a>
                @if(auth()->user()?->role === 'admin')
                    <a href="/admin/events/create" class="btn secondary">
                        + Tạo sự kiện mới ngay
                    </a>
                @endif
            </div>
        </div>
    @endforelse
</div>

<!-- CHẾ ĐỘ 2: DẠNG LỊCH HOẠT ĐỘNG (CALENDAR VIEW) -->
<div id="calendar-view" style="display: none;">
    <div style="background: #ffffff; border-radius: 20px; border: 1.5px solid #e2e8f0; padding: 24px; box-shadow: 0 8px 24px -4px rgba(15, 23, 42, 0.05); margin-bottom: 28px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="margin: 0; color: #0f172a; font-size: 18px;">
                📅 Lịch diễn ra các hoạt động phong trào & chuyên đề
            </h3>
            <span class="badge info">Tháng {{ now()->format('m/Y') }}</span>
        </div>

        <div class="calendar-grid" style="margin-bottom: 0; padding: 0; border: 0; box-shadow: none;">
            <div class="calendar-weekday">T2</div>
            <div class="calendar-weekday">T3</div>
            <div class="calendar-weekday">T4</div>
            <div class="calendar-weekday">T5</div>
            <div class="calendar-weekday">T6</div>
            <div class="calendar-weekday" style="color: #2563eb;">T7</div>
            <div class="calendar-weekday" style="color: #dc2626;">CN</div>

            @php
                $currentMonth = now()->month;
                $daysInMonth = now()->daysInMonth;
                $firstDayOfWeek = now()->startOfMonth()->dayOfWeekIso; // 1 (Mon) to 7 (Sun)
            @endphp

            @for($blank = 1; $blank < $firstDayOfWeek; $blank++)
                <div class="calendar-day" style="opacity: 0.35; background: transparent;"></div>
            @endfor

            @for($day = 1; $day <= $daysInMonth; $day++)
                @php
                    $isToday = ($day == now()->day);
                    $eventsOnDay = $events->filter(function($item) use ($day, $currentMonth) {
                        return $item->starts_at->day == $day && $item->starts_at->month == $currentMonth;
                    });
                @endphp
                <div class="calendar-day {{ $isToday ? 'today' : '' }}">
                    <span class="calendar-day-number" style="{{ $isToday ? 'color: #2563eb; font-weight: 800;' : '' }}">
                        {{ $day }} {!! $isToday ? '<small style="font-size: 10px;">(Hôm nay)</small>' : '' !!}
                    </span>
                    @foreach($eventsOnDay as $item)
                        <a class="calendar-event-dot" href="/events/{{ $item->id }}" title="{{ $item->title }} ({{ $item->starts_at->format('H:i') }})">
                            {{ $item->starts_at->format('H:i') }} · {{ Str::limit($item->title, 16) }}
                        </a>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>
</div>

<div class="pagination">
    {{ $events->links('pagination::simple-default') }}
</div>

<!-- PHẦN QUY TRÌNH 4 BƯỚC KHÉP KÍN SINH VIÊN -->
<section class="portal-section">
    <div class="portal-section-header">
        <span class="eyebrow">QUY TRÌNH MINH BẠCH</span>
        <h2>4 Bước Tích Lũy Điểm Rèn Luyện HUIT</h2>
        <p>Hệ thống tự động hóa khép kín từ giữ chỗ trước sự kiện, điểm danh hiện diện đến duyệt điểm chính thức theo quy chế nhà trường.</p>
    </div>

    <div class="portal-steps-grid">
        <div class="portal-step-card">
            <span class="step-order">01</span>
            <div class="portal-step-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                </svg>
            </div>
            <h4>Đăng ký & Giữ vé</h4>
            <p>Chọn sự kiện đúng tiêu chí còn thiếu. Nhận vé điện tử gắn định danh MSSV và thời hạn xác nhận.</p>
        </div>

        <div class="portal-step-card">
            <span class="step-order">02</span>
            <div class="portal-step-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                </svg>
            </div>
            <h4>Hiện diện tại sự kiện</h4>
            <p>Tham gia đúng giờ tại Hội trường C, Tầng 3 Thư viện hoặc Sân trường. Lắng nghe và tiếp thu chuyên đề.</p>
        </div>

        <div class="portal-step-card">
            <span class="step-order">03</span>
            <div class="portal-step-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                </svg>
            </div>
            <h4>Quét QR phiên động</h4>
            <p>Cuối sự kiện, BTC mở phiên điểm danh 600s với mã QR tự xoay vòng 15s. Quét nhanh bằng camera điện thoại.</p>
        </div>

        <div class="portal-step-card">
            <span class="step-order">04</span>
            <div class="portal-step-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                </svg>
            </div>
            <h4>Duyệt & Bảo lưu ĐRL</h4>
            <p>Hệ thống tự động cộng điểm theo tiêu chí, bảo vệ trần điểm học kỳ và lưu trữ minh chứng điện tử trọn đời.</p>
        </div>
    </div>
</section>

<!-- BANNER HỖ TRỢ ĐOÀN HỘI VÀ KHIẾU NẠI -->
<div class="portal-support-banner">
    <div class="portal-support-left">
        <span class="eyebrow" style="color: #67e8f9;">KÊNH HỖ TRỢ TRỰC TIẾP</span>
        <h3>Đoàn Thanh niên – Hội Sinh viên Trường Đại học Công Thương TP.HCM</h3>
        <p>HUIT EventPass đồng hành cùng đoàn viên, sinh viên trong suốt quá trình rèn luyện, thi đua Sinh viên 5 Tốt và xét học bổng khuyến khích. Mọi thắc mắc về điểm danh và minh chứng đều được hỗ trợ giải quyết minh bạch.</p>
        <div class="portal-support-badges">
            <span class="portal-support-badge">📍 Văn phòng Đoàn - Tòa B</span>
            <span class="portal-support-badge">⏰ 07:30 – 17:00 (Thứ 2 – Thứ 6)</span>
            <span class="portal-support-badge">📞 (028) 3816 1673</span>
        </div>
    </div>

    <div class="portal-support-card">
        <h5>
            <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>
            Thông Tin Nhanh
        </h5>
        <div class="info-line">
            <span>Cơ sở chính:</span>
            <span>140 Lê Trọng Tấn, Tây Thạnh, Tân Phú</span>
        </div>
        <div class="info-line">
            <span>Hotline hỗ trợ:</span>
            <a href="tel:02838161673">028 3816 1673</a>
        </div>
        <div class="info-line">
            <span>Email tiếp nhận:</span>
            <a href="mailto:doanhoi@huit.edu.vn">doanhoi@huit.edu.vn</a>
        </div>
        <div class="info-line">
            <span>Thời hạn khiếu nại:</span>
            <span>Trong vòng 7 ngày sau kết thúc</span>
        </div>
    </div>
</div>

<!-- PORTAL FOOTER -->
<footer class="portal-footer">
    <div class="portal-footer-left">
        <img class="portal-footer-logo" src="{{ asset('images/logo-huit.png') }}" alt="Logo HUIT">
        <div>
            <strong>HUIT EventPass</strong> — Nền tảng quản lý sự kiện và điểm rèn luyện số Trường Đại học Công Thương TP.HCM
        </div>
    </div>
    <div class="portal-footer-links">
        <a href="/">Trang chủ</a>
        <a href="/my-registrations">Vé của tôi</a>
        <a href="/my-points">Tra cứu ĐRL</a>
        <a href="/my-disputes">Hỗ trợ khiếu nại</a>
    </div>
</footer>

<script>
function switchView(mode) {
    const gridView = document.getElementById('grid-view');
    const calendarView = document.getElementById('calendar-view');
    const btnGrid = document.getElementById('btn-view-grid');
    const btnCalendar = document.getElementById('btn-view-calendar');

    if (mode === 'calendar') {
        gridView.style.display = 'none';
        calendarView.style.display = 'block';
        btnGrid.classList.remove('active');
        btnCalendar.classList.add('active');
    } else {
        gridView.style.display = 'grid';
        calendarView.style.display = 'none';
        btnGrid.classList.add('active');
        btnCalendar.classList.remove('active');
    }
}
</script>
@endsection
