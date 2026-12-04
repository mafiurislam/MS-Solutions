<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login – {{ $siteSettings['site_title'] ?? 'MS Solutions' }}</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ $siteFaviconUrl ?? asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ $siteFaviconUrl ?? asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ $siteLogoUrl ?? asset('images/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #06e2eb;
            --bg-dark: #0b1124;
            --card-dark: rgba(18, 27, 50, 0.88);
            --border-glow: rgba(6, 226, 235, 0.28);
        }
        body {
            font-family: 'Lexend', sans-serif;
            background:
                radial-gradient(circle at top right, rgba(139, 92, 246, 0.25) 0%, transparent 45%),
                radial-gradient(circle at bottom left, rgba(6, 226, 235, 0.22) 0%, transparent 45%),
                radial-gradient(circle at center, #111b36 0%, #070b18 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #f3f4f6;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        .glow-blob {
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(55px);
        }
        .blob-1 { top: -120px; right: -100px; background: radial-gradient(circle, rgba(236, 72, 153, 0.22) 0%, transparent 70%); }
        .blob-2 { bottom: -120px; left: -100px; background: radial-gradient(circle, rgba(6, 226, 235, 0.22) 0%, transparent 70%); }

        .login-card {
            background: var(--card-dark);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid var(--border-glow);
            border-radius: 24px;
            box-shadow: 0 24px 55px rgba(0, 0, 0, 0.55), 0 0 36px rgba(99, 102, 241, 0.16);
            width: 100%;
            max-width: 450px;
            padding: 38px;
            position: relative;
            z-index: 10;
        }
        .brand-logo-wrap {
            text-align: center;
            margin-bottom: 26px;
        }
        .brand-logo-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.96);
            padding: 10px 20px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(6, 226, 235, 0.2);
        }
        .brand-logo-pill img {
            max-height: 44px;
            max-width: 180px;
            object-fit: contain;
        }
        .form-control {
            background: rgba(15, 23, 42, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #fff;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.25s ease;
        }
        .form-control:focus {
            background: rgba(15, 23, 42, 0.98);
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(6, 226, 235, 0.22);
            color: #fff;
        }
        .form-control::placeholder {
            color: #94a3b8;
        }
        .input-group-text {
            background: rgba(15, 23, 42, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-right: none;
            color: var(--primary);
            border-radius: 12px 0 0 12px;
        }
        .input-group .form-control {
            border-left: none;
        }
        .btn-login {
            background: linear-gradient(135deg, #06e2eb 0%, #3b82f6 50%, #ec4899 100%);
            border: none;
            color: #ffffff;
            font-weight: 700;
            padding: 13px;
            border-radius: 14px;
            width: 100%;
            font-size: 1rem;
            letter-spacing: 0.4px;
            box-shadow: 0 10px 26px rgba(99, 102, 241, 0.4);
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 32px rgba(236, 72, 153, 0.45);
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div class="glow-blob blob-1"></div>
    <div class="glow-blob blob-2"></div>

    <div class="login-card">
        <div class="brand-logo-wrap">
            <div class="brand-logo-pill">
                <img src="{{ $siteLogoUrl ?? asset('images/logo.svg') }}" alt="{{ $siteSettings['site_title'] ?? 'MS Solutions' }}">
            </div>
            <h4 class="mt-3 fw-bold text-white">Admin Control Center</h4>
            <p class="text-secondary small mb-0">Sign in to manage portfolios, logo, contact &amp; settings</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3 border-0 bg-danger text-white">
                <i class="fa fa-triangle-exclamation me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success py-2 px-3 small rounded-3 mb-3 border-0 bg-success text-white">
                <i class="fa fa-check me-1"></i> {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label small text-light fw-semibold">Admin Username or Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-user"></i></span>
                    <input type="text" name="login" class="form-control" placeholder="Enter your admin username" value="{{ old('login') }}" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small text-light fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-lock"></i></span>
                    <input type="password" name="password" id="loginPassword" class="form-control" placeholder="Enter your password" required>
                    <button type="button" class="btn btn-outline-secondary" id="toggleLoginPw" style="border-color: rgba(255,255,255,0.14); border-radius: 0 12px 12px 0;">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
                    <label class="form-check-label small text-secondary" for="remember">Keep me logged in</label>
                </div>
                <a href="{{ route('home') }}" class="small text-info text-decoration-none"><i class="fa fa-arrow-left me-1"></i> Back to Live Site</a>
            </div>

            <button type="submit" class="btn btn-login">
                <i class="fa fa-shield-alt me-2"></i> Sign In to Dashboard
            </button>
        </form>
    </div>

    <script>
        const btn = document.getElementById('toggleLoginPw');
        const pw = document.getElementById('loginPassword');
        if (btn && pw) {
            btn.addEventListener('click', function() {
                const icon = this.querySelector('i');
                if (pw.type === 'password') {
                    pw.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                    pw.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                }
            });
        }
    </script>
</body>
</html>
