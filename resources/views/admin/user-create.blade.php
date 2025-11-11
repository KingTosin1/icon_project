<x-app-layout>
    <div class="container-fluid py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh;">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="fw-bold mb-1 text-white">Create New User</h1>
                        <p class="text-white-50 mb-0">Add a new user to the system</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.users') }}" class="btn btn-outline-light">
                            <i class="fas fa-arrow-left me-1"></i>Back to Users
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-lg" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-header bg-gradient-success text-white" style="background: linear-gradient(45deg, #28a745, #1e7e34);">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-user-plus me-2"></i>Create New User
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('admin.users.store') }}" class="enhanced-form">
                            @csrf

                            <!-- Basic Information -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="fw-bold text-primary mb-3">
                                        <i class="fas fa-info-circle me-2"></i>Basic Information
                                    </h6>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label fw-semibold">Full Name *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control enhanced-input" id="name" name="name" value="{{ old('name') }}" required>
                                    </div>
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label fw-semibold">Email Address *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" class="form-control enhanced-input" id="email" name="email" value="{{ old('email') }}" required>
                                    </div>
                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label fw-semibold">Phone Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        <input type="tel" class="form-control enhanced-input" id="phone" name="phone" value="{{ old('phone') }}">
                                    </div>
                                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="role" class="form-label fw-semibold">Role *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                                        <select class="form-select enhanced-input" id="role" name="role" required>
                                            <option value="customer" {{ old('role') === 'customer' ? 'selected' : '' }}>Customer</option>
                                            <option value="vendor" {{ old('role') === 'vendor' ? 'selected' : '' }}>Vendor</option>
                                            <option value="rider" {{ old('role') === 'rider' ? 'selected' : '' }}>Rider</option>
                                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                                        </select>
                                    </div>
                                    <x-input-error :messages="$errors->get('role')" class="mt-2" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label fw-semibold">Password *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control enhanced-input" id="password" name="password" required>
                                    </div>
                                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="password_confirmation" class="form-label fw-semibold">Confirm Password *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control enhanced-input" id="password_confirmation" name="password_confirmation" required>
                                    </div>
                                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Vendor Information -->
                            <div class="row mb-4 vendor-fields" id="vendorFields" style="display: none;">
                                <div class="col-12">
                                    <h6 class="fw-bold text-success mb-3">
                                        <i class="fas fa-store me-2"></i>Vendor Information
                                    </h6>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="business_name" class="form-label fw-semibold">Business Name *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-building"></i></span>
                                        <input type="text" class="form-control enhanced-input" id="business_name" name="business_name" value="{{ old('business_name') }}">
                                    </div>
                                    <x-input-error :messages="$errors->get('business_name')" class="mt-2" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="business_phone" class="form-label fw-semibold">Business Phone *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-phone-office"></i></span>
                                        <input type="tel" class="form-control enhanced-input" id="business_phone" name="business_phone" value="{{ old('business_phone') }}">
                                    </div>
                                    <x-input-error :messages="$errors->get('business_phone')" class="mt-2" />
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="business_address" class="form-label fw-semibold">Business Address *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                        <textarea class="form-control enhanced-input" id="business_address" name="business_address" rows="3">{{ old('business_address') }}</textarea>
                                    </div>
                                    <x-input-error :messages="$errors->get('business_address')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Rider Information -->
                            <div class="row mb-4 rider-fields" id="riderFields" style="display: none;">
                                <div class="col-12">
                                    <h6 class="fw-bold text-warning mb-3">
                                        <i class="fas fa-motorcycle me-2"></i>Rider Information
                                    </h6>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="vehicle_type" class="form-label fw-semibold">Vehicle Type *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-car"></i></span>
                                        <input type="text" class="form-control enhanced-input" id="vehicle_type" name="vehicle_type" value="{{ old('vehicle_type') }}">
                                    </div>
                                    <x-input-error :messages="$errors->get('vehicle_type')" class="mt-2" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="license_number" class="form-label fw-semibold">License Number *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                        <input type="text" class="form-control enhanced-input" id="license_number" name="license_number" value="{{ old('license_number') }}">
                                    </div>
                                    <x-input-error :messages="$errors->get('license_number')" class="mt-2" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="vehicle_number" class="form-label fw-semibold">Vehicle Number *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                                        <input type="text" class="form-control enhanced-input" id="vehicle_number" name="vehicle_number" value="{{ old('vehicle_number') }}">
                                    </div>
                                    <x-input-error :messages="$errors->get('vehicle_number')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary">
                                            <i class="fas fa-times me-2"></i>Cancel
                                        </a>
                                        <button type="submit" class="btn btn-success btn-lg px-4 hover-lift">
                                            <i class="fas fa-user-plus me-2"></i>Create User
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Show/hide role-specific fields based on selected role
        document.getElementById('role').addEventListener('change', function() {
            const selectedRole = this.value;
            const vendorFields = document.getElementById('vendorFields');
            const riderFields = document.getElementById('riderFields');

            if (vendorFields) {
                vendorFields.style.display = selectedRole === 'vendor' ? 'block' : 'none';
                // Toggle required attributes
                const vendorInputs = vendorFields.querySelectorAll('input, textarea');
                vendorInputs.forEach(input => {
                    input.required = selectedRole === 'vendor';
                });
            }

            if (riderFields) {
                riderFields.style.display = selectedRole === 'rider' ? 'block' : 'none';
                // Toggle required attributes
                const riderInputs = riderFields.querySelectorAll('input');
                riderInputs.forEach(input => {
                    input.required = selectedRole === 'rider';
                });
            }
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('role').dispatchEvent(new Event('change'));
        });
    </script>

    <style>
        .enhanced-input {
            border: 2px solid rgba(0,0,0,0.1);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .enhanced-input:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40,167,69,0.25);
            transform: translateY(-2px);
        }
        .input-group-text {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 2px solid rgba(0,0,0,0.1);
            color: #6c757d;
        }
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15) !important;
        }
        .vendor-fields, .rider-fields {
            display: none;
            border-left: 4px solid;
            padding-left: 1rem;
            margin-left: 0.5rem;
        }
        .vendor-fields {
            border-left-color: #28a745;
        }
        .rider-fields {
            border-left-color: #ffc107;
        }
    </style>
</x-app-layout>
