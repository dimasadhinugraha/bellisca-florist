@extends('admin.layouts.app')

@section('title', 'Reset Password - Admin')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gray-50 px-4">
        <div class="max-w-md w-full">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center mb-4">
                    <img src="{{ asset('image/logo.jpeg') }}" alt="Bellisca Logo"
                        class="h-24 w-24 object-cover rounded-xl border border-gray-200 shadow-sm">
                </div>
                <h1 class="font-serif text-2xl font-bold text-accent tracking-tight mb-1">Bellisca Florist</h1>
                <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-widest">Reset Password</p>
            </div>

            <!-- Reset Password Card -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-8">
                <h2
                    class="text-sm font-bold text-gray-900 uppercase tracking-widest mb-6 pb-4 border-b border-gray-100 text-center">
                    Create New Password
                </h2>

                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-lg">
                        <div class="flex items-center gap-2 text-red-700 text-sm">
                            <i class="fas fa-exclamation-circle text-xs"></i>
                            <span class="font-medium">{{ $errors->first() }}</span>
                        </div>
                    </div>
                @endif

                <form action="{{ route('admin.password.update') }}" method="POST">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-5">
                        <label for="email" class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">
                            Email Address
                        </label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                            <input type="email" id="email" name="email" value="{{ $email ?? old('email') }}"
                                class="w-full pl-11 pr-4 py-3 text-sm text-gray-700 border border-gray-200 rounded-lg focus:border-accent focus:ring-0 outline-none bg-gray-50/30 transition"
                                placeholder="Enter your email" required readonly>
                        </div>
                    </div>

                    <div class="mb-5">
                        <label for="password"
                            class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">
                            New Password
                        </label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                            <input type="password" id="password" name="password"
                                class="w-full pl-11 pr-12 py-3 text-sm text-gray-700 border border-gray-200 rounded-lg focus:border-accent focus:ring-0 outline-none bg-gray-50/30 transition"
                                placeholder="Minimum 8 characters" required autofocus>
                            <button type="button" onclick="togglePassword('password', 'eye-icon')"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-accent transition">
                                <i id="eye-icon" class="fas fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-8">
                        <label for="password_confirmation"
                            class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">
                            Confirm Password
                        </label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="w-full pl-11 pr-12 py-3 text-sm text-gray-700 border border-gray-200 rounded-lg focus:border-accent focus:ring-0 outline-none bg-gray-50/30 transition"
                                placeholder="Re-enter password" required>
                            <button type="button" onclick="togglePassword('password_confirmation', 'eye-icon-confirm')"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-accent transition">
                                <i id="eye-icon-confirm" class="fas fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-accent text-white py-3 rounded-lg text-sm font-semibold hover:bg-accent-dark transition-all duration-200 flex items-center justify-center gap-2 shadow-sm">
                        <i class="fas fa-save text-xs"></i>
                        Reset Password
                    </button>
                </form>
            </div>

            <p class="text-center text-gray-400 text-[10px] font-semibold uppercase tracking-widest mt-8">
                © {{ date('Y') }} Bellisca Florist
            </p>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const eyeIcon = document.getElementById(iconId);

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>
@endsection