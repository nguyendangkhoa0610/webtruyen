<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách chương</title>
</head>
<body>
    <h1>Chương của truyện: {{ $comic->title }}</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('admin.comics.index') }}">Quay lại truyện</a><br><br>
    <a href="{{ route('admin.chapters.create', $comic->id) }}">Thêm chương mới</a><br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Số chương</th>
            <th>Tiêu đề</th>
            <th>Chức năng</th>
        </tr>

        @foreach($chapters as $chapter)
            <tr>
                <td>{{ $chapter->id }}</td>
                <td>{{ $chapter->chapter_number }}</td>
                <td>{{ $chapter->title }}</td>
                <td>
                    <a href="{{ route('admin.chapters.edit', [$comic->id, $chapter->id]) }}">Sửa</a>

                    <form action="{{ route('admin.chapters.delete', [$comic->id, $chapter->id]) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" onclick="return confirm('Bạn có chắc muốn xóa chương này không?')">Xóa</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>