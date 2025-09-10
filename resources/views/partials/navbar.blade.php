{{-- <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
        <div class="container">
            <a class="navbar-brand" href="/">RYG posts</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ ($active === "home") ? 'active' : '' }}" href="/">Home</a> <!--jika $active adalah "Home", maka tambahkan class 'active' pada elemen ini-->
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ ($active === "about") ? 'active' : '' }}" href="/about">About</a> <!--jika $active adalah "About", maka tambahkan class 'active' pada elemen ini-->
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ ($active === "posts") ? 'active' : '' }}" href="/posts">Posts</a> <!--jika $active adalah "posts", maka tambahkan class 'active' pada elemen ini-->
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ ($active === "categories") ? 'active' : '' }}" href="/categories">Categories</a> <!--jika $active adalah "posts", maka tambahkan class 'active' pada elemen ini-->
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Welcome back, {{ auth()->user()->name }}    
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/dashboard"><i class="bi bi-layout-text-sidebar-reverse"></i> My Dashboard</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <form action="/logout" method="post">
                                    @csrf
                                    <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right"></i> Logout</a></button>
                                </form> 
                            </ul>
                        </li>
                    @else
                    <li class="nav-item">
                        <a href="/login" class="nav-link {{ ($active === "login") ? 'active' : '' }}"><i class="bi bi-box-arrow-in-right"></i>Login</a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav> --}}

<header id="header" class="header d-flex align-items-center sticky-top">
  <div class="container-fluid container-xl position-relative d-flex align-items-center">

    <!-- Logo -->
    <a href="{{ url('/') }}" class="logo d-flex align-items-center me-auto">
      <h1 class="sitename">RYG Blog</h1>
    </a>

    <!-- Navigation Menu -->
    <nav id="navmenu" class="navmenu">
      <ul>
        <li>
          <a href="{{ url('/') }}" class="{{ ($active === 'home') ? 'active' : '' }}">Home</a>
        </li>
        <li>
          <a href="{{ url('/about') }}" class="{{ ($active === 'about') ? 'active' : '' }}">About</a>
        </li>
        <li>
          <a href="{{ url('/posts') }}" class="{{ ($active === 'posts') ? 'active' : '' }}">Posts</a>
        </li>
        <li>
          <a href="{{ url('/categories') }}" class="{{ ($active === 'categories') ? 'active' : '' }}">Categories</a>
        </li>

        @auth
          <li class="dropdown ms-3">
            <a href="#">
              <i class="bi bi-person-circle"></i>
              <span>Welcome back, {{ auth()->user()->name }}</span>
              <i class="bi bi-chevron-down toggle-dropdown"></i>
            </a>
            <ul>
              <li>
                <a href="/dashboard" class="d-flex align-items-center gap-1">
                  <i class="bi bi-layout-text-sidebar-reverse"></i>
                  <span>My Dashboard</span>
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form action="/logout" method="post" class="m-0">
                  @csrf
                  <button type="submit" class="dropdown-item d-flex align-items-center gap-1 p-4">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                  </button>
                </form>
              </li>
            </ul>
          </li>
          
        @else
          <li>
            <a href="/login" class="{{ ($active === 'login') ? 'active' : '' }}">
              <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
          </li>
        @endauth

      </ul>

      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>

  </div>
</header>



