<!doctype html>
<html lang="id">
@include('layouts.components.head')

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>
    <div class="app-wrapper">
        @include('layouts.components.nav')
        @include('layouts.components.sidebar')

        <main class="app-main" id="main-content">
            <div class="app-content-header">
                <div class="container-fluid">
                    @yield('breadcrumb')
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    @include('partials.alerts')
                    @yield('content')
                </div>
            </div>
        </main>

        @include('layouts.components.footer')
    </div>

    @include('layouts.components.scripts')
    @stack('scripts')
</body>

</html>
