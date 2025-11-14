<div class="p-3 sidebar border-end shadow-sm" style="background-color: #468A9A; color: #f2ecec; min-height: 100vh;">

    {{-- Admin Info --}}
    <div class="text-center mb-4">
        <img src="{{ asset('images/admin.jpg') }}" alt="Admin Photo" class="rounded-circle mb-2" width="80" height="80">
        <h5 class="text-dark fw-bold">{{ Auth::user()->name ?? 'Admin Name' }}</h5>
    </div>

    {{-- Sidebar Menu --}}
    <ul class="nav flex-column">
        <li class="nav-item mb-2">
            <a class="nav-link fw-bold text-white" href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link fw-bold text-white" href="{{ route('product.index') }}">
                <i class="bi bi-box-seam me-2"></i> Product
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link fw-bold text-white" href="{{ route('brand.index') }}">
                <i class="bi bi-tags me-2"></i> Brand
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link fw-bold text-white" href="{{ route('category.index') }}">
                <i class="bi bi-card-list me-2"></i> Category
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link fw-bold text-white" href="{{ route('order.index') }}">
                <i class="bi bi-box-seam me-2"></i> Order
            </a>
        </li>
        <li class="nav-item mt-auto">
            <a class="nav-link fw-bold text-white" href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
               <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </li>
    </ul>
</div>
