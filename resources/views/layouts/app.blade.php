<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ScholarHub - Sistem Pendaftaran Beasiswa Kampus Online">
    <title>@yield('title', 'ScholarHub')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">
    @if(session('toast'))
    <div class="flash-message fixed top-4 right-4 z-[9999] flex items-center gap-3 px-5 py-4 rounded-xl text-white shadow-2xl transition-all duration-300
        {{ session('toast.type') === 'success' ? 'bg-emerald-500' : (session('toast.type') === 'error' ? 'bg-red-500' : 'bg-blue-500') }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <span class="font-medium">{{ session('toast.message') }}</span>
        <button onclick="this.parentElement.remove()" class="ml-3 hover:opacity-70"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    @endif

    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-lg border-b border-gray-200/50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                    </div>
                    <span class="text-xl font-bold gradient-text">ScholarHub</span>
                </a>
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-indigo-600 rounded-lg hover:bg-indigo-50 transition-all {{ request()->routeIs('home') ? 'text-indigo-600 bg-indigo-50' : '' }}">Beranda</a>
                    <a href="{{ route('about') }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-indigo-600 rounded-lg hover:bg-indigo-50 transition-all {{ request()->routeIs('about') ? 'text-indigo-600 bg-indigo-50' : '' }}">Tentang</a>
                    <a href="{{ route('scholarships') }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-indigo-600 rounded-lg hover:bg-indigo-50 transition-all {{ request()->routeIs('scholarships') ? 'text-indigo-600 bg-indigo-50' : '' }}">Beasiswa</a>
                    @guest
                        <a href="{{ route('login') }}" class="ml-4 px-5 py-2.5 text-sm font-semibold text-indigo-600 border-2 border-indigo-200 rounded-xl hover:bg-indigo-50 transition-all">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-primary text-sm !py-2.5 !px-5">Daftar</a>
                    @else
                        <div class="relative ml-4">
                            <button id="profile-dropdown-btn" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 transition-colors">
                                <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-lg flex items-center justify-center text-white text-sm font-bold">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                                <span class="text-sm font-medium text-gray-700">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div id="profile-dropdown-menu" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50">
                                <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('mahasiswa.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-indigo-50">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6z"/></svg>Dashboard
                                </a>
                                <hr class="my-1 border-gray-100">
                                <form method="POST" action="{{ route('logout') }}">@csrf
                                    <button type="submit" class="flex items-center gap-3 w-full px-4 py-2.5 text-sm text-red-600 hover:bg-red-50">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>
                <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
            </div>
        </div>
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 px-4 py-4 space-y-2">
            <a href="{{ route('home') }}" class="block px-4 py-2.5 text-sm font-medium text-gray-600 rounded-lg hover:bg-indigo-50">Beranda</a>
            <a href="{{ route('about') }}" class="block px-4 py-2.5 text-sm font-medium text-gray-600 rounded-lg hover:bg-indigo-50">Tentang</a>
            <a href="{{ route('scholarships') }}" class="block px-4 py-2.5 text-sm font-medium text-gray-600 rounded-lg hover:bg-indigo-50">Beasiswa</a>
            @guest
                <a href="{{ route('login') }}" class="block px-4 py-2.5 text-sm font-medium text-indigo-600 rounded-lg">Masuk</a>
                <a href="{{ route('register') }}" class="block px-4 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-lg text-center">Daftar</a>
            @else
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="block w-full text-left px-4 py-2.5 text-sm text-red-600 rounded-lg hover:bg-red-50">Logout</button></form>
            @endguest
        </div>
    </nav>
    <main class="pt-16">@yield('content')</main>
    <footer class="bg-gray-900 text-white mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/></svg></div>
                        <span class="text-xl font-bold">ScholarHub</span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">Platform pendaftaran beasiswa kampus yang modern, transparan, dan terpercaya.</p>
                </div>
                <div><h4 class="font-semibold mb-4">Navigasi</h4><ul class="space-y-2 text-sm text-gray-400"><li><a href="{{ route('home') }}" class="hover:text-indigo-400">Beranda</a></li><li><a href="{{ route('about') }}" class="hover:text-indigo-400">Tentang</a></li><li><a href="{{ route('scholarships') }}" class="hover:text-indigo-400">Beasiswa</a></li></ul></div>
                <div><h4 class="font-semibold mb-4">Beasiswa</h4><ul class="space-y-2 text-sm text-gray-400"><li>Beasiswa Akademik</li><li>Beasiswa Non-Akademik</li><li>Persyaratan</li></ul></div>
                <div><h4 class="font-semibold mb-4">Kontak</h4><ul class="space-y-2 text-sm text-gray-400"><li>Jl. Pendidikan No. 1, Jakarta</li><li>info@scholarhub.ac.id</li><li>(021) 123-4567</li></ul></div>
            </div>
            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-sm text-gray-500">&copy; {{ date('Y') }} ScholarHub. All rights reserved.</div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
