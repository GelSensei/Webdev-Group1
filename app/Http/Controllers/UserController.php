<?php

namespace App\Http\Controllers;

use App\Models\StatusModel;
use App\Models\UserModel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{

    function index() {
        
        $users = UserModel::withCount('blogs as blog_count')->orderBy('full_name')->simplePaginate(10)->withQueryString();
        $statuses = StatusModel::withCount('users as user_count')->get(['id', 'display_name']);

        return view('page.user.index', compact('users', 'statuses'));

    }

    function create_get() {

        $statuses = StatusModel::get(['id', 'display_name']);

        return view('page.user.create', compact('statuses'));

    }
    
    function create_post(Request $request) {

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:App\Models\UserModel,email'],
            'status' => ['required']
        ]);

        UserModel::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'status_id' => $validated['status']
        ]);

        return redirect()->route('user.index')->with('success', 'User saved.');

    }

    function filter(Request $request) {

        $statuses = StatusModel::get(['id', 'display_name']);
        $search = $request->query('q');
        $statusID = $request->query('status_id');

        $users = UserModel::query()
            ->when($search, function ($query, $search) {
                $query  -> where('full_name', 'like', "%{$search}%")
                        -> orWhere('email', 'like', "%{$search}%");
            })
            ->when($statusID, function ($query, $statusID) {
                $query  -> where('status_id', $statusID);
            })
            ->orderBy('full_name')
            ->simplePaginate(10)
            ->withQueryString();
        
        return view('page.user.index', compact('statuses', 'search', 'statusID', 'users'));

    }

    function edit_get(int $user_id) {

        $user = UserModel::findOrFail($user_id);
        $statuses = StatusModel::get(['id', 'display_name']);

        return view('page.user.edit', compact('user', 'statuses'));

    }

    function edit_put(Request $request, int $user_id) {

        $user = UserModel::findOrFail($user_id);

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('App\Models\UserModel', 'email')->ignore($user -> id)], 
            'status' => ['required']
        ]);

        $user -> update([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'status_id' => $validated['status']
        ]);

        return redirect()->route('user.index')->with('success', 'User updated');

    }

    function delete(int $user_id) {

        $user = UserModel::findOrFail($user_id);
        $user -> delete();

        return redirect()->route('user.index')->with('success', 'User deleted');

    }

}
