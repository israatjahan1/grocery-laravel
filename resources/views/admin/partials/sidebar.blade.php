<aside class="w-64 gradient-bg text-white min-h-screen">
    <div class="p-6">
        <div class="flex items-center space-x-3 mb-8">
            <i class="fas fa-shopping-cart text-2xl"></i>
            <h1 class="text-xl font-bold">Admin Panel</h1>
        </div>
        <nav class="space-y-2">
            <a href="{{ route('admin.dashboard') }}" 
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} flex items-center space-x-3 px-4 py-3 rounded-lg transition">
                <i class="fas fa-chart-line w-5"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.products') }}" 
               class="nav-link {{ request()->routeIs('admin.products') ? 'active' : '' }} flex items-center space-x-3 px-4 py-3 rounded-lg transition">
                <i class="fas fa-box w-5"></i>
                <span>Products</span>
            </a>
            <a href="{{ route('admin.prices') }}" 
               class="nav-link {{ request()->routeIs('admin.prices') ? 'active' : '' }} flex items-center space-x-3 px-4 py-3 rounded-lg transition">
                <i class="fas fa-tags w-5"></i>
                <span>Prices</span>
            </a>
            <a href="{{ route('admin.reservations') }}" 
               class="nav-link {{ request()->routeIs('admin.reservations') ? 'active' : '' }} flex items-center space-x-3 px-4 py-3 rounded-lg transition">
                <i class="fas fa-ticket-alt w-5"></i>
                <span>Reservations</span>
            </a>
        </nav>
    </div>
    <div class="absolute bottom-0 w-64 p-6">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full bg-red-500 hover:bg-red-600 px-4 py-3 rounded-lg transition flex items-center justify-center">
                <i class="fas fa-sign-out-alt mr-2"></i>Logout
            </button>
        </form>
    </div>
</aside>
