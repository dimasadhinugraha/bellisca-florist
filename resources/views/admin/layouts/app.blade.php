<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Bellisca Florist</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'accent': '#cfa86e',
                        'accent-dark': '#b98f56',
                        'muted': '#5d4b3b',
                        'muted-light': '#8b7355',
                        'bg-primary': '#fffaf5',
                    }
                }
            }
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
        }

        .font-serif {
            font-family: 'Playfair Display', serif;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-gray-50">
    @auth('admin')
        <!-- Sidebar -->
        <aside class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform bg-white border-r border-gray-200">
            <div class="h-full px-4 py-6 overflow-y-auto flex flex-col">
                <!-- Logo Section -->
                <div class="mb-8 pb-6 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('image/logo.jpeg') }}" alt="Bellisca Florist"
                            class="h-11 w-11 object-cover rounded-lg border border-gray-200">
                        <div>
                            <h1 class="font-serif text-lg font-bold text-accent tracking-tight">Bellisca</h1>
                            <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-widest mt-0.5">Admin Panel
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="flex-1">
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('admin.dashboard') }}"
                                class="flex items-center px-3 py-2.5 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-accent text-white' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }}">
                                <i
                                    class="fas fa-chart-line w-4 text-sm {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-gray-400' }}"></i>
                                <span class="ml-3 text-sm font-medium">Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.products') }}"
                                class="flex items-center px-3 py-2.5 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.products') ? 'bg-accent text-white' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }}">
                                <i
                                    class="fas fa-box w-4 text-sm {{ request()->routeIs('admin.products') ? 'text-white' : 'text-gray-400' }}"></i>
                                <span class="ml-3 text-sm font-medium">Produk</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.orders') }}"
                                class="flex items-center px-3 py-2.5 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.orders') ? 'bg-accent text-white' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }}">
                                <i
                                    class="fas fa-shopping-bag w-4 text-sm {{ request()->routeIs('admin.orders') ? 'text-white' : 'text-gray-400' }}"></i>
                                <span class="ml-3 text-sm font-medium">Pesanan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.messages') }}"
                                class="flex items-center px-3 py-2.5 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.messages') ? 'bg-accent text-white' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }}">
                                <i
                                    class="fas fa-envelope w-4 text-sm {{ request()->routeIs('admin.messages') ? 'text-white' : 'text-gray-400' }}"></i>
                                <span class="ml-3 text-sm font-medium">Pesan Masuk</span>
                                @php
                                    $unreadMessages = \App\Models\Message::where('is_read', false)->count();
                                @endphp
                                @if($unreadMessages > 0)
                                    <span
                                        class="ml-auto bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $unreadMessages }}</span>
                                @endif
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.admins') }}"
                                class="flex items-center px-3 py-2.5 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.admins') ? 'bg-accent text-white' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }}">
                                <i
                                    class="fas fa-users-cog w-4 text-sm {{ request()->routeIs('admin.admins') ? 'text-white' : 'text-gray-400' }}"></i>
                                <span class="ml-3 text-sm font-medium">Admin Management</span>
                            </a>
                        </li>
                        <li class="pt-2 mt-2 border-t border-gray-100">
                            <a href="{{ route('home') }}" target="_blank"
                                class="flex items-center px-3 py-2.5 rounded-lg transition-all duration-200 text-gray-700 hover:bg-gray-50 hover:text-gray-900">
                                <i class="fas fa-external-link-alt w-4 text-sm text-gray-400"></i>
                                <span class="ml-3 text-sm font-medium">Lihat Website</span>
                            </a>
                        </li>
                    </ul>
                </nav>

                <!-- User Profile & Logout -->
                <div class="pt-4 mt-4 border-t border-gray-100">
                    <div class="px-3 py-3 bg-gray-50/50 rounded-lg border border-gray-100">
                        <p class="text-sm font-semibold text-gray-900 tracking-tight">
                            {{ Auth::guard('admin')->user()->nama }}
                        </p>
                        <p class="text-[10px] text-gray-400 font-mono mt-0.5">{{ Auth::guard('admin')->user()->username }}
                        </p>
                        <form action="{{ route('admin.logout') }}" method="POST" class="mt-3">
                            @csrf
                            <button type="submit"
                                class="w-full text-xs text-red-600 hover:text-red-800 font-semibold flex items-center justify-center gap-2 py-2 hover:bg-red-50 rounded transition">
                                <i class="fas fa-sign-out-alt text-xs"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="ml-64">
            <!-- Top Bar -->
            <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                        <div class="flex items-center gap-4">
                            <span class="text-sm text-gray-600">{{ now()->format('l, d F Y') }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="p-6">
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex items-center gap-2 text-green-800">
                            <i class="fas fa-check-circle"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <div class="flex items-center gap-2 text-red-800">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    @endauth

    @guest('admin')
        @yield('content')
    @endguest

    @stack('scripts')
</body>

</html>