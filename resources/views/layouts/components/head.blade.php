<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Dashboard') - LokalBites Admin</title>

<!-- Fonts & Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- AdminLTE 4 CSS (local public/dist) -->
<link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">

<style>
    .sidebar-brand .brand-link {
        text-decoration: none;
    }
    .table th {
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }
    .app-content {
        padding-top: 1rem;
    }
    .menu-thumb {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 6px;
    }
    .banner-thumb {
        width: 72px;
        height: 42px;
        object-fit: cover;
        border-radius: 6px;
    }
</style>
@stack('styles')
