@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <section class="product-detail-page" aria-labelledby="product-title">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home') }}">Trang chủ</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('products') }}">Tất cả sản phẩm</a>
            <span aria-hidden="true">/</span>
            <span>{{ $product->name }}</span>
        </nav>

        <div class="product-detail-layout">
            <div class="product-detail-gallery">
                <div class="product-gallery" data-product-gallery>
                    <div class="product-gallery__main">
                        @if ($galleryImages->isNotEmpty())
                            <img
                                src="{{ $galleryImages->first()['url'] }}"
                                alt="{{ $galleryImages->first()['alt'] }}"
                                data-gallery-main
                            >
                        @else
                            <div class="image-placeholder product-gallery__placeholder" aria-hidden="true">
                                <span>[ Ảnh mặt trước ]</span>
                            </div>
                        @endif
                    </div>

                    @if ($galleryImages->count() > 1)
                        <div class="product-gallery__thumbnails" aria-label="Ảnh khác của {{ $product->name }}">
                            @foreach ($galleryImages as $galleryImage)
                                <button
                                    type="button"
                                    class="product-gallery__thumbnail"
                                    data-gallery-thumbnail
                                    data-image-url="{{ $galleryImage['url'] }}"
                                    data-image-alt="{{ $galleryImage['alt'] }}"
                                    aria-label="Xem {{ $galleryImage['alt'] }}"
                                    aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                                >
                                    <img src="{{ $galleryImage['url'] }}" alt="" loading="lazy">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="product-detail-info">
                <span class="product-detail-info__eyebrow">{{ $product->category?->name ?? 'Best seller / Unisex' }}</span>
                <h1 id="product-title">{{ $product->name }}</h1>
                <a class="product-review-summary" href="#product-reviews">
                    <span class="product-review-summary__stars" aria-label="Đánh giá trung bình {{ number_format((float) ($product->reviews_avg_rating ?? 0), 1) }} trên 5">
                        @for ($star = 1; $star <= 5; $star++)
                            <span aria-hidden="true">{{ $star <= round((float) ($product->reviews_avg_rating ?? 0)) ? '★' : '☆' }}</span>
                        @endfor
                    </span>
                    <strong>{{ number_format((float) ($product->reviews_avg_rating ?? 0), 1) }}</strong>
                    <span>{{ $product->reviews_count }} đánh giá</span>
                </a>
                <p class="product-detail-info__description">{{ $product->description }}</p>
                <strong class="product-detail-info__price">{{ number_format($product->price, 0, ',', '.') }}đ</strong>

                @if (session('error'))
                    <div class="notice notice--error" role="alert">{{ session('error') }}</div>
                @endif

                @if (session('success'))
                    <div class="notice notice--success" role="status">{{ session('success') }}</div>
                @endif

                @error('variant_id')
                    <div class="notice notice--error" role="alert">{{ $message }}</div>
                @enderror

                @error('quantity')
                    <div class="notice notice--error" role="alert">{{ $message }}</div>
                @enderror

                @if ($variants->isEmpty())
                    <p class="text-muted">Sản phẩm chưa có màu và size.</p>
                @else
                    <form class="product-purchase-form" action="{{ route('cart.add') }}" method="POST" id="add-to-cart">
                        @csrf

                        <input type="hidden" name="variant_id" id="variant-id">

                        <fieldset class="variant-choice">
                            <legend>Màu sắc</legend>
                            <div class="variant-choice__options" id="colors">
                                @foreach ($variants->pluck('color')->unique() as $color)
                                    <button
                                        type="button"
                                        class="variant-chip color-option"
                                        data-color="{{ $color }}"
                                        aria-pressed="false"
                                    >
                                        {{ $color }}
                                    </button>
                                @endforeach
                            </div>
                        </fieldset>

                        <fieldset class="variant-choice">
                            <legend>Kích cỡ <a href="{{ route('store.information') }}">Hướng dẫn chọn size ↗</a></legend>
                            <div class="variant-choice__options" id="sizes">
                                @foreach ($variants->pluck('size')->unique() as $size)
                                    <button
                                        type="button"
                                        class="variant-chip size-option"
                                        data-size="{{ $size }}"
                                        aria-pressed="false"
                                        disabled
                                    >
                                        {{ $size }}
                                    </button>
                                @endforeach
                            </div>
                        </fieldset>

                        <p id="stock-message" class="stock-message">Chọn màu và size để xem tồn kho.</p>

                        <div class="product-purchase-actions">
                            <label class="quantity-control" for="quantity">
                                <span class="visually-hidden">Số lượng</span>
                                <input
                                    type="number"
                                    id="quantity"
                                    name="quantity"
                                    value="1"
                                    min="1"
                                    disabled
                                >
                            </label>
                            <button type="submit" id="submit-cart" class="button button--dark" disabled>
                                Thêm vào giỏ hàng <span aria-hidden="true">→</span>
                            </button>
                        </div>
                    </form>
                @endif

                <ul class="product-service-list" aria-label="Chính sách mua hàng">
                    <li>01 / Freeship đơn từ {{ number_format(config('shop.shipping.free_threshold'), 0, ',', '.') }}đ</li>
                    <li>02 / Đổi trả trong {{ config('shop.returns.period_days') }} ngày</li>
                    <li>03 / Thanh toán COD hoặc chuyển khoản</li>
                </ul>
            </div>
        </div>
    </section>

    @if ($recentlyViewed->isNotEmpty())
        <section class="recently-viewed" aria-labelledby="recently-viewed-title">
            <div class="recently-viewed__heading">
                <div>
                    <span class="eyebrow">Vừa xem</span>
                    <h2 id="recently-viewed-title">Sản phẩm bạn đã xem</h2>
                </div>
            </div>
            <div class="recently-viewed__grid">
                @foreach ($recentlyViewed as $recentProduct)
                    <a class="recently-viewed-card" href="{{ route('products.show', $recentProduct) }}">
                        <span class="recently-viewed-card__image">
                            @if ($recentProduct->image_url)
                                <img src="{{ $recentProduct->image_url }}" alt="{{ $recentProduct->name }}" loading="lazy">
                            @else
                                <span>SL</span>
                            @endif
                        </span>
                        <strong>{{ $recentProduct->name }}</strong>
                        <span>{{ number_format($recentProduct->price, 0, ',', '.') }}đ</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="product-reviews" id="product-reviews" aria-labelledby="product-reviews-title">
        <div class="product-reviews__heading">
            <div>
                <span class="eyebrow">Chia sẻ trải nghiệm</span>
                <h2 id="product-reviews-title">Đánh giá sản phẩm</h2>
                <p>Ý kiến từ những khách hàng đã mua sản phẩm này.</p>
            </div>
            <div class="product-reviews__score">
                <strong>{{ number_format((float) ($product->reviews_avg_rating ?? 0), 1) }}</strong>
                <span class="product-review-summary__stars" aria-hidden="true">
                    @for ($star = 1; $star <= 5; $star++)
                        {{ $star <= round((float) ($product->reviews_avg_rating ?? 0)) ? '★' : '☆' }}
                    @endfor
                </span>
                <span>{{ $product->reviews_count }} đánh giá</span>
            </div>
        </div>

        @if (session('review_success'))
            <div class="notice notice--success" role="status">{{ session('review_success') }}</div>
        @endif

        @if ($errors->has('review'))
            <div class="notice notice--error" role="alert">{{ $errors->first('review') }}</div>
        @endif

        @if ($canReview)
            <form class="product-review-form" action="{{ route('products.reviews.store', $product) }}" method="POST">
                @csrf
                <h3>Đánh giá của bạn</h3>
                <fieldset class="product-review-rating">
                    <legend>Chọn số sao <span aria-hidden="true">*</span></legend>
                    <div class="product-review-rating__options">
                        @for ($rating = 5; $rating >= 1; $rating--)
                            <input
                                id="rating-{{ $rating }}"
                                type="radio"
                                name="rating"
                                value="{{ $rating }}"
                                @checked((string) old('rating') === (string) $rating)
                                required
                            >
                            <label for="rating-{{ $rating }}" aria-label="{{ $rating }} sao" title="{{ $rating }} sao">★</label>
                        @endfor
                    </div>
                    @error('rating')
                        <span class="product-review-form__error">{{ $message }}</span>
                    @enderror
                </fieldset>

                <label class="product-review-form__comment" for="review-comment">
                    Nhận xét <span>(không bắt buộc)</span>
                    <textarea
                        id="review-comment"
                        name="comment"
                        rows="4"
                        maxlength="2000"
                        placeholder="Chia sẻ cảm nhận của bạn về sản phẩm..."
                        @error('comment') aria-invalid="true" @enderror
                    >{{ old('comment') }}</textarea>
                    @error('comment')
                        <span class="product-review-form__error">{{ $message }}</span>
                    @enderror
                </label>

                <button class="button button--dark" type="submit">Gửi đánh giá <span aria-hidden="true">→</span></button>
            </form>
        @elseif (auth()->check() && $userReview)
            <div class="product-review-notice" role="status">
                <span aria-hidden="true">✓</span> Bạn đã gửi đánh giá cho sản phẩm này. Cảm ơn bạn!
            </div>
        @elseif (auth()->check())
            <div class="product-review-notice">
                <span aria-hidden="true">♧</span> Chỉ khách hàng đã mua sản phẩm và có đơn hoàn thành mới có thể đánh giá.
            </div>
        @else
            <div class="product-review-notice">
                <span aria-hidden="true">♧</span>
                <a href="{{ route('login') }}">Đăng nhập</a> và hoàn thành đơn hàng để gửi đánh giá.
            </div>
        @endif

        @if ($reviews->isEmpty())
            <div class="product-reviews__empty">
                <span aria-hidden="true">☆</span>
                <p>Chưa có đánh giá nào. Hãy là người đầu tiên chia sẻ cảm nhận!</p>
            </div>
        @else
            <div class="product-review-list">
                @foreach ($reviews as $review)
                    <article class="product-review">
                        <div class="product-review__avatar" aria-hidden="true">
                            {{ Illuminate\Support\Str::of($review->user->name)->substr(0, 1)->upper() }}
                        </div>
                        <div class="product-review__content">
                            <div class="product-review__top">
                                <div>
                                    <strong>{{ $review->user->name }}</strong>
                                    <span class="product-review-summary__stars" aria-label="{{ $review->rating }} trên 5 sao">
                                        @for ($star = 1; $star <= 5; $star++)
                                            <span aria-hidden="true">{{ $star <= $review->rating ? '★' : '☆' }}</span>
                                        @endfor
                                    </span>
                                </div>
                                <time datetime="{{ $review->created_at->toDateString() }}">
                                    {{ $review->created_at->format('d/m/Y') }}
                                </time>
                            </div>
                            @if ($review->comment)
                                <p>{{ $review->comment }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($reviews->hasPages())
                <div class="product-reviews__pagination">
                    {{ $reviews->fragment('product-reviews')->links() }}
                </div>
            @endif
        @endif
    </section>

    @if ($variants->isNotEmpty())
        <script>
            const variants = {{ Illuminate\Support\Js::from($variants) }};
            const colorButtons = [...document.querySelectorAll('.color-option')];
            const sizeButtons = [...document.querySelectorAll('.size-option')];
            const variantInput = document.getElementById('variant-id');
            const quantityInput = document.getElementById('quantity');
            const submitButton = document.getElementById('submit-cart');
            const stockMessage = document.getElementById('stock-message');

            let selectedColor = null;
            let selectedSize = null;

            function refreshSelection() {
                sizeButtons.forEach((button) => {
                    const available = variants.some((variant) =>
                        variant.color === selectedColor &&
                        variant.size === button.dataset.size &&
                        variant.stock > 0
                    );

                    button.disabled = !available;

                    if (!available && selectedSize === button.dataset.size) {
                        selectedSize = null;
                    }

                    const active = selectedSize === button.dataset.size;
                    button.classList.toggle('active', active);
                    button.setAttribute('aria-pressed', String(active));
                });

                const selectedVariant = variants.find((variant) =>
                    variant.color === selectedColor &&
                    variant.size === selectedSize &&
                    variant.stock > 0
                );

                variantInput.value = selectedVariant?.id ?? '';
                quantityInput.disabled = !selectedVariant;
                submitButton.disabled = !selectedVariant;

                if (selectedVariant) {
                    quantityInput.max = selectedVariant.stock;
                    quantityInput.value = 1;
                    stockMessage.textContent = `Còn ${selectedVariant.stock} sản phẩm`;
                } else {
                    quantityInput.removeAttribute('max');
                    stockMessage.textContent = selectedColor
                        ? 'Chọn size còn hàng.'
                        : 'Chọn màu và size để xem tồn kho.';
                }
            }

            colorButtons.forEach((button) => {
                const hasStock = variants.some((variant) =>
                    variant.color === button.dataset.color && variant.stock > 0
                );

                button.disabled = !hasStock;

                button.addEventListener('click', () => {
                    selectedColor = button.dataset.color;
                    selectedSize = null;

                    colorButtons.forEach((item) => {
                        const active = item === button;
                        item.classList.toggle('active', active);
                        item.setAttribute('aria-pressed', String(active));
                    });

                    refreshSelection();
                });
            });

            sizeButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    selectedSize = button.dataset.size;
                    refreshSelection();
                });
            });

            refreshSelection();
        </script>
    @endif

    @if ($galleryImages->count() > 1)
        <script>
            const galleryMainImage = document.querySelector('[data-gallery-main]');
            const galleryThumbnails = [...document.querySelectorAll('[data-gallery-thumbnail]')];

            galleryThumbnails.forEach((thumbnail) => {
                thumbnail.addEventListener('click', () => {
                    galleryMainImage.src = thumbnail.dataset.imageUrl;
                    galleryMainImage.alt = thumbnail.dataset.imageAlt;

                    galleryThumbnails.forEach((item) => {
                        const selected = item === thumbnail;
                        item.setAttribute('aria-pressed', String(selected));
                    });
                });
            });
        </script>
    @endif
@endsection
