<footer class="site-footer">
    <div class="site-footer__inner">
        <div class="site-footer__main">
            <div class="site-footer__brand">
                <a class="site-brand site-brand--footer" href="{{ route('home') }}">
                    <span class="site-brand__text">{{ config('shop.name') }}</span>
                </a>
                <p>Đồ đơn giản. Gu khác biệt.<br>Thời trang unisex cho mỗi ngày là chính bạn.</p>
            </div>
            <div class="site-footer__links">
                <div>
                    <strong>Khám phá</strong>
                    <a href="{{ route('products') }}">Hàng mới</a>
                    <a href="{{ route('products') }}">Bán chạy</a>
                    <a href="{{ route('store.information') }}">Về {{ config('shop.name') }}</a>
                </div>
                <div>
                    <strong>Hỗ trợ</strong>
                    <a href="{{ route('store.information') }}">Hướng dẫn chọn size</a>
                    <a href="{{ route('store.information') }}">Giao hàng & đổi trả</a>
                    <a href="tel:{{ config('shop.contact.phone') }}">Liên hệ</a>
                </div>
                <div>
                    <strong>Kết nối</strong>
                    <a href="{{ route('store.information') }}">Thông tin cửa hàng ↗</a>
                    <a href="tel:{{ config('shop.contact.phone') }}">{{ config('shop.contact.phone') }}</a>
                </div>
            </div>
        </div>
        <div class="site-footer__bottom">
            <span>&copy; {{ date('Y') }} {{ config('shop.name') }}. All rights reserved.</span>
            <a href="{{ route('store.information') }}">Chính sách bảo mật</a>
            <a href="{{ route('store.information') }}">Điều khoản sử dụng</a>
        </div>
    </div>
</footer>
