<nav aria-label="Navigasi panel admin" class="flex flex-wrap gap-2">
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'btn-lavender' : 'btn-glass' }} text-sm">
        Ringkasan
    </a>
    <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'btn-lavender' : 'btn-glass' }} text-sm">
        Kelola Produk
    </a>
    <a href="{{ route('admin.banners.index') }}" class="{{ request()->routeIs('admin.banners.*') ? 'btn-lavender' : 'btn-glass' }} text-sm">
        Banner Iklan
    </a>
    <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'btn-lavender' : 'btn-glass' }} text-sm">
        Pesanan Pelanggan
    </a>
</nav>
