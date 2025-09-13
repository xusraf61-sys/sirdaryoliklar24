<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Tag;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostsController extends Controller
{
    public function index()
    {
        // Eager loading bilan category va tags olish
        $posts = Post::with(['category','tags'])->latest()->paginate(10);
        return view('admin.post.index', compact('posts'));
    }

    public function create()
    {
        // Kategoriya va teglar ro‘yxatini uzatamiz
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.post.create', compact('categories','tags'));
    }

public function store(Request $request)
{
    $request->validate([
        'title_uz' => 'required|string|max:255',
        'title_ru' => 'required|string|max:255',
        'body_uz' => 'required|string',
        'body_ru' => 'required|string',
        'category_id' => 'required|exists:categories,id',
        'meta_title' => 'required|string|max:255',
        'meta_description' => 'required|string',
        'meta_keywords' => 'required|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    ]);

    $data = $request->except(['tags']);
    $data['slug'] = Str::slug($request->title_uz);
    $data['special'] = $request->has('special') ? 1 : 0;

    // Rasm yuklash
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('assets/admin/posts'), $filename);
        $data['image'] = $filename;
    }

    // Postni saqlash
    $post = Post::create($data);

    // Taglarni biriktirish
    if ($request->has('tags')) {
        $post->tags()->attach($request->tags);
    }

    return redirect()->route('admin.post.index')->with('success', 'Post muvaffaqiyatli saqlandi.');
}





    public function show(string $id)
    {
        $post = Post::with(['category','tags'])->findOrFail($id);
        return view('admin.post.show', compact('post'));
    }

    public function edit(string $id)
    {
        $post = Post::with('tags')->findOrFail($id);
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.post.edit', compact('post', 'categories','tags'));
    }

    public function update(Request $request, string $id)
    {
        $post = Post::findOrFail($id);

        $validated = $request->validate([
            'title_uz' => 'required|string|max:255',
            'title_ru' => 'required|string|max:255',
            'body_uz' => 'required|string',
            'body_ru' => 'required|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        $requestData = $request->except(['tags']);
        $requestData['special'] = $request->has('special') ? 1 : 0;

        // Rasm yangilash
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/admin/posts/'), $imageName);
            $requestData['image'] = $imageName;
        }

        // Slug yangilash
        $requestData['slug'] = Str::slug($request['title_uz']);

        // Postni yangilash
        $post->update($requestData);

        // Taglarni yangilash
        if ($request->has('tags')) {
            $post->tags()->sync($request->tags);
        } else {
            $post->tags()->detach();
        }

        return redirect()->route('admin.post.index')->with('success', 'Post updated successfully!');
    }

    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);

        // Post o‘chirilganda teg bog‘lanishini ham ajratamiz
        $post->tags()->detach();

        if ($post->image && file_exists(public_path('assets/admin/posts/'.$post->image))) {
            unlink(public_path('assets/admin/posts/'.$post->image));
        }

        $post->delete();

        return redirect()->route('admin.post.index')->with('success', 'Post deleted successfully!');
    }
}
