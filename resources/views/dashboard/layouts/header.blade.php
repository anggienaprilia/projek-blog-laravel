<header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">Ryu BLOG</a>
    <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse"
        data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <input class="form-control form-control-dark w-100" type="text" placeholder="Search" aria-label="Search">

    <!-- Dropdown di bagian kanan -->
    <ul class="navbar-nav px-3 ms-auto">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-white" href="#" id="userDropdown" role="button"
                data-bs-toggle="dropdown" aria-expanded="false">
                <span data-feather="user"></span> Menu
            </a>
            <!-- Dropdown: melayang, tidak mendorong header -->
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark position-absolute"
                aria-labelledby="userDropdown" style="top:100%; right:0;">
                
                <!-- Home link -->
                <li>
                    <a class="dropdown-item {{ Request::is('/') ? 'active' : '' }}" href="/">
                        <span data-feather="home"></span></i> Home
                    </a>
                </li>

                <li><hr class="dropdown-divider"></li>

                <!-- Logout button -->
                <li>
                    <form action="/logout" method="post" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <span data-feather="log-out"></span></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </li>
    </ul>
</header>
