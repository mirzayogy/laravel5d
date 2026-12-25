<!doctype html>
<html lang="id">
@include('layouts.components.head')

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        @include('layouts.components.nav')
        @include('layouts.components.sidebar')

        <main class="app-main">
            @yield('breadcrumb')

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        @yield('content')
                    </div>
                </div>
            </div>
        </main>

        @include('layouts.components.footer')
    </div>

    @include('layouts.components.scripts')
</body>

</html>
