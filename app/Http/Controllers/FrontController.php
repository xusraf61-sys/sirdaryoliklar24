<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Post;



class FrontController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $specialPosts = Post::where('special', 1)->limit(6)->get();
        $lastesPosts = Post::limit(6)->latest()->get();
        $popularPosts = Post::limit(4)->orderBy('views','desc')->get();
        return view('index',compact('categories', 'specialPosts','lastesPosts','popularPosts'));
    }

    public function categoryPost($slug)
    {
        $category = Category::where('slug',$slug)->get();
        $popularPosts = Post::limit(4)->orderBy('views','desc')->get();
        return view('categoryPosts',compact('popularPosts','category'));
    }

    public function contact()
    {
        $popularPosts = Post::limit(4)->orderBy('views','desc')->get();
        return view('contact');
    }

    public function postDetail($slug)
    {
        dd('slug');
        return view('postDetail');
    }

    public function search(Request $request)
    {
        $key = $request->key;

        $posts = Post::where('title_uz', 'like', '%' . $key . '%')
            ->orWhere('title_ru', 'like', '%' . $key . '%')
            ->orWhere('body_uz', 'like', '%' . $key . '%')
            ->orWhere('body_ru', 'like', '%' . $key . '%')
            ->get();

        return view('search', compact('posts', 'key'));
    }

}