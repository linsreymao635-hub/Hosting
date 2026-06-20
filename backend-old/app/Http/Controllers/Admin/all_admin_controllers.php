<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{Category, Product, Order, User};
use Illuminate\Support\Str;

// ============================================================
// AdminAuthController.php
// ============================================================
class AdminAuthController extends Controller
{
    public function showLogin() { return view('admin.login'); }

    public function login(Request $request) {
        $creds = $request->validate(['email' => 'required|email', 'password' => 'required']);
        if (Auth::attempt($creds) && Auth::user()->is_admin) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }
        Auth::logout();
        return back()->withErrors(['email' => 'Invalid admin credentials.']);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        return redirect()->route('admin.login');
    }
}

// ============================================================
// DashboardController.php
// ============================================================
class DashboardController extends Controller
{
    public function index() {
        return view('admin.dashboard', [
            'totalProducts'  => Product::count(),
            'totalOrders'    => Order::count(),
            'totalUsers'     => User::where('is_admin', false)->count(),
            'totalRevenue'   => Order::where('status', 'completed')->sum('total_amount'),
            'recentOrders'   => Order::with('user')->latest()->take(5)->get(),
        ]);
    }
}

// ============================================================
// CategoryController.php (Admin)
// ============================================================
class CategoryController extends Controller
{
    public function index()             { return view('admin.categories.index', ['categories' => Category::withCount('products')->get()]); }
    public function create()            { return view('admin.categories.create'); }
    public function store(Request $r)   {
        $r->validate(['name' => 'required|unique:categories', 'description' => 'nullable']);
        Category::create($r->only('name','description'));
        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }
    public function edit(Category $cat) { return view('admin.categories.edit', compact('cat')); }
    public function update(Request $r, Category $cat) {
        $r->validate(['name' => 'required|unique:categories,name,'.$cat->id]);
        $cat->update($r->only('name','description'));
        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }
    public function destroy(Category $cat) { $cat->delete(); return back()->with('success', 'Deleted.'); }
}

// ============================================================
// ProductController.php (Admin)
// ============================================================
class ProductController extends Controller
{
    public function index()    { return view('admin.products.index', ['products' => Product::with('category')->latest()->paginate(15)]); }
    public function create()   { return view('admin.products.create', ['categories' => Category::all()]); }

    public function store(Request $r) {
        $data = $r->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string',
            'description' => 'nullable',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|max:2048',
        ]);
        if ($r->hasFile('image')) $data['image'] = $r->file('image')->store('products', 'public');
        $data['slug'] = Str::slug($data['name']);
        Product::create($data);
        return redirect()->route('admin.products.index')->with('success', 'Product created.');
    }

    public function edit(Product $product) { return view('admin.products.edit', ['product' => $product, 'categories' => Category::all()]); }

    public function update(Request $r, Product $product) {
        $data = $r->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string',
            'description' => 'nullable',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|max:2048',
            'is_active'   => 'boolean',
        ]);
        if ($r->hasFile('image')) {
            if ($product->image) \Storage::disk('public')->delete($product->image);
            $data['image'] = $r->file('image')->store('products', 'public');
        }
        $product->update($data);
        return redirect()->route('admin.products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product) {
        if ($product->image) \Storage::disk('public')->delete($product->image);
        $product->delete();
        return back()->with('success', 'Product deleted.');
    }
}

// ============================================================
// OrderController.php (Admin)
// ============================================================
class OrderController extends Controller
{
    public function index()             { return view('admin.orders.index', ['orders' => Order::with('user')->latest()->paginate(20)]); }
    public function show(Order $order)  { return view('admin.orders.show', ['order' => $order->load('items.product', 'user')]); }
    public function updateStatus(Request $r, Order $order) {
        $r->validate(['status' => 'required|in:pending,processing,completed,cancelled']);
        $order->update(['status' => $r->status]);
        return back()->with('success', 'Order status updated.');
    }
}
