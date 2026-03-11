<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa chương</title>
</head>
<body>
    <h1>Sửa chương của truyện: {{ $comic->title }}</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.chapters.update', [$comic->id, $chapter->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="number" name="chapter_number" value="{{ $chapter->chapter_number }}" placeholder="Số chương"><br><br>

        <input type="text" name="title" value="{{ $chapter->title }}" placeholder="Tiêu đề chương"><br><br>

        <textarea name="content" rows="12" cols="80" placeholder="Nội dung chương">{{ $chapter->content }}</textarea><br><br>

        <p>Thêm ảnh mới cho chương:</p>
        <input type="file" name="chapter_images[]" multiple accept="image/*"><br><br>

        @if($chapter->images->count() > 0)
            <p>Ảnh hiện tại của chương:</p>

            @foreach($chapter->images as $image)
                <div style="margin-bottom:15px;">
                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="Ảnh chương" width="150"><br>

                    <form action="{{ route('admin.chapters.images.delete', [$comic->id, $image->id]) }}" method="POST" style="margin-top:5px;">
                        @csrf
                        <button type="submit" onclick="return confirm('Bạn có chắc muốn xóa ảnh này không?')">Xóa ảnh</button>
                    </form>
                </div>
            @endforeach
        @endif

        <button type="submit">Cập nhật chương</button>
    </form>

    <a href="{{ route('admin.chapters.index', $comic->id) }}">Quay lại danh sách chương</a>
</body>
</html>