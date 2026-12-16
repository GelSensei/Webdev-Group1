<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{

    public function TEST() {
        return view('blog.TEST');
    }

    public function listUsers() {
        $users = BlogUser::withCount('blog')->get();
        return view('blog.contents.user', compact('users'));
    }

    public function createUser(Request $request) {
        DB::table('blog_users') -> insert([
            'name' => $request -> input('name'),
            'email' => $request -> input('email')
        ]);
        // return redirect()->route('blog.listUsers');
        return redirect()->back()->with('success', 'User Saved!');
    }

    public function listBlogs() {
        $blogs = Blog::all();
        return view('blog.contents.blog', compact('blogs'));
    }

    public function createBlog(Request $request) {
        $users = BlogUser::all();
        return view('blog.contents.createBlog', compact('users'));
    }

    public function publishBlog(Request $request) {
        DB::table('blogs') -> insert([
            'blog_user_id' => $request -> input('author'),
            'title' => $request -> input('title'),
            'description' => $request -> input('description'),
            'body' => $request -> input('body'),
            'created_at' => now()->toDateString()
        ]);
        return redirect()->route('blog.listBlogs');
    }

}
