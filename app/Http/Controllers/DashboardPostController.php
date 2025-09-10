<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use \Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DashboardPostController extends Controller
{
    
    public function overview()
    {
        return view('dashboard.index', [
            'myPostsCount'     => $this->myPostsCount(),
            'postsPerCategory' => $this->myPostsPerCategory(), 
            'latestPost'       => $this->myLatestPost(),   
        ]);
    }

    /**
     * Hitung jumlah post milik user login
     */
    private function myPostsCount(): int
    {
        $userId = Auth::id();
        return $userId ? Post::where('user_id', $userId)->count() : 0;
    }

    /**
     * Hitung jumlah post per kategori milik user login
     * - hanya kategori yang dipakai user (posts_count > 0).
     * - jika ingin semua kategori (termasuk 0), hapus ->having(...)
     */
    private function myPostsPerCategory()
    {
        $userId = Auth::id();
        if (!$userId) return collect();

        return Category::select('id', 'name', 'slug')
            ->withCount([
                'posts' => function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                }
            ])
            ->having('posts_count', '>', 0)  // tampilkan yang ada post-nya saja
            ->orderBy('name')
            ->get();
    }

    /**
     * Ambil post terakhir milik user (berdasarkan updated_at)
     * return: Post|null (berisi title & updated_at)
     */
    private function myLatestPost(): ?\App\Models\Post
    {
        $userId = Auth::id();
        if (!$userId) return null;

        return Post::where('user_id', $userId)
            ->latest('updated_at')
            ->select('id', 'title', 'slug', 'updated_at')
            ->first();
    }

    public function index()
    {
        return view('dashboard.posts.index', 
        [
        'posts' => Post::where('user_id', Auth::user()->id)->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.posts.create', 
        [
            'categories' => Category::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // return $request->file('image')->store('post-images');

        $validatedData = $request->validate
        ([
            'title' => 'required|max:255',
            'slug' => 'required|unique:posts',
            'category_id' => 'required',
            'image' => 'image|file|max:1024', // dihitung kilobyte (kb)
            'body' => 'required'
        ]);

        if($request->file('image'))
        {
            $validatedData['image'] = $request->file('image')->store('post-images');
        }

        $validatedData['user_id'] = Auth::user()->id;
        $validatedData['excerpt'] = Str::limit(strip_tags($request->body), 200);

        Post::create($validatedData);

        return redirect('/dashboard/posts')->with('success', 'New post has been added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        if (Auth::check() && Auth::user()->is_admin) {
        // Admin → hanya tombol delete + back
        return view('dashboard.posts.show-admin', [
            'post' => $post
        ]);
    }

    // User → bisa edit & delete jika dia pemilik post
    return view('dashboard.posts.show-user', [
        'post' => $post
    ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('dashboard.posts.edit', 
        [
            'post' => $post,
            'categories' => Category::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $rules =
        [
            'title' => 'required|max:255',
            'category_id' => 'required',
            'image' => 'image|file|max:1024', // dihitung kilobyte (kb)
            'body' => 'required' 
        ];

        if($request->slug != $post->slug)
        {
            $rules['slug'] = 'required|unique:posts';
        }

        $request->merge
        (
            [
                'body' => trim(strip_tags($request->body))
            ]
        );

        $validatedData = $request->validate($rules);

        if($request->file('image'))
        {
            if($request->oldImage)
            {
                Storage::delete($request->oldImage);
            }
            $validatedData['image'] = $request->file('image')->store('post-images');
        }

        $validatedData['user_id'] = Auth::user()->id;
        $validatedData['excerpt'] = Str::limit(strip_tags($request->body), 200);

        Post::where('id', $post->id)->update ($validatedData);

        return redirect('/dashboard/posts')->with('success', 'New post has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post, Request $request)
    {
        // Hapus gambar jika ada
        if ($post->image) {
            Storage::delete($post->image);
        }

        // Hapus post
        $post->delete();

        // Jika hapus dari halaman kategori
        if ($request->has('from_category') && $request->from_category === 'true') {
            return redirect('/dashboard/categories/' . $post->category->slug)
                ->with('success', 'Post has been deleted!');
        }

        // Default: kembali ke halaman semua posts
        return redirect('/dashboard/posts')->with('success', 'Post has been deleted!');
    }


    public function checkSlug(Request $request)
    {
        $slug = SlugService::createSlug(Post::class, 'slug', $request->title);
        return response()->json(['slug' => $slug]);
    }
}
