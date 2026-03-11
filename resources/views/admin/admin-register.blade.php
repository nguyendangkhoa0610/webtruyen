<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký Admin</title>
</head>
<body>
    <h2>Đăng ký admin</h2>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('admin.register') }}">
        @csrf
        <input type="text" name="username" placeholder="Tên đăng nhập"><br><br>
        <input type="text" name="full_name" placeholder="Họ tên"><br><br>
        <input type="email" name="email" placeholder="Email"><br><br>
        <input type="password" name="password" placeholder="Mật khẩu"><br><br>
        <input type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu"><br><br>
        <button type="submit">Đăng ký Admin</button>
    </form>

    <a href="{{ route('admin.login') }}">Đã có tài khoản admin? Đăng nhập</a>
</body>
</html> 