<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmed;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(): View|RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Giỏ hàng đang trống.');
        }

        $total = collect($cart)->sum(function (array $item): float {
            return $item['price'] * $item['quantity'];
        });
        $shippingFee = $this->shippingFee($total);
        $grandTotal = $total + $shippingFee;
        $checkoutDetails = $this->currentCheckoutReview()['details'] ?? [];

        return view('checkout.create', compact('cart', 'checkoutDetails', 'total', 'shippingFee', 'grandTotal'));
    }

    public function review(Request $request): RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Giỏ hàng đang trống.');
        }

        $provinces = array_column(
            json_decode(
                file_get_contents(public_path('data/vietnam-provinces.json')),
                true,
                flags: JSON_THROW_ON_ERROR
            ),
            'name'
        );

        $data = $request->validate([
            'receiver_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:160',
            'province' => ['required', 'string', 'max:100', Rule::in($provinces)],
            'ward' => 'required|string|max:50',
            'shipping_note' => 'nullable|string|max:500',
            'payment_method' => 'required|in:cod,bank_transfer',
        ], [
            'address.required' => 'Vui lòng nhập số nhà và tên đường.',
            'address.max' => 'Địa chỉ không được vượt quá 160 ký tự.',
            'province.in' => 'Vui lòng chọn tỉnh/thành phố theo danh sách hiện hành.',
        ]);

        $summary = $this->refreshCartForReview($cart);

        session([
            'cart' => $summary['cart'],
            'checkout_review' => [
                'user_id' => $request->user()->id,
                'details' => $data,
                'subtotal' => $summary['total'],
            ],
        ]);

        return redirect()->route('checkout.review');
    }

    public function showReview(): View|RedirectResponse
    {
        $checkoutReview = $this->currentCheckoutReview();

        if ($checkoutReview === null) {
            return redirect()
                ->route('checkout.create')
                ->with('error', 'Nhập thông tin giao hàng để xem lại đơn hàng.');
        }

        $cart = session('cart', []);

        if (empty($cart)) {
            session()->forget('checkout_review');

            return redirect()
                ->route('cart.index')
                ->with('error', 'Giỏ hàng đang trống.');
        }

        $summary = $this->refreshCartForReview($cart);
        $cart = $summary['cart'];
        $total = $summary['total'];
        $shippingFee = $this->shippingFee($total);
        $grandTotal = $total + $shippingFee;
        $checkoutReview['subtotal'] = $total;
        $checkoutDetails = $checkoutReview['details'];

        session([
            'cart' => $cart,
            'checkout_review' => $checkoutReview,
        ]);

        return view('checkout.review', compact('cart', 'checkoutDetails', 'total', 'shippingFee', 'grandTotal'));
    }

    public function store(Request $request): RedirectResponse
    {
        $checkoutReview = $this->currentCheckoutReview();

        if ($checkoutReview === null || ! is_numeric($checkoutReview['subtotal'] ?? null)) {
            return redirect()
                ->route('checkout.create')
                ->with('error', 'Vui lòng nhập lại thông tin giao hàng trước khi xác nhận.');
        }

        $data = $checkoutReview['details'];
        $reviewedSubtotal = (float) $checkoutReview['subtotal'];
        $cart = session('cart', []);

        if (empty($cart)) {
            session()->forget('checkout_review');

            return redirect()
                ->route('cart.index')
                ->with('error', 'Giỏ hàng đang trống.');
        }

        $order = DB::transaction(function () use ($cart, $data, $request, $reviewedSubtotal): Order {
            $total = 0;

            $variantIds = array_keys($cart);
            sort($variantIds, SORT_NUMERIC);
            $variants = ProductVariant::with('product')
                ->whereKey($variantIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $quantities = [];

            foreach ($variantIds as $variantId) {
                $item = $cart[$variantId];
                $requestedQuantity = $item['quantity'] ?? null;
                $quantity = $this->validQuantity($requestedQuantity);
                $variant = $variants->get($variantId);

                if (! $variant || ! $variant->product || $quantity === null || $quantity > $variant->stock) {
                    throw ValidationException::withMessages([
                        'cart' => 'Một sản phẩm trong giỏ đã hết hàng hoặc không còn hợp lệ.',
                    ]);
                }

                $reviewedPrice = $item['price'] ?? null;

                if (! is_numeric($reviewedPrice) || round((float) $reviewedPrice, 2) !== round((float) $variant->product->price, 2)) {
                    throw ValidationException::withMessages([
                        'cart' => 'Giá sản phẩm đã thay đổi. Vui lòng kiểm tra lại đơn hàng trước khi xác nhận.',
                    ]);
                }

                $quantities[$variantId] = $quantity;
                $total += $variant->product->price * $quantity;
            }

            if (round((float) $total, 2) !== round($reviewedSubtotal, 2)) {
                throw ValidationException::withMessages([
                    'cart' => 'Giá sản phẩm đã thay đổi. Vui lòng kiểm tra lại đơn hàng trước khi xác nhận.',
                ]);
            }

            $shippingFee = $this->shippingFee($total);

            $order = Order::create([
                'user_id' => $request->user()->id,
                'code' => 'DH-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4)),
                'receiver_name' => $data['receiver_name'],
                'phone' => $data['phone'],
                'address' => collect([$data['address'], $data['ward'], $data['province']])->filter()->join(', '),
                'province' => $data['province'],
                'ward' => $data['ward'],
                'shipping_note' => $data['shipping_note'] ?? null,
                'total_amount' => $total + $shippingFee,
                'status' => 'pending',
                'payment_method' => $data['payment_method'],
                'payment_status' => 'pending',
                'shipping_fee' => $shippingFee,
            ]);

            foreach ($variantIds as $variantId) {
                $variant = $variants[$variantId];
                $quantity = $quantities[$variantId];
                $price = $variant->product->price;

                $order->items()->create([
                    'product_id' => $variant->product_id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $variant->product->name,
                    'color' => $variant->color,
                    'size' => $variant->size,
                    'price' => $price,
                    'quantity' => $quantity,
                    'subtotal' => $price * $quantity,
                ]);

                $variant->decrement('stock', $quantity);
            }

            return $order;
        });

        session()->forget(['cart', 'checkout_review']);

        Mail::to($request->user()->email)->queue(new OrderConfirmed($order->load('items')));

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Đặt hàng thành công!');
    }

    /**
     * @return array{cart: array<int|string, array<string, mixed>>, total: float}
     */
    private function refreshCartForReview(array $cart): array
    {
        $variantIds = array_keys($cart);
        $variants = ProductVariant::with('product')
            ->whereKey($variantIds)
            ->get()
            ->keyBy('id');
        $total = 0.0;

        foreach ($cart as $variantId => $item) {
            if (! is_array($item)) {
                throw ValidationException::withMessages([
                    'cart' => 'Một sản phẩm trong giỏ đã hết hàng hoặc không còn hợp lệ.',
                ]);
            }

            $quantity = $this->validQuantity($item['quantity'] ?? null);

            if ($quantity === null) {
                throw ValidationException::withMessages([
                    'cart' => 'Một sản phẩm trong giỏ đã hết hàng hoặc không còn hợp lệ.',
                ]);
            }

            $variant = $variants->get($variantId);

            if ($variant?->product) {
                $item = [
                    ...$item,
                    'id' => $variant->id,
                    'name' => $variant->product->name,
                    'color' => $variant->color,
                    'size' => $variant->size,
                    'price' => $variant->product->price,
                    'image' => $variant->product->image,
                ];
            }

            if (! isset($item['price']) || ! is_numeric($item['price'])) {
                throw ValidationException::withMessages([
                    'cart' => 'Một sản phẩm trong giỏ đã hết hàng hoặc không còn hợp lệ.',
                ]);
            }

            $item['quantity'] = $quantity;
            $cart[$variantId] = $item;
            $total += (float) $item['price'] * $quantity;
        }

        return [
            'cart' => $cart,
            'total' => $total,
        ];
    }

    private function validQuantity(mixed $quantity): ?int
    {
        if (! is_int($quantity) && ! is_string($quantity)) {
            return null;
        }

        $validatedQuantity = filter_var($quantity, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        return $validatedQuantity === false ? null : $validatedQuantity;
    }

    /**
     * @return array{user_id: int, details: array<string, mixed>, subtotal: mixed}|null
     */
    private function currentCheckoutReview(): ?array
    {
        $checkoutReview = session('checkout_review');

        if (
            ! is_array($checkoutReview)
            || ($checkoutReview['user_id'] ?? null) !== auth()->id()
            || ! is_array($checkoutReview['details'] ?? null)
        ) {
            return null;
        }

        return $checkoutReview;
    }

    private function shippingFee(float $subtotal): int
    {
        return $subtotal >= (int) config('shop.shipping.free_threshold')
            ? 0
            : (int) config('shop.shipping.fee');
    }
}
