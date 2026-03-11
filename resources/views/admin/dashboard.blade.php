<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
</head>
<body>
    <h1>Xin chào admin</h1>
    <p>Bạn đã đăng nhập thành công vào trang quản trị.</p>

    <a href="{{ route('admin.comics.index') }}">Quản lý truyện</a><br><br>

    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit">Đăng xuất</button>
    </form>
</body>
</html>