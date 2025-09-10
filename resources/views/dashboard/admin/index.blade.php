@extends('dashboard.layouts.main')
@section('title','Dashboard Admin')

@section('container')
  <h1 class="fs-4 fw-semibold mb-2 mt-3">Admin Dashboard</h1>

  {{-- ===== Row 1: Stat cards ===== --}}
  <div class="row g-2 align-items-stretch mt-2">
    {{-- Total Posts --}}
    <div class="col-sm-6 col-lg-3">
      <div class="card border-0 shadow-lg rounded-3 h-100">
        <div class="card-body d-flex align-items-center p-3">
          <span class="bg-primary text-white rounded d-inline-flex align-items-center justify-content-center me-3"
                style="width:56px;height:56px;">
            <i data-feather="file-text"></i>
          </span>
          <div>
            <p class="text-muted fw-semibold mb-1">Total Posts</p>
            <h4 class="mb-0">{{ number_format($totalPosts ?? 0) }}</h4>
          </div>
        </div>
      </div>
    </div>

    {{-- Total Categories --}}
    <div class="col-sm-6 col-lg-3">
      <div class="card border-0 shadow-lg rounded-3 h-100">
        <div class="card-body d-flex align-items-center p-3">
          <span class="bg-info text-white rounded d-inline-flex align-items-center justify-content-center me-3"
                style="width:56px;height:56px;">
            <i data-feather="grid"></i>
          </span>
          <div>
            <p class="text-muted fw-semibold mb-1">Categories</p>
            <h4 class="mb-0">{{ number_format($totalCategories ?? 0) }}</h4>
          </div>
        </div>
      </div>
    </div>

    {{-- Total Users --}}
    <div class="col-sm-6 col-lg-3">
      <div class="card border-0 shadow-lg rounded-3 h-100">
        <div class="card-body d-flex align-items-center p-3">
          <span class="bg-success text-white rounded d-inline-flex align-items-center justify-content-center me-3"
                style="width:56px;height:56px;">
            <i data-feather="users"></i>
          </span>
          <div>
            <p class="text-muted fw-semibold mb-1">Users</p>
            <h4 class="mb-0">{{ number_format($totalUsers ?? 0) }}</h4>
          </div>
        </div>
      </div>
    </div>

    {{-- Total Admins --}}
    <div class="col-sm-6 col-lg-3">
      <div class="card border-0 shadow-lg rounded-3 h-100">
        <div class="card-body d-flex align-items-center p-3">
          <span class="bg-secondary text-white rounded d-inline-flex align-items-center justify-content-center me-3"
                style="width:56px;height:56px;">
            <i data-feather="shield"></i>
          </span>
          <div>
            <p class="text-muted fw-semibold mb-1">Admins</p>
            <h4 class="mb-0">{{ number_format($totalAdmins ?? 0) }}</h4>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ===== Row 2: Posts per Category + Latest Updated Posts ===== --}}
  <div class="row g-2 align-items-stretch mt-3">

    {{-- Posts per Category (kiri pada layar lebar) --}}
    <div class="col-12 col-lg-8">
      <div class="card border-0 shadow-lg rounded-3 h-100">
        <div class="card-body p-3">
          <h6 class="mb-2">Posts by Category</h6>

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
            <div class="text-muted small">No categories found.</div>
          @endif
        </div>
      </div>
    </div>

    {{-- 3 Latest Updated Posts (kanan pada layar lebar) --}}
    <div class="col-12 col-lg-4">
      <div class="card border-0 shadow-lg rounded-3 h-100">
        <div class="card-body p-3">
          <h6 class="mb-2">Latest Updated Posts</h6>

          @forelse(($latestUpdatedPosts ?? collect()) as $p)
            <div class="border rounded p-2 mb-2">
              <div class="d-flex">
                <span class="bg-light rounded d-inline-flex align-items-center justify-content-center me-2"
                      style="width:36px;height:36px;">
                  <i data-feather="clock"></i>
                </span>
                <div class="flex-grow-1">
                  <div class="fw-semibold text-truncate" title="{{ $p->title }}">
                    <a class="text-decoration-none" href="{{ route('dashboard.admin.posts.show', $p->slug) }}">
                      {{ $p->title }}
                    </a>
                  </div>
                  <div class="small text-muted">
                    {{ $p->category->name ?? '-' }} • {{ $p->author->name ?? '-' }}
                  </div>
                  <div class="small text-muted">
                    Updated {{ $p->updated_at->diffForHumans() }}
                    <span class="d-none d-sm-inline">• {{ $p->updated_at->format('d M Y H:i') }}</span>
                  </div>
                </div>
              </div>
            </div>
          @empty
            <div class="text-muted small">No recent updates.</div>
          @endforelse
        </div>
      </div>
    </div>
    
  </div>
@endsection
