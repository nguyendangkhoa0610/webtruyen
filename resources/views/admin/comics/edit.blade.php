<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa truyện</title>
</head>
<body>
    <h1>Sửa truyện</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.comics.update', $comic->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="text" name="title" value="{{ $comic->title }}" placeholder="Tên truyện"><br><br>

        <input type="text" name="author_name" value="{{ $comic->author_name }}" placeholder="Tác giả"><br><br>

        <input type="file" name="cover_image"><br><br>
        @if($comic->cover_image)
    <img src="{{ asset('storage/' . $comic->cover_image) }}" alt="Ảnh bìa" width="120"><br><br>
@endif

      <select name="category_id">
    <option value="">-- Chọn thể loại có sẵn --</option>
    @foreach($categories as $category)
        <option value="{{ $category->id }}" {{ $comic->category_id == $category->id ? 'selected' : '' }}>
            {{ $category->name }}
        </option>
    @endforeach
</select><br><br>

<input type="text" name="new_category_name" placeholder="Hoặc nhập thể loại mới"><br><br>

        <select name="status_story">
            <option value="dang_tien_hanh" {{ $comic->status_story == 'dang_tien_hanh' ? 'selected' : '' }}>Đang tiến hành</option>
            <option value="hoan_thanh" {{ $comic->status_story == 'hoan_thanh' ? 'selected' : '' }}>Hoàn thành</option>
            <option value="tam_dung" {{ $comic->status_story == 'tam_dung' ? 'selected' : '' }}>Tạm dừng</option>
        </select><br><br>

        <textarea name="description" placeholder="Mô tả truyện">{{ $comic->description }}</textarea><br><br>

        <button type="submit">Cập nhật truyện</button>
    </form>

    <a href="{{ route('admin.comics.index') }}">Quay lại danh sách</a>
</body>
</html>