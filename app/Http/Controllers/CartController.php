<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    private function cart(Request $req): array
    {
        return $req->session()->get('cart', []); // ['productId' => qty]
    }

    private function put(Request $req, array $cart): void
    {
        $req->session()->put('cart', $cart);
    }

    public function show(Request $req)
    {
        $cart = $this->cart($req);

        $items = Product::whereIn('id', array_keys($cart))->get()
            ->map(function ($p) use ($cart) {
                $qty = $cart[$p->id];
                return [
                    'product'  => $p,
                    'qty'      => $qty,
                    'subtotal' => $p->price * $qty,
                ];
            });

        $total = $items->sum('subtotal');

        return view('cart.show', compact('items', 'total'));
    }

    public function add(Request $req, Product $product)
    {
        $cart = $this->cart($req);
        $cart[$product->id] = ($cart[$product->id] ?? 0) + 1;
        $this->put($req, $cart);

        return back()->with('success', "{$product->name} added to cart");
    }

    public function update(Request $req, Product $product)
    {
        $qty = max(0, (int) $req->input('qty', 1));
        $cart = $this->cart($req);

        if ($qty === 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = $qty;
        }

        $this->put($req, $cart);
        return back()->with('success', "Cart updated");
    }

    public function remove(Request $req, Product $product)
    {
        $cart = $this->cart($req);
        unset($cart[$product->id]);
        $this->put($req, $cart);

        return back()->with('success', "{$product->name} removed");
    }

    public function clear(Request $req)
    {
        $req->session()->forget('cart');
        return back()->with('success', "Cart cleared");
    }
}
