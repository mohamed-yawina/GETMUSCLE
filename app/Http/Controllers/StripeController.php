<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\Order;

class StripeController extends Controller
{
    public function checkout(Request $request)
    {
        \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

        $cart = session()->get('cart');

        $lineItems = [];

        foreach ($cart as $id => $item) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'mad',
                    'product_data' => [
                        'name' => $item['name'],
                    ],
                    'unit_amount' => $item['price'] * 100,
                ],
                'quantity' => $item['quantity'],
            ];
        }

        $checkout_session = Session::create([
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => route('checkout.success'),
            'cancel_url' => route('checkout.cancel'),
        ]);

        // dd($checkout_session->url);

        return redirect($checkout_session->url);

    }

    public function success()
    {
        $user = auth()->user();
        $name = $user->name;
        $phone = $user->phone;
        $address = $user->address;
        $email = $user->email;
        $cart = session()->get('cart');

        if ($cart) {
            foreach ($cart as $item) {
                $order = new Order();
            $order->product_name = $item['name'];
            $order->price = $item['price'];
            $order->quantity = $item['quantity'];
            $order->name = $name;
            $order->phone = $phone;
            $order->address = $address;
            $order->status = 'not delivered';
            $order->etat='payed';
            $order->email = $email;
            $order->save();
            }
        }
    
        session()->forget('cart');
    
        return redirect('/emailP');
    }

    public function cancel()
    {
        return view('user.cancel');
    }
}
