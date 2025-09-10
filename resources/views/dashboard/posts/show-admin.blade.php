@extends('dashboard.layouts.main')

@section('container')
<div class="container">
    <div class="row my-3">
        <div class="col-lg-8">
            <h1 class="mb-3">{{ $post->title }}</h1> 
        
            {{-- Tombol kembali --}}
            <a href="/dashboard/categories/{{ $post->category->slug }}" class="btn btn-secondary">
                <span data-feather="arrow-left"></span> Back to Category
            </a>

            {{-- Tombol hapus (admin tidak boleh edit) --}}
            <form action="/dashboard/posts/{{ $post->slug }}" method="post" class="d-inline">
                @method('delete')
                @csrf
                <input type="hidden" name="from_category" value="true">
                <button class="btn btn-danger" onclick="return confirm('Are you sure?')">
                    <span data-feather="x-circle"></span> Delete
                </button>
            </form>

            {{-- Gambar Post --}}
            @if ($post->image)
                <div style="max-height: 400px; overflow:hidden">
                    <img src="{{ asset('storage/'. $post->image) }}" alt="{{ $post->category->name }}" class="img-fluid mt-3">
                </div>
            @else                
                <img src="https://picsum.photos/1200/400?{{ $post->category->name }}" alt="{{ $post->category->name }}" class="img-fluid mt-3">
            @endif

            {{-- Konten --}}
            <article class="my-3 fs-5">
                {!! $post->body !!} 
            </article>
        </div>
    </div>
</div>
@endsection
