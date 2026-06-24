<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    public function addcategory() {
        return view('admin.addcategory');
    }

    public function postAddCategory(Request $request) {
        $category = new Category();
        $category->Category = $request->category;
        $category->save();
        return redirect()->back()->with('category_messagge','Category added successfully');
    }

    public function viewCategory() {
        $categories = Category::all();
        return view('admin.viewcategory', compact('categories'));
    }

    public function deleteCategory($id) {
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->back()->with('deletecategory_message',' deleted successfully');
    }

    public function updateCategory($id) {
        $category = Category::findOrFail($id);
        return view('admin.updatecategory', compact('category'));
    }

    public function postUpdateCategory(Request $request, $id) {
        $category = Category::findOrFail($id);
        $category->category = $request->category;
        $category->save();
        return redirect()->back()->with('updatecategory_message',' updated successfully'); 
    }

    public function addProduct() {
        $categories = Category::all();
        return view('admin.addproduct', compact('categories'));
    }

    public function postAddProduct(Request $request){
        $product = new Product();
        $product->product_title = $request->product_title;
        $product->product_description = $request->product_description;
        $product->product_quantity = $request->product_quantity;
        $product->product_price = $request->product_price;

        $image = $request->file('product_image');

        if ($image) {
            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $product->product_image = $imagename;
        }

        $product->product_category = $request->product_category;
        
        $product->save();

        if ($image && isset($imagename)) {
            $image->move('products', $imagename);
        }
        
        return redirect()->back()->with('product_message', 'Product added successfully');
    }

    public function viewProduct() {
        $products = Product::paginate(5);
        return view('admin.viewproduct', compact('products'));
    }

    public function deleteProduct($id) {
        $product = Product::findOrFail($id);
        $image_path = public_path('products/'.$product->product_image);
        if (file_exists($image_path)) {
            unlink($image_path);
        }
        $product->delete();
        return redirect()->back()->with('deleteproduct_message',' deleted successfully');
    }

    public function updateProduct($id) {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.updateproduct', compact('product','categories'));
    }

    public function postUpdateProduct(Request $request, $id) {
        $product = Product::findOrFail($id);
        $product->product_title = $request->product_title;
        $product->product_description = $request->product_description;
        $product->product_quantity = $request->product_quantity;
        $product->product_price = $request->product_price;

        $image = $request->file('product_image');

        if ($image) {
            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $product->product_image = $imagename;
        }

        $product->product_category = $request->product_category;
        
        $product->save();

        if ($image && isset($imagename)) {
            $image->move('products', $imagename);
        }
        
        return redirect()->back()->with('updateproduct_message', 'Product updated successfully'); 
    }

    public function searchProduct(Request $request) {
        $searchText = $request->search;
        $products = Product::where('product_title','LIKE','%'.$request->search.'%')
            ->orWhere('product_description','LIKE','%'.$request->search.'%')
            ->orWhere('product_category','LIKE','%'.$request->search.'%')
            ->paginate(5);
        
        return view ('admin.viewproduct', compact('products'));
    }

    public function viewOrders() {
        $allOrders = Order::with(['product', 'user'])->get();

        $orders = $allOrders->groupBy(function($item) {
            return $item->product_id . '-' . $item->user_id . '-' . $item->reciver_address . '-' . $item->reciver_phone . '-' . $item->status;
        })->map(function($group) {
            $firstOrder = $group->first();
            $firstOrder->quantity = $group->count();
            return $firstOrder;
        })->values();

        return view('admin.vieworders', compact('orders'));
    }

   public function changeStatus($id, Request $request)
{
    $mainOrder = Order::find($id);

    if ($mainOrder) {
        Order::where('user_id', $mainOrder->user_id)
             ->where('reciver_address', $mainOrder->reciver_address)
             ->where('reciver_phone', $mainOrder->reciver_phone)
             ->update([
                 'status' => $request->status
             ]);
    }

    return redirect()->back()->with('success', 'Status seluruh paket berhasil diperbarui!');
}

   public function downloadPDF($id) {
        // 1. Ambil data order utama berdasarkan ID tombol yang diklik
        $mainOrder = Order::findOrFail($id);
        
        // 2. Ambil SEMUA order milik user ini tanpa membatasi statusnya
        // agar produk berstatus 'Pending' & 'Delivered' tetap bisa masuk ke satu nota paket yang sama
        $allUserOrders = Order::with('product')
            ->where('user_id', $mainOrder->user_id)
            ->get();

        // 3. Filter berdasarkan kesamaan alamat dan nomor telepon secara aman (abaikan spasi/huruf besar-kecil)
        $filteredOrders = $allUserOrders->filter(function($item) use ($mainOrder) {
            return strtolower(trim($item->reciver_address)) === strtolower(trim($mainOrder->reciver_address)) &&
                   trim($item->reciver_phone) === trim($mainOrder->reciver_phone);
        });

        // 4. Group produk agar tidak double dan hitung kuantitasnya menggunakan fallback kolom yang aman
        $ordersInInvoice = $filteredOrders->groupBy('product_id')->map(function($group) {
            $firstItem = $group->first();
            
            // Cek sum dari kolom 'qty', jika 0 coba kolom 'quantity', jika masih 0 gunakan count baris
            $totalQty = $group->sum('qty');
            if ($totalQty == 0) {
                $totalQty = $group->sum('quantity');
            }
            if ($totalQty == 0) {
                $totalQty = $group->count();
            }
            
            // Set hasilnya ke properti 'quantity' karena file invoice.blade.php kamu memanggil $item->quantity
            $firstItem->quantity = $totalQty;
            return $firstItem;
        })->values();

        // 5. Hitung ulang Grand Total berdasarkan kuantitas asli produk
        $grandTotal = 0;
        foreach($ordersInInvoice as $item) {
            if($item->product) {
                $grandTotal += ($item->product->product_price * $item->quantity);
            }
        }

        $order = $mainOrder;

        // 6. Cetak ke PDF via View Blade
        $pdf = Pdf::loadView('admin.invoice', compact('order', 'mainOrder', 'ordersInInvoice', 'grandTotal'));
        
        return $pdf->download('Nota_Paket_'.$mainOrder->user->name.'_'.$mainOrder->id.'.pdf');
    }
}