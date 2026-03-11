<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách truyện</title>
</head>
<body>
    <h1>Danh sách truyện</h1>
 <form method="POST" action="{{ route('user.logout') }}">
        @csrf
        <button type="submit">Đăng xuất</button>
    </form>
    @foreach($comics as $comic)
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            @if($comic->cover_image)
    <img src="{{ asset('storage/' . $comic->cover_image) }}" alt="Ảnh bìa" width="120"><br><br>
@endif
            <h2>{{ $comic->title }}</h2>
            <p>Tác giả: {{ $comic->author_name }}</p>
            <p>Thể loại: {{ $comic->category ? $comic->category->name : 'Chưa có' }}</p>
            <p>Trạng thái: {{ $comic->status_story }}</p>

            <a href="{{ route('comics.show', $comic->id) }}">Xem chi tiết</a>
        </div>
    @endforeach
</body>
</html>