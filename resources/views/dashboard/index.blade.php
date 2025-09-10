@extends('dashboard.layouts.main')
@section('title','Dashboard')

@section('container')
  <h1 class="fs-4 fw-semibold mb-2 mt-3">Welcome Back, {{ auth()->user()->name }}</h1>

  {{-- ===== Row 1: Biodata + My Posts ===== --}}
  <div class="row g-2 align-items-stretch mt-2">
    {{-- Biodata --}}
    <div class="col-12 col-lg-8">
      <div class="card border-0 shadow-lg rounded-3 h-100 bg-white">
        <div class="card-body p-3">
          <div class="d-flex align-items-center mb-2">
            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center"
                  style="width:36px;height:36px;">
              <i data-feather="user"></i>
            </span>
            <h6 class="mb-0 ms-2">Biodata</h6>
          </div>

          <table class="table table-sm table-borderless mb-0 small">
            <tbody>
              <tr>
                <th class="text-muted w-25">Name</th>
                <td class="fw-semibold">{{ auth()->user()->name }}</td>
              </tr>
              <tr>
                <th class="text-muted">Username</th>
                <td class="fw-semibold">{{ auth()->user()->username }}</td>
              </tr>
              <tr>
                <th class="text-muted">Email</th>
                <td class="fw-semibold">{{ auth()->user()->email }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    {{-- My Posts --}}
    <div class="col-12 col-lg-4">
      <div class="card border-0 shadow-lg rounded-3 h-100 bg-white">
        <div class="card-body d-flex align-items-center p-3">
          <span class="bg-primary text-white rounded d-inline-flex align-items-center justify-content-center me-3"
                style="width:56px;height:56px;">
            <i data-feather="file-text"></i>
          </span>
          <div>
            <p class="text-muted fw-semibold mb-1">My Posts</p>
            <h4 class="mb-0">{{ number_format($myPostsCount ?? 0) }}</h4>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ===== Row 2: My Posts by Category + Last Updated Post ===== --}}
  <div class="row g-2 align-items-stretch mt-3">

    {{-- My Posts by Category (kiri di layar lebar) --}}
    <div class="col-12 col-lg-8">
      <div class="card border-0 shadow-lg rounded-3 h-100 bg-white">
        <div class="card-body p-3">
          <h6 class="mb-2">My Posts by Category</h6>

          @if(!empty($postsPerCategory) && $postsPerCategory->count())
            <div class="row g-2">
              @foreach($postsPerCategory as $cat)
                <div class="col-sm-6 col-lg-6 col-xl-4">
                  <div class="d-flex justify-content-between align-items-center border rounded p-2 h-100">
                    <span class="text-truncate pe-2">{{ $cat->name }}</span>
                    <span class="badge bg-secondary">{{ $cat->posts_count }}</span>
                  </div>
                </div>
              @endforeach
            </div>
          @else
            <div class="text-muted small">Belum ada post pada kategori mana pun.</div>
          @endif
        </div>
      </div>
    </div>

    {{-- Last Updated Post (kanan di layar lebar / di bawah saat sempit) --}}
    <div class="col-12 col-lg-4">
      <div class="card border-0 shadow-lg rounded-3 h-100 bg-white">
        <div class="card-body d-flex align-items-center p-3">
          <span class="bg-secondary text-white rounded d-inline-flex align-items-center justify-content-center me-3"
                style="width:56px;height:56px;">
            <i data-feather="clock"></i>
          </span>
          <div class="flex-grow-1">
            <p class="text-muted fw-semibold mb-1">Last Updated Post</p>

            @if(!empty($latestPost))
              <div class="fw-semibold mb-1 text-truncate" title="{{ $latestPost->title }}">
                {{ $latestPost->title }}
              </div>
              <div class="small text-muted">
                Updated {{ $latestPost->updated_at->diffForHumans() }}
                <span class="d-none d-sm-inline">• {{ $latestPost->updated_at->format('d M Y H:i') }}</span>
              </div>

              {{-- (opsional) tombol lihat detail --}}
              {{-- <a href="{{ url('/posts/'.$latestPost->slug) }}" class="btn btn-sm btn-outline-secondary mt-2">View</a> --}}
            @else
              <div class="text-muted">Belum ada post.</div>
            @endif
          </div>
        </div>
      </div>
    </div>

  </div>
@endsection
