<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // 1. Menampilkan Halaman Keranjang
    public function index()
    {
        $cart = session()->get('cart', []);

        $cartItems = collect($cart)->map(function ($item, $key) {
            return (object) [
                'id' => $key,
                'quantity' => $item['quantity'],
                'size' => $item['size'],
                'product' => (object) [
                    'nama_jaket' => $item['name'],
                    'harga' => $item['price']
                ]
            ];
        });

        $total = $cartItems->sum(function ($item) {
            return $item->product->harga * $item->quantity;
        });

        return view('cart.index', compact('cartItems', 'total'));
    }

    // 2. Menambah Produk ke Keranjang
    public function addToCart(Request $request, $productId)
    {
        $request->validate(['size' => 'required']);
        $product = Product::findOrFail($productId);
        $cart = session()->get('cart', []);
        $cartKey = $productId . '_' . $request->size;

        if(isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity']++;
        } else {
            $cart[$cartKey] = [
                "id" => $product->id,
                "name" => $product->nama_jaket,
                "quantity" => 1,
                "price" => $product->harga,
                "size" => $request->size
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambah!');
    }

    // 3. Menghapus Produk dari Keranjang
    public function destroy($id)
    {
        $cart = session()->get('cart', []);
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Produk dihapus!');
    }

    // 4. Proses Checkout (Logika Pengurangan Stok & Redirect ke QRIS)
    public function checkout(Request $request)
    {
        $request->validate([
            'payment_method' => 'required'
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) return redirect()->back();

        foreach ($cart as $item) {
            if (isset($item['id'])) {
                $product = \App\Models\Product::find($item['id']);
                if ($product) {
                    $stokField = 'stok_' . strtolower($item['size']);
                    if ($product->$stokField >= $item['quantity']) {

                        // Potong Stok
                        $product->$stokField -= $item['quantity'];
                        $product->save();

                        // Simpan Laporan Penjualan
                        \App\Models\Sale::create([
                            'user_id' => auth()->id(),
                            'nama_produk' => $item['name'],
                            'ukuran' => $item['size'],
                            'jumlah' => $item['quantity'],
                            'total_harga' => $item['price'] * $item['quantity'],
                            'payment_method' => $request->payment_method,
                        ]);
                    }
                }
            }
        }

        $method = $request->payment_method;
        session()->forget('cart');

        // INI KUNCINYA: Mengarahkan ke halaman QRIS
        return redirect()->route('payment.instruction', ['method' => $method]);
    }

    // 5. Fungsi untuk Menampilkan Halaman Barcode QRIS
    public function paymentInstruction($method)
    {
        return view('cart.payment_instruction', compact('method'));
    }
}
