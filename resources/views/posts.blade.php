{{-- @extends('layouts.main') <!--menghubungkan ke layouts/main.blade.php-->

@section('container') <!--mengisi yield 'container' di layouts/main.blade.php-->
    <!-- <h1 class="mb-5">Halaman posts Posts</h1>-->
    <h1 class="mb-3 text-center">{{ $title }}</h1>

    <div class="row justify-content-center mb-3">
        <div class="col-md-6">
            <form action="/posts ">
                @if (request('category')) 
                    <input type="hidden" name="category" value="{{ request('category') }}">                    
                @endif
                @if (request('author')) 
                    <input type="hidden" name="author" value="{{ request('author') }}">  
                @endif
                <div class="input-group mb-3">
                    <input type="text" class="form-control" placeholder="Search..." name="search" value="{{ request('search') }}">
                    <button class="btn btn-danger" type="submit">Search</button>
                </div>
            </form>
        </div>
    </div>

    @if ($posts->count()) 
       <div class="card mb-3">
            @if ($posts[0]->image)
                <div style="max-height: 400px; overflow:hidden">
                <img src="{{ asset('storage/'. $posts[0]->image) }}" alt="{{ $posts[0]->category->name }}" class="img-fluid">
            </div>
            @else                
                <img src="https://picsum.photos/1200/400?{{ $posts[0]->category->name }}" alt="{{ $posts[0]->category->name }}" class="card-image-top">
            @endif 

            <div class="card-body text-center">
                <h3 class="card-title"><a href="/posts/{{ $posts[0]->slug }}" class="text-decoration-none text-dark">{{ $posts[0]->title }}</a></h3>
                <p>
                    <small class="text-muted">
                        By. <a href="/posts?author={{ $posts[0]->author->username }}" class="text-decoration-none">{{ $posts[0]->author->name }}</a> in <a href="/posts? category={{ $posts[0]->category->slug }}" class="text-decoration-none">{{ $posts[0]->category->name }}</a> {{ $posts[0]->created_at->diffForHumans() }}
                    </small>
                </p>

                <p class="card-text">{{ $posts[0]->excerpt }}</p>

                <a href="/posts/{{ $posts[0]->slug }}" class="text-decoration-none btn btn-primary">Read more</a>
            </div>
        </div> 

    <div class="container">
        <div class="row">
            @foreach ($posts->skip(1) as $post ) <!--melakukan perulangan pada array $posts yang dikirim dari controller-->
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="position-absolute bg-dark px-3 py-2 text-white" style="background-color: rgba(0, 0, 0, 0.7)">
                        <a href="/posts? category={{ $post->category->slug }}" class="text-white text-decoration-none"> {{ $post->category->name }}</a>
                    </div>

                    @if ($post->image)
                        <img src="{{ asset('storage/'. $post->image) }}" alt="{{ $post->category->name }}" class="img-fluid">
                    @else                
                        <img src="https://picsum.photos/500/400?{{ $post->category->name }}" class="card-img-top" alt="{{ $post->category->name }}">
                    @endif

                    <div class="card-body">
                        <h5 class="card-title">{{ $post->title }}</h5>
                        <p>
                            <small class="text-muted">
                                By. <a href="/posts?author={{ $post->author->username }}" class="text-decoration-none">{{ $post->author->name }}</a> {{ $post->created_at->diffForHumans() }}
                            </small>
                        </p>
                        <p class="card-text">{{ $post->excerpt }}</p>
                        <a href="/posts/{{ $post->slug }}" class="btn btn-primary">Read more</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    @else
        <p class="text-center fs-4">No post found.</p>
    @endif

    <div class="d-flex justify-content-center">
        {{ $posts->links() }} <!--untuk menampilkan pagination links-->
    </div>

    Dimatikan 
    @foreach ($posts->skip(1) as $post ) <!--melakukan perulangan pada array $posts yang dikirim dari controller-->
        <article class="mb-5 border-bottom pb-4"> <!--mb-5 adalah margin bottom 5-->
            <h2>
                <a href="/posts/{{ $post->slug }}" class="text-decoration-none"> {{ $post->title }}</a> 
            </h2><!--menampilkan judul post-->

            <p>By. <a href="/authors/{{ $post->author->username }}" class="text-decoration-none">{{ $post->author->name }}</a> in <a href="/categories/{{ $post->category->slug }}" class="text-decoration-none">{{ $post->category->name }}</a></p>

            <p>{{ $post->excerpt }}</p> <!--menampilkan isi post-->

            <a href="/posts/{{ $post->slug }}" class="text-decoration-none">Read more...</a>
        </article>
    @endforeach

@endsection  --}}

@extends('layouts.main')

@section('container')

    {{-- Page Title + Breadcrumb --}}
    <div class="page-title light-background">
    <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">{{ $title ?? 'Blog' }}</h1>
        <nav class="breadcrumbs">
        <ol>
            <li><a href="/">Home</a></li>
            <li class="current">Blog</li>
        </ol>
        </nav>
    </div>
    </div>

    <div class="container mt-4 mb-5 blog-layout">
    <div class="row gy-4 align-items-start">

        {{-- MAIN LIST POSTS --}}
        <div class="col-lg-8">
        <div class="blog-posts">
            @forelse($posts as $post)
            <article class="mb-4">
                {{-- Gambar post --}}
                <div class="post-img">
                @if ($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="img-fluid">
                @else
                    <img src="https://picsum.photos/1200/500?random={{ $post->id }}" alt="{{ $post->title }}" class="img-fluid">
                @endif
                </div>

                {{-- Judul --}}
                <h2 class="title">
                <a href="/posts/{{ $post->slug }}">{{ $post->title }}</a>
                </h2>

                {{-- Meta --}}
                <div class="meta-top">
                <ul>
                    <li class="d-flex align-items-center">
                    <i class="bi bi-person"></i>
                    <a href="/posts?author={{ $post->author->username }}">{{ $post->author->name }}</a>
                    </li>
                    <li class="d-flex align-items-center">
                    <i class="bi bi-folder"></i>
                    <a href="/posts?category={{ $post->category->slug }}">{{ $post->category->name }}</a>
                    </li>
                    <li class="d-flex align-items-center">
                    <i class="bi bi-clock"></i>
                    <time datetime="{{ $post->created_at->toDateString() }}">{{ $post->created_at->format('M j, Y') }}</time>
                    </li>
                </ul>
                </div>

                {{-- Excerpt + tombol --}}
                <div class="content">
                <p>{{ $post->excerpt }}</p>
                <div class="read-more">
                    <a href="/posts/{{ $post->slug }}">Read More</a>
                </div>
                </div>
            </article>
            @empty
            <p class="text-center fs-5">No post found.</p>
            @endforelse
        </div>

        {{-- Pagination (Bootstrap) --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $posts->onEachSide(1)->links() }}
        </div>
        </div>

        {{-- SIDEBAR --}}
        <div class="col-lg-4">

        <div class="widgets-container">

            {{-- Search --}}
            <div class="widget-item search-widget">
            <h3 class="widget-title">Search</h3>
            <form action="/posts">
                @if (request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                @if (request('author'))
                <input type="hidden" name="author" value="{{ request('author') }}">
                @endif
                <input type="text" name="search" placeholder="Search..." value="{{ request('search') }}">
                <button type="submit" aria-label="Search"><i class="bi bi-search"></i></button>
            </form>
            </div>

            {{-- Categories (dengan jumlah post) --}}
            <div class="widget-item categories-widget">
            <h3 class="widget-title">Categories</h3>
            <ul>
                @foreach ($categories as $category)
                <li>
                    <a href="/posts?category={{ $category->slug }}">
                    {{ $category->name }} <span>({{ $category->posts_count }})</span>
                    </a>
                </li>
                @endforeach
            </ul>
            </div>

            {{-- Recent Posts --}}
            <div class="widget-item recent-posts-widget">
            <h3 class="widget-title">Recent Posts</h3>
            @foreach ($recentPosts as $rp)
                <div class="post-item">
                @if ($rp->image)
                    <img src="{{ asset('storage/' . $rp->image) }}" alt="{{ $rp->title }}">
                @else
                    <img src="https://picsum.photos/80/60?random={{ $rp->id }}" alt="{{ $rp->title }}">
                @endif
                <div>
                    <h4><a href="/posts/{{ $rp->slug }}">{{ $rp->title }}</a></h4>
                    <time datetime="{{ $rp->created_at->toDateString() }}">{{ $rp->created_at->format('M j, Y') }}</time>
                </div>
                </div>
            @endforeach
            </div>

        </div>
        </div>

    </div>
    </div>
    
@endsection
