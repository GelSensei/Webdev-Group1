<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    function addBlog(Request $request){
        DB::table('blogs')->insert([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'author_id' => $request->input('author_id'),
            'body' => $request->input('body'),
            'created' => now(),
        ]);
        return redirect()->route('blog.list');
    }

    function getBlog(){
        $blogs = DB::table('blogs')
            ->join('users', 'blogs.author_id', '=', 'users.id')
            ->select('blogs.*', 'users.fullname as author_name')
            ->get();
        return view('page.blogs', compact('blogs'));
    }

    function showBlog(){
        $users = DB::table('users')->get();
        return view('page.create', compact('users'));
    }
}
=======
use App\Models\BlogModel;
use App\Models\CategoryModel;
use App\Models\TagModel;
use App\Models\UserModel;
use App\Models\CommentModel;
use Illuminate\Http\Request;
use Mews\Purifier\Facades\Purifier;

class BlogController extends Controller
{

    function getBlogs(){

        // Model::with() = Eager Load
        $blogs = BlogModel::with('users')->get();

        return view('page.blogs', compact('blogs'));

    }

    function getCreateBlog(){

        $users = UserModel::orderBy('fullname')->get(['id', 'fullname']);
        $categories = CategoryModel::orderBy('display_name')->get(['id', 'display_name']);
        $tags = TagModel::orderBy('display_name')->get(['id', 'display_name']); 

        return view('page.create', compact('users', 'categories', 'tags'));

    }

    function createBlog(Request $request){

        $validated = $request->validate([
            'author' => ['required'],
            'category' => ['nullable'],
            'title' => ['bail', 'required', 'string', 'max:255'],
            'description' => ['bail', 'required', 'string', 'max:255'],
            'content' => ['required']
        ]);

        $blog = BlogModel::create([
            'blog_user_id' => $validated['author'],
            'blog_category_id' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'content' => Purifier::clean($validated['content'])
        ]);

        $blog->tags()->sync($request->input('blog_tags', []));

        return redirect()->route('blog.list')->with('success', 'Blog Created Successfully!');

    }

    function getUpdateBlog(int $blog_id) {

        $blog = BlogModel::find($blog_id);
        $users = UserModel::orderBy('fullname')->get(['id', 'fullname']);
        $categories = CategoryModel::orderBy('display_name')->get(['id', 'display_name']);
        $tags = TagModel::orderBy('display_name')->get(['id', 'display_name']);

        return view('page.update', compact('blog', 'users', 'categories', 'tags'));

    }

    function updateBlog(Request $request) {

        $blog = BlogModel::find($request['author']);
        
        $validated = $request->validate([
            'author' => ['required'],
            'category' => ['nullable'],
            'title' => ['bail', 'required', 'string', 'max:255'],
            'description' => ['bail', 'required', 'string', 'max:255'],
            'content' => ['required']
        ]);

        $blog -> update([
            'blog_user_id' => $validated['author'],
            'blog_category_id' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'content' => Purifier::clean($validated['content'])
        ]);

        $blog->tags()->sync($request->input('blog_tags', []));

        return redirect()->route('blog.list')->with('success', 'Blog Updated Successfully!');

    }

    function readBlog(int $blog_id) {

        /*
        $blog = BlogModel::findOr($blog_id, function() {
            return redirect()->route('blog.list')->with('no_blogs', 'No blog has existed yet. Create one today!');
        }); */

        $blog = BlogModel::withCount('comments')->find($blog_id);
        $users = UserModel::get(['id', 'fullname']);
        $comments = CommentModel::with('users')->where('blog_id', $blog_id)->latest()->get();

        if (!$blog) {
            return redirect()->route('blog.list')->with('no_blogs', 'The blog you\'re trying to access does not exist!');
        }

        return view('page.read', compact('blog', 'users', 'comments'));

    }

}
>>>>>>> origin/Fedelis
