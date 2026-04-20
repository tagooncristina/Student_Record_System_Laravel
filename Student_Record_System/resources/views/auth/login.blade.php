<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <style>
            :root {
                --bg: #f4f8fb;
                --surface: #ffffff;
                --surface-soft: #f9fbfd;
                --ink: #18324a;
                --muted: #6c8090;
                --line: #dce7ef;
                --primary: #2a7fb8;
                --primary-deep: #1f5f89;
                --primary-soft: #e6f2fb;
            }

            body {
                min-height: 100vh;
                padding: 1rem;
                background:
                    radial-gradient(circle at top left, rgba(42, 127, 184, 0.16), transparent 26%),
                    radial-gradient(circle at bottom right, rgba(31, 95, 137, 0.09), transparent 24%),
                    linear-gradient(180deg, #fbfdff 0%, var(--bg) 100%);
                color: var(--ink);
            }

            .login-shell {
                min-height: calc(100vh - 2rem);
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .login-app-shell {
                width: min(100%, 520px);
                background: rgba(255, 255, 255, 0.84);
                border: 1px solid rgba(220, 231, 239, 0.85);
                border-radius: 30px;
                overflow: hidden;
                box-shadow: 0 30px 80px rgba(24, 50, 74, 0.09);
                backdrop-filter: blur(10px);
            }

            .login-topbar {
                background:
                    radial-gradient(circle at right top, rgba(255, 255, 255, 0.18), transparent 25%),
                    linear-gradient(135deg, #17354c 0%, var(--primary-deep) 50%, var(--primary) 100%);
                color: #f9fcff;
            }

            .login-badge {
                width: 4.25rem;
                height: 4.25rem;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 22px;
                background: var(--primary-soft);
                color: var(--primary-deep);
                font-size: 1.7rem;
                box-shadow: inset 0 0 0 1px rgba(42, 127, 184, 0.12);
            }

            .login-mark {
                width: 3.5rem;
                height: 3.5rem;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 20px;
                background: rgba(255, 255, 255, 0.14);
                font-size: 1.45rem;
                box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.12);
            }

            .login-body {
                background: linear-gradient(180deg, rgba(255, 255, 255, 0.86), #fbfdff);
            }

            .form-control {
                border-radius: 16px;
                border-color: var(--line);
                padding: 0.85rem 1rem;
                background-color: #fff;
            }

            .form-control:focus {
                border-color: var(--primary);
                box-shadow: 0 0 0 0.25rem rgba(42, 127, 184, 0.14);
            }

            .input-group-text {
                border-radius: 16px 0 0 16px;
                border-color: var(--line);
                background: #f8fbfd;
                color: var(--muted);
            }

            .btn {
                border-radius: 999px;
                padding: 0.8rem 1rem;
                font-weight: 700;
            }

            .btn-primary {
                background: linear-gradient(135deg, var(--primary), var(--primary-deep));
                border-color: var(--primary);
                box-shadow: 0 10px 20px rgba(42, 127, 184, 0.18);
            }

            .helper-box {
                border-radius: 18px;
                background: linear-gradient(180deg, #ffffff, var(--surface-soft));
                border: 1px solid var(--line);
                color: var(--muted);
            }
        </style>
    </head>
    <body>
        <div class="container login-shell">
            <div class="login-app-shell">
                <div class="login-topbar p-4 p-lg-5">
                    <div class="d-flex align-items-start gap-3">
                        <div class="login-mark">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                        <div>
                            <h1 class="h2 mb-1 fw-bold">Student Management System</h1>
                            <p class="mb-0 opacity-75">Admin Login</p>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4 p-lg-5 login-body">
                    <div class="text-center mb-4">
                        <div class="login-badge mx-auto mb-3">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <p class="text-uppercase text-primary small fw-semibold mb-2">Restricted Access</p>
                        <h2 class="h3 mb-2">Welcome Back</h2>
                        <p class="text-muted mb-0">Sign in to continue to the dashboard.</p>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('login.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input
                                    type="text"
                                    id="username"
                                    name="username"
                                    class="form-control @error('username') is-invalid @enderror"
                                    value="{{ old('username') }}"
                                    required
                                >
                            </div>
                            @error('username')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-key"></i></span>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    required
                                >
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-door-open-fill me-2"></i>Login
                        </button>
                    </form>

                    <div class="mt-4 text-center helper-box p-3 small">
                        Use username <strong>admin</strong> and password <strong>admin123</strong>.
                    </div>
                </div>
            </div>
        </div>        
    </body>
</html>
