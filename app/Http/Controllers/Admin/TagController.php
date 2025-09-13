<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tags = Tag::latest()->paginate(5);
        return view('admin.tag.index', compact('tags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tag.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name_uz' => 'required|string|max:255',
            'name_ru' => 'required|string|max:255',
        ]);

        // Slug yaratish
        $slug = Str::slug($request->name_uz);

        // Agar mavjud bo‘lsa unique qilish
        $count = Tag::where('slug', 'LIKE', "{$slug}%")->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        Tag::create([
            'name_uz' => $request->name_uz,
            'name_ru' => $request->name_ru,
            'slug'    => $slug,
        ]);

        return redirect()->route('admin.tags.index')->with('success', 'Tag added successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tag = Tag::findOrFail($id);
        return view('admin.tag.edit', compact('tag'));
    }

    public function update(Request $request, $id)
    {
        $tag = Tag::findOrFail($id);

        $request->validate([
            'name_uz' => 'required|string|max:255',
            'name_ru' => 'required|string|max:255',
            'slug'    => 'required|string|max:255|unique:tags,slug,' . $tag->id,
        ]);

        $tag->update($request->only(['name_uz','name_ru','slug']));

        return redirect()->route('admin.tags.index')->with('success', 'Tag updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $tag = Tag::findOrFail($id);
        $tag->delete();

        return redirect()
            ->route('admin.tags.index') // ✅ to‘g‘ri nom
            ->with('success', 'Tag deleted successfully!');
    }


    public function show($id)
    {
        $tag = Tag::findOrFail($id); // yoki route model binding bo'lsa, $tag o'zi keladi
        return view('admin.tag.show', compact('tag'));
    }

}
