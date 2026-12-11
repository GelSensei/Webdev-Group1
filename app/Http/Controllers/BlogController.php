<?php

namespace App\Http\Controllers;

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
