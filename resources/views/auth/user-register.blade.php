<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký User</title>
</head>
<body>
    <h2>Đăng ký người dùng</h2>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('user.register') }}">
        @csrf
        <input type="text" name="username" placeholder="Tên đăng nhập"><br><br>
        <input type="text" name="full_name" placeholder="Họ tên"><br><br>
        <input type="email" name="email" placeholder="Email"><br><br>
        <input type="text" name="phone" placeholder="Số điện thoại"><br><br>
        <input type="password" name="password" placeholder="Mật khẩu"><br><br>
        <input type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu"><br><br>
        <button type="submit">Đăng ký</button>
    </form>

    <a href="{{ route('user.login') }}">Đã có tài khoản? Đăng nhập</a>
</body>
</html> 