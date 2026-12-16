@extends('layout')

@section('title', 'Đăng nhập')

@section('content')
<section class="auth-split">
    <div class="auth-form-pane">
        <div class="auth-brand">
            <img src="{{ asset('images/logo-huit.png') }}" alt="Logo HUIT">
            <div class="auth-brand-text">
                <span class="auth-brand-sub">ĐẠI HỌC CÔNG THƯƠNG TP.HCM</span>
                <span class="auth-brand-title">HUIT EventPass</span>
            </div>
        </div>
        <a class="auth-back-link" href="/">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M19 12H5M11 18l-6-6 6-6"/>
            </svg>
            Quay về trang chủ
        </a>
        <div class="auth-form-inner">
            <small class="eyebrow">Cổng sinh viên</small>
            <h1>Chào mừng trở lại</h1>
            <p class="muted">Đăng nhập để quản lý vé, lịch tham gia và điểm rèn luyện.</p>
            <form method="POST" action="/login">
                @csrf
                <label>Email sinh viên / quản trị
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="MSSV hoặc email" required autocomplete="username" autofocus>
                </label>
                <label>Mật khẩu
                    <span class="password-wrap">
                        <input id="login-password" type="password" name="password" placeholder="Nhập mật khẩu" required autocomplete="current-password">
                        <button type="button" id="toggle-login-password" aria-label="Hiển thị mật khẩu">Hiện</button>
                    </span>
                </label>
                <button type="submit" class="btn full">Đăng nhập</button>
            </form>
            <p>Chưa có tài khoản? <a href="/register">Tạo tài khoản sinh viên</a></p>
        </div>
    </div>
    <div class="auth-art-pane">
        <div class="auth-art-grid"></div>
        <div class="auth-art-pass">
            <img src="{{ asset('images/logo-huit.png') }}" alt="Logo HUIT">
            <span>MỘT TẤM VÉ</span>
            <strong>NGÀN<br>TRẢI NGHIỆM</strong>
            <small>HUIT EVENTPASS · 2026</small>
        </div>
    </div>
</section>
<script>
document.getElementById('toggle-login-password')?.addEventListener('click', function () {
    const input = document.getElementById('login-password');
    const showing = input.type === 'text';
    input.type = showing ? 'password' : 'text';
    this.textContent = showing ? 'Hiện' : 'Ẩn';
});
</script>
@endsection
