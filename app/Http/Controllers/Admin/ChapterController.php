<?php

namespace App\Http\Controllers\Admin;
use App\Models\ChapterImage;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Comic;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ChapterController extends Controller
{
    public function index($comicId): View
    {
        $comic = Comic::findOrFail($comicId);
        $chapters = Chapter::where('comic_id', $comicId)
            ->orderBy('chapter_number', 'asc')
            ->get();

        return view('admin.chapters.index', compact('comic', 'chapters'));
    }

    public function create($comicId): View
    {
        $comic = Comic::findOrFail($comicId);

        return view('admin.chapters.create', compact('comic'));
    }

    public function store(Request $request, $comicId): RedirectResponse
{
    $comic = Comic::findOrFail($comicId);

    $request->validate([
        'chapter_number' => 'required|integer',
        'title' => 'nullable|string|max:255',
        'content' => 'nullable',
        'chapter_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
    ]);

    $chapter = Chapter::create([
        'comic_id' => $comic->id,
        'chapter_number' => $request->input('chapter_number'),
        'title' => $request->input('title'),
        'content' => $request->input('content'),
    ]);

    if ($request->hasFile('chapter_images')) {
        foreach ($request->file('chapter_images') as $index => $image) {
            $imagePath = $image->store('chapters', 'public');

            ChapterImage::create([
                'chapter_id' => $chapter->id,
                'image_path' => $imagePath,
                'sort_order' => $index + 1,
            ]);
        }
    }

    return redirect()
        ->route('admin.chapters.index', $comic->id)
        ->with('success', 'Thêm chương thành công');
}

    public function edit($comicId, $id): View
{
    $comic = Comic::findOrFail($comicId);
    $chapter = Chapter::with('images')
        ->where('comic_id', $comicId)
        ->where('id', $id)
        ->firstOrFail();

    return view('admin.chapters.edit', compact('comic', 'chapter'));
}

    public function update(Request $request, $comicId, $id): RedirectResponse
{
    $comic = Comic::findOrFail($comicId);
    $chapter = Chapter::where('comic_id', $comicId)
        ->where('id', $id)
        ->firstOrFail();

    $request->validate([
        'chapter_number' => 'required|integer',
        'title' => 'nullable|string|max:255',
        'content' => 'nullable',
        'chapter_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
    ]);

    $chapter->update([
        'chapter_number' => $request->input('chapter_number'),
        'title' => $request->input('title'),
        'content' => $request->input('content'),
    ]);

    if ($request->hasFile('chapter_images')) {
        $lastOrder = (int) ChapterImage::where('chapter_id', $chapter->id)->max('sort_order');

        foreach ($request->file('chapter_images') as $index => $image) {
            $imagePath = $image->store('chapters', 'public');

            ChapterImage::create([
                'chapter_id' => $chapter->id,
                'image_path' => $imagePath,
                'sort_order' => $lastOrder + $index + 1,
            ]);
        }
    }

    return redirect()
        ->route('admin.chapters.index', $comic->id)
        ->with('success', 'Cập nhật chương thành công');
}
public function deleteImage($comicId, $imageId): RedirectResponse
{
    $image = ChapterImage::findOrFail($imageId);
    $chapter = Chapter::findOrFail($image->chapter_id);

    if ($chapter->comic_id != $comicId) {
        abort(404);
    }

    if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
        Storage::disk('public')->delete($image->image_path);
    }

    $image->delete();

    return redirect()
        ->back()
        ->with('success', 'Xóa ảnh thành công');
}

    public function destroy($comicId, $id): RedirectResponse
    {
        $chapter = Chapter::where('comic_id', $comicId)
            ->where('id', $id)
            ->firstOrFail();

        $chapter->delete();

        return redirect()
            ->route('admin.chapters.index', $comicId)
            ->with('success', 'Xóa chương thành công');
    }
}