<nav class="navbar navbar-expand-lg navbar-light shadow-sm" style="background-color: #EEEEEE;">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold text-dark" href="{{ route('dashboard') }}">
            Admin Panel
        </a>

        <div class="dropdown ms-auto">
            <button class="btn btn-outline-dark dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                {{ auth()->user()->name }}
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item text-dark" type="submit">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
