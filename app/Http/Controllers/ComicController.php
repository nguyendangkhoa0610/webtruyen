<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Comic;
use Illuminate\Contracts\View\View;

class ComicController extends Controller
{
    public function index(): View
    {
        $comics = Comic::with('category')->orderBy('id', 'desc')->get();

        return view('comics.index', compact('comics'));
    }

    public function show($id): View
    {
        $comic = Comic::with(['category', 'chapters'])->findOrFail($id);

        return view('comics.show', compact('comic'));
    }

    public function read($comicId, $chapterId): View
    {
        $comic = Comic::findOrFail($comicId);
        $chapter = Chapter::with('images')->where('comic_id', $comicId)->findOrFail($chapterId);

        $prevChapter = Chapter::where('comic_id', $comicId)
            ->where('chapter_number', '<', $chapter->chapter_number)
            ->orderBy('chapter_number', 'desc')
            ->first();

        $nextChapter = Chapter::where('comic_id', $comicId)
            ->where('chapter_number', '>', $chapter->chapter_number)
            ->orderBy('chapter_number', 'asc')
            ->first();

        return view('comics.read', compact('comic', 'chapter', 'prevChapter', 'nextChapter'));
    }
}