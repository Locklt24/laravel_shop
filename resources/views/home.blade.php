@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
    <section class="hero">
        <div class="hero__content">
            <span class="eyebrow">Bộ sưu tập mới</span>
            <h1>Mặc đẹp.<br>Thoải mái là mình.</h1>
            <p>Những món đồ thiết yếu cho phong cách mỗi ngày — dễ chọn, dễ phối, dễ yêu.</p>
            <a class="button button--light" href="#san-pham">
                Khám phá sản phẩm
                <span aria-hidden="true">→</span>
            </a>
            <div class="hero__note">
                <span class="hero__note-icon" aria-hidden="true">✓</span>
                Chọn món bạn thích, tụi mình lo phần còn lại
            </div>
        </div>
        <div class="hero__art" aria-hidden="true">
            <div class="hero__shape hero__shape--back"></div>
            <div class="hero__shape hero__shape--front"></div>
            <div class="hero__caption">
                <span>{{ strtoupper(config('shop.name')) }}</span>
                <strong>Đơn giản<br>mà chất.</strong>
            </div>
            <span class="hero__spark hero__spark--one">✳</span>
            <span class="hero__spark hero__spark--two">✳</span>
        </div>
    </section>

    <section class="store-benefits" aria-label="Ưu điểm mua sắm">
        <div class="store-benefits__item">
            <span class="store-benefits__icon" aria-hidden="true">♡</span>
            <div>
                <strong>Dễ chọn, dễ mặc</strong>
                <span>Thiết kế cho mọi ngày</span>
            </div>
        </div>
        <div class="store-benefits__item">
            <span class="store-benefits__icon" aria-hidden="true">↗</span>
            <div>
                <strong>Giá rõ ràng</strong>
                <span>Không phí phát sinh</span>
            </div>
        </div>
        <div class="store-benefits__item">
            <span class="store-benefits__icon" aria-hidden="true">⌂</span>
            <div>
                <strong>Giao tận nhà</strong>
                <span>Đặt hàng thật tiện lợi</span>
            </div>
        </div>
    </section>

    @if ($categories->isNotEmpty())
        <section class="section-shell">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">Tìm theo phong cách</span>
                    <h2>Danh mục nổi bật</h2>
                </div>
                <a class="text-link" href="#san-pham">Tất cả sản phẩm <span aria-hidden="true">→</span></a>
            </div>
            <div class="category-grid">
                @foreach ($categories->take(4) as $category)
                    <a class="category-card" href="{{ route('home', ['category_id' => $category->id]) }}#san-pham">
                        <span class="category-card__number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="category-card__name">{{ $category->name }}</span>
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
