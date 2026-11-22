@extends('layouts.app')

@section('title', 'Tất cả sản phẩm')

@section('content')
    <section class="collection-page" aria-labelledby="collection-title">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home') }}">Trang chủ</a>
            <span aria-hidden="true">/</span>
            <span>Tất cả sản phẩm</span>
        </nav>

        <header class="collection-heading">
            <div>
                <span class="eyebrow">HuceShop / Bộ sưu tập</span>
                <h1 id="collection-title">Tất cả sản phẩm</h1>
                <p>Đồ cơ bản, chất riêng. Tìm món đồ dành cho bạn.</p>
            </div>
            <span class="collection-heading__count">{{ $products->total() }} sản phẩm</span>
        </header>

        <nav class="collection-categories" aria-label="Danh mục sản phẩm">
            <a class="{{ ! $categoryId ? 'is-active' : '' }}" href="{{ route('products', request()->except('category_id', 'page')) }}">Tất cả</a>
            @foreach ($categories as $category)
                <a
                    class="{{ (int) $categoryId === $category->id ? 'is-active' : '' }}"
                    href="{{ route('products', array_merge(request()->except('page'), ['category_id' => $category->id])) }}"
                >{{ $category->name }}</a>
            @endforeach
        </nav>

        <form class="collection-filters" action="{{ route('products') }}" method="GET">
            <input type="hidden" name="keyword" value="{{ $keyword }}">
            <input type="hidden" name="category_id" value="{{ $categoryId ?: '' }}">
            <label>
                <span class="visually-hidden">Tình trạng kho</span>
                <select name="availability">
                    <option value="">Tình trạng</option>
                    <option value="in" @selected($availability === 'in')>Còn hàng</option>
                    <option value="out" @selected($availability === 'out')>Hết hàng</option>
                </select>
            </label>
            <label>
                <span class="visually-hidden">Màu sắc</span>
                <select name="color">
                    <option value="">Màu sắc</option>
                    @foreach ($colors as $option)
                        <option value="{{ $option }}" @selected($color === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span class="visually-hidden">Kích cỡ</span>
                <select name="size">
                    <option value="">Kích cỡ</option>
                    @foreach ($sizes as $option)
                        <option value="{{ $option }}" @selected($size === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span class="visually-hidden">Giá tối thiểu</span>
                <input type="number" name="min_price" min="0" value="{{ $minPrice ?: '' }}" placeholder="Giá từ">
            </label>
            <label>
                <span class="visually-hidden">Giá tối đa</span>
                <input type="number" name="max_price" min="0" value="{{ $maxPrice ?: '' }}" placeholder="Đến giá">
            </label>
            <label class="collection-filters__sort">
                <span class="visually-hidden">Sắp xếp sản phẩm</span>
                <select name="sort">
                    <option value="">Sắp xếp: Mới nhất</option>
                    <option value="price_asc" @selected($sort === 'price_asc')>Giá tăng dần</option>
                    <option value="price_desc" @selected($sort === 'price_desc')>Giá giảm dần</option>
                    <option value="name" @selected($sort === 'name')>Tên A-Z</option>
                </select>
            </label>
            <button type="submit" class="button button--dark">Lọc sản phẩm</button>
            @if ($keyword || $categoryId || $availability || $color || $size || $minPrice || $maxPrice || $sort)
                <a class="collection-filters__reset" href="{{ route('products') }}">Xóa lọc</a>
            @endif
        </form>

        @if ($products->isEmpty())
            <div class="empty-state">
                <h2>Chưa tìm thấy sản phẩm phù hợp</h2>
                <p>Thử thay đổi bộ lọc hoặc xem toàn bộ sản phẩm.</p>
                <a class="button button--dark" href="{{ route('products') }}">Xem tất cả</a>
            </div>
        @else
            <div class="product-grid collection-grid">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
            <div class="catalog-pagination">
                {{ $products->links() }}
            </div>
        @endif
    </section>
@endsection
