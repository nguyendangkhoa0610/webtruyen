<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>{{ $comic->title }} - Chương {{ $chapter->chapter_number }}</title>
</head>
<body>
    <h1>{{ $comic->title }}</h1>
    <h2>Chương {{ $chapter->chapter_number }} - {{ $chapter->title }}</h2>

    <div style="margin:20px 0;">
        @if($chapter->images->count() > 0)
    @foreach($chapter->images as $image)
        <div style="margin-bottom:20px;">
            <img src="{{ asset('storage/' . $image->image_path) }}" alt="Trang truyện" style="max-width:100%;">
        </div>
    @endforeach
@else
    <div style="margin:20px 0;">
        @if($chapter->images->count() > 0)
    @foreach($chapter->images as $image)
        <div style="margin-bottom:20px;">
            <img src="{{ asset('storage/' . $image->image_path) }}" alt="Trang truyện" style="max-width:100%;">
        </div>
    @endforeach
@else
    <div style="margin:20px 0;">
        {!! nl2br(e($chapter->content)) !!}
    </div>
@endif
    </div>
@endif
    </div>

    <div style="margin-top:20px;">
        @if($prevChapter)
            <a href="{{ route('comics.read', [$comic->id, $prevChapter->id]) }}">Chương trước</a>
        @endif

        @if($nextChapter)
            <a href="{{ route('comics.read', [$comic->id, $nextChapter->id]) }}" style="margin-left:20px;">Chương sau</a>
        @endif
    </div>

    <br><br>
    <a href="{{ route('comics.show', $comic->id) }}">Quay lại truyện</a>
</body>
</html>