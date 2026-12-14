<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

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
        ->where('users.status', '!=', 4)
        ->select('users.*',
            'statuses.display_name as status_name', 
            DB::raw('COUNT(blogs.id) as blog_count'))
        ->groupBy('users.id', 'statuses.display_name')
        ->get();

        $statuses = DB::table('statuses')
        ->where('name', '!=', 'deleted')->get();

        return view('page.users', compact('users', 'statuses'));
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

    function editUser(Request $request, $id) {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'status' => 'required|exists:statuses,id'
        ]);

        DB::table('users')->where('id', $id)
        ->update([
            'fullname' => $request->input('fullname'),
            'email' => $request->input('email'),
            'status' => $request->input('status')
        ]);

        return redirect()->route('user.list')
        ->with('success', 'User updated');
    }

    function deleteUser($id) {
        DB::table('users')->where('id', $id)->update(['status' => 4]);
        return redirect()->route('user.list')
        ->with('success', 'User deleted');
    }

    function searchUser(Request $request) {
        $users = DB::table('users')
        ->leftJoin('blogs', 'users.id', '=', 'blogs.author_id')
        ->leftJoin('statuses', 'users.status', '=', 'statuses.id')
        ->where('users.status', '!=', 4)
        ->when($request->searchuser, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('users.fullname', 'LIKE', "%{$search}%")
                  ->orWhere('users.email', 'LIKE', "%{$search}%");
            });
        })
        ->when($request->filterstatus, function ($query, $status) {
            $query->where('users.status', $status);
        })
        ->select('users.*',
            'statuses.display_name as status_name', 
            DB::raw('COUNT(blogs.id) as blog_count'))
        ->groupBy('users.id', 'statuses.display_name')
        ->get();

        $statuses = DB::table('statuses')
        ->where('name', '!=', 'deleted')->get();

        return view('page.users', compact('users', 'statuses'));
    }
}
