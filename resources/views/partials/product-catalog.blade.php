<section class="catalog-page" id="san-pham" aria-labelledby="catalog-title">
    <div class="catalog-heading">
        <div>
            <span class="eyebrow">Đang được yêu thích</span>
            <h2 id="catalog-title">Đang được yêu thích</h2>
            <p>Tìm món đồ phù hợp với phong cách và nhịp sống của bạn.</p>
        </div>
        <a class="text-link" href="{{ route('products') }}">Tất cả sản phẩm <span aria-hidden="true">↗</span></a>
        @if (auth()->user()?->role === 'admin')
            <a class="button button--dark" href="{{ route('products.create') }}">
                <span aria-hidden="true">＋</span> Thêm sản phẩm
            </a>
        @endif
    </div>

    @if (session('success'))
        <div class="notice notice--success" role="status">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="notice notice--error" role="alert">{{ session('error') }}</div>
    @endif

    @error('variant_id')
        <div class="notice notice--error" role="alert">{{ $message }}</div>
    @enderror

    <div class="home-product-categories" aria-label="Lọc sản phẩm theo danh mục">
        <a class="{{ ! $categoryId ? 'is-active' : '' }}" href="{{ route('home') }}#san-pham">Tất cả</a>
        @foreach ($categories->take(4) as $category)
            <a
                class="{{ (int) $categoryId === $category->id ? 'is-active' : '' }}"
                href="{{ route('home', ['category_id' => $category->id]) }}#san-pham"
            >{{ $category->name }}</a>
        @endforeach
    </div>

    @if ($products->isEmpty())
        <div class="empty-state">
            <span aria-hidden="true">⌕</span>
            <h2>Chưa tìm thấy sản phẩm phù hợp</h2>
            <p>Thử một từ khóa khác hoặc xem toàn bộ sản phẩm.</p>
            <a class="button button--dark" href="{{ route('home') }}#san-pham">Xem tất cả sản phẩm</a>
        </div>
    @else
        <div class="product-grid">
            @foreach ($products->take(4) as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    @endif
</section>
