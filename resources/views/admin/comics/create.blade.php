<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm truyện</title>
</head>
<body>
    <h1>Thêm truyện mới</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.comics.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="text" name="title" placeholder="Tên truyện"><br><br>

        <input type="text" name="author_name" placeholder="Tác giả"><br><br>

        <input type="file" name="cover_image"><br><br>

      <select name="category_id">
    <option value="">-- Chọn thể loại có sẵn --</option>
    @foreach($categories as $category)
        <option value="{{ $category->id }}">{{ $category->name }}</option>
    @endforeach
</select><br><br>

<input type="text" name="new_category_name" placeholder="Hoặc nhập thể loại mới"><br><br>
        <select name="status_story">
            <option value="dang_tien_hanh">Đang tiến hành</option>
            <option value="hoan_thanh">Hoàn thành</option>
            <option value="tam_dung">Tạm dừng</option>
        </select><br><br>

        <textarea name="description" placeholder="Mô tả truyện"></textarea><br><br>

        <button type="submit">Thêm truyện</button>
    </form>

    <a href="{{ route('admin.comics.index') }}">Quay lại danh sách</a>
</body>
</html>