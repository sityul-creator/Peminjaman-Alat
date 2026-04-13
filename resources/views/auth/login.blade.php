<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Access Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .form-control {
            padding: 12px;
            border: 1px solid #dee2e6;
            background: #f8f9fa;
        }
        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.2);
            border-color: #667eea;
        }
        .btn-primary {
            padding: 12px;
            font-weight: 600;
            background: #667eea;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: #5a6fd6;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        a { color: #667eea; text-decoration: none; font-weight: 600; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center align-items-center vh-100">
        <div class="col-md-4">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4 fw-bold">Login</h3>

                    @if(session('error'))
                        <div class="alert alert-danger border-0 bg-danger-subtle text-danger text-center rounded-3">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="/login">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">EMAIL ADDRESS</label>
                            <input type="email" name="email" class="form-control rounded-3" placeholder="name@example.com" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">PASSWORD</label>
                            <input type="password" name="password" class="form-control rounded-3" placeholder="••••••••" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-3">
                            Sign In
                        </button>
                    </form>

                    <p class="text-center mt-4 text-muted small">
                        Belum punya akun? <a href="/register">Daftar sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
