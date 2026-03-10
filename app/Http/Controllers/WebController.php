<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class WebController extends Controller
{
    public function index()
    {
        $array = DB::table('catalog')->limit(4)->get();
        return view('home', compact('array'));
    }

    public function cart($id) {
        $cart = DB::table('catalog')->where('id_products','=', $id)->first();
        return view('cart', compact('cart'));
    }

    public function admin(){
        if (!auth()->check() || auth()->user()->role_id !== 2) {
            abort(403, 'Доступ запрещен');
        }
        $products = DB::table('catalog')->get();
        $categories = DB::table('category')->get();
        return view('admin', compact('products', 'categories'));
    }

    public function addCategory(Request $request){
        if (!auth()->check() || auth()->user()->role_id !== 2) {
            abort(403);
        }
        DB::table('category')->insert(['name'=>$request->nameCategory]);
        return redirect()->back()->with('messageAddCategory','Категория добавлена');
    }

    public function dellCategory(Request $request){
        if (!auth()->check() || auth()->user()->role_id !== 2) {
            abort(403);
        }
        DB::table('category')->where('category_id','=',$request->category_id)->delete();
        return redirect()->back()->with('messageDellCategory','Категория удалена');
    }

    // ДОБАВЛЕНИЕ ТОВАРА
    public function addProduct(Request $request){
        if (!auth()->check() || auth()->user()->role_id !== 2) {
            abort(403);
        }

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            
            $imageName = time() . '_' . $image->getClientOriginalName();
            
            $destinationPath = public_path('img');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
            
            $image->move($destinationPath, $imageName);
            
            $imagePath = 'img/' . $imageName;
        } else {
            $imagePath = 'img/default.jpg';
        }

        DB::table('catalog')->insert([
            'name' => $request->name,
            'cost' => $request->cost,
            'category_id' => $request->category_id,
            'sizes' => $request->sizes ?? null,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin')->with('success', 'Товар добавлен!');
    }

    public function deleteProduct($id){
        if (!auth()->check() || auth()->user()->role_id !== 2) {
            abort(403);
        }
        
        $product = DB::table('catalog')->where('id_products', $id)->first();
        if ($product && $product->image && $product->image != 'img/default.jpg') {
            $imagePath = public_path($product->image);
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }
        
        DB::table('catalog')->where('id_products', $id)->delete();
        return redirect()->route('admin')->with('success', 'Товар удален!');
    }

    public function editProduct($id){
        if (!auth()->check() || auth()->user()->role_id !== 2) {
            abort(403);
        }
        $product = DB::table('catalog')->where('id_products', $id)->first();
        $categories = DB::table('category')->get();
        return view('admin.edit-product', compact('product', 'categories'));
    }

    // ОБНОВЛЕНИЕ ТОВАРА
    public function updateProduct(Request $request, $id){
        if (!auth()->check() || auth()->user()->role_id !== 2) {
            abort(403);
        }

        $data = [
            'name' => $request->name,
            'cost' => $request->cost,
            'category_id' => $request->category_id,
            'sizes' => $request->sizes ?? null,
        ];

        if ($request->hasFile('image')) {
            $oldProduct = DB::table('catalog')->where('id_products', $id)->first();
            
            if ($oldProduct && $oldProduct->image && $oldProduct->image != 'img/default.jpg') {
                $oldImagePath = public_path($oldProduct->image);
                if (File::exists($oldImagePath)) {
                    File::delete($oldImagePath);
                }
            }
            
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $destinationPath = public_path('img');
            
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
            
            $image->move($destinationPath, $imageName);
            $data['image'] = 'img/' . $imageName;
        }

        DB::table('catalog')->where('id_products', $id)->update($data);
        return redirect()->route('admin')->with('success', 'Товар обновлен!');
    }

    public function catalog(Request $request){
        $query = DB::table('catalog');
        
        if($request->filled('category_id') && $request->category_id != 'all') {
            $query->where('category_id', $request->category_id);
        }
        
        if($request->filled('filtr')) {
            if($request->filtr == 'nameFiltr') {
                $query->orderBy('name');
            } else {
                $query->orderBy('cost');
            }
        }
        
        $array = $query->get();
        $categories = DB::table('category')->get();
        return view('catalog', compact('array', 'categories'));
    }

    // КОРЗИНА
    public function showCart()
    {
        $userId = auth()->id();
        
        $cartItems = DB::table('cart')
            ->join('catalog', 'cart.product_id', '=', 'catalog.id_products')
            ->where('cart.user_id', $userId)
            ->select('cart.*', 'catalog.name', 'catalog.cost', 'catalog.image', 'catalog.id_products')
            ->get();
        
        $products = [];
        $total = 0;
        
        foreach ($cartItems as $item) {
            $item->subtotal = $item->cost * $item->quantity;
            $total += $item->subtotal;
            $products[] = $item;
        }
        
        return view('cart', compact('products', 'total'));
    }

    public function addToCart(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Для добавления в корзину необходимо авторизоваться!');
        }

        $size = $request->input('size');
        
        $cartItem = DB::table('cart')
            ->where('user_id', auth()->id())
            ->where('product_id', $id)
            ->where('size', $size)
            ->first();
        
        if ($cartItem) {
            DB::table('cart')
                ->where('id', $cartItem->id)
                ->update(['quantity' => $cartItem->quantity + 1]);
        } else {
            DB::table('cart')->insert([
                'user_id' => auth()->id(),
                'product_id' => $id,
                'size' => $size,
                'quantity' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Товар добавлен в корзину!');
    }

    public function removeFromCart($id)
    {
        DB::table('cart')
            ->where('user_id', auth()->id())
            ->where('product_id', $id)
            ->delete();
        
        return redirect()->back()->with('success', 'Товар удален!');
    }

    // ПРОФИЛЬ
    public function profile()
    {
        return view('profile');
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);
        
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();
        
        return redirect()->back()->with('success', 'Профиль обновлен!');
    }

    public function updatePassword(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);
        
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->with('error', 'Неверный текущий пароль!');
        }
        
        $user->password = Hash::make($request->password);
        $user->save();
        
        return redirect()->back()->with('success', 'Пароль изменен!');
    }

    // ОФОРМЛЕНИЕ ЗАКАЗА
    public function checkout()
    {
        $userId = auth()->id();
        
        $cartItems = DB::table('cart')
            ->join('catalog', 'cart.product_id', '=', 'catalog.id_products')
            ->where('cart.user_id', $userId)
            ->select('cart.*', 'catalog.name', 'catalog.cost', 'catalog.image', 'catalog.id_products')
            ->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Корзина пуста!');
        }
        
        $products = [];
        $total = 0;
        
        foreach ($cartItems as $item) {
            $item->subtotal = $item->cost * $item->quantity;
            $total += $item->subtotal;
            $products[] = $item;
        }
        
        return view('checkout', compact('products', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string',
            'customer_address' => 'required|string',
        ]);
        
        $userId = auth()->id();
        
        $cartItems = DB::table('cart')
            ->join('catalog', 'cart.product_id', '=', 'catalog.id_products')
            ->where('cart.user_id', $userId)
            ->select('cart.*', 'catalog.name', 'catalog.cost')
            ->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Корзина пуста!');
        }
        
        $total = 0;
        $orderProducts = [];
        
        foreach ($cartItems as $item) {
            $subtotal = $item->cost * $item->quantity;
            $total += $subtotal;
            $orderProducts[] = [
                'name' => $item->name,
                'quantity' => $item->quantity,
                'price' => $item->cost,
                'size' => $item->size,
            ];
        }
        
        $orderId = DB::table('orders')->insertGetId([
            'user_id' => $userId,
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'total_amount' => $total,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        foreach ($orderProducts as $item) {
            DB::table('order_items')->insert([
                'order_id' => $orderId,
                'product_name' => $item['name'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'size' => $item['size'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        DB::table('cart')->where('user_id', $userId)->delete();
        
        return redirect()->route('orders')->with('success', 'Заказ оформлен! Номер заказа: #' . $orderId);
    }

    public function myOrders()
    {
        $orders = DB::table('orders')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();
        
        foreach ($orders as $order) {
            $order->items = DB::table('order_items')
                ->where('order_id', $order->id)
                ->get();
        }
        
        return view('orders', compact('orders'));
    }

    // СТРАНИЦА ТОВАРА 
    public function product($id)
    {
        $product = DB::table('catalog')->where('id_products', $id)->first();
        
        if (!$product) {
            abort(404);
        }
        
        $related = DB::table('catalog')
            ->where('category_id', $product->category_id)
            ->where('id_products', '!=', $id)
            ->limit(4)
            ->get();
        
        return view('product', compact('product', 'related'));
    }
}