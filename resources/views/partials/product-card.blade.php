<article class="product-card">
    <a href="{{ route('products.show', $product) }}" class="product-card__link">
        <div class="product-card__image">
            @if ($product->image_url)
                <img
                    src="{{ $product->image_url }}"
                    alt="{{ $product->name }}"
                    loading="lazy"
                >
            @else
                <div class="product-card__placeholder image-placeholder" aria-hidden="true">
                    <span>[ Ảnh sản phẩm ]</span>
                </div>
            @endif
            <span class="product-card__quick-view">Xem nhanh <span aria-hidden="true">↗</span></span>
        </div>
        <div class="product-card__details">
            <span class="product-card__category">{{ $product->category?->name ?? 'Unisex' }}</span>
            <h2>{{ $product->name }}</h2>
            <div class="product-card__bottom">
                <strong>{{ number_format($product->price, 0, ',', '.') }}đ</strong>
                <span>Còn lại: {{ $product->variants_sum_stock ?? 0 }}</span>
            </div>
        </div>
    </a>
    @if (auth()->user()?->role === 'admin')
        <a class="product-card__admin-link" href="{{ route('products.edit', $product->id) }}">
            Chỉnh sửa sản phẩm
        </a>
    @endif
</article>
