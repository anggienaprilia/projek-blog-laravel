<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Totals
        $totalPosts      = Post::count();
        $totalCategories = Category::count();
        $totalUsers      = User::count();
        $totalAdmins     = User::where('is_admin', true)->count(); // sesuaikan kolomnya jika berbeda

        // Post per kategori (seluruh kategori; kalau mau hanya yg >0, tambahkan ->having('posts_count','>',0))
        $postsPerCategory = Category::select('id','name','slug')
            ->withCount('posts')
            ->orderBy('name')
            ->get();

        // 3 post terakhir berdasarkan updated_at
        $latestUpdatedPosts = Post::with([
                'author:id,name',           // sesuaikan nama relasi author jika berbeda
                'category:id,name,slug'
            ])
            ->orderByDesc('updated_at')
            ->limit(3)
            ->get(['id','title','slug','user_id','category_id','updated_at']);

        return view('dashboard.admin.index', compact(
            'totalPosts',
            'totalCategories',
            'totalUsers',
            'totalAdmins',
            'postsPerCategory',
            'latestUpdatedPosts'
        ));
    }

    public function show(Post $post)
    {
        $post->load(['author','category']);
        return view('dashboard.admin.posts.show-admin', [
            'post' => $post,
        ]);
    }

}
