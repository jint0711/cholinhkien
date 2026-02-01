<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>403 - Không có quyền truy cập</title>

    <!-- Bootstrap & Theme CSS -->
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/theme.min.css') }}">
</head>

<body>
    <!-- Navbar -->
    <header class="navbar navbar-expand-lg bg-body navbar-sticky sticky-top z-fixed px-0" data-sticky-element>
        <div class="container flex-nowrap">
            <!-- Logo -->
            <a class="navbar-brand py-1" href="{{ route('frontend.home') }}">
                {{ config('app.name', 'Laravel') }}
            </a>
        </div>
    </header>

    <!-- 403 Error Content -->
    <main class="d-flex flex-column justify-content-center align-items-center vh-100 text-center">
        <img src="{{ asset('public/assets/img/error/403-error-forbidden.png') }}" alt="403 Forbidden" class="mb-4" style="max-width:600px;">
        <h1 class="display-4 mb-3">403</h1>
        <h3 class="mb-3">Mỗi người có chỗ đứng riêng, đây không phải là nơi dành cho bạn.👌👍</h3>
        <a href="{{ route('frontend.home') }}" class="btn btn-primary">Quay về trang chủ</a>
    </main>

    <!-- Bootstrap JS -->
    <script src="{{ asset('public/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
