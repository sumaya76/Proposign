<header class="header-transparent header-transparent-3">
    <div class="header-sticky menu-area">
        <div class="container">
            <div class="menu-bg">
                <div class="row align-items-center">
                    <div class="col-xl-2 col-lg-2 col-md-3 col-6">
                        <div class="logo">
                            <a href="{{ route('home') }}"><img
                                    src="{{ getSetting('app-logo') != null ? asset(getSetting('app-logo')->value) : '' }}"
                                    alt=""></a>
                        </div>
                    </div>
                    <div class="col-xl-10 col-lg-10 col-md-9 col-6">
                        <div class="side-menu-icon d-lg-none text-end">
                            <a href="javascript:void(0)" class="info-toggle-btn f-right sidebar-toggle-btn"><i><i
                                        class="fas fa-bars"></i></i></a>
                        </div>

                        <div class="main-menu f-right">
                            <nav id="mobile-menu">
                                <ul>
                                    <li><a href="{{ route('home') }}"
                                            class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                                    <li><a href="{{ route('work') }}"
                                            class="{{ request()->routeIs('work') ? 'active' : '' }}">How It Works</a>
                                    </li>
                                    <!--<li>-->
                                    <!--    <a class="{{ request()->routeIs('templates*') ? 'active' : '' }}"> PS Templates </a>-->
                                    <!--    <ul class="sub-menu">-->
                                    <!--        <li><a class="{{ request()->routeIs('templates') ? 'active' : '' }}" href="{{ route('templates') }}">PS Templates</a></li>-->
                                    <!--        @if (auth()->check())-->
                                    <!--            <li><a href="{{ route('users.index', ['check' => 'ai-proposal-create']) }}">Create AI Contract </a></li>-->
                                    <!--        @else-->
                                    <!--            <li><a href="#" data-bs-toggle="modal" data-bs-target="#login" data-redirect="ai-proposal-create">Create AI Contract </a></li>-->
                                    <!--        @endif-->

                                    <!--    </ul>-->
                                    <!--</li>-->
                                    {{-- </ul> --}}
                                    
                                    <li><a href="javascript:void(0)">PS Templates</a>
                                        <ul class="sub-menu">
                                            <li><a href="{{ route('templates') }}" class="{{ request()->routeIs('templates') ? 'active' : '' }}">PS Templates</a></li>
                                            @if (auth()->check())
                                                <li><a href="{{ route('users.index', ['check' => 'ai-proposal-create']) }}">Create AI Contract </a></li>
                                            @else
                                                <li><span data-bs-toggle="modal" data-bs-target="#login" data-redirect="ai-proposal-create" style="cursor: pointer">Create AI Contract </span></li>
                                            @endif
                                        </ul>

                                    </li>

                                    <li><a href="{{ route('resource') }}"
                                            class="{{ request()->routeIs('resource') ? 'active' : '' }}">Resources</a>
                                    </li>
                                    <li><a href="{{ route('pricing') }}"
                                            class="{{ request()->routeIs('pricing') ? 'active' : '' }}">Plan &
                                            Pricing</a></li>
                                    <li><a href="{{ route('blog') }}"
                                            class="{{ request()->routeIs('blog') ? 'active' : '' }}">Blog</a></li>
                                    <li><a href="{{ route('contact') }}"
                                            class="{{ request()->is('contact') ? 'active' : '' }}">Contact Us</a></li>
                                    <li>
                                        <div class="login-box-two">
                                            @if (auth()->check())
                                                @if (auth()->user()->hasRole('Admin'))
                                                    <button type="button" class="bg-theme theme-btn rounded-0 border-0"
                                                        onclick="window.open('{{ route('super-admin.index') }}', '_self')">
                                                        Dashboard
                                                    </button>
                                                @else
                                                    <button type="button" class="bg-theme theme-btn rounded-0 border-0"
                                                        onclick="window.open('{{ route('users.index') }}', '_self')">
                                                        Dashboard
                                                    </button>
                                                @endif
                                            @else
                                                <button type="button" class="bg-theme theme-btn rounded-0 border-0"
                                                    data-bs-toggle="modal" data-bs-target="#login"> Login </button>
                                            @endif
                                        </div>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- <header>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow">
      <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
          <img src="{{ asset(getSetting('app-logo')->value) }}" height="35">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" aria-current="page"href="{{ route('home') }}">Vodcast</a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('categories') ? 'active' : '' }}" href="{{ route('categories') }}">Category</a>
            </li>
            <li class="nav-item">
               <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('search') ? 'active' : '' }}" href="{{ route('search') }}"><i class="fa-sharp fa-solid fa-magnifying-glass fa-fade"></i></a>
            </li>
            <div class="ms-3">
                @if (auth()->check())
                    @if (auth()->user()->hasRole('Admin'))
                        <a class="text-white btn bg-primary-500  transition rounded-md px-2 cursor-pointer py-2" href="{{ route('super-admin.index') }}">Admin Dashboard</a>
                    @else
                        @if (request()->is('users') || request()->is('users/*'))
                            <ul class="navbar-nav ml-auto">
                                <li class="nav-item dropdown no-arrow">
                                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                            {{ getUserName() }}
                                        </span>
                                        <img class="img-profile rounded-circle" src="{{ getAvatar() }}" style="max-width: 30xp !important;">
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                        <a class="dropdown-item" href="{{ route('users.index') }}">
                                            <i class="fas fa-tachometer-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                            Dashboard
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="{{ route('super-admin.profile.detail') }}">
                                            <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                            Profile
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                            Logout
                                        </a>
                                    </div>
                                </li>
                            </ul>
                        @else
                            <a class="text-white btn bg-primary-500  transition rounded-md px-2 cursor-pointer py-2" href="{{ route('users.index') }}">Dashboard</a>
                        @endif
                    @endif
                @else
                    <a class="text-white btn bg-primary-500 transition rounded-md px-2 cursor-pointer py-2" href="{{ route('login') }}">Sign in</a>
                @endif

            </div>

          </ul>
        </div>
      </div>
    </nav>
  </header> --}}


  <script>
    document.addEventListener('DOMContentLoaded', function () {
        const loginModal = document.getElementById('login');

        // Only add listener if modal exists
        if (loginModal) {
            loginModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const redirect = button.getAttribute('data-redirect');
                const input = loginModal.querySelector('#template_data_id');
                if (input && redirect) {
                    input.value = redirect;
                }
            });
        }
    });
</script>
