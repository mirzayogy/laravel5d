<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <a class="nav-link" data-lte-toggle="sidebar" href="#"><i class="bi bi-list"></i></a>
        <form method="POST" action="{{ route('logout') }}" class="ms-auto">
            @csrf
            <a href="{{ route('profil') }}" class="me-2 text-decoration-none">
                @if (auth()->user()->foto)
                    <img src="{{ route('profil.foto') }}?v={{ md5(auth()->user()->foto) }}" alt="Foto" width="32" height="32" class="rounded-circle" style="object-fit:cover">
                @endif
                {{ auth()->user()->name }}
            </a>
            <button class="btn btn-sm btn-outline-danger">Keluar</button>
        </form>
    </div>
</nav>
