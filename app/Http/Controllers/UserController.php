<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
=======
use App\Models\UserModel;
>>>>>>> origin/Fedelis
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
<<<<<<< HEAD

    function addUser(Request $request) {
        DB::table('users')->insert([
            'fullname' => $request->input('fullname'),
            'email' => $request->input('email')
=======
    
    function addUser(Request $request) {
        DB::table('blog_users')->insert([
            'fullname' => $request->input('fullname'),
            'email' => $request->input('email'),
            // 'status' => $request->input('status')
>>>>>>> origin/Fedelis
        ]);
        return redirect()->route('user.list');
    }

    function getUser() {
<<<<<<< HEAD
        $users = DB::table('users')
        ->leftJoin('blogs', 'users.id', '=', 'blogs.author_id')
        ->select('users.*', DB::raw('COUNT(blogs.id) as blog_count'))
        ->groupBy('users.id')
        ->get();
        return view('page.users', compact('users'));
    }
=======
        $users = UserModel::withCount('blogs_countBlogs')->get();
        return view('page.users', compact('users'));
    }

>>>>>>> origin/Fedelis
}
