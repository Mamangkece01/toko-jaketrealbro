<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('admin.produk.index', compact('products'));
    }

    public function create()
    {
        return view('admin.produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jaket' => 'required',
            'deskripsi'  => 'required',
            'harga'      => 'required|numeric',
            'stok_s'     => 'required|integer|min:0',
            'stok_m'     => 'required|integer|min:0',
            'stok_l'     => 'required|integer|min:0',
            'stok_xl'    => 'required|integer|min:0',
            'image'      => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();
        $data['stok'] = $request->stok_s + $request->stok_m + $request->stok_l + $request->stok_xl;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $nama_file = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $nama_file);
            $data['image'] = $nama_file;
        }

        Product::create($data);
        return redirect()->route('produk.index')->with('success', 'Jaket Berhasil Ditambahkan!');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('produk.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.produk.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jaket' => 'required',
            'harga'      => 'required|numeric',
            'stok_s'     => 'required|integer|min:0',
            'stok_m'     => 'required|integer|min:0',
            'stok_l'     => 'required|integer|min:0',
            'stok_xl'    => 'required|integer|min:0',
            'image'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $product = Product::findOrFail($id);
        $data = $request->all();
        $data['stok'] = $request->stok_s + $request->stok_m + $request->stok_l + $request->stok_xl;

        if ($request->hasFile('image')) {
            if ($product->image && File::exists(public_path('images/' . $product->image))) {
                File::delete(public_path('images/' . $product->image));
            }
            $file = $request->file('image');
            $nama_file = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $nama_file);
            $data['image'] = $nama_file;
        }

        $product->update($data);
        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        if ($product->image && File::exists(public_path('images/' . $product->image))) {
            File::delete(public_path('images/' . $product->image));
        }
        $product->delete();
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus!');
    }

    public function users()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        try {
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ]);
            return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function destroyUser($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus diri sendiri!');
        }
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User dihapus!');
    }

    public function report()
{
    // Ambil semua riwayat transaksi terbaru beserta data user-nya
    $sales = \App\Models\Sale::with('user')->latest()->get();

    // Hitung total pendapatan dari kolom total_harga
    $totalRevenue = $sales->sum('total_harga');

    return view('admin.laporan', compact('sales', 'totalRevenue'));
}
}
