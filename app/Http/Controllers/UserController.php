<?php

namespace App\Http\Controllers;

use App\Models\UserModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    
    function addUser(Request $request) {
        DB::table('blog_users')->insert([
            'fullname' => $request->input('fullname'),
            'email' => $request->input('email'),
            // 'status' => $request->input('status')
        ]);
        return redirect()->route('user.list');
    }

    function getUser() {
        $users = UserModel::withCount('blogs_countBlogs')->get();
        return view('page.users', compact('users'));
    }

}
