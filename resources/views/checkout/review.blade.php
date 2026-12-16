@extends('layouts.app')

@section('title', 'Xem lại đơn hàng')

@section('content')
    <section class="checkout-page">
        <div class="checkout-heading">
            <div>
                <span class="eyebrow">Bước 3 trên 3</span>
                <h1>Xem lại đơn hàng</h1>
                <p>Kiểm tra sản phẩm, thông tin giao hàng và thanh toán trước khi đặt.</p>
            </div>
            <a class="cart-continue" href="{{ route('checkout.create') }}">
                <span aria-hidden="true">←</span> Chỉnh sửa thông tin
            </a>
        </div>

        <ol class="checkout-progress" aria-label="Các bước đặt hàng">
            <li class="checkout-progress__step is-complete">
                <span aria-hidden="true">✓</span>
                <span>Giỏ hàng</span>
            </li>
            <li class="checkout-progress__line is-complete" aria-hidden="true"></li>
            <li class="checkout-progress__step is-complete">
                <span aria-hidden="true">✓</span>
                <span>Giao hàng</span>
            </li>
            <li class="checkout-progress__line is-complete" aria-hidden="true"></li>
            <li class="checkout-progress__step is-current" aria-current="step">
                <span aria-hidden="true">3</span>
                <span>Xác nhận</span>
            </li>
        </ol>

        @error('cart')
            <div class="notice notice--error checkout-error" role="alert">
                <strong>Giỏ hàng cần được kiểm tra</strong>
                <span>{{ $message }}</span>
                <a href="{{ route('cart.index') }}">Quay lại giỏ hàng</a>
            </div>
        @enderror

        <div class="checkout-layout">
            <div class="checkout-form">
                <section class="checkout-card" aria-labelledby="review-recipient-title">
                    <div class="checkout-card__heading">
                        <span class="checkout-card__number" aria-hidden="true">01</span>
                        <div>
                            <span class="eyebrow">Thông tin giao hàng</span>
                            <h2 id="review-recipient-title">Người nhận</h2>
                        </div>
                    </div>

                    <div class="checkout-fields">
                        <div class="checkout-field">
                            <label>Họ và tên</label>
                            <strong>{{ $checkoutDetails['receiver_name'] }}</strong>
                        </div>
                        <div class="checkout-field">
                            <label>Số điện thoại</label>
                            <strong>{{ $checkoutDetails['phone'] }}</strong>
                        </div>
                        <div class="checkout-field checkout-field--full">
                            <label>Địa chỉ</label>
                            <strong>{{ $checkoutDetails['address'] }}, {{ $checkoutDetails['ward'] }}, {{ $checkoutDetails['province'] }}</strong>
                        </div>
                        <div class="checkout-field checkout-field--full">
                            <label>Ghi chú giao hàng</label>
                            <strong>{{ ($checkoutDetails['shipping_note'] ?? '') ?: 'Không có' }}</strong>
                        </div>
                    </div>
                </section>

                <section class="checkout-card" aria-labelledby="review-payment-title">
                    <div class="checkout-card__heading">
                        <span class="checkout-card__number" aria-hidden="true">02</span>
                        <div>
                            <span class="eyebrow">Phương thức thanh toán</span>
                            <h2 id="review-payment-title">Thanh toán</h2>
                        </div>
                    </div>
                    <div class="checkout-fields">
                        <div class="checkout-field checkout-field--full">
                            <label>Phương thức đã chọn</label>
                            <strong>
                                {{ $checkoutDetails['payment_method'] === 'bank_transfer' ? 'Chuyển khoản ngân hàng' : 'Thanh toán khi nhận hàng' }}
                            </strong>
                        </div>
                    </div>
                </section>

                <a class="checkout-edit-cart" href="{{ route('checkout.create') }}">
                    Quay lại chỉnh sửa thông tin <span aria-hidden="true">↗</span>
                </a>

                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf
                    <button class="button button--dark checkout-submit" type="submit">
                        Xác nhận đặt hàng <span aria-hidden="true">→</span>
                    </button>
                </form>
            </div>

            <aside class="checkout-summary" aria-labelledby="checkout-summary-title">
                <div class="checkout-summary__heading">
                    <div>
                        <span class="eyebrow">Kiểm tra lần cuối</span>
                        <h2 id="checkout-summary-title">Sản phẩm</h2>
                    </div>
                    <span>{{ count($cart) }} sản phẩm</span>
                </div>

                <div class="checkout-items">
                    @foreach ($cart as $item)
                        <article class="checkout-item">
                            <div class="checkout-item__image">
                                @if ($item['image'])
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('r2')->url($item['image']) }}"
                                        alt="{{ $item['name'] }}"
                                        loading="lazy"
                                    >
                                @else
                                    <span aria-hidden="true">SL</span>
                                @endif
                                <span class="checkout-item__quantity">{{ $item['quantity'] }}</span>
                            </div>
                            <div class="checkout-item__details">
                                <h3>{{ $item['name'] }}</h3>
                                <span>{{ $item['color'] }} <span aria-hidden="true">·</span> {{ $item['size'] }}</span>
                                <strong>{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}đ</strong>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="checkout-totals">
                    <div class="checkout-totals__row">
                        <span>Tạm tính</span>
                        <strong>{{ number_format($total, 0, ',', '.') }}đ</strong>
                    </div>
                    <div class="checkout-totals__row">
                        <span>Phí giao hàng</span>
                        <strong>{{ $shippingFee > 0 ? number_format($shippingFee, 0, ',', '.') . 'đ' : 'Miễn phí' }}</strong>
                    </div>
                    <div class="checkout-totals__row checkout-totals__row--grand">
                        <span>Tổng thanh toán</span>
                        <strong>{{ number_format($grandTotal, 0, ',', '.') }}đ</strong>
                    </div>
                </div>

                <p class="checkout-summary__footnote">
                    <span aria-hidden="true">⌂</span>
                    Thời gian giao dự kiến: {{ config('shop.shipping.delivery_times.hanoi') }} {{ config('shop.shipping.delivery_times.other') }}
                </p>
            </aside>
        </div>
    </section>
@endsection
