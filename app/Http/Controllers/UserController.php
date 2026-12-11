<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{

    function addUser(Request $request) {
        DB::table('users')->insert([
            'fullname' => $request->input('fullname'),
            'email' => $request->input('email')
        ]);
        return redirect()->route('user.list');
    }

    function getUser() {
        $users = DB::table('users')
        ->leftJoin('blogs', 'users.id', '=', 'blogs.author_id')
        ->select('users.*', DB::raw('COUNT(blogs.id) as blog_count'))
        ->groupBy('users.id')
        ->get();
        return view('page.users', compact('users'));
    }
}
