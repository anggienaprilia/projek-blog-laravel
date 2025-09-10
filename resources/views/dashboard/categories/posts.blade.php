@extends('dashboard.layouts.main')

@section('container')
    <h1 class="h2 mb-4">Posts in Category: {{ $category->name }}</h1>

    {{-- Pesan sukses --}}
    @if (session()->has('success'))
        <div class="alert alert-success col-lg-10" role="alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- Jika ada post --}}
    @if($posts->count())
        <div class="table-responsive col-lg-10">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Excerpt</th>
                        <th>Created</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($posts as $post)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $post->title }}</td>
                            <td>{{ $post->excerpt }}</td>
                            <td>{{ $post->created_at->format('d M Y') }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center  gap-1">
                                    {{-- Tombol View --}}
                                    <a href="/dashboard/posts/{{ $post->slug }}" class="badge bg-info border-0" title="View">
                                        <span data-feather="eye"></span>
                                    </a>

                                    {{-- Tombol Delete --}}
                                    <form action="/dashboard/posts/{{ $post->slug }}" method="post" onsubmit="return confirm('Are you sure?')">
                                        @method('delete')
                                        @csrf
                                        <input type="hidden" name="from_category" value="true">
                                        <button class="badge bg-danger border-0" title="Delete">
                                            <span data-feather="x-circle"></span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $posts->links() }}
        </div>
    @else
        <p class="text-muted">No posts found in this category.</p>
    @endif

    {{-- Tombol kembali --}}
    <a href="/dashboard/categories" class="btn btn-secondary mt-3">
        ← Back to Categories
    </a>
@endsection
