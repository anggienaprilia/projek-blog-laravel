{{-- @extends('layouts.main') <!--menghubungkan ke layouts/main.blade.php-->

@section('container') <!--mengisi yield 'container' di layouts/main.blade.php-->
    <h1>Halaman About</h1>  
    <h3>{{ $name }}</h3> <!--sintaks blade-->
    <p>{{ $email }}</p>
    <img src="img/{{ $image }}" alt="{{ $name }}" width="200" class="img-thumbnail rounded-circle">
@endsection <!--mengakhiri section 'container'--> --}}

@extends('layouts.main')

@section('container')

{{-- Breadcrumb / Page title --}}
<div class="page-title light-background py-4 mb-5">
  <div class="container d-lg-flex justify-content-between align-items-center">
      <h1 class="mb-2 mb-lg-0">About {{ $blog_name }}</h1>
      <nav class="breadcrumbs">
          <ol class="breadcrumb mb-0">
              <li class="breadcrumb-item"><a href="/">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">About</li>
          </ol>
      </nav>
  </div>
</div>

<div class="container">
  {{-- Hero: SATU gambar kiri + judul & tabs kanan --}}
    <div class="row align-items-lg-start gx-5 gy-0 about-hero">

    <div class="col-lg-5">
      <img
        src="{{ asset('img/' . $image) }}"
        alt="About {{ $blog_name }}"
        class="img-fluid rounded-3 shadow-sm"
      >
    </div>
    <div class="col">
      <h2 class="mb-3">{{ $headline }}</h2>

      {{-- Tabs: Description | Features | Vision --}}
      <ul class="nav nav-tabs border-0 gap-3" id="aboutTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="tab-description"
                  data-bs-toggle="tab" data-bs-target="#pane-description"
                  type="button" role="tab" aria-controls="pane-description" aria-selected="true">
            Description
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="tab-features"
                  data-bs-toggle="tab" data-bs-target="#pane-features"
                  type="button" role="tab" aria-controls="pane-features" aria-selected="false">
            Features
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="tab-vision"
                  data-bs-toggle="tab" data-bs-target="#pane-vision"
                  type="button" role="tab" aria-controls="pane-vision" aria-selected="false">
            Vision
          </button>
        </li>
      </ul>

      <div class="tab-content pt-3" id="aboutTabsContent">
        {{-- Tab 1: Description --}}
        <div class="tab-pane fade show active" id="pane-description" role="tabpanel" aria-labelledby="tab-description">
          <p class="about-sublead mb-0">{{ $description }}</p>
        </div>

        {{-- Tab 2: Features --}}
        <div class="tab-pane fade" id="pane-features" role="tabpanel" aria-labelledby="tab-features">
          <ul class="checklist list-unstyled ms-1 mb-0">
            @foreach ($features as $feature)
              <li class="mb-3">{{ $feature }}</li>
            @endforeach
          </ul>
        </div>

        {{-- Tab 3: Vision --}}
        <div class="tab-pane fade" id="pane-vision" role="tabpanel" aria-labelledby="tab-vision">
          <p class="mb-0">{{ $vision }}</p>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

