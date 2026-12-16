@extends('layout')

@section('title', 'Tạo tài khoản')

@section('content')
<section class="auth-split register-split">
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
            <small class="eyebrow">Tạo tài khoản sinh viên</small>
            <h1>Bắt đầu hành trình</h1>
            <p class="muted">Khám phá hoạt động và quản lý điểm rèn luyện của bạn.</p>
            <form method="POST" action="/register">
                @csrf
                <label>Họ và tên
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="VD: Nguyễn Văn An" required autofocus>
                </label>
                <div class="two">
                    <label>Mã số sinh viên
                        <input type="text" name="student_code" value="{{ old('student_code') }}" placeholder="8 - 15 chữ số" required pattern="[0-9]{8,15}">
                    </label>
                    <label>Lớp sinh hoạt
                        <input type="text" name="class_name" value="{{ old('class_name') }}" placeholder="VD: 12DHTH01" required>
                    </label>
                </div>
                <label>Địa chỉ Email
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email sinh viên" required autocomplete="username">
                </label>
                <div class="two">
                    <label>Mật khẩu
                        <input type="password" name="password" placeholder="Tối thiểu 10 ký tự" minlength="10" required autocomplete="new-password">
                    </label>
                    <label>Nhập lại mật khẩu
                        <input type="password" name="password_confirmation" placeholder="Xác nhận mật khẩu" required autocomplete="new-password">
                    </label>
                </div>
                <button type="submit" class="btn full">Tạo tài khoản</button>
            </form>
            <p><a href="/login">Đã có tài khoản? Đăng nhập</a></p>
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
@endsection
