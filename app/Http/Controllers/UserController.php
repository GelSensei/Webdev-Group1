<?php

namespace App\Http\Controllers;

use App\Models\UserModel;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    function addUser(Request $request) {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:blog_users,email',
            'status' => ['required', Rule::in(['Active', 'Inactive'])]
        ]);

        UserModel::create([
            'fullname' => $request->input('fullname'),
            'email' => $request->input('email'),
            'status' => $request->input('status')
        ]);

        return redirect()->route('user.list')
            ->with('success', 'User saved.');
    }

    function getUser() {
        $users = UserModel::withCount([
            'blogs_countBlogs as blog_count'
        ])->get();

        return view('page.users', compact('users'));
    }

    function showUserPage() {
        return view('page.adduser');
    }

    function showEditUserPage($id) {
        $user = UserModel::findOrFail($id);

        return view('page.edituser', compact('user'));
    }

    function editUser(Request $request, $id) {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('blog_users', 'email')->ignore($id)
            ],
            'status' => ['required', Rule::in(['Active', 'Inactive'])]
        ]);

        $user = UserModel::findOrFail($id);

        $user->update([
            'fullname' => $request->input('fullname'),
            'email' => $request->input('email'),
            'status' => $request->input('status')
        ]);

        return redirect()->route('user.list')
            ->with('success', 'User updated.');
    }

    function deleteUser($id) {
        $user = UserModel::findOrFail($id);
        $user->delete();

        return redirect()->route('user.list')
            ->with('success', 'User deleted.');
    }

    function searchUser(Request $request) {
        $users = UserModel::withCount([
            'blogs_countBlogs as blog_count'
        ])
            ->when($request->filled('searchuser'), function ($query) use ($request) {
                $search = $request->searchuser;

                $query->where(function ($q) use ($search) {
                    $q->where('fullname', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
                });
            })
            ->when($request->filled('filterstatus'), function ($query) use ($request) {
                $query->where('status', $request->filterstatus);
            })
            ->get();

        return view('page.users', compact('users'));
    }
}