<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Product;
use App\Models\User;

class CabinetController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return view('cabinet.admin', [
                'totalBlogs' => Blog::count(),
                'totalProducts' => Product::count(),
                'authorsCount' => User::role('author')->count(),
                'usersCount' => User::count(),
            ]);
        }

        if ($user->hasRole('author')) {
            return view('cabinet.author', [
                'ownBlogs' => Blog::query()
                    ->where('user_id', $user->id)
                    ->orderByDesc('dt_created')
                    ->get(),
                'totalProducts' => Product::count(),
            ]);
        }

        abort(403);
    }
}
