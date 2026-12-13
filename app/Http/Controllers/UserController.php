<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{

    function addUser(Request $request) {

        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'status' => 'required|exists:statuses,id'
        ]);

        DB::table('users')->insert([
            'fullname' => $request->input('fullname'),
            'email' => $request->input('email'),
            'status' => $request->input('status')
        ]);
        return redirect()->route('user.list')
            ->with('success', 'User saved.');
    }

    function getUser() {
        $users = DB::table('users')
        ->leftJoin('blogs', 'users.id', '=', 'blogs.author_id')
        ->leftJoin('statuses', 'users.status', '=', 'statuses.id')
        ->select('users.*',
            'statuses.display_name as status_name', 
            DB::raw('COUNT(blogs.id) as blog_count'))
        ->groupBy('users.id', 'statuses.display_name')
        ->get();
        return view('page.users', compact('users'));
    }

    function showUserPage() {
        $statuses = DB::table('statuses')
        ->where('name', '!=', 'deleted')->get();
        return view('page.adduser', compact('statuses'));
    }

    function showEditUserPage($id) {
        $statuses = DB::table('statuses')
        ->where('name', '!=', 'deleted')->get();

        $user = DB::table('users')->where('id', $id)->first();
        return view('page.edituser', compact('statuses', 'user'));
    }

    function editUser($id) {

    }

    function deleteUser($id) {

    }
}
