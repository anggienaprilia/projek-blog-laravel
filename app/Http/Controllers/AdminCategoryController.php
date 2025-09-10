<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Cviebrock\EloquentSluggable\Services\SlugService;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AdminCategoryController extends Controller
{
    // use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        // if(!Auth::check() || Auth::user()->username !== 'ryugeheboi') 
        // {
        //     abort(403);
        // }

        // $this->authorize('admin');

        return view('dashboard.categories.index', 
        [
            'categories' => Category::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate
        ([
            'name' => 'required|max:255|unique:categories',
            'slug' => 'required|unique:categories'
        ]);

        Category::create($validatedData);

        return redirect('/dashboard/categories')->with('success', 'New category has been added!');    
    } 
    /**
     * Display the specified resource.
     */
    public function show(category $category)
    {
        return view('dashboard.categories.posts', 
        [
            'category' => $category,
            'posts' => $category->posts()->latest()->paginate(10)
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(category $category)
    {
        return view('dashboard.categories.edit', 
        [
            'category' => $category
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, category $category)
    {
        $rules = 
        [
            'name' => 'required|max:255'
        ];

        // Cek jika slug berubah, maka wajib unique
        if ($request->slug != $category->slug) 
        {
            $rules['slug'] = 'required|unique:categories';
        }

        $validatedData = $request->validate($rules);

        Category::where('id', $category->id)->update($validatedData);

        return redirect('/dashboard/categories')->with('success', 'Category has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Category $category)
    {
        $postCount = $category->posts()->count();

        // Jika kategori punya post, beri peringatan
        if ($postCount > 0 && !$request->has('force_delete')) 
        {
            return redirect('/dashboard/categories')
                ->with('warning', "
                    Category '{$category->name}' contains {$postCount} posts. Are you sure you want to delete it? 
                    <div class='mt-2'>
                        <form action='/dashboard/categories/{$category->slug}' method='POST' class='d-inline'>
                            ".csrf_field().method_field('DELETE')."
                            <input type='hidden' name='force_delete' value='1'>
                            <button type='submit' class='btn btn-danger btn-sm'>Yes, delete anyway</button>
                        </form>
                        <a href='/dashboard/categories' class='btn btn-secondary btn-sm ms-2'>Cancel</a>
                    </div>
                ");
        }

        // Hapus semua posts terlebih dahulu
        $category->posts->each(function ($post) 
        {
            $post->delete();
        });

        $categoryName = $category->name;
        $category->delete();

        return redirect('/dashboard/categories')->with('success', "Category '{$categoryName}' and all its posts have been deleted!");
    }


    public function checkSlug(Request $request)
    {
        $slug = SlugService::createSlug(Category::class, 'slug', $request->name);
        return response()->json(['slug' => $slug]);
    }
}