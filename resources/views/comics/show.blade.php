<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>{{ $comic->title }}</title>
</head>
<body>
    <h1>{{ $comic->title }}</h1>
@if($comic->cover_image)
    <img src="{{ asset('storage/' . $comic->cover_image) }}" alt="Ảnh bìa" width="150"><br><br>
@endif
    <p><strong>Tác giả:</strong> {{ $comic->author_name }}</p>
    <p><strong>Thể loại:</strong> {{ $comic->category ? $comic->category->name : 'Chưa có' }}</p>
    <p><strong>Trạng thái:</strong> {{ $comic->status_story }}</p>
    <p><strong>Mô tả:</strong> {{ $comic->description }}</p>

    <h2>Danh sách chương</h2>

    @foreach($comic->chapters as $chapter)
        <div>
            <a href="{{ route('comics.read', [$comic->id, $chapter->id]) }}">
                Chương {{ $chapter->chapter_number }} - {{ $chapter->title }}
            </a>
        </div>
    @endforeach

    <br>
    <a href="{{ route('comics.index') }}">Quay lại danh sách truyện</a>

</body>
</html>