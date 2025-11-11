<nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); box-shadow: 0 4px 20px rgba(0,0,0,0.15); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.1);">
    <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center text-white fw-bold" href="{{ route('home') }}" style="text-shadow: 0 2px 4px rgba(0,0,0,0.3);">
            <x-application-logo class="me-3" style="width: auto; height: 45px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));" />
        </a>

        <!-- Hamburger Menu -->
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation" style="background: rgba(255,255,255,0.2);">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item mx-1">
                    <a class="nav-link text-white fw-semibold px-3 py-2 rounded-pill {{ request()->routeIs('home') ? 'active-nav' : 'hover-nav' }}" href="{{ route('home') }}" style="transition: all 0.3s ease;">
                        <i class="fas fa-home me-2"></i>Home
                    </a>
                </li>
                <li class="nav-item mx-1">
                    <a class="nav-link text-white fw-semibold px-3 py-2 rounded-pill {{ request()->routeIs('products.index') ? 'active-nav' : 'hover-nav' }}" href="{{ route('products.index') }}" style="transition: all 0.3s ease;">
                        <i class="fas fa-box me-2"></i>Products
                    </a>
                </li>
                <li class="nav-item mx-1">
                    <a class="nav-link text-white fw-semibold px-3 py-2 rounded-pill hover-nav" href="{{ route('products.index') }}" style="transition: all 0.3s ease;">
                        <i class="fas fa-utensils me-2"></i>Order Now
                    </a>
                </li>
                @auth
                    @if(Auth::user()->role === 'customer')
                        <li class="nav-item mx-1">
                            <a class="nav-link text-white fw-semibold px-3 py-2 rounded-pill position-relative {{ request()->routeIs('cart.index') ? 'active-nav' : 'hover-nav' }}" href="{{ route('cart.index') }}" style="transition: all 0.3s ease;">
                                <i class="fas fa-shopping-cart me-2"></i>Cart
                                @php
                                    $cartCount = \App\Models\Cart::where('user_id', Auth::id())->sum('quantity');
                                @endphp
                                @if($cartCount > 0)
                                    <span class="badge bg-danger position-absolute top-0 end-0 rounded-circle d-flex align-items-center justify-content-center" style="width: 20px; height: 20px; font-size: 0.7rem; transform: translate(50%, -50%); border: 2px solid #667eea;">{{ $cartCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item mx-1">
                            <a class="nav-link text-white fw-semibold px-3 py-2 rounded-pill {{ request()->routeIs('customer.orders') ? 'active-nav' : 'hover-nav' }}" href="{{ route('customer.orders') }}" style="transition: all 0.3s ease;">
                                <i class="fas fa-list me-2"></i>My Orders
                            </a>
                        </li>
                    @elseif(Auth::user()->role === 'vendor')
                        <li class="nav-item mx-1">
                            <a class="nav-link text-white fw-semibold px-3 py-2 rounded-pill {{ request()->routeIs('vendor.dashboard') ? 'active-nav' : 'hover-nav' }}" href="{{ route('vendor.dashboard') }}" style="transition: all 0.3s ease;">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item mx-1">
                            <a class="nav-link text-white fw-semibold px-3 py-2 rounded-pill {{ request()->routeIs('vendor.products.index') ? 'active-nav' : 'hover-nav' }}" href="{{ route('vendor.products.index') }}" style="transition: all 0.3s ease;">
                                <i class="fas fa-box me-2"></i>My Products
                            </a>
                        </li>
                    @elseif(Auth::user()->role === 'rider')
                        <li class="nav-item mx-1">
                            <a class="nav-link text-white fw-semibold px-3 py-2 rounded-pill {{ request()->routeIs('rider.dashboard') ? 'active-nav' : 'hover-nav' }}" href="{{ route('rider.dashboard') }}" style="transition: all 0.3s ease;">
                                <i class="fas fa-motorcycle me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item mx-1">
                            <a class="nav-link text-white fw-semibold px-3 py-2 rounded-pill {{ request()->routeIs('rider.deliveries') ? 'active-nav' : 'hover-nav' }}" href="{{ route('rider.deliveries') }}" style="transition: all 0.3s ease;">
                                <i class="fas fa-truck me-2"></i>My Deliveries
                            </a>
                        </li>
                    @elseif(Auth::user()->role === 'admin')
                        <li class="nav-item mx-1">
                            <a class="nav-link text-white fw-semibold px-3 py-2 rounded-pill {{ request()->routeIs('admin.dashboard') ? 'active-nav' : 'hover-nav' }}" href="{{ route('admin.dashboard') }}" style="transition: all 0.3s ease;">
                                <i class="fas fa-cog me-2"></i>Admin Panel
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

            <!-- Right Side -->
            <ul class="navbar-nav ms-auto">
                @guest
                    <li class="nav-item mx-1">
                        <a class="nav-link text-white fw-semibold px-3 py-2 rounded-pill hover-nav" href="{{ route('login') }}" style="transition: all 0.3s ease;">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                    </li>
                    <li class="nav-item mx-1">
                        <a class="nav-link text-white fw-semibold px-3 py-2 rounded-pill hover-nav" href="{{ route('register') }}" style="transition: all 0.3s ease;">
                            <i class="fas fa-user-plus me-2"></i>Register
                        </a>
                    </li>
                @else
                    <li class="nav-item dropdown mx-1">
                        <a class="nav-link dropdown-toggle text-white fw-semibold px-3 py-2 rounded-pill hover-nav" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="transition: all 0.3s ease;">
                            <i class="fas fa-user-circle me-2 fs-5"></i>{{ Auth::user()->name }}
                            <i class="fas fa-chevron-down ms-2" style="font-size: 0.8rem;"></i>
                        </a>
                        <ul class="dropdown-menu border-0 shadow-lg" aria-labelledby="navbarDropdown" style="background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(248,250,252,0.95) 100%); backdrop-filter: blur(10px); border-radius: 0.75rem; margin-top: 0.5rem;">
                            @if(Auth::user()->role === 'customer')
                                <li><a class="dropdown-item fw-semibold py-3 px-4 rounded-3" href="{{ route('customer.profile') }}" style="color: #667eea; transition: all 0.3s ease;">
                                    <i class="fas fa-user-edit me-3"></i>Profile
                                </a></li>
                            @endif
                            <li><a class="dropdown-item fw-semibold py-3 px-4 rounded-3" href="{{ route('profile.edit') }}" style="color: #667eea; transition: all 0.3s ease;">
                                <i class="fas fa-cog me-3"></i>Settings
                            </a></li>
                            <li><hr class="dropdown-divider my-2"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item fw-semibold py-3 px-4 rounded-3 w-100 text-start border-0" style="color: #dc3545; transition: all 0.3s ease;">
                                        <i class="fas fa-sign-out-alt me-3"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>

    <style>
        .navbar-brand:hover {
            transform: scale(1.02);
            transition: transform 0.3s ease;
        }

        .hover-nav:hover {
            background: rgba(255, 255, 255, 0.2) !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .active-nav {
            background: rgba(255, 255, 255, 0.3) !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            transform: translateY(-2px);
        }

        .dropdown-menu .dropdown-item:hover {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%) !important;
            transform: translateX(5px);
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25);
        }

        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: linear-gradient(135deg, rgba(102, 126, 234, 0.95) 0%, rgba(118, 75, 162, 0.95) 100%);
                backdrop-filter: blur(10px);
                border-radius: 0 0 1rem 1rem;
                margin-top: 1rem;
                padding: 1rem;
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            }

            .nav-item {
                margin: 0.25rem 0;
            }

            .nav-link {
                padding: 0.75rem 1rem !important;
                margin: 0.25rem 0;
            }
        }
    </style>
</nav>
