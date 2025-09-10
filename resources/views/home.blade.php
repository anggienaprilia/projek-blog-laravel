@extends('layouts.main')

@section('container')

  {{-- HERO --}}
  <section class="py-5">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <h1 class="display-5 fw-semibold mb-3">Selamat datang di <span class="text-danger">RYG Blog</span></h1>
          <p class="lead text-muted mb-4">
            Catatan tentang web development, teknologi, dan hal-hal kecil yang memicu rasa ingin tahu. 
            Baca tulisan terbaru, jelajahi kategori, dan temukan inspirasi.
          </p>
          <a href="{{ url('/posts') }}" class="btn btn-danger btn-lg">Explore Posts</a>
        </div>
        <div class="col-lg-5 d-none d-lg-block">
          {{-- ilustrasi/placeholder, silakan ganti file sendiri --}}
          <img src="https://picsum.photos/600/380?tech" alt="hero" class="img-fluid rounded-3 shadow-sm">
        </div>
      </div>
    </div>
  </section>

  {{-- POST UNGGULAN --}}
  @if(!empty($featured))
  <section class="pb-2">
    <div class="container">
      <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="row g-0 align-items-center">
          <div class="col-md-6">
            @if($featured->image)
              <img src="{{ asset('storage/'.$featured->image) }}" class="w-100 h-100 object-fit-cover" style="min-height:320px" alt="{{ $featured->title }}">
            @else
              <img src="https://picsum.photos/800/550?{{ $featured->category->name ?? 'random' }}" class="w-100 h-100 object-fit-cover" style="min-height:320px" alt="{{ $featured->title }}">
            @endif
          </div>
          <div class="col-md-6">
            <div class="p-4 p-lg-5">
              <span class="badge bg-light text-dark mb-2">{{ $featured->category->name ?? 'Uncategorized' }}</span>
              <h2 class="h3 fw-bold mb-2">
                <a href="{{ url('/posts/'.$featured->slug) }}" class="text-decoration-none text-dark">{{ $featured->title }}</a>
              </h2>
              <p class="text-muted mb-3 small">
                By <a href="{{ url('/posts?author='.$featured->author->username) }}" class="text-decoration-none">{{ $featured->author->name }}</a>
                • {{ $featured->created_at->diffForHumans() }}
              </p>
              <p class="mb-4">{{ $featured->excerpt }}</p>
              <a href="{{ url('/posts/'.$featured->slug) }}" class="btn btn-outline-danger">Baca selengkapnya</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  @endif

  {{-- GRID POST TERBARU --}}
  <section class="py-4">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="h4 mb-0">Tulisan Terbaru</h3>
        <a href="{{ url('/posts') }}" class="small text-decoration-none">Lihat semua</a>
      </div>

      @if(($latestPosts ?? collect())->count())
        <div class="row g-3">
          @foreach($latestPosts as $post)
            <div class="col-md-6 col-lg-4">
              <div class="card h-100 border-0 shadow-sm">
                @if($post->image)
                  <img src="{{ asset('storage/'.$post->image) }}" class="card-img-top" alt="{{ $post->title }}">
                @else
                  <img src="https://picsum.photos/600/360?{{ $post->category->name ?? 'random' }}" class="card-img-top" alt="{{ $post->title }}">
                @endif
                <div class="card-body">
                  <span class="badge bg-light text-dark mb-2">{{ $post->category->name ?? 'Uncategorized' }}</span>
                  <h5 class="card-title">
                    <a href="{{ url('/posts/'.$post->slug) }}" class="text-decoration-none text-dark">
                      {{ $post->title }}
                    </a>
                  </h5>
                  <p class="card-text small text-muted mb-2">
                    By <a href="{{ url('/posts?author='.$post->author->username) }}" class="text-decoration-none">{{ $post->author->name }}</a>
                    • {{ $post->created_at->diffForHumans() }}
                  </p>
                  <p class="card-text">{{ Str::limit($post->excerpt, 100) }}</p>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="text-muted">Belum ada post.</div>
      @endif
    </div>
  </section>

  {{-- KATEGORI --}}
  @if(($categories ?? collect())->count())
  <section class="py-4">
    <div class="container">
      <h3 class="h4 mb-3">Kategori</h3>
      <div class="d-flex flex-wrap gap-2">
        @foreach($categories as $cat)
          <a href="{{ url('/posts?category='.$cat->slug) }}" class="btn btn-sm btn-outline-secondary">
            {{ $cat->name }} <span class="badge bg-secondary ms-1">{{ $cat->posts_count }}</span>
          </a>
        @endforeach
      </div>
    </div>
  </section>
  @endif

@endsection
