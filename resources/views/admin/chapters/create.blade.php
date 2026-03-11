<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm chương</title>
</head>
<body>
    <h1>Thêm chương cho truyện: {{ $comic->title }}</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.chapters.store', $comic->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="number" name="chapter_number" placeholder="Số chương"><br><br>
        <input type="text" name="title" placeholder="Tiêu đề chương"><br><br>
        <textarea name="content" placeholder="Nội dung chương" rows="12" cols="80"></textarea><br><br>
<p>Ảnh của chương:</p>
<input type="file" name="chapter_images[]" multiple><br><br>
        <button type="submit">Thêm chương</button>
    </form>

    <a href="{{ route('admin.chapters.index', $comic->id) }}">Quay lại danh sách chương</a>
</body>
</html>