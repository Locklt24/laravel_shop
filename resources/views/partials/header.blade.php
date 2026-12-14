<div class="store-announcement">
    <span>FREESHIP ĐƠN TỪ {{ number_format(config('shop.shipping.free_threshold'), 0, ',', '.') }}đ</span>
    <span aria-hidden="true">·</span>
    <span>Đổi trả trong {{ config('shop.returns.period_days') }} ngày</span>
</div>
<header class="site-header">
    <div class="site-header__inner">
        <a class="site-brand" href="{{ route('home') }}" aria-label="{{ config('shop.name') }} - Trang chủ">
            <span class="site-brand__text">{{ config('shop.name') }}</span>
        </a>

        <nav class="site-nav" aria-label="Điều hướng chính">
            <a class="{{ request()->routeIs('products') ? 'is-active' : '' }}" href="{{ route('products') }}">Hàng mới</a>
            <a href="{{ route('products', ['keyword' => 'áo']) }}">Áo</a>
            <a href="{{ route('products', ['keyword' => 'quần']) }}">Quần</a>
            <a href="{{ route('products', ['keyword' => 'phụ kiện']) }}">Phụ kiện</a>
            <a href="{{ route('products', ['sort' => 'price_asc']) }}">Sale</a>
            <form class="site-nav__search" action="{{ route('products') }}" method="GET">
                <label class="visually-hidden" for="site-search">Tìm sản phẩm</label>
                <input id="site-search" type="search" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm phong cách của bạn...">
                <button type="submit" aria-label="Tìm kiếm">⌕</button>
            </form>
            <a class="site-nav__cart {{ request()->routeIs('cart.*') ? 'is-active' : '' }}" href="{{ route('cart.index') }}">
                Giỏ hàng
                <span>{{ collect(session('cart', []))->sum('quantity') }}</span>
            </a>
            @auth
                <a class="{{ request()->routeIs('orders.*') ? 'is-active' : '' }}" href="{{ route('orders.index') }}">Đơn hàng</a>
                @if (auth()->user()->role === 'admin')
                    <a class="{{ request()->routeIs('admin.*') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}">Quản lý</a>
                @endif
                <a class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">Tài khoản</a>
                <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn đăng xuất không?')">
                    @csrf
                    <button class="site-nav__logout" type="submit">Đăng xuất</button>
                </form>
            @else
                <a
                    class="site-nav__register {{ request()->routeIs('register') ? 'is-active' : '' }}"
                    href="{{ route('register') }}"
                >
                    Đăng ký
                </a>
                <a class="site-nav__login" href="{{ route('login') }}">Đăng nhập</a>
            @endauth
        </nav>
    </div>
</header>
