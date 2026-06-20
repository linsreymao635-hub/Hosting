<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, Product, Category, Wishlist, Cart, Order, OrderItem, Review};

// ============================================================
// AuthController.php
// ============================================================
class AuthController extends Controller
{
    public function register(Request $request) {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);
        $user  = User::create($data);
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json(['user' => $user, 'token' => $token], 201);
    }

    public function login(Request $request) {
        $request->validate(['email' => 'required|email', 'password' => 'required']);
        if (!Auth::attempt($request->only('email', 'password')))
            return response()->json(['message' => 'Invalid credentials'], 401);
        $user  = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json(['user' => $user, 'token' => $token]);
    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out']);
    }

    public function profile(Request $request) {
        return response()->json($request->user());
    }

    public function updateProfile(Request $request) {
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $request->user()->id,
        ]);
        $request->user()->update($data);
        return response()->json($request->user());
    }

    public function changePassword(Request $request) {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:6|confirmed',
        ]);
        if (!Hash::check($request->current_password, $request->user()->password))
            return response()->json(['message' => 'Wrong current password'], 400);
        $request->user()->update(['password' => $request->password]);
        return response()->json(['message' => 'Password changed']);
    }
}

// ============================================================
// ProductController.php  (Public API)
// ============================================================
class ProductController extends Controller
{
    public function index(Request $request) {
        $q = Product::with('category')->where('is_active', true);
        if ($request->category_id) $q->where('category_id', $request->category_id);
        if ($request->search)      $q->where('name', 'like', '%' . $request->search . '%');
        if ($request->min_price)   $q->where('price', '>=', $request->min_price);
        if ($request->max_price)   $q->where('price', '<=', $request->max_price);
        return response()->json($q->paginate(12));
    }

    public function show($id) {
        $product = Product::with(['category', 'reviews.user'])->findOrFail($id);
        $product->image_url = $product->image ? asset('storage/' . $product->image) : null;
        return response()->json($product);
    }

    public function categories() {
        return response()->json(Category::withCount('products')->get());
    }
}

// ============================================================
// WishlistController.php
// ============================================================
class WishlistController extends Controller
{
    public function index(Request $request) {
        $items = $request->user()->wishlist()->with('product.category')->get();
        return response()->json($items);
    }

    public function store(Request $request) {
        $request->validate(['product_id' => 'required|exists:products,id']);
        $item = Wishlist::firstOrCreate([
            'user_id'    => $request->user()->id,
            'product_id' => $request->product_id,
        ]);
        return response()->json($item, 201);
    }

    public function destroy(Request $request, $productId) {
        Wishlist::where('user_id', $request->user()->id)
                ->where('product_id', $productId)->delete();
        return response()->json(['message' => 'Removed from wishlist']);
    }
}

// ============================================================
// CartController.php
// ============================================================
class CartController extends Controller
{
    public function index(Request $request) {
        $items = $request->user()->cart()->with('product')->get();
        $total = $items->sum(fn($i) => $i->product->price * $i->quantity);
        return response()->json(['items' => $items, 'total' => $total]);
    }

    public function store(Request $request) {
        $request->validate(['product_id' => 'required|exists:products,id', 'quantity' => 'integer|min:1']);
        $cart = Cart::updateOrCreate(
            ['user_id' => $request->user()->id, 'product_id' => $request->product_id],
            ['quantity' => \DB::raw('quantity + ' . ($request->quantity ?? 1))]
        );
        return response()->json($cart, 201);
    }

    public function update(Request $request, $id) {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $item = Cart::where('user_id', $request->user()->id)->findOrFail($id);
        $item->update(['quantity' => $request->quantity]);
        return response()->json($item);
    }

    public function destroy(Request $request, $id) {
        Cart::where('user_id', $request->user()->id)->where('id', $id)->delete();
        return response()->json(['message' => 'Removed from cart']);
    }
}

// ============================================================
// OrderController.php
// ============================================================
class OrderController extends Controller
{
    public function index(Request $request) {
        $orders = $request->user()->orders()->with('items.product')->latest()->get();
        return response()->json($orders);
    }

    public function show(Request $request, $id) {
        $order = Order::where('user_id', $request->user()->id)
                      ->with('items.product')->findOrFail($id);
        return response()->json($order);
    }

    public function checkout(Request $request) {
        $request->validate(['shipping_address' => 'required|string']);
        $cartItems = $request->user()->cart()->with('product')->get();
        if ($cartItems->isEmpty())
            return response()->json(['message' => 'Cart is empty'], 400);

        $total = $cartItems->sum(fn($i) => $i->product->price * $i->quantity);
        $order = Order::create([
            'user_id'          => $request->user()->id,
            'total_amount'     => $total,
            'shipping_address' => $request->shipping_address,
        ]);
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'price'      => $item->product->price,
            ]);
            $item->product->decrement('stock', $item->quantity);
        }
        $request->user()->cart()->delete();
        return response()->json($order->load('items.product'), 201);
    }
}

// ============================================================
// ReviewController.php
// ============================================================
class ReviewController extends Controller
{
    public function store(Request $request, $productId) {
        $request->validate(['rating' => 'required|integer|min:1|max:5', 'comment' => 'nullable|string']);
        $review = Review::updateOrCreate(
            ['user_id' => $request->user()->id, 'product_id' => $productId],
            ['rating' => $request->rating, 'comment' => $request->comment]
        );
        return response()->json($review->load('user'), 201);
    }

    public function index($productId) {
        $reviews = Review::where('product_id', $productId)->with('user')->latest()->get();
        return response()->json($reviews);
    }
}
