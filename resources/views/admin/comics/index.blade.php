<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách truyện</title>
</head>
<body>
    <h1>Quản lý truyện</h1>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<a href="{{ route('admin.comics.create') }}">Thêm truyện mới</a><br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Ảnh bìa</th>
            <th>Tên truyện</th>
            <th>Tác giả</th>
            <th>Thể loại</th>
            <th>Trạng thái</th>
            <th>Chức năng</th>
        </tr>

        @foreach($comics as $comic)
            <tr>
                <td>{{ $comic->id }}</td>
                <td>
    @if($comic->cover_image)
        <img src="{{ asset('storage/' . $comic->cover_image) }}" alt="Ảnh bìa" width="80">
    @else
        Không có ảnh
    @endif
</td>
                <td>{{ $comic->title }}</td>
                <td>{{ $comic->author_name }}</td>
                <td>{{ $comic->category ? $comic->category->name : 'Chưa có' }}</td>
                <td>{{ $comic->status_story }}</td>
                <td>
    <a href="{{ route('admin.chapters.index', $comic->id) }}">Chương</a>
    <a href="{{ route('admin.comics.edit', $comic->id) }}">Sửa</a>

    <form action="{{ route('admin.comics.delete', $comic->id) }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" onclick="return confirm('Bạn có chắc muốn xóa không?')">Xóa</button>
    </form>
</td>
            </tr>
        @endforeach
    </table>
</body>
</html>