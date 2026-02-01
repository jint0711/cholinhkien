<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>404 - Không tìm thấy trang</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container d-flex align-items-center justify-content-center vh-100">
    <div class="text-center">
        <img 
            src="{{ asset('public/assets/img/error/Errores-404.jpg') }}" 
            alt="404 Not Found" 
            class="img-fluid mb-4"
            style="max-width: 400px;"
        >

        <h1 class="display-5 fw-bold">Trang không tồn tại</h1>
        <p class="text-muted mb-4">
            Trang bạn đang tìm có thể đã bị xóa hoặc không tồn tại.
        </p>

        <a href="{{ url('/') }}" class="btn btn-primary">
            ⬅ Quay về trang chủ
        </a>
    </div>
</div>

</body>
</html>
