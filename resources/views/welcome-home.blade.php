<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
</head>
<body>
    <h1>Xin chào</h1>
    <p>Chào mừng bạn đến với website </p>

    <h3>Người dùng</h3>
    <a href="{{ route('user.register') }}">Đăng ký User</a><br><br>
    <a href="{{ route('user.login') }}">Đăng nhập User</a>
</body>
</html>