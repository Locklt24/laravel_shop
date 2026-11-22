@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
    <section class="hero">
        <div class="hero__content">
            <span class="eyebrow">New drop / 01</span>
            <h1>Mặc chất.<br>Là chính bạn.</h1>
            <p>Đơn giản mà không nhàm chán.<br>Khám phá những món đồ dành cho chất riêng của bạn.</p>
            <a class="button button--light" href="{{ route('products') }}">
                Khám phá ngay <span aria-hidden="true">↗</span>
            </a>
            <div class="hero__note">Áo thun từ 149K <span aria-hidden="true">·</span> Đồ mới mỗi ngày</div>
        </div>
        <div class="hero__art">
            @if (filled(config('shop.storefront_images.hero')))
                <img src="{{ asset(config('shop.storefront_images.hero')) }}" alt="Bộ sưu tập mới của {{ config('shop.name') }}">
            @else
                <div class="image-placeholder">
                    <span>[ Ảnh chiến dịch ]</span>
                </div>
            @endif
            <span class="hero__badge">Bộ sưu tập mới</span>
            <div class="hero__caption">
                <strong>Everyday,<br>your way.</strong>
                <span>01 / 03</span>
            </div>
        </div>
    </section>

    <section class="store-benefits" aria-label="Chính sách mua sắm">
        <div class="store-benefits__item">
            <div>
                <strong>01 / Freeship từ {{ number_format(config('shop.shipping.free_threshold'), 0, ',', '.') }}đ</strong>
                <span>Mua sắm thoải mái, không lo phí ship.</span>
            </div>
        </div>
        <div class="store-benefits__item">
            <div>
                <strong>02 / Đổi trả trong {{ config('shop.returns.period_days') }} ngày</strong>
                <span>Dễ dàng đổi nếu chưa dùng.</span>
            </div>
        </div>
        <div class="store-benefits__item">
            <div>
                <strong>03 / Thanh toán linh hoạt</strong>
                <span>COD hoặc chuyển khoản, tùy bạn.</span>
            </div>
        </div>
    </section>

    @if ($categories->isNotEmpty())
        <section class="section-shell">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">Tìm theo phong cách</span>
                    <h2>Tìm gu của bạn</h2>
                </div>
                <a class="text-link" href="#san-pham">Tất cả sản phẩm <span aria-hidden="true">→</span></a>
            </div>
            <div class="category-grid">
                @foreach ($categories->take(4) as $category)
                    @php
                        $categoryImage = config('shop.storefront_images.categories.'.$category->slug);
                    @endphp
                    <a class="category-card" href="{{ route('home', ['category_id' => $category->id]) }}#san-pham">
                        @if (filled($categoryImage))
                            <img class="category-card__image" src="{{ asset($categoryImage) }}" alt="" loading="lazy">
                        @else
                            <span class="category-card__image image-placeholder" aria-hidden="true">[ Ảnh {{ $category->name }} ]</span>
                        @endif
                        
                        <span class="category-card__count">{{ $category->products_count }} sản phẩm</span>
                        <span class="category-card__arrow" aria-hidden="true">↗</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @include('partials.product-catalog', compact(
        'products',
        'keyword',
        'categories',
        'categoryId',
        'minPrice',
        'maxPrice',
        'availability',
        'sort',
    ))

    
@endsection
