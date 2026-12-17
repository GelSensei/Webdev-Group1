<?php

namespace App\Http\Controllers;

use App\Models\BlogModel;
use App\Models\CategoryModel;
use App\Models\TagModel;
use App\Models\UserModel;
use App\Models\CommentModel;
use Illuminate\Http\Request;
use Mews\Purifier\Facades\Purifier;

class BlogController extends Controller
{

    function index() {

        // Model::with()->get() = Eager Load
        $blogs = BlogModel::orderBy('published_at')->simplePaginate(9)->withQueryString();
        $users = UserModel::has('blogs')->orderBy('full_name')->get(['id', 'full_name']);
        $categories = CategoryModel::get(['id', 'display_name']);

        return view('page.blog.index', compact('blogs', 'users', 'categories'));

    }

    function create_get() {

        $users = UserModel::orderBy('full_name')->get(['id', 'full_name']);
        $categories = CategoryModel::orderBy('display_name')->get(['id', 'display_name']);
        $tags = TagModel::orderBy('display_name')->get(['id', 'display_name']); 

        return view('page.blog.create', compact('users', 'categories', 'tags'));

    }

    function create_post(Request $request){

        $validated = $request->validate([
            'author' => ['required'],
            'category' => ['nullable'],
            'title' => ['bail', 'required', 'string', 'max:255'],
            'description' => ['bail', 'required', 'string', 'max:255'],
            'content' => ['required']
        ]);

        $blog = BlogModel::create([
            'user_id' => $validated['author'],
            'category_id' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'content' => Purifier::clean($validated['content'])
        ]);

        $blog->tags()->sync($request->input('blog_tags', []));

        return redirect()->route('blog.index')->with('success', 'Blog Created Successfully!');

    }

    function edit_get(int $blog_id) {

        $blog = BlogModel::findOrFail($blog_id);
        $users = UserModel::orderBy('full_name')->get(['id', 'full_name']);
        $categories = CategoryModel::orderBy('display_name')->get(['id', 'display_name']);
        $tags = TagModel::orderBy('display_name')->get(['id', 'display_name']);

        return view('page.blog.edit', compact('blog', 'users', 'categories', 'tags'));

    }

    function edit_put(Request $request, int $blog_id) {

        $blog = BlogModel::findOrFail($blog_id);
        
        $validated = $request->validate([
            'author' => ['required'],
            'category' => ['nullable'],
            'title' => ['bail', 'required', 'string', 'max:255'],
            'description' => ['bail', 'required', 'string', 'max:255'],
            'content' => ['required']
        ]);

        $blog -> update([
            'user_id' => $validated['author'],
            'category_id' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'content' => Purifier::clean($validated['content'])
        ]);

        $blog->tags()->sync($request->input('blog_tags', []));

        return redirect()->route('blog.index')->with('success', 'Blog Updated Successfully!');

    }

    function read(int $blog_id) {

        /*
        $blog = BlogModel::findOr($blog_id, function() {
            return redirect()->route('blog.list')->with('no_blogs', 'No blog has existed yet. Create one today!');
        }); */

        $blog = BlogModel::withCount('comments')->find($blog_id);
        $users = UserModel::get(['id', 'full_name']);
        $comments = CommentModel::with('users')->where('blog_id', $blog_id)->latest()->get();

        if (!$blog) {
            return redirect()->route('blog.index')->with('failed', 'The blog you\'re trying to access does not exist!');
        }

        return view('page.blog.read', compact('blog', 'users', 'comments'));

    }

    function filter(Request $request) {

        $users = UserModel::get(['id', 'full_name']);
        $categories = CategoryModel::get(['id', 'display_name']);

        $search = $request->query('q');
        $userID = $request->query('user_id');
        $categoryID = $request->query('category_id');

        $blogs = BlogModel::query()
            ->when($search, function ($query, $search) {
                $query  -> where('title', 'like', "%{$search}%")
                        -> orWhere('description', 'like', "%{$search}%");
            })
            ->when($userID, function ($query, $userID) {
                $query  -> where('user_id', $userID);
            })
            ->when($categoryID, function ($query, $categoryID) {
                $query  -> where('category_id', $categoryID);
            })
            ->orderBy('published_at')
            ->simplePaginate(9)
            ->withQueryString();
        
        return view('page.blog.index', compact('users', 'categories', 'search', 'userID', 'categoryID', 'blogs'));

    }

    function delete(int $blog_id) {

        $blog = BlogModel::findOrFail($blog_id);
        $blog -> delete();

        return redirect()->route('blog.index')->with('success', 'Your blog has been deleted.');

    }

}
