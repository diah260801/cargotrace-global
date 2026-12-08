<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartWebController extends Controller
{
    private function getCart(): Cart
    {
        abort_unless(Auth::user()?->isCustomer(), 403, 'Hanya akun Customer yang dapat menggunakan keranjang pemesanan.');
        return Cart::firstOrCreate(['user_id' => Auth::id()]);
    }

    public function index(): View
    {
        $cart = $this->getCart()->load('items.product.category');
        $subtotal = $cart->items->sum(fn ($item) => ($item->product?->price ?? 0) * $item->quantity);

        return view('cart.index', compact('cart', 'subtotal'));
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        if (! $product->is_active || $product->stock < 1) {
            return back()->withErrors(['cart' => 'Produk tidak tersedia atau stok habis.']);
        }

        $cart = $this->getCart();
        $item = $cart->items()->where('product_id', $product->id)->first();
        $newQty = ($item?->quantity ?? 0) + (int) $validated['quantity'];

        if ($newQty > $product->stock) {
            return back()->withErrors(['cart' => "Stok tidak mencukupi. Tersedia {$product->stock} {$product->unit}."]);
        }

        if ($item) {
            $item->update(['quantity' => $newQty]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $newQty,
            ]);
        }

        return redirect()->route('cart.index')->with('success', "{$product->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->cart->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        if ($validated['quantity'] > $cartItem->product->stock) {
            return back()->withErrors(['cart' => "Stok {$cartItem->product->name} hanya tersisa {$cartItem->product->stock} {$cartItem->product->unit}."]);
        }

        $cartItem->update(['quantity' => $validated['quantity']]);

        return back()->with('success', 'Jumlah keranjang diperbarui.');
    }

    public function remove(CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->cart->user_id === Auth::id(), 403);
        $cartItem->delete();

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}
