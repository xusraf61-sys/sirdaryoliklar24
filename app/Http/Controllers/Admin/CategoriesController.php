<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Requests\CategoryUpdateRequest;

class CategoriesController extends Controller
{

    public function index()
    {
        $categories = Category::paginate(2);
        return view('admin.category.index',compact('categories'));
    }


    public function create()
    {
        return view('admin.category.create');
    }


public function store(Request $request)
{
    $request->validate([
        'name_uz' => 'required|string|max:255',
        'name_ru' => 'required|string|max:255',
        'meta_title' => 'required|string|max:255',
        'meta_description' => 'required|string',
        'meta_keywords' => 'required|string',
    ]);

    // Debug qilish uchun (faqat test uchun)
    // dd($request->all());

    $requestData = $request->only([
        'name_uz',
        'name_ru',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ]);

    $requestData['slug'] = Str::slug($requestData['name_uz']); // bu yer xavfsiz

    Category::create($requestData);

    return redirect()->route('admin.categories.index')->with('success', 'Kategoriya muvaffaqiyatli saqlandi.');
}




    public function show(Category $category)
    {
        return view('admin.category.show', compact('category'));
    }



    public function edit(Category $category)
    {
//        dd($category);
        return view('admin.category.edit', compact('category'));
    }


    public function update(CategoryUpdateRequest $request, Category $category)
    {
        $requestData = $request->all();
        $requestData['slug'] = Str::slug($requestData['name_uz']);
        $category->update($requestData);
        return redirect()->route('admin.categories.index')->with('success', 'Categoriya muvaffaqqiyatli saqlandi.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('success', 'Kategoriya o‘chirildi!');
    }

}
