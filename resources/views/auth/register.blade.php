<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Recipe App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #fdf7f9;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #3e3238;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-card {
            background: #ffffff;
            border: 1px solid #fce4ec;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(244, 143, 177, 0.12);
            overflow: hidden;
            width: 100%;
            max-width: 420px;
        }
        .auth-header {
            background: linear-gradient(135deg, #f7a8c4, #f48fb1);
            color: #ffffff;
            padding: 26px 28px;
            text-align: center;
        }
        .btn-soft-pink {
            background-color: #f06292;
            color: white;
            border: none;
            font-weight: 600;
            border-radius: 8px;
            padding: 10px 20px;
            transition: all 0.2s;
        }
        .btn-soft-pink:hover {
            background-color: #e91e63;
            color: white;
        }
        .form-control:focus {
            border-color: #f48fb1;
            box-shadow: 0 0 0 0.25rem rgba(244, 143, 177, 0.25);
        }
        .pink-link {
            color: #d85d82;
            font-weight: 600;
            text-decoration: none;
        }
        .pink-link:hover {
            color: #e91e63;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-header">
            <h4 class="fw-bold mb-1"><i class="fa-solid fa-utensils me-2"></i>RECIPE APP</h4>
            <p class="mb-0 small opacity-75">Create an account to share your recipes</p>
        </div>
        <div class="p-4">
            @if($errors->any())
                <div class="alert alert-danger py-2 small">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold small">Full Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="e.g. Aisha Nazela" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="you@example.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold small">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required>
                </div>
                <button type="submit" class="btn btn-soft-pink w-100 mb-3">Sign Up</button>
            </form>

            <div class="text-center small text-muted">
                Already have an account? <a href="{{ route('login') }}" class="pink-link">Login</a>
            </div>
            <div class="text-center mt-2">
                <a href="{{ route('dashboard') }}" class="small text-muted text-decoration-none">
                    <i class="fa-solid fa-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</body>
</html>
