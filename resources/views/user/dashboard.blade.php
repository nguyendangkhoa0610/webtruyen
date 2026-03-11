<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
</head>
<body>
    <h1>Xin chào người dùng</h1>
    <p>Bạn đã đăng nhập thành công.</p>

    <form method="POST" action="{{ route('user.logout') }}">
        @csrf
        <button type="submit">Đăng xuất</button>
    </form>
</body>
</html> 