<x-app-layout>
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="profile-header-gradient rounded-3 p-4 text-white position-relative overflow-hidden">
                    <div class="header-bg-pattern position-absolute top-0 start-0 w-100 h-100"></div>
                    <div class="position-relative">
                        <div class="animate-fade-in">
                            <h1 class="fw-bold mb-1 display-5">My Profile</h1>
                            <p class="text-white-50 mb-0 fs-5">Manage your account information</p>
                        </div>
                    </div>
                    <div class="header-shape position-absolute bottom-0 end-0 opacity-25 animate-float"></div>
                </div>
            </div>
        </div>

        <div class="row animate-fade-in-section">
            <!-- Profile Form -->
            <div class="col-lg-8 mb-4">
                <div class="card border-0 shadow-lg profile-form-card">
                    <div class="card-header bg-gradient-primary text-white position-relative overflow-hidden">
                        <div class="card-header-pattern position-absolute top-0 start-0 w-100 h-100"></div>
                        <div class="position-relative">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-user-edit me-2"></i>Personal Information
                            </h5>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('customer.profile.update') }}" class="enhanced-form">
                            @csrf
                            @method('PATCH')

                            <!-- Name -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label fw-semibold">Full Name *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control enhanced-input" id="name" name="name" value="{{ old('name', Auth::user()->name) }}" required>
                                    </div>
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-semibold">Email Address *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" class="form-control enhanced-input" id="email" name="email" value="{{ old('email', Auth::user()->email) }}" required>
                                    </div>
                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="phone" class="form-label fw-semibold">Phone Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        <input type="tel" class="form-control enhanced-input" id="phone" name="phone" value="{{ old('phone', Auth::user()->phone) }}">
                                    </div>
                                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                                </div>
                                <div class="col-md-6">
                                    <label for="date_of_birth" class="form-label fw-semibold">Date of Birth</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                        <input type="date" class="form-control enhanced-input" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', Auth::user()->date_of_birth?->format('Y-m-d')) }}">
                                    </div>
                                    <x-input-error :messages="$errors->get('date_of_birth')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Address -->
                            <div class="mb-3">
                                <label for="address" class="form-label fw-semibold">Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                    <textarea class="form-control enhanced-input" id="address" name="address" rows="3" placeholder="Enter your full address">{{ old('address', Auth::user()->address) }}</textarea>
                                </div>
                                <x-input-error :messages="$errors->get('address')" class="mt-2" />
                            </div>

                            <!-- City and State -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="city" class="form-label fw-semibold">City</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-city"></i></span>
                                        <input type="text" class="form-control enhanced-input" id="city" name="city" value="{{ old('city', Auth::user()->city) }}" placeholder="Enter your city">
                                    </div>
                                    <x-input-error :messages="$errors->get('city')" class="mt-2" />
                                </div>
                                <div class="col-md-6">
                                    <label for="state" class="form-label fw-semibold">State</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-map"></i></span>
                                        <input type="text" class="form-control enhanced-input" id="state" name="state" value="{{ old('state', Auth::user()->state) }}" placeholder="Enter your state">
                                    </div>
                                    <x-input-error :messages="$errors->get('state')" class="mt-2" />
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg px-4 hover-lift">
                                <i class="fas fa-save me-2"></i>Update Profile
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Profile Sidebar -->
            <div class="col-lg-4">
                <!-- Profile Picture -->
                <div class="card border-0 shadow-lg mb-4 profile-card">
                    <div class="card-body text-center p-4">
                        <div class="profile-avatar mb-3 position-relative">
                            @if(Auth::user()->profile_picture)
                                <img src="{{ Auth::user()->profile_picture }}" alt="Profile Picture" class="rounded-circle avatar-image" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #fff; box-shadow: 0 8px 25px rgba(0,0,0,0.15);">
                            @else
                                <div class="avatar-placeholder rounded-circle d-flex align-items-center justify-content-center bg-gradient-primary text-white avatar-image" style="width: 120px; height: 120px; font-size: 3rem; border: 4px solid #fff; box-shadow: 0 8px 25px rgba(0,0,0,0.15);">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="avatar-status position-absolute bottom-0 end-0">
                                <span class="badge bg-success rounded-circle p-2">
                                    <i class="fas fa-check" style="font-size: 0.7rem;"></i>
                                </span>
                            </div>
                        </div>
                        <h5 class="fw-bold mb-1">{{ Auth::user()->name }}</h5>
                        <p class="text-muted mb-3">{{ Auth::user()->email }}</p>
                        <span class="badge bg-primary px-3 py-2 fs-6">Customer</span>
                    </div>
                </div>

                <!-- Account Stats -->
                <div class="card border-0 shadow-lg mb-4 stats-card">
                    <div class="card-header bg-gradient-secondary text-white position-relative overflow-hidden">
                        <div class="card-header-pattern position-absolute top-0 start-0 w-100 h-100"></div>
                        <div class="position-relative">
                            <h6 class="mb-0 fw-bold">
                                <i class="fas fa-chart-line me-2"></i>Account Statistics
                            </h6>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="row text-center">
                            <div class="col-6 mb-4">
                                <div class="stat-card-item p-3 rounded-3 hover-lift">
                                    <div class="stat-icon mb-2">
                                        <i class="fas fa-shopping-cart text-primary" style="font-size: 1.8rem;"></i>
                                    </div>
                                    <h4 class="fw-bold mb-1 text-primary">{{ $stats['total_orders'] ?? 0 }}</h4>
                                    <small class="text-muted fw-semibold">Total Orders</small>
                                </div>
                            </div>
                            <div class="col-6 mb-4">
                                <div class="stat-card-item p-3 rounded-3 hover-lift">
                                    <div class="stat-icon mb-2">
                                        <i class="fas fa-heart text-danger" style="font-size: 1.8rem;"></i>
                                    </div>
                                    <h4 class="fw-bold mb-1 text-danger">{{ $stats['wishlist_count'] ?? 0 }}</h4>
                                    <small class="text-muted fw-semibold">Wishlist Items</small>
                                </div>
                            </div>
                            <div class="col-6 mb-4">
                                <div class="stat-card-item p-3 rounded-3 hover-lift">
                                    <div class="stat-icon mb-2">
                                        <i class="fas fa-star text-warning" style="font-size: 1.8rem;"></i>
                                    </div>
                                    <h4 class="fw-bold mb-1 text-warning">{{ $stats['reviews_count'] ?? 0 }}</h4>
                                    <small class="text-muted fw-semibold">Reviews</small>
                                </div>
                            </div>
                            <div class="col-6 mb-4">
                                <div class="stat-card-item p-3 rounded-3 hover-lift">
                                    <div class="stat-icon mb-2">
                                        <i class="fas fa-dollar-sign text-success" style="font-size: 1.8rem;"></i>
                                    </div>
                                    <h4 class="fw-bold mb-1 text-success">₦{{ number_format($stats['total_spent'] ?? 0, 2) }}</h4>
                                    <small class="text-muted fw-semibold">Total Spent</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card border-0 shadow-lg actions-card">
                    <div class="card-header bg-gradient-info text-white position-relative overflow-hidden">
                        <div class="card-header-pattern position-absolute top-0 start-0 w-100 h-100"></div>
                        <div class="position-relative">
                            <h6 class="mb-0 fw-bold">
                                <i class="fas fa-bolt me-2"></i>Quick Actions
                            </h6>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-grid gap-3">
                            <a href="{{ route('customer.orders') }}" class="btn btn-outline-primary btn-sm hover-lift action-btn">
                                <i class="fas fa-list me-2"></i>My Orders
                            </a>
                            <a href="{{ route('customer.cart') }}" class="btn btn-outline-primary btn-sm hover-lift action-btn">
                                <i class="fas fa-shopping-cart me-2"></i>My Cart
                            </a>
                            <a href="{{ route('customer.wishlist') }}" class="btn btn-outline-primary btn-sm hover-lift action-btn">
                                <i class="fas fa-heart me-2"></i>Wishlist
                            </a>
                            <a href="{{ route('customer.addresses') }}" class="btn btn-outline-primary btn-sm hover-lift action-btn">
                                <i class="fas fa-map-marker-alt me-2"></i>Addresses
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Change Password Section -->
        <div class="row mt-4 animate-fade-in-section">
            <div class="col-12">
                <div class="card border-0 shadow-lg password-card">
                    <div class="card-header bg-gradient-warning text-white position-relative overflow-hidden">
                        <div class="card-header-pattern position-absolute top-0 start-0 w-100 h-100"></div>
                        <div class="position-relative">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-shield-alt me-2"></i>Change Password
                            </h5>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('customer.password.update') }}" class="enhanced-form">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="current_password" class="form-label fw-semibold">Current Password *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control enhanced-input" id="current_password" name="current_password" placeholder="Enter current password" required>
                                    </div>
                                    <x-input-error :messages="$errors->get('current_password')" class="mt-2" />
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="password" class="form-label fw-semibold">New Password *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                                        <input type="password" class="form-control enhanced-input" id="password" name="password" placeholder="Enter new password" required>
                                    </div>
                                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="password_confirmation" class="form-label fw-semibold">Confirm New Password *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                                        <input type="password" class="form-control enhanced-input" id="password_confirmation" name="password_confirmation" placeholder="Confirm new password" required>
                                    </div>
                                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-warning btn-lg px-4 hover-lift">
                                    <i class="fas fa-save me-2"></i>Update Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Enhanced Profile Page Styles */
        .profile-header-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .header-bg-pattern {
            background-image:
                radial-gradient(circle at 25% 25%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            background-size: 50px 50px;
        }

        .header-shape {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            backdrop-filter: blur(10px);
        }

        .animate-fade-in {
            animation: fadeInUp 0.8s ease-out;
        }

        .animate-fade-in-section {
            animation: fadeInUp 1s ease-out 0.2s both;
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .bg-gradient-primary {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        }

        .bg-gradient-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        }

        .bg-gradient-info {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        }

        .bg-gradient-warning {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        }

        .card-header-pattern {
            background-image:
                linear-gradient(45deg, rgba(255, 255, 255, 0.1) 25%, transparent 25%),
                linear-gradient(-45deg, rgba(255, 255, 255, 0.1) 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, rgba(255, 255, 255, 0.1) 75%),
                linear-gradient(-45deg, transparent 75%, rgba(255, 255, 255, 0.1) 75%);
            background-size: 20px 20px;
            background-position: 0 0, 0 10px, 10px -10px, -10px 0px;
        }

        .enhanced-input {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }

        .enhanced-input:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
            background: #fff;
            transform: translateY(-2px);
        }

        .input-group-text {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 2px solid #e9ecef;
            color: #6c757d;
        }

        .hover-lift {
            transition: all 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
        }

        .avatar-image {
            transition: all 0.3s ease;
        }

        .avatar-image:hover {
            transform: scale(1.05);
        }

        .stat-card-item {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .stat-card-item:hover {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .action-btn {
            border: 2px solid #e9ecef;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            border-color: #4e73df;
            color: white;
            transform: translateY(-2px);
        }

        .profile-card, .stats-card, .actions-card, .password-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }

        .profile-form-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .profile-header-gradient {
                padding: 2rem 1rem;
            }

            .animate-fade-in h1 {
                font-size: 2rem;
            }

            .avatar-image {
                width: 100px !important;
                height: 100px !important;
                font-size: 2.5rem !important;
            }

            .stat-card-item {
                margin-bottom: 1rem;
            }

            .enhanced-input {
                padding: 0.5rem 0.75rem;
            }
        }

        @media (max-width: 576px) {
            .row {
                --bs-gutter-x: 0.5rem;
            }

            .col-md-6 {
                padding: 0 0.25rem;
            }

            .input-group {
                flex-direction: column;
            }

            .input-group-text {
                border-radius: 8px 8px 0 0;
                border-bottom: none;
            }

            .enhanced-input {
                border-radius: 0 0 8px 8px;
                border-top: none;
            }
        }
    </style>
</x-app-layout>
