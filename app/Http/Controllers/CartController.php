<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    protected function cart()
    {
        return session()->get('cart', []);
    }

    public function index()
    {
        $cart = $this->cart();
        $items = [];
        $total = 0;
        foreach ($cart as $bookId => $qty) {
            $book = Book::find($bookId);
            if (!$book) continue;
            $items[] = ['book'=>$book,'qty'=>$qty];
            $total += $book->price * $qty;
        }
        return view('cart.index', compact('items','total'));
    }

    public function add(Book $book)
    {
        $cart = session()->get('cart', []);
        $cart[$book->id] = ($cart[$book->id] ?? 0) + 1;
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Buku ditambahkan ke keranjang');
    }

    public function remove(Book $book)
    {
        $cart = session()->get('cart', []);
        unset($cart[$book->id]);
        session()->put('cart', $cart);
        return redirect()->back();
    }

    public function checkout(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login?redirect=/cart')->with('info', 'Login dulu biar pesananmu tersimpan ke akun kamu.');
        }

        $data = $request->validate([
            'payment_method' => 'required|in:qris,transfer,tunai',
        ]);

        $cart = $this->cart();
        if (empty($cart)) return redirect('/cart')->with('error','Keranjang kosong');

        $total = 0;
        foreach ($cart as $bookId => $qty) {
            $book = Book::find($bookId);
            if (!$book) continue;
            $total += $book->price * $qty;
        }

        $user = Auth::user();
        $order = Order::create([
            'user_id' => $user->id,
            'total' => $total,
            'payment_method' => $data['payment_method'],
            'status' => 'pending',
        ]);

        foreach ($cart as $bookId => $qty) {
            $book = Book::find($bookId);
            if (!$book) continue;
            OrderItem::create(['order_id'=>$order->id,'book_id'=>$book->id,'quantity'=>$qty,'price'=>$book->price]);
        }

        session()->forget('cart');
        return redirect('/orders')->with('success','Order berhasil dibuat. Cek statusnya di halaman pesanan kamu.');
    }
}
