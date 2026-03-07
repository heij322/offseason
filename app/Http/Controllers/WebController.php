<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    public function addProduct(Request $request){
        if (!auth()->check() || auth()->user()->role_id !== 2) {
            abort(403);
        }
        $image = $request->file('image')->store('products', 'public');
        DB::table('catalog')->insert([
            'name' => $request->name,
            'cost' => $request->cost,
            'category_id' => $request->category_id,
            'image' => 'storage/' . $image,
        ]);
        return redirect()->route('admin')->with('success', 'Товар добавлен!');
    }

    public function deleteProduct($id){
        if (!auth()->check() || auth()->user()->role_id !== 2) {
            abort(403);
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

    public function updateProduct(Request $request, $id){
        if (!auth()->check() || auth()->user()->role_id !== 2) {
            abort(403);
        }
        $data = [
            'name' => $request->name,
            'cost' => $request->cost,
            'category_id' => $request->category_id,
        ];
        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('products', 'public');
            $data['image'] = 'storage/' . $image;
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
        $cart = session()->get('cart', []);
        $products = [];
        $total = 0;
        
        foreach ($cart as $id => $item) {
            $product = DB::table('catalog')->where('id_products', $id)->first();
            if ($product) {
                $product->quantity = $item['quantity'];
                $product->subtotal = $product->cost * $item['quantity'];
                $total += $product->subtotal;
                $products[] = $product;
            }
        }
        
        return view('cart', compact('products', 'total'));
    }

    public function addToCart($id)
    {
    // Проверка авторизации
    if (!auth()->check()) {
        return redirect()->route('login')->with('error', 'Для добавления в корзину необходимо авторизоваться!');
    }

    $cart = session()->get('cart', []);
    
    if (isset($cart[$id])) {
        $cart[$id]['quantity']++;
    } else {
        $product = DB::table('catalog')->where('id_products', $id)->first();
        $cart[$id] = [
            'name' => $product->name,
            'cost' => $product->cost,
            'image' => $product->image,
            'quantity' => 1
        ];
    }
    
    session()->put('cart', $cart);
    return redirect()->back()->with('success', 'Товар добавлен в корзину!');
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);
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
    $cart = session()->get('cart', []);
    
    if (empty($cart)) {
        return redirect()->route('cart')->with('error', 'Корзина пуста!');
    }
    
    $products = [];
    $total = 0;
    
    foreach ($cart as $id => $item) {
        $product = DB::table('catalog')->where('id_products', $id)->first();
        if ($product) {
            $product->quantity = $item['quantity'];
            $product->subtotal = $product->cost * $item['quantity'];
            $total += $product->subtotal;
            $products[] = $product;
        }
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
    
    $cart = session()->get('cart', []);
    
    if (empty($cart)) {
        return redirect()->route('cart')->with('error', 'Корзина пуста!');
    }
    
    $total = 0;
    $orderProducts = [];
    
    foreach ($cart as $id => $item) {
        $product = DB::table('catalog')->where('id_products', $id)->first();
        if ($product) {
            $subtotal = $product->cost * $item['quantity'];
            $total += $subtotal;
            $orderProducts[] = [
                'name' => $product->name,
                'quantity' => $item['quantity'],
                'price' => $product->cost,
            ];
        }
    }
    
    // Создание заказа
    $orderId = DB::table('orders')->insertGetId([
        'user_id' => auth()->id(),
        'customer_name' => $request->customer_name,
        'customer_email' => $request->customer_email,
        'customer_phone' => $request->customer_phone,
        'customer_address' => $request->customer_address,
        'total_amount' => $total,
        'status' => 'pending',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    
    // Создание товаров заказа
    foreach ($orderProducts as $item) {
        DB::table('order_items')->insert([
            'order_id' => $orderId,
            'product_name' => $item['name'],
            'quantity' => $item['quantity'],
            'price' => $item['price'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
    
    // Чистка корзины
    session()->forget('cart');
    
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
}
