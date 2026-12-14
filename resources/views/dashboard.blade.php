@extends('layouts.app')

@section('title', 'Tài khoản')

@section('content')
    <section class="account-page account-profile-page">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home') }}">Trang chủ</a>
            <span aria-hidden="true">/</span>
            <span>Tài khoản</span>
        </nav>
        <div class="account-heading">
            <div>
                <span class="eyebrow">Tài khoản {{ config('shop.name') }}</span>
                <h1>Thông tin tài khoản</h1>
                <p>Quản lý tài khoản để mua sắm thuận tiện hơn.</p>
            </div>
        </div>

        <div class="account-profile-layout">
            <aside class="account-profile-sidebar">
                <div class="account-profile-sidebar__identity">
                    <span class="eyebrow">Xin chào,</span>
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ auth()->user()->email }}</span>
                </div>
                <nav class="account-profile-nav" aria-label="Tài khoản">
                    <a class="is-active" href="{{ route('dashboard') }}">Thông tin tài khoản</a>
                    <a href="{{ route('orders.index') }}">Đơn hàng của tôi</a>
                    <a href="{{ route('password.change') }}">Đổi mật khẩu</a>
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}">Quản trị cửa hàng</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn đăng xuất không?')">
                        @csrf
                        <button type="submit">Đăng xuất</button>
                    </form>
                </nav>
            </aside>

            <div class="account-profile-content">
                <section class="account-details" aria-labelledby="account-details-title">
                    <div class="account-section-heading">
                        <div>
                            <span class="eyebrow">01 / Thông tin cá nhân</span>
                            <h2 id="account-details-title">Thông tin tài khoản</h2>
                            <p>Thông tin cơ bản đang được dùng cho tài khoản {{ config('shop.name') }}.</p>
                        </div>
                    </div>

                    <dl class="account-info">
                        <div>
                            <dt>Họ và tên</dt>
                            <dd>{{ auth()->user()->name }}</dd>
                        </div>
                        <div>
                            <dt>Email</dt>
                            <dd>{{ auth()->user()->email }}</dd>
                        </div>
                        <div>
                            <dt>Thành viên từ</dt>
                            <dd>{{ auth()->user()->created_at->format('d/m/Y') }}</dd>
                        </div>
                    </dl>
                </section>

                <div class="account-profile-cards">
                    <section class="account-profile-card">
                        <span class="eyebrow">02 / Mua sắm</span>
                        <h2>Đơn hàng của tôi</h2>
                        <p>Theo dõi trạng thái giao hàng và xem lại đơn đã đặt.</p>
                        <a href="{{ route('orders.index') }}">Xem đơn hàng <span aria-hidden="true">↗</span></a>
                    </section>
                    <section class="account-profile-card account-profile-card--sage">
                        <span class="eyebrow">03 / Bảo mật</span>
                        <h2>Mật khẩu đăng nhập</h2>
                        <p>Đổi mật khẩu định kỳ để bảo vệ tài khoản cá nhân.</p>
                        <a href="{{ route('password.change') }}">Đổi mật khẩu <span aria-hidden="true">↗</span></a>
                    </section>
                </div>
                <p class="account-profile-help">Cần hỗ trợ? Liên hệ <a href="tel:{{ config('shop.contact.phone') }}">{{ config('shop.contact.phone') }}</a> để được giúp đỡ.</p>
            </div>
        </div>
    </section>
@endsection
