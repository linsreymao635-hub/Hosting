<?php
// ============================================================
// FILE: app/Http/Middleware/AdminMiddleware.php
// ============================================================
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect()->route('admin.login');
        }
        return $next($request);
    }
}

// ============================================================
// Register in bootstrap/app.php (Laravel 11) or Kernel.php (Laravel 10)
//
// Laravel 11 (bootstrap/app.php):
// ->withMiddleware(function (Middleware $middleware) {
//     $middleware->alias(['admin' => \App\Http\Middleware\AdminMiddleware::class]);
// })
//
// Laravel 10 (app/Http/Kernel.php) - add to $routeMiddleware:
// 'admin' => \App\Http\Middleware\AdminMiddleware::class,
// ============================================================


// ============================================================
// FILE: database/seeders/AdminSeeder.php
// ============================================================
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@admin.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);
    }
}
