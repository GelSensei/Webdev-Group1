<?php

namespace App\Http\Controllers;

use App\Models\BlogModel;
use App\Models\UserModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrashController extends Controller
{
    
    function trash_get() {

        $users = UserModel::onlyTrashed()->orderBy('full_name')->get();
        $blogs = BlogModel::onlyTrashed()->with('users')->orderBy('title')->get();

        return view('trash', compact('users', 'blogs'));

    }

    function trash_user_restore(int $user_id) {

        $user = UserModel::onlyTrashed()->findOrFail($user_id);
        $user -> restore();

        return redirect()->route('trash.get')->with('success', 'User successfully restored.');

    }

    function trash_user_delete(int $user_id) {

        $user = UserModel::onlyTrashed()->findOrFail($user_id);
        DB::transaction(function () use ($user) {
            $user -> comments() -> withTrashed() -> forceDelete();
            $user -> blogs() -> withTrashed() -> forceDelete();
            $user -> forceDelete();
        });

        return redirect()->route('trash.get')->with('success', 'User successfully deleted.');

    }

    function trash_blog_restore(int $blog_id) {

        $blog = BlogModel::onlyTrashed()->findOrFail($blog_id);
        $blog -> restore();

        return redirect()->route('trash.get')->with('success', 'Blog successfully restored.');
        
    }

    function trash_blog_delete(int $blog_id) {

        $blog = BlogModel::onlyTrashed()->findOrFail($blog_id);
        $blog -> forceDelete();

        return redirect()->route('trash.get')->with('success', 'Blog successfully deleted.');
        
    }

}
