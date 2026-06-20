<?php
// ============================================================
// FILE: app/Models/Category.php
// ============================================================
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model {
    protected $fillable = ['name', 'slug', 'description'];

    protected static function boot() {
        parent::boot();
        static::creating(fn($cat) => $cat->slug = Str::slug($cat->name));
    }

    public function products() {
        return $this->hasMany(Product::class);
    }
}

// ============================================================
// FILE: app/Models/Product.php
// ============================================================
class Product extends Model {
    protected $fillable = ['category_id','name','slug','description','price','stock','image','is_active'];
    protected $casts = ['price' => 'float', 'is_active' => 'boolean'];

    protected static function boot() {
        parent::boot();
        static::creating(fn($p) => $p->slug = Str::slug($p->name));
    }

    public function category()  { return $this->belongsTo(Category::class); }
    public function reviews()   { return $this->hasMany(Review::class); }
    public function wishlists() { return $this->hasMany(Wishlist::class); }
    public function cartItems() { return $this->hasMany(Cart::class); }
    public function orderItems(){ return $this->hasMany(OrderItem::class); }

    public function getImageUrlAttribute() {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}

// ============================================================
// FILE: app/Models/Wishlist.php
// ============================================================
class Wishlist extends Model {
    protected $fillable = ['user_id', 'product_id'];
    public function product() { return $this->belongsTo(Product::class); }
    public function user()    { return $this->belongsTo(User::class); }
}

// ============================================================
// FILE: app/Models/Cart.php
// ============================================================
class Cart extends Model {
    protected $fillable = ['user_id', 'product_id', 'quantity'];
    public function product() { return $this->belongsTo(Product::class); }
}

// ============================================================
// FILE: app/Models/Order.php
// ============================================================
class Order extends Model {
    protected $fillable = ['user_id', 'total_amount', 'status', 'shipping_address'];
    public function user()       { return $this->belongsTo(User::class); }
    public function items()      { return $this->hasMany(OrderItem::class); }
}

// ============================================================
// FILE: app/Models/OrderItem.php
// ============================================================
class OrderItem extends Model {
    protected $fillable = ['order_id', 'product_id', 'quantity', 'price'];
    public function product() { return $this->belongsTo(Product::class); }
}

// ============================================================
// FILE: app/Models/Review.php
// ============================================================
class Review extends Model {
    protected $fillable = ['user_id', 'product_id', 'rating', 'comment'];
    public function user()    { return $this->belongsTo(User::class); }
    public function product() { return $this->belongsTo(Product::class); }
}

// ============================================================
// FILE: app/Models/User.php  (extend default)
// ============================================================
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable {
    use HasApiTokens;
    protected $fillable = ['name', 'email', 'password', 'is_admin'];
    protected $hidden   = ['password', 'remember_token'];
    protected $casts    = ['password' => 'hashed', 'is_admin' => 'boolean'];

    public function orders()    { return $this->hasMany(Order::class); }
    public function wishlist()  { return $this->hasMany(Wishlist::class); }
    public function cart()      { return $this->hasMany(Cart::class); }
    public function reviews()   { return $this->hasMany(Review::class); }
}
