<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Student Management' }}</title>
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
                --danger-soft: #fdecee;
                --success-soft: #e8f8ef;
            }

            body {
                background:
                    radial-gradient(circle at top left, rgba(42, 127, 184, 0.16), transparent 26%),
                    radial-gradient(circle at bottom right, rgba(31, 95, 137, 0.09), transparent 24%),
                    linear-gradient(180deg, #fbfdff 0%, var(--bg) 100%);
                min-height: 100vh;
                color: var(--ink);
            }

            .page-shell {
                padding: 2.25rem 0 3rem;
            }

            .app-shell {
                background: rgba(255, 255, 255, 0.84);
                border: 1px solid rgba(220, 231, 239, 0.85);
                border-radius: 30px;
                box-shadow: 0 30px 80px rgba(24, 50, 74, 0.09);
                overflow: hidden;
                backdrop-filter: blur(10px);
            }

            .topbar {
                background:
                    radial-gradient(circle at right top, rgba(255, 255, 255, 0.18), transparent 25%),
                    linear-gradient(135deg, #17354c 0%, var(--primary-deep) 50%, var(--primary) 100%);
                color: #f9fcff;
            }

            .brand-mark {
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

            .page-body {
                background: linear-gradient(180deg, rgba(255, 255, 255, 0.86), #fbfdff);
            }

            .section-card,
            .info-card,
            .field-card {
                background: var(--surface);
                border: 1px solid var(--line);
                border-radius: 24px;
            }

            .section-card {
                box-shadow: 0 18px 40px rgba(24, 50, 74, 0.05);
            }

            .info-card,
            .field-card {
                background: linear-gradient(180deg, #ffffff, var(--surface-soft));
            }

            .mini-icon {
                width: 2.6rem;
                height: 2.6rem;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 15px;
                background: var(--primary-soft);
                color: var(--primary-deep);
                font-size: 1rem;
            }

            .soft-badge {
                display: inline-flex;
                align-items: center;
                gap: 0.45rem;
                padding: 0.55rem 0.95rem;
                border-radius: 999px;
                background: var(--primary-soft);
                color: var(--primary-deep);
                font-weight: 700;
                font-size: 0.92rem;
            }

            .btn {
                border-radius: 999px;
                font-weight: 600;
                padding: 0.68rem 1.15rem;
            }

            .btn-primary {
                background: linear-gradient(135deg, var(--primary) 0%, var(--primary-deep) 100%);
                border-color: var(--primary);
                box-shadow: 0 10px 20px rgba(42, 127, 184, 0.18);
            }

            .btn-primary:hover,
            .btn-primary:focus {
                background: linear-gradient(135deg, var(--primary-deep) 0%, #184869 100%);
                border-color: var(--primary-deep);
            }

            .btn-outline-secondary {
                border-color: var(--line);
                color: var(--ink);
            }

            .btn-outline-secondary:hover,
            .btn-outline-secondary:focus {
                background: #f2f7fa;
                border-color: var(--line);
                color: var(--ink);
            }

            .btn-outline-danger {
                border-color: #efc4cb;
                color: #b54758;
                background: #fff;
            }

            .btn-outline-danger:hover,
            .btn-outline-danger:focus {
                background: var(--danger-soft);
                border-color: #e3aeb7;
                color: #983949;
            }

            .form-control,
            .form-select {
                border-radius: 16px;
                border-color: var(--line);
                padding: 0.85rem 1rem;
                background-color: #fff;
            }

            .form-control:focus,
            .form-select:focus {
                border-color: var(--primary);
                box-shadow: 0 0 0 0.25rem rgba(42, 127, 184, 0.14);
            }

            .input-group-text {
                border-radius: 16px 0 0 16px;
                border-color: var(--line);
                background: #f8fbfd;
                color: var(--muted);
            }

            .table-shell {
                border: 1px solid var(--line);
                border-radius: 22px;
                overflow: hidden;
                background: #fff;
            }

            .table {
                margin-bottom: 0;
            }

            .table thead th {
                white-space: nowrap;
                background: #f7fafc;
                color: var(--muted);
                font-size: 0.82rem;
                text-transform: uppercase;
                letter-spacing: 0.06em;
                border-bottom-color: #ebf1f5;
            }

            .table > :not(caption) > * > * {
                padding: 1rem 1.05rem;
                border-bottom-color: #edf3f7;
                vertical-align: middle;
            }

            .actions-col {
                width: 1%;
                white-space: nowrap;
            }

            .action-group {
                display: inline-flex;
                flex-wrap: nowrap;
                justify-content: flex-end;
                align-items: center;
                gap: 0.5rem;
                white-space: nowrap;
            }

            .action-group form {
                margin: 0;
            }

            .action-group .btn {
                min-width: 5.9rem;
            }

            .field-label,
            .text-muted,
            .table-row-subtitle {
                color: var(--muted) !important;
            }

            .field-label {
                font-size: 0.82rem;
                text-transform: uppercase;
                letter-spacing: 0.06em;
                margin-bottom: 0.4rem;
            }

            .alert {
                border: 0;
                border-radius: 18px;
            }

            .alert-success {
                background: var(--success-soft);
                color: #245f42;
            }

            @media (max-width: 767.98px) {
                .page-shell {
                    padding-top: 1rem;
                }

                .app-shell {
                    border-radius: 22px;
                }

                .action-group {
                    gap: 0.35rem;
                }

                .action-group .btn {
                    min-width: auto;
                }
            }
        </style>
    </head>
    <body>
        <div class="container page-shell">
            <div class="app-shell">
                <div class="topbar p-4 p-lg-5">
                    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
                        <div class="d-flex align-items-start gap-3">
                            <div class="brand-mark">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>
                            <div>
                                <h1 class="h2 mb-1 fw-bold">Student Management System</h1>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('students.create') }}" class="btn btn-light">
                                <i class="bi bi-plus-circle me-2"></i>Add New Student
                            </a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-light">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="page-body p-4 p-lg-5">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
