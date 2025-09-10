@extends('layouts.main') <!--menghubungkan ke layouts/main.blade.php-->

@section('container') <!--mengisi yield 'container' di layouts/main.blade.php-->
    {{-- <h1 class="mb-5">Post Categories</h1> --}}

    {{-- Breadcrumb / Page title --}}
    <div class="page-title light-background py-4 mb-5">
    <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Post Categories</h1>
        <nav class="breadcrumbs">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Categories</li>
            </ol>
        </nav>
    </div>
    </div>

    <div class="container">
        <div class="row g-3">
            @foreach ($categories as $category ) <!--melakukan perulangan pada array $posts yang dikirim dari controller-->
            <div class="col-md-4">
                <a href="/posts?category={{ $category->slug }}" class="text-decoration-none">
                    <div class="card text-bg-dark text-white">
                        <img src="https://picsum.photos/500/500?{{ $category->name}}" alt="{{ $category->name }}" class="img-fluid">
                        <div class="card-img-overlay d-flex align-items-center p-0">
                            <h5 class="card-title text-center flex-fill p-4 fs-3" style="background-color: rgba(0,0,0,0.7)">{{ $category->name }}</h5>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
@endsection <!--mengakhiri section 'container'-->
    
