<?php

namespace App\Http\Controllers;

use App\Events\OrderCreated;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index(CartService $cartService): View
    {
        $cart = $cartService->getCart()->load('items.product');

        return view('checkout.index', compact('cart'));
    }

    public function store(Request $request, CartService $cartService): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:255'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'coupon_code' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $order = DB::transaction(function () use ($cartService, $validated): Order {
            $cart = $cartService->getCart()->load('items.product');

            if ($cart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => __('Your cart is empty. Add a few favorites before checking out.'),
                ]);
            }

            $order = new Order;
            $order->code = 'OR-'.Str::upper(Str::random(9));
            $order->full_name = $validated['full_name'];
            $order->phone_number = $validated['phone_number'];
            $order->email = $validated['email'];
            $order->shipping_address = $validated['shipping_address'];
            $order->coupon_code = $validated['coupon_code'] ?? null;
            $order->notes = $validated['notes'] ?? null;

            $cart->order()->save($order);

            return $order;
        });

        OrderCreated::dispatch($order);

        return redirect()->to(URL::signedRoute('orders.complete', ['order' => $order->id]));
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($request->hasValidSignature(), 401);

        $order->load('cart.items.product');

        return view('checkout.show', compact('order'));
    }
}
