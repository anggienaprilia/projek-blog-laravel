@extends('dashboard.layouts.main')

@section('container')
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Category</h1>
  </div>

  <div class="col-lg-8">
    <form method="post" action="/dashboard/categories/{{ $category->slug }}" class="mb-5">
      @method('put')
      @csrf

      <div class="mb-3">
        <label for="name" class="form-label">Category Name</label>
        <input
          type="text"
          class="form-control @error('name') is-invalid @enderror"
          id="name"
          name="name"
          required
          autofocus
          value="{{ old('name', $category->name) }}"
        >
        @error('name')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="slug" class="form-label">Slug</label>
        <input
          type="text"
          class="form-control @error('slug') is-invalid @enderror"
          id="slug"
          name="slug"
          required
          value="{{ old('slug', $category->slug) }}"
          readonly
        >
        @error('slug')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Update Category</button>

        @php
          // kembali ke halaman sebelumnya; fallback ke daftar categories
          $backUrl = url()->previous();
          if ($backUrl === url()->current()) {
              $backUrl = url('/dashboard/categories');
          }
        @endphp
        <a href="{{ $backUrl }}" class="btn btn-outline-secondary">Cancel</a>
        {{-- Alternatif JS:
        <button type="button" onclick="history.back()" class="btn btn-outline-secondary">Cancel</button>
        --}}
      </div>
    </form>
  </div>

  <script>
    const nameInput = document.querySelector('#name');
    const slugInput = document.querySelector('#slug');

    nameInput.addEventListener('change', function () {
      fetch('/dashboard/categories/checkSlug?name=' + encodeURIComponent(nameInput.value))
        .then(response => response.json())
        .then(data => slugInput.value = data.slug);
    });
  </script>
@endsection
