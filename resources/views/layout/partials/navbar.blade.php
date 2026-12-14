<!-- Navbar -->
<nav class="navbar navbar-top navbar-expand-lg navbar-dark" id="navbar-main">
    <div class="container-fluid px-3 px-md-4">
        <!-- Toggler & Brand for Mobile / Tablet -->
        <div class="d-flex align-items-center justify-content-between w-100 d-lg-none mb-0 pt-2 pb-2">
            <!-- Hamburger Toggler (Left) -->
            <button class="navbar-toggler p-0 border-0" type="button" data-toggle="collapse"
                data-target="#sidenav-collapse-main" aria-controls="sidenav-main" aria-expanded="false"
                aria-label="Toggle navigation">
                <i class="fas fa-bars text-white" style="font-size: 1.25rem;"></i>
            </button>



            <!-- Profile Dropdown (Right) -->
            <ul class="navbar-nav align-items-center">
                <li class="nav-item dropdown">
                    <a class="nav-link p-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <div class="media align-items-center">
                            <span class="avatar avatar-sm rounded-circle shadow-sm" style="width: 32px; height: 32px;">
                                <img alt="Profile" src="{{ asset('img/profile.jpg') }}">
                            </span>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right shadow-lg mt-2" style="position: absolute !important;">
                        <div class="dropdown-header noti-title">
                            <h6 class="text-overflow m-0">Welcome!</h6>
                        </div>
                        <div class="dropdown-divider"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item py-2">
                                <i class="ni ni-user-run mr-2"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </li>
            </ul>
        </div>

        <!-- Brand (Desktop) -->
        <div class="mb-0 text-white d-none d-lg-flex align-items-center" style="cursor: default; user-select: none; opacity: 0.9;">
            <i class="fas fa-thermometer-half mr-2" style="font-size: 1.2rem; color: #ffce67;"></i>
            <span style="letter-spacing: 1px; text-transform: uppercase; font-size: 0.9rem; font-weight: 700;">Monitoring Suhu</span>
        </div>
        <!-- User (Desktop) -->
        <ul class="navbar-nav align-items-center d-none d-lg-flex">
            <li class="nav-item dropdown">
                <a class="nav-link pr-0 user-profile-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true"
                    aria-expanded="false">
                    <div class="media align-items-center">
                        <span class="avatar avatar-sm rounded-circle">
                            <img alt="Image placeholder" src="{{ asset('img\profile.jpg') }}">
                        </span>
                        <div class="media-body ml-2 d-none d-lg-block">
                            <span class="mb-0 text-sm  font-weight-bold">Hello,
                                {{ auth()->check() ? auth()->user()->name : 'Admin' }}</span>
                        </div>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right">
                    <div class=" dropdown-header noti-title">
                        <h6 class="text-overflow m-0">Welcome!</h6>
                    </div>

                    <div class="dropdown-divider"></div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item" style="cursor: pointer;">
                            <i class="ni ni-user-run"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </div>
</nav>
