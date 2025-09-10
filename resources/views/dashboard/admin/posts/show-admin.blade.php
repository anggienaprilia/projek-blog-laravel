@extends('dashboard.layouts.main')
@section('title', 'Post Detail — Admin')

@section('container')

  <div class="card shadow-lg border-0 rounded-3 mt-4">
    <div class="card-body p-3 p-md-4">
      <h2 class="h4 fw-bold mb-1">{{ $post->title }}</h2>

      <div class="text-muted small mb-3 d-flex flex-wrap gap-2">
        <span class="d-inline-flex align-items-center gap-1">
          <i data-feather="user"></i> {{ $post->author->name ?? '-' }}
        </span>
        <span>•</span>
        <span class="d-inline-flex align-items-center gap-1">
          <i data-feather="tag"></i> {{ $post->category->name ?? '-' }}
        </span>
        <span>•</span>
        <span class="d-inline-flex align-items-center gap-1">
          <i data-feather="clock"></i> Updated {{ $post->updated_at->diffForHumans() }}
        </span>
      </div>

      @if($post->image)
        <img src="{{ asset('storage/'.$post->image) }}"
             alt="{{ $post->title }}"
             class="img-fluid rounded mb-3">
      @endif

      <article class="mb-4">
        {!! $post->body !!}
      </article>

      {{-- Back ke Dashboard Admin --}}
    <a href="{{ route('dashboard.admin.index') }}" class="btn btn-sm btn-outline-secondary mb-3">
        <i data-feather="arrow-left"></i> Back to Admin Dashboard
    </a>

      <div class="d-flex flex-wrap gap-2">
        {{-- Hapus post (pakai resource route existing /dashboard/posts/{id}) --}}
        <form action="/dashboard/posts/{{ $post->id }}" method="post"
              onsubmit="return confirm('Delete this post?')"
              class="m-0">
          @csrf
          @method('delete')
          <button type="submit" class="btn btn-danger">
            <i data-feather="trash-2"></i> Delete
          </button>
        </form>

        {{-- (Opsional) Lihat versi publik di tab baru --}}
        <a href="{{ url('/posts/'.$post->slug) }}" target="_blank" class="btn btn-outline-secondary">
          <i data-feather="external-link"></i> View Public
        </a>
      </div>
    </div>
  </div>
@endsection
