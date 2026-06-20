{{-- ============================================================ --}}
{{-- FILE: resources/views/admin/layout.blade.php --}}
{{-- ============================================================ --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin Panel - E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar { width:250px; min-height:100vh; background:#1a1a2e; }
        .sidebar a { color:#adb5bd; text-decoration:none; }
        .sidebar a:hover, .sidebar a.active { color:#fff; background:rgba(255,255,255,.1); }
        body { background:#f8f9fa; }
    </style>
</head>
<body>
<div class="d-flex">
    <div class="sidebar p-3">
        <h5 class="text-white mb-4"><i class="bi bi-shop"></i> Admin Panel</h5>
        <nav class="nav flex-column gap-1">
            <a href="{{ route('admin.dashboard') }}" class="nav-link rounded px-3 py-2"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
            <a href="{{ route('admin.categories.index') }}" class="nav-link rounded px-3 py-2"><i class="bi bi-tags me-2"></i>Categories</a>
            <a href="{{ route('admin.products.index') }}" class="nav-link rounded px-3 py-2"><i class="bi bi-box me-2"></i>Products</a>
            <a href="{{ route('admin.orders.index') }}" class="nav-link rounded px-3 py-2"><i class="bi bi-receipt me-2"></i>Orders</a>
            <form method="POST" action="{{ route('admin.logout') }}" class="mt-4">
                @csrf <button class="btn btn-outline-danger btn-sm w-100"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
            </form>
        </nav>
    </div>
    <div class="flex-grow-1 p-4">
        @if(session('success'))<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
        @yield('content')
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


{{-- ============================================================ --}}
{{-- FILE: resources/views/admin/login.blade.php --}}
{{-- ============================================================ --}}
<!DOCTYPE html>
<html><head><title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="bg-dark d-flex align-items-center justify-content-center" style="min-height:100vh">
<div class="card shadow p-4" style="width:380px">
    <h4 class="text-center mb-4"><i class="bi bi-shield-lock"></i> Admin Login</h4>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('admin.login') }}">
        @csrf
        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
        <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
        <button class="btn btn-primary w-100">Login</button>
    </form>
</div>
</body></html>


{{-- ============================================================ --}}
{{-- FILE: resources/views/admin/dashboard.blade.php --}}
{{-- ============================================================ --}}
@extends('admin.layout')
@section('content')
<h2 class="mb-4">Dashboard</h2>
<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="card border-0 shadow-sm bg-primary text-white"><div class="card-body"><h6>Total Products</h6><h2>{{ $totalProducts }}</h2></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm bg-success text-white"><div class="card-body"><h6>Total Orders</h6><h2>{{ $totalOrders }}</h2></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm bg-warning text-white"><div class="card-body"><h6>Total Users</h6><h2>{{ $totalUsers }}</h2></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm bg-info text-white"><div class="card-body"><h6>Revenue</h6><h2>${{ number_format($totalRevenue,2) }}</h2></div></div></div>
</div>
<div class="card shadow-sm"><div class="card-header"><h5 class="mb-0">Recent Orders</h5></div>
<div class="card-body"><table class="table"><thead><tr><th>#</th><th>User</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
<tbody>@foreach($recentOrders as $order)<tr><td>{{ $order->id }}</td><td>{{ $order->user->name }}</td>
<td>${{ $order->total_amount }}</td><td><span class="badge bg-{{ $order->status==='completed'?'success':($order->status==='pending'?'warning':'secondary') }}">{{ $order->status }}</span></td>
<td>{{ $order->created_at->format('d M Y') }}</td></tr>@endforeach</tbody></table></div></div>
@endsection


{{-- ============================================================ --}}
{{-- FILE: resources/views/admin/categories/index.blade.php --}}
{{-- ============================================================ --}}
@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Categories</h2>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class="bi bi-plus"></i> Add Category</a>
</div>
<div class="card shadow-sm"><div class="card-body">
<table class="table table-hover"><thead><tr><th>#</th><th>Name</th><th>Products</th><th>Created</th><th>Actions</th></tr></thead>
<tbody>@foreach($categories as $cat)<tr><td>{{ $cat->id }}</td><td>{{ $cat->name }}</td><td>{{ $cat->products_count }}</td>
<td>{{ $cat->created_at->format('d M Y') }}</td><td>
<a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
<form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" class="d-inline" onsubmit="return confirm('Delete?')">
@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button></form>
</td></tr>@endforeach</tbody></table></div></div>
@endsection


{{-- ============================================================ --}}
{{-- FILE: resources/views/admin/categories/create.blade.php --}}
{{-- ============================================================ --}}
@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between mb-4"><h2>Add Category</h2><a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Back</a></div>
<div class="card shadow-sm p-4" style="max-width:500px">
<form method="POST" action="{{ route('admin.categories.store') }}">@csrf
<div class="mb-3"><label>Name *</label><input type="text" name="name" class="form-control @error('name') is-invalid @enderror" required><div class="invalid-feedback">@error('name'){{ $message }}@enderror</div></div>
<div class="mb-3"><label>Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
<button class="btn btn-primary">Create Category</button>
</form></div>
@endsection


{{-- ============================================================ --}}
{{-- FILE: resources/views/admin/categories/edit.blade.php --}}
{{-- ============================================================ --}}
@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between mb-4"><h2>Edit Category</h2><a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Back</a></div>
<div class="card shadow-sm p-4" style="max-width:500px">
<form method="POST" action="{{ route('admin.categories.update', $cat) }}">@csrf @method('PUT')
<div class="mb-3"><label>Name *</label><input type="text" name="name" value="{{ $cat->name }}" class="form-control" required></div>
<div class="mb-3"><label>Description</label><textarea name="description" class="form-control" rows="3">{{ $cat->description }}</textarea></div>
<button class="btn btn-warning">Update Category</button>
</form></div>
@endsection


{{-- ============================================================ --}}
{{-- FILE: resources/views/admin/products/index.blade.php --}}
{{-- ============================================================ --}}
@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Products</h2>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="bi bi-plus"></i> Add Product</a>
</div>
<div class="card shadow-sm"><div class="card-body">
<table class="table table-hover"><thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>@foreach($products as $p)<tr>
<td>@if($p->image)<img src="{{ asset('storage/'.$p->image) }}" width="50" height="50" style="object-fit:cover;border-radius:4px">@else<span class="text-muted">No img</span>@endif</td>
<td>{{ $p->name }}</td><td>{{ $p->category->name }}</td><td>${{ $p->price }}</td><td>{{ $p->stock }}</td>
<td><span class="badge bg-{{ $p->is_active?'success':'secondary' }}">{{ $p->is_active?'Active':'Inactive' }}</span></td>
<td><a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
<form method="POST" action="{{ route('admin.products.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Delete?')">
@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button></form></td>
</tr>@endforeach</tbody></table>
{{ $products->links() }}
</div></div>
@endsection


{{-- ============================================================ --}}
{{-- FILE: resources/views/admin/products/create.blade.php --}}
{{-- ============================================================ --}}
@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between mb-4"><h2>Add Product</h2><a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back</a></div>
<div class="card shadow-sm p-4" style="max-width:600px">
<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">@csrf
<div class="mb-3"><label>Category *</label><select name="category_id" class="form-select" required><option value="">Select Category</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
<div class="mb-3"><label>Name *</label><input type="text" name="name" class="form-control" required></div>
<div class="mb-3"><label>Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
<div class="row"><div class="col"><div class="mb-3"><label>Price *</label><input type="number" name="price" step="0.01" class="form-control" required></div></div>
<div class="col"><div class="mb-3"><label>Stock *</label><input type="number" name="stock" class="form-control" required></div></div></div>
<div class="mb-3"><label>Image</label><input type="file" name="image" class="form-control" accept="image/*"></div>
<button class="btn btn-primary">Create Product</button>
</form></div>
@endsection


{{-- ============================================================ --}}
{{-- FILE: resources/views/admin/products/edit.blade.php --}}
{{-- ============================================================ --}}
@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between mb-4"><h2>Edit Product</h2><a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back</a></div>
<div class="card shadow-sm p-4" style="max-width:600px">
<form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">@csrf @method('PUT')
<div class="mb-3"><label>Category</label><select name="category_id" class="form-select">@foreach($categories as $c)<option value="{{ $c->id }}" {{ $product->category_id==$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach</select></div>
<div class="mb-3"><label>Name</label><input type="text" name="name" value="{{ $product->name }}" class="form-control"></div>
<div class="mb-3"><label>Description</label><textarea name="description" class="form-control" rows="3">{{ $product->description }}</textarea></div>
<div class="row"><div class="col"><div class="mb-3"><label>Price</label><input type="number" name="price" value="{{ $product->price }}" step="0.01" class="form-control"></div></div>
<div class="col"><div class="mb-3"><label>Stock</label><input type="number" name="stock" value="{{ $product->stock }}" class="form-control"></div></div></div>
@if($product->image)<div class="mb-3"><img src="{{ asset('storage/'.$product->image) }}" height="80" class="rounded"><p class="text-muted small mt-1">Current image</p></div>@endif
<div class="mb-3"><label>New Image</label><input type="file" name="image" class="form-control" accept="image/*"></div>
<div class="mb-3 form-check"><input type="checkbox" name="is_active" value="1" class="form-check-input" {{ $product->is_active?'checked':'' }}><label class="form-check-label">Active</label></div>
<button class="btn btn-warning">Update Product</button>
</form></div>
@endsection


{{-- ============================================================ --}}
{{-- FILE: resources/views/admin/orders/index.blade.php --}}
{{-- ============================================================ --}}
@extends('admin.layout')
@section('content')
<h2 class="mb-4">Orders</h2>
<div class="card shadow-sm"><div class="card-body">
<table class="table table-hover"><thead><tr><th>#</th><th>User</th><th>Total</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
<tbody>@foreach($orders as $o)<tr><td>{{ $o->id }}</td><td>{{ $o->user->name }}<br><small class="text-muted">{{ $o->user->email }}</small></td>
<td>${{ number_format($o->total_amount,2) }}</td>
<td><span class="badge bg-{{ $o->status==='completed'?'success':($o->status==='pending'?'warning':'secondary') }}">{{ $o->status }}</span></td>
<td>{{ $o->created_at->format('d M Y') }}</td>
<td><a href="{{ route('admin.orders.show', $o) }}" class="btn btn-sm btn-primary">View</a></td>
</tr>@endforeach</tbody></table>
{{ $orders->links() }}
</div></div>
@endsection


{{-- ============================================================ --}}
{{-- FILE: resources/views/admin/orders/show.blade.php --}}
{{-- ============================================================ --}}
@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between mb-4"><h2>Order #{{ $order->id }}</h2><a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Back</a></div>
<div class="row">
<div class="col-md-8"><div class="card shadow-sm mb-4"><div class="card-body">
<h5>Items</h5>
<table class="table"><thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
<tbody>@foreach($order->items as $item)<tr><td>{{ $item->product->name }}</td><td>${{ $item->price }}</td><td>{{ $item->quantity }}</td><td>${{ $item->price * $item->quantity }}</td></tr>@endforeach</tbody>
<tfoot><tr><th colspan="3">Total</th><th>${{ number_format($order->total_amount,2) }}</th></tr></tfoot>
</table></div></div></div>
<div class="col-md-4">
<div class="card shadow-sm mb-3"><div class="card-body">
<h5>Customer</h5><p>{{ $order->user->name }}<br>{{ $order->user->email }}</p>
<h5>Shipping</h5><p>{{ $order->shipping_address }}</p>
</div></div>
<div class="card shadow-sm"><div class="card-body">
<h5>Update Status</h5>
<form method="POST" action="{{ route('admin.orders.status', $order) }}">@csrf @method('PUT')
<select name="status" class="form-select mb-2">@foreach(['pending','processing','completed','cancelled'] as $s)<option value="{{ $s }}" {{ $order->status===$s?'selected':'' }}>{{ ucfirst($s) }}</option>@endforeach</select>
<button class="btn btn-primary w-100">Update</button></form>
</div></div></div></div>
@endsection
