@extends('layout')

@section('title', 'Đăng ký của tôi')

@section('content')
<div class="page-heading wallet-heading">
    <small class="eyebrow">HUIT DIGITAL WALLET</small>
    <h1>Vé của tôi</h1>
    <p class="muted">Toàn bộ phiếu tham dự và trạng thái điểm danh của bạn.</p>
</div>

<div class="wallet-grid">
    @forelse($registrations as $r)
        <article class="wallet-ticket {{ $r->status }}">
            <div class="wallet-ticket-main">
                <div class="wallet-ticket-top">
                    <img src="{{ asset('images/logo-huit.png') }}" alt="Logo HUIT">
                    <span>{{ $r->event->starts_at->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y') }}</span>
                </div>
                <div>
                    <small>{{ $r->event->category->name ?? 'HOẠT ĐỘNG HUIT' }}</small>
                    <h2>{{ $r->event->title }}</h2>
                </div>
                <div class="wallet-ticket-meta">
                    <span>{{ $r->event->venue }}</span>
                    <strong>+{{ $r->event->proposed_points }} ĐRL</strong>
                </div>
            </div>
            <div class="wallet-ticket-side">
                @if($r->status === 'confirmed')
                    <span class="wallet-status confirmed">Đã xác nhận</span>
                @elseif($r->status === 'waitlist')
                    <span class="wallet-status waitlist">Chờ #{{ $r->waitlist_position }}</span>
                @else
                    <span class="wallet-status cancelled">Đã hủy</span>
                @endif
                <code>{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($r->reference, 0, 12)) }}</code>
                <a href="/registrations/{{ $r->id }}">Mở vé →</a>
            </div>
        </article>
    @empty
        <div class="empty-wallet">
            <span class="eyebrow">DIGITAL WALLET</span>
            <h2>Ví vé đang trống</h2>
            <p>Bạn chưa đăng ký sự kiện nào.</p>
            <a class="btn" href="/">Khám phá sự kiện</a>
        </div>
    @endforelse
</div>

<div class="pagination">
    {{ $registrations->links('pagination::simple-default') }}
</div>
@endsection
