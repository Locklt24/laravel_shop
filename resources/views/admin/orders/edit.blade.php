@extends('layouts.app')

@section('title', 'Chi tiết đơn hàng')

@section('content')
    @php
        $statusLabels = [
            'pending' => 'Chờ xác nhận',
            'shipping' => 'Đang giao',
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy',
        ];
        $statusClass = match ($order->status) {
            'pending' => 'pending',
            'shipping' => 'shipping',
            'completed' => 'completed',
            'cancelled' => 'cancelled',
            default => 'pending',
        };
        $paymentMethodLabels = [
            'cod' => 'Thanh toán khi nhận hàng',
            'bank_transfer' => 'Chuyển khoản ngân hàng',
        ];
        $paymentStatusLabels = [
            'pending' => 'Chưa thanh toán',
            'paid' => 'Đã thanh toán',
            'refunded' => 'Đã hoàn tiền',
        ];
    @endphp

    <section class="order-detail-page">
        <a class="order-detail-back" href="{{ route('admin.orders.index') }}">
            <span aria-hidden="true">←</span> Quay lại danh sách
        </a>

        <header class="order-detail-heading">
            <div>
                <span class="eyebrow">Quản lý đơn hàng</span>
                <h1>Chi tiết đơn hàng</h1>
                <p>
                    Mã đơn <strong>{{ $order->code }}</strong>
                    <span aria-hidden="true">·</span>
                    Đặt lúc {{ $order->created_at->format('d/m/Y H:i') }}
                </p>
            </div>
            <span class="order-status order-status--{{ $statusClass }}">
                <span aria-hidden="true"></span>
                {{ $statusLabels[$order->status] ?? $order->status }}
            </span>
        </header>

        @include('partials.admin-nav')

        @if ($errors->has('status'))
            <div class="notice notice--error" role="alert">{{ $errors->first('status') }}</div>
        @endif
        @if ($errors->has('payment_status'))
            <div class="notice notice--error" role="alert">{{ $errors->first('payment_status') }}</div>
        @endif

        <div class="order-detail-layout">
            <div class="order-detail-main">
                <section class="order-detail-card" aria-labelledby="admin-order-items-title">
                    <div class="order-detail-card__heading">
                        <div>
                            <span class="eyebrow">Đơn hàng {{ $order->code }}</span>
                            <h2 id="admin-order-items-title">Sản phẩm trong đơn</h2>
                        </div>
                        <span>{{ $order->items->count() }} sản phẩm</span>
                    </div>

                    @forelse ($order->items as $item)
                        <article class="order-line">
                            <div class="order-line__image" aria-hidden="true">SL</div>
                            <div class="order-line__details">
                                <h3>{{ $item->product_name }}</h3>
                                @if ($item->color || $item->size)
                                    <p>
                                        @if ($item->color && $item->size)
                                            Màu {{ $item->color }} / Size {{ $item->size }}
                                        @else
                                            {{ $item->color ?? $item->size }}
                                        @endif
                                    </p>
                                @endif
                                <span>{{ number_format($item->price, 0, ',', '.') }}đ × {{ $item->quantity }}</span>
                            </div>
                            <strong class="order-line__subtotal">
                                {{ number_format($item->subtotal, 0, ',', '.') }}đ
                            </strong>
                        </article>
                    @empty
                        <p>Đơn hàng chưa có thông tin sản phẩm.</p>
                    @endforelse

                    <div class="order-total">
                        <span>Tạm tính</span>
                        <strong>{{ number_format($itemsSubtotal, 0, ',', '.') }}đ</strong>
                    </div>
                    <div class="order-total">
                        <span>Phí giao hàng</span>
                        <strong>{{ number_format($order->shipping_fee, 0, ',', '.') }}đ</strong>
                    </div>
                    <div class="order-total">
                        <span>Tổng thanh toán</span>
                        <strong>{{ number_format($order->total_amount, 0, ',', '.') }}đ</strong>
                    </div>
                </section>
            </div>

            <aside class="order-recipient" aria-labelledby="admin-order-recipient-title">
                <span class="eyebrow">Khách hàng</span>
                <h2 id="admin-order-recipient-title">Thông tin xác nhận</h2>

                <div class="order-recipient__person">
                    <span class="order-recipient__icon" aria-hidden="true">01</span>
                    <div>
                        <span>Tài khoản đặt hàng</span>
                        <strong>{{ $order->user?->name ?? 'Không có thông tin' }}</strong>
                        <strong>{{ $order->user?->email ?? 'Không có email' }}</strong>
                    </div>
                </div>

                <div class="order-recipient__person">
                    <span class="order-recipient__icon order-recipient__icon--sage" aria-hidden="true">02</span>
                    <div>
                        <span>Người nhận</span>
                        <strong>{{ $order->receiver_name }}</strong>
                    </div>
                </div>

                <div class="order-recipient__person">
                    <span class="order-recipient__icon order-recipient__icon--dark" aria-hidden="true">03</span>
                    <div>
                        <span>Số điện thoại</span>
                        <strong>{{ $order->phone }}</strong>
                    </div>
                </div>

                <div class="order-recipient__person">
                    <span class="order-recipient__icon" aria-hidden="true">04</span>
                    <div>
                        <span>Địa chỉ giao hàng</span>
                        <strong>{{ $order->address }}</strong>
                    </div>
                </div>

                <div class="order-recipient__person">
                    <span class="order-recipient__icon order-recipient__icon--sage" aria-hidden="true">05</span>
                    <div>
                        <span>Ghi chú giao hàng</span>
                        <strong>{{ $order->shipping_note ?: 'Không có ghi chú' }}</strong>
                    </div>
                </div>

                <div class="order-recipient__person">
                    <span class="order-recipient__icon order-recipient__icon--dark" aria-hidden="true">06</span>
                    <div>
                        <span>Thanh toán</span>
                        <strong>{{ $paymentMethodLabels[$order->payment_method] ?? $order->payment_method }}</strong>
                        <strong>{{ $paymentStatusLabels[$order->payment_status] ?? $order->payment_status }}</strong>
                    </div>
                </div>
            </aside>
        </div>

        <div class="account-details">
            <p>
                Trạng thái hiện tại:
                <strong>{{ $statusLabels[$order->status] ?? $order->status }}</strong>
            </p>

            @if (count($allowedTransitions) > 0)
                @php
                    $nextStatusLabels = [
                        'shipping' => 'Đang giao',
                        'completed' => 'Hoàn thành',
                        'cancelled' => 'Đã hủy',
                    ];
                @endphp

                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <label class="d-block mb-2" for="status">Chuyển sang trạng thái</label>
                    <select class="form-select mb-3" id="status" name="status" required>
                        @foreach ($allowedTransitions as $status)
                            <option value="{{ $status }}" @selected(old('status', $allowedTransitions[0]) === $status)>
                                {{ $nextStatusLabels[$status] }}
                            </option>
                        @endforeach
                    </select>

                    <label class="d-block mb-2" for="payment_status">Trạng thái thanh toán</label>
                    <select class="form-select mb-3" id="payment_status" name="payment_status">
                        <option value="pending" @selected(old('payment_status', $order->payment_status) === 'pending')>Chưa thanh toán</option>
                        <option value="paid" @selected(old('payment_status', $order->payment_status) === 'paid')>Đã thanh toán</option>
                        <option value="refunded" @selected(old('payment_status', $order->payment_status) === 'refunded')>Đã hoàn tiền</option>
                    </select>

                    <button class="button button--dark" type="submit">Lưu trạng thái đơn hàng</button>
                </form>
            @else
                <p class="account-details__note">
                    Đơn hàng đã ở trạng thái cuối cùng và không thể thay đổi thêm.
                </p>
            @endif
        </div>
    </section>
@endsection
