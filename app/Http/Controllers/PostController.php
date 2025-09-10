<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;
use App\Models\User;

class PostController extends Controller
{
    public function index()
    {
        $title = '';

        if ($slug = request('category')) {
            $category = Category::firstWhere('slug', $slug);
            $title = ' in ' . optional($category)->name;
        }

        if ($username = request('author')) {
            $author = User::firstWhere('username', $username);
            $title = ' by ' . optional($author)->name;
        }

        // Daftar post utama (eager load relasi agar hemat query)
        $posts = Post::with(['author', 'category'])
            ->latest()
            ->filter(request(['search', 'category', 'author']))
            ->paginate(5)
            ->withQueryString();

        // Categories + hitung jumlah post per kategori
        // ->posts_count tersedia di Blade
        $categories = Category::withCount('posts')
            ->orderBy('name')
            ->get();

        // Recent posts untuk sidebar
        $recentPosts = Post::latest()
            ->take(5)
            ->get(['id', 'title', 'slug', 'image', 'created_at']);

        return view('posts', [
            'title'       => 'All Posts' . $title,
            'active'      => 'posts',
            'posts'       => $posts,
            'categories'  => $categories,   // dipakai di sidebar
            'recentPosts' => $recentPosts,  // dipakai di sidebar
        ]);
    }


    public function show(Post $post) // route model binding, otomatis mencari data post berdasarkan id
    {
        return view('post', [ 
        "title" => "Single Post",
        "active" => "posts",
        "post" => $post // memanggil method find dari class Post (app/Models/Post.php) untuk mendapatkan data post berdasarkan slug
        ]);
    }

    // public function destroy(Post $post, Request $request)
    // {
    //     $post->delete();

    //     // Jika hapus dari halaman kategori
    //     if ($request->has('from_category') && $request->from_category === 'true') 
    //         {
    //         return redirect('/dashboard/categories/' . $post->category->slug)
    //             ->with('success', 'Post has been deleted!');
    //         }

    //     // Default: kembali ke halaman semua posts
    //     return redirect('/dashboard/posts')->with('success', 'Post has been deleted!');
    // }
}
