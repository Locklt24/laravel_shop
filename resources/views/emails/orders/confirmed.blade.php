<x-mail::message>
# Xác nhận đơn hàng thành công 🎉

Xin chào **{{ $order->receiver_name }}**,

Cảm ơn bạn đã mua sắm tại **{{ $shopName }}**! Đơn hàng của bạn đã được tiếp nhận và đang được xử lý.

---

## Thông tin đơn hàng

| Thông tin | Chi tiết |
|-----------|----------|
| **Mã đơn hàng** | #{{ $order->code }} |
| **Ngày đặt** | {{ $order->created_at->format('d/m/Y H:i') }} |
| **Địa chỉ giao hàng** | {{ $order->address }} |
| **Số điện thoại** | {{ $order->phone }} |
| **Phương thức thanh toán** | {{ $order->payment_method === 'cod' ? 'Thanh toán khi nhận hàng (COD)' : 'Chuyển khoản ngân hàng' }} |

---

## Sản phẩm đã đặt

| Sản phẩm | Màu | Size | Số lượng | Đơn giá | Thành tiền |
|----------|-----|------|----------|---------|------------|
@foreach ($items as $item)
| {{ $item->product_name }} | {{ $item->color ?? '—' }} | {{ $item->size ?? '—' }} | {{ $item->quantity }} | {{ number_format($item->price, 0, ',', '.') }}đ | {{ number_format($item->subtotal, 0, ',', '.') }}đ |
@endforeach

---

**Phí vận chuyển:** {{ $order->shipping_fee > 0 ? number_format($order->shipping_fee, 0, ',', '.') . 'đ' : 'Miễn phí' }}

**Tổng cộng: {{ number_format($order->total_amount, 0, ',', '.') }}đ**

---

@if ($order->payment_method === 'bank_transfer')
## Thông tin chuyển khoản

Vui lòng chuyển khoản theo thông tin dưới đây trong vòng **24 giờ** để đơn hàng được xử lý:

| | |
|---|---|
| **Ngân hàng** | {{ $bankTransfer['bank'] }} |
| **Chủ tài khoản** | {{ $bankTransfer['account_name'] }} |
| **Số tài khoản** | {{ $bankTransfer['account_number'] }} |
| **Nội dung CK** | {{ $order->code }} |

> ⚠️ Vui lòng ghi đúng nội dung chuyển khoản là **{{ $order->code }}** để chúng tôi xác nhận nhanh nhất.

---
@endif

<x-mail::button :url="route('orders.show', $order)">
Xem chi tiết đơn hàng
</x-mail::button>

Nếu bạn có bất kỳ câu hỏi nào, hãy liên hệ với chúng tôi:

- 📞 Hotline: **{{ $shopContact['phone'] }}**
- 📍 Địa chỉ: {{ $shopContact['address'] }}

Trân trọng,<br>
**{{ $shopName }}**
</x-mail::message>
