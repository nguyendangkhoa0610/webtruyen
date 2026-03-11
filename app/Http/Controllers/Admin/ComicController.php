<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComicController extends Controller
{
    public function index()
    {
        $comics = Comic::with('category')->orderBy('id', 'desc')->get();
        return view('admin.comics.index', compact('comics'));
    }

    public function create()
    {
        $categories = Category::where('status', 1)->get();
        return view('admin.comics.create', compact('categories'));
    }

  public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'author_name' => 'nullable',
        'status_story' => 'required',
        'description' => 'nullable',
        'new_category_name' => 'nullable|string|max:255',
        'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $categoryId = $request->category_id;

    if ($request->filled('new_category_name')) {
        $category = Category::firstOrCreate(
            ['name' => $request->new_category_name],
            [
                'description' => null,
                'status' => 1,
            ]
        );

        $categoryId = $category->id;
    }

    $coverImagePath = null;

    if ($request->hasFile('cover_image')) {
        $coverImagePath = $request->file('cover_image')->store('covers', 'public');
    }

    Comic::create([
        'title' => $request->title,
        'author_name' => $request->author_name,
        'category_id' => $categoryId,
        'status_story' => $request->status_story,
        'description' => $request->description,
        'cover_image' => $coverImagePath,
        'view_count' => 0,
        'created_by_admin' => Auth::guard('admin')->id(),
    ]);

    return redirect()->route('admin.comics.index')->with('success', 'Thêm truyện thành công');
}
    public function edit($id)
    {
        $comic = Comic::findOrFail($id);
        $categories = Category::where('status', 1)->get();

        return view('admin.comics.edit', compact('comic', 'categories'));
    }

    public function update(Request $request, $id)
{
    $comic = Comic::findOrFail($id);

    $request->validate([
        'title' => 'required',
        'author_name' => 'nullable',
        'status_story' => 'required',
        'description' => 'nullable',
        'new_category_name' => 'nullable|string|max:255',
        'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $categoryId = $request->category_id;

    if ($request->filled('new_category_name')) {
        $category = Category::firstOrCreate(
            ['name' => $request->new_category_name],
            [
                'description' => null,
                'status' => 1,
            ]
        );

        $categoryId = $category->id;
    }

    $dataUpdate = [
        'title' => $request->title,
        'author_name' => $request->author_name,
        'category_id' => $categoryId,
        'status_story' => $request->status_story,
        'description' => $request->description,
    ];

    if ($request->hasFile('cover_image')) {
        if ($comic->cover_image && Storage::disk('public')->exists($comic->cover_image)) {
            Storage::disk('public')->delete($comic->cover_image);
        }

        $dataUpdate['cover_image'] = $request->file('cover_image')->store('covers', 'public');
    }

    $comic->update($dataUpdate);

    return redirect()->route('admin.comics.index')->with('success', 'Cập nhật truyện thành công');
}

    public function destroy($id)
    {
        $comic = Comic::findOrFail($id);
        $comic->delete();

        return redirect()->route('admin.comics.index')->with('success', 'Xóa truyện thành công');
    }
} 