
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'E-Commerce')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }

        .header {
            background: white;
            padding: 17px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            border-bottom: 1px solid #e2e8f0;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            color: #2563eb;
            text-decoration: none;
        }

        .navigation {
            display: flex;
            gap: 25px;
            align-items: center;
        }

        .navigation a {
            color: #475569;
            text-decoration: none;
            font-size: 14px;
        }

        .navigation a:hover {
            color: #2563eb;
        }

        .account {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .account-name {
            font-size: 14px;
            font-weight: bold;
        }

        .logout-button {
            background: #ef4444;
            color: white;
            border: none;
            padding: 9px 14px;
            border-radius: 6px;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #dc2626;
        }

        .main-content {
            min-height: 75vh;
            padding: 30px 6%;
        }

        .footer {
            background: white;
            border-top: 1px solid #e2e8f0;
            padding: 22px;
            text-align: center;
            color: #64748b;
            font-size: 13px;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        @media(max-width: 750px) {
            .header {
                justify-content: center;
            }

            .navigation {
                order: 3;
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
                gap: 15px;
            }

            .main-content {
                padding: 22px 4%;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <header class="header">

        <a href="{{ route('customer.home') }}" class="brand">
            E-Commerce
        </a>

        <nav class="navigation">
            <a href="{{ route('customer.home') }}">Beranda</a>
            <a href="#">Kategori</a>
            <a href="#">Keranjang</a>
            <a href="#">Pesanan Saya</a>
        </nav>

        <div class="account">
            @auth
                <span class="account-name">
                    {{ auth()->user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-button">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>

    </header>

    <main class="main-content">

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </main>

    <footer class="footer">
        Copyright © {{ date('Y') }} E-Commerce. All rights reserved.
    </footer>

    @stack('scripts')

</body>
</html>
