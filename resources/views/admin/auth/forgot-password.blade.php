@extends('admin.layouts.app')

@section('title', 'Forgot Password - Admin')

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
                <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-widest">Forgot Password</p>
            </div>

            <!-- Forgot Password Card -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-8">
                <h2
                    class="text-sm font-bold text-gray-900 uppercase tracking-widest mb-6 pb-4 border-b border-gray-100 text-center">
                    Reset Password
                </h2>

                <p class="text-xs text-gray-500 mb-6 text-center leading-relaxed">
                    Enter your email address and we will send you a link to reset your password.
                </p>

                @if(session('status'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-100 rounded-lg">
                        <div class="flex items-center gap-2 text-green-700 text-sm">
                            <i class="fas fa-check-circle text-xs"></i>
                            <span class="font-medium">{{ session('status') }}</span>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-lg">
                        <div class="flex items-center gap-2 text-red-700 text-sm">
                            <i class="fas fa-exclamation-circle text-xs"></i>
                            <span class="font-medium">{{ $errors->first() }}</span>
                        </div>
                    </div>
                @endif

                <form action="{{ route('admin.password.email') }}" method="POST">
                    @csrf

                    <div class="mb-6">
                        <label for="email" class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">
                            Email Address
                        </label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                class="w-full pl-11 pr-4 py-3 text-sm text-gray-700 border border-gray-200 rounded-lg focus:border-accent focus:ring-0 outline-none bg-gray-50/30 transition"
                                placeholder="Enter your email" required autofocus>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-accent text-white py-3 rounded-lg text-sm font-semibold hover:bg-accent-dark transition-all duration-200 flex items-center justify-center gap-2 shadow-sm">
                        <i class="fas fa-paper-plane text-xs"></i>
                        Send Reset Link
                    </button>
                </form>

                <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                    <a href="{{ route('admin.login') }}"
                        class="text-xs text-gray-500 hover:text-accent transition font-medium inline-flex items-center gap-2">
                        <i class="fas fa-arrow-left text-[10px]"></i>
                        Back to Login
                    </a>
                </div>
            </div>

            <p class="text-center text-gray-400 text-[10px] font-semibold uppercase tracking-widest mt-8">
                © {{ date('Y') }} Bellisca Florist
            </p>
        </div>
    </div>
@endsection