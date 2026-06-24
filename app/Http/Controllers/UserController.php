<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <- perbaikan namespace Auth
use App\Models\Product;
use App\Models\ProductCart;
use App\Models\Order;

class UserController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            if (Auth::user() && Auth::user()->user_type == 'user') {
                return view('dashboard');
            } else if (Auth::user()->user_type == 'admin') {
                return view('admin.dashboard');
            }
        }
    }
    public function home(){
        if (Auth::check()) {
                $count = Productcart::where('user_id', Auth::id())->count();}
                else {
                    $count = '';
                }
        $products = Product::latest()->take(5)->get();
        return view('index', compact('products','count'));
    }
     public function productDetails($id) {
        if (Auth::check()) {
                $count = Productcart::where('user_id', Auth::id())->count();}
                else {
                    $count = '';
                }
      $product=Product::findOrFail($id);
      return view('product_details',compact('product','count'));
    }
    public function allProducts() {
        if (Auth::check()) {
                $count = Productcart::where('user_id', Auth::id())->count();}
                else {
                    $count = '';
                }
      $products=Product::all();
      return view('allproducts',compact('products','count'));
    }
    public function addToCart($id) {
    $product=Product::findOrFail($id);
      $product_cart=new ProductCart();
      $product_cart->user_id=Auth::id();
      $product_cart->product_id=$id;
      $product_cart->save();
      return redirect()->back()->with('cart_message','Product added to cart successfully');
    }

    public function cartProduct()
{
    if (Auth::check()) {

        $count = ProductCart::where('user_id', Auth::id())->count();

        $cart = ProductCart::with('product')
            ->selectRaw('product_id, user_id, COUNT(*) as quantity')
            ->where('user_id', Auth::id())
            ->groupBy('product_id', 'user_id')
            ->get();

        $total = 0;

        foreach ($cart as $cart_product) {

            $total += $cart_product->product->product_price * $cart_product->quantity;
        }

    } else {

        $count = '';
        $cart = [];
        $total = 0;
    }

    return view('viewcartproduct', compact('cart', 'count', 'total'));
}

    public function removeCartProduct($id)
{
    ProductCart::where('user_id', Auth::id())
        ->where('product_id', $id)
        ->delete();

    return redirect()->back()
        ->with('cart_message', 'Product removed from cart successfully');
}
public function updateCartProduct(Request $request, $id)
{
    $request->validate([
        'quantity' => 'required|integer|min:1'
    ]);

    $quantityBaru = $request->quantity;

    // 1. Hitung jumlah produk ini sekarang di keranjang user
    $quantitySekarang = ProductCart::where('user_id', Auth::id())
        ->where('product_id', $id)
        ->count();

    // 2. Jika user menaikkan kuantitas, tambahkan baris baru sesuai selisihnya
    if ($quantityBaru > $quantitySekarang) {
        $selisih = $quantityBaru - $quantitySekarang;
        for ($i = 0; $i < $selisih; $i++) {
            $product_cart = new ProductCart();
            $product_cart->user_id = Auth::id();
            $product_cart->product_id = $id;
            $product_cart->save();
        }
    } 
    // 3. Jika user menurunkan kuantitas, hapus data sesuai selisihnya
    elseif ($quantityBaru < $quantitySekarang) {
        $selisih = $quantitySekarang - $quantityBaru;
        
        ProductCart::where('user_id', Auth::id())
            ->where('product_id', $id)
            ->take($selisih)
            ->delete();
    }

    return redirect()->back()->with('cart_message', 'Quantity berhasil diperbarui!');
}
    public function cartProductTotal()
    {
    $cart_product = ProductCart ::where('user_id', Auth::id())->get();

    return view('user.cart', compact('cart_product'));
    }

   public function confrimOrder(Request $request) {
    $cart_products_id = ProductCart::where('user_id', Auth::id())->get();

    $addres = $request->reciver_address;
    $phone = $request->reciver_phone;

    foreach($cart_products_id as $cart_product){

        $order = new Order();
        $order->reciver_address = $addres;
        $order->reciver_phone = $phone;
        $order->user_id = Auth::id();
        $order->product_id = $cart_product->product_id;
        $order->save();

        // =============================================================
        // KODE BARU: Mengurangi kolom product_quantity sebanyak 1
        // =============================================================
        Product::where('id', $cart_product->product_id)->decrement('product_quantity', 1);
    }
    
    // Perulangan untuk menghapus item di keranjang setelah checkout
    $cart = ProductCart::where('user_id', Auth::id())->get();
    foreach($cart as $cart) {
        $cart_id = ProductCart::findOrFail($cart->id);
        $cart_id->delete();
    }
    
    return redirect()->back()->with('confrim_order','Order confirmed successfully');
}
   

    public function myOrders()
{
    $orders = Order::with('product')
        ->selectRaw('
            product_id,
            user_id,
            reciver_address,
            reciver_phone,
            status,
            COUNT(*) as quantity
        ')
        ->where('user_id', Auth::id())
        ->groupBy(
            'product_id',
            'user_id',
            'reciver_address',
            'reciver_phone',
            'status'
        )
        ->get();

    return view('viewmyorders', compact('orders'));
}
    
}