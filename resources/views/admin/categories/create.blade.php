<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm thể loại</title>
</head>
<body>
    <h1>Thêm thể loại mới</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf

        <input type="text" name="name" placeholder="Tên thể loại"><br><br>

        <textarea name="description" placeholder="Mô tả thể loại"></textarea><br><br>

        <select name="status">
            <option value="1">Hiển thị</option>
            <option value="0">Ẩn</option>
        </select><br><br>

        <button type="submit">Thêm thể loại</button>
    </form>

    <a href="{{ route('admin.categories.index') }}">Quay lại danh sách</a>
</body>
</html>