<!-- Styled Register Page -->
<x-guest-layout>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            animation: fadeIn 0.6s ease-in-out;
        }

        .card-box {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
            width: 100%;
            max-width: 430px;
            overflow: hidden;
            
        }

        .card-header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            padding: 30px 25px;
            text-align: center;
        }

        .card-header h2 {
            font-size: 22px;
            font-weight: 600;
            
        }

        .card-body {
            padding: 30px 30px;
        }

        input, select {
            border: 2px solid #e5e7eb !important;
            border-radius: 10px !important;
            padding: 12px 45px 12px 40px !important;
            font-size: 14px;
            width: 100%;
        }

        input:focus, select:focus {
            border-color: #4f46e5 !important;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.15) !important;
        }

        .input-icon {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 15px;
        }

        .btn-register {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            padding: 12px;
            width: 100%;
            color: white;
            font-weight: 600;
            border-radius: 10px;
            transition: .3s;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(79,70,229,0.35);
        }

        .card-footer {
            text-align: center;
            padding: 20px;
            background: #f9fafb;
        }

        @keyframes fadeIn { from {opacity:0;} to {opacity:1;} }
    </style>

    <div class="card-box">
        <div class="card-header">
            <i class="fas fa-user-plus fa-3x mb-2"></i>
            <h2>Create Account</h2>
            <p class="text-sm text-white/90">Join and start your journey</p>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div class="form-group">
                    <i class="fas fa-user input-icon"></i>
                    <x-text-input id="name" type="text" name="name" placeholder="Full Name" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="form-group">
                    <i class="fas fa-envelope input-icon"></i>
                    <x-text-input id="email" type="email" name="email" placeholder="Email Address" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="form-group">
                    <i class="fas fa-lock input-icon"></i>
                    <x-text-input id="password" type="password" name="password" placeholder="Password" required />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="form-group">
                    <i class="fas fa-lock input-icon"></i>
                    <x-text-input id="password_confirmation" type="password" name="password_confirmation" placeholder="Confirm Password" required />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="form-group">
                    <i class="fas fa-user-tag input-icon"></i>
                    <select name="role" class="w-full" required>
                        <option value="">Select Your Role</option>
                        <option value="customer">🍽️ Customer - Shop & browse delicious food</option>
                        <option value="vendor">🏪 Vendor - Sell your amazing products</option>
                        <option value="rider">🚴 Rider - Deliver orders with speed</option>
                    </select>
                    <x-input-error :messages="$errors->get('role')" class="mt-2" />
                </div>

                <button class="btn-register">
                    <i class="fas fa-rocket me-2"></i> Start Your Journey
                </button>
            </form>
        </div>

        <div class="card-footer">
            <p class="text-sm">
                Already have an account?
                <a href="{{ route('login') }}" class="text-indigo-600 font-semibold">Sign in</a>
            </p>
        </div>
    </div>
</x-guest-layout>
