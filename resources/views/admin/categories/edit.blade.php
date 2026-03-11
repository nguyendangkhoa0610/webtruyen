<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa thể loại</title>
</head>
<body>
    <h1>Sửa thể loại</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf

        <input type="text" name="name" value="{{ $category->name }}" placeholder="Tên thể loại"><br><br>

        <textarea name="description" placeholder="Mô tả thể loại">{{ $category->description }}</textarea><br><br>

        <select name="status">
            <option value="1" {{ $category->status == 1 ? 'selected' : '' }}>Hiển thị</option>
            <option value="0" {{ $category->status == 0 ? 'selected' : '' }}>Ẩn</option>
        </select><br><br>

        <button type="submit">Cập nhật thể loại</button>
    </form>

    <a href="{{ route('admin.categories.index') }}">Quay lại danh sách</a>
</body>
</html>
