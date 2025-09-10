<?php

use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardPostController;
use App\Http\Controllers\AdminDashboardController;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'title'        => 'Home',
        'active'       => 'home',
        'featured'     => Post::with(['author','category'])->latest()->first(),
        'latestPosts'  => Post::with(['author','category'])->latest()->take(3)->get(),
        'categories'   => Category::withCount('posts')->orderBy('name')->get(),
    ]);
});

Route::get('/about', function () {
    return view('about', [
        "title"      => "About",
        "active"     => "about",
        "blog_name"  => "RYU Blog",

        // Satu-satunya gambar yang digunakan di halaman
        "image"      => "bloody-rose.jpg",

        // Konten
        "headline"   => "Neque officiis dolore maiores et exercitationem quae est seda lidera pat claero",
        "description"=> "Blog ini adalah ruang berbagi ide, eksperimen, dan catatan perjalanan seputar teknologi, pemrograman, serta inspirasi harian. Kami menulis santai, namun tetap mendalam dan praktis untuk dipraktikkan.",
        "features"   => [
            "Artikel seputar web development, framework, dan tips coding.",
            "Catatan pribadi saat mencoba teknologi dan tools baru.",
            "Tulisan ringan seputar pengembangan diri dan produktivitas.",
            "Opini dan ulasan tentang tren digital terbaru.",
        ],
        "vision"     => "RYU Blog ingin menjadi teman perjalanan yang memberi wawasan praktis dan sudut pandang baru agar pembaca berkembang, baik di teknologi maupun kehidupan sehari-hari.",
    ]);
});



Route::get('/posts', [PostController::class, 'index']); // memanggil method index dari PostController

//Route::get('posts/{post}', [PostController::class, 'show']); // memanggil method show dari PostController, menampilkan single post berdasarkan id
Route::get('posts/{post:slug}', [PostController::class, 'show']); // memanggil method show dari PostController, menampilkan single post berdasarkan slug

Route::get('/categories', function() 
{
    return view('categories', [
        "title" => "Post Categories",
        "active" => "categories",
        "categories" => Category::all() // memanggil method all dari class Category (app/Models/Category.php) untuk mendapatkan semua data kategori
    ]);
});

Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest'); // hanya bisa diakses oleh user yang belum login
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout']);

Route::get('/register', [RegisterController::class, 'index'])->middleware('guest'); // hanya bisa diakses oleh user yang belum login
Route::post('/register', [RegisterController::class, 'store']);

// Route::get('/dashboard', function()
// {
//     return view('dashboard.index');
// })->middleware('auth'); // hanya bisa diakses oleh user yang sudah login

Route::get('/dashboard', [DashboardPostController::class, 'overview'])
    ->middleware('auth')
    ->name('dashboard');

Route::get('/dashboard/posts/checkSlug', [DashboardPostController::class, 'checkSlug'])->middleware('auth');

Route::resource('/dashboard/posts', DashboardPostController::class)->middleware('auth'); // hanya bisa diakses oleh user yang sudah login

Route::get('/dashboard/categories/checkSlug', [AdminCategoryController::class, 'checkSlug']);
Route::resource('/dashboard/categories', AdminCategoryController::class)->middleware('admin');

Route::get('/dashboard/admin', [AdminDashboardController::class, 'index'])
    ->middleware(['auth','admin'])   // middleware 'admin' sesuai setup-mu
    ->name('dashboard.admin');

Route::middleware(['auth','can:admin'])
    ->prefix('dashboard/admin')->name('dashboard.admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('index');
        Route::get('/posts/{post:slug}', [AdminDashboardController::class, 'show'])->name('posts.show');
    });


// Route::get('/categories/{category:slug}', function(Category $category) {
//     return view('category', [
//         "title" => $category->name,
//         "posts" => $category->posts,
//         "category" => $category->name
//     ]);
// });

// Route::get('/categories/{category:slug}', function(Category $category) {
//     return view('posts', [
//         "title" => $category->name,
//         "posts" => $category->posts,
//         "category" => $category->name
//     ]);
// });

// Route::get('/categories/{category:slug}', function(Category $category) {
//     return view('posts', [
//         "title" => "Post by Category : $category->name",
//         "posts" => $category->posts,
//     ]);
// });

// Route::get('/categories/{category:slug}', function(Category $category) {
//     return view('posts', [
//         "title" => "Post by Category : $category->name",
//         "active" => "categories",
//         "posts" => $category->posts->load('category', 'author') // lazy eager loading untuk mengurangi query yang berlebihan (n+1 problem)
//     ]);
// });

// Route::get('/authors/{author:username}', function(User $author) {
//     return view('posts', [
//         "title" => 'User Posts',
//         "posts" => $author->posts
//     ]);
// });

// Route::get('/authors/{author:username}', function(User $author) {
//     return view('posts', [
//         "title" => "Posts by Author : $author->name",
//         "posts" => $author->posts
//     ]);
// });

// Route::get('/authors/{author:username}', function(User $author) {
//     return view('posts', [
//         "title" => "Posts by Author : $author->name",
//         "active" => "posts",
//         "posts" => $author->posts->load('category', 'author') // lazy eager loading untuk mengurangi query yang berlebihan (n+1 problem)
//     ]);
// });