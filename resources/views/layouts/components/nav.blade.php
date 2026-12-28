<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <a class="nav-link" data-lte-toggle="sidebar" href="#"><i class="bi bi-list"></i></a>
        <form method="POST" action="{{ route('logout') }}" class="ms-auto">
            @csrf
            <span class="me-2">{{ auth()->user()->name }}</span>
            <button class="btn btn-sm btn-outline-danger">Keluar</button>
        </form>
    </div>
</nav>