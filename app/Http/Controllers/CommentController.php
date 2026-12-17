<?php

namespace App\Http\Controllers;

use App\Models\CommentModel;
use App\Models\BlogModel;
use Illuminate\Http\Request;

class CommentController extends Controller
{

    function createComment(Request $request, int $blog_id) {

        $validated = $request -> validate([
            'commenter' => ['required'],
            'comment' => ['required']
        ]);

        $comment = CommentModel::create([
            'blog_id' => $blog_id,
            'user_id' => $validated['commenter'],
            'comment' => $validated['comment']
        ]);

        return redirect()->route('blog.read', $blog_id)->with('success', 'Your comment has been posted.');

    }

    function deleteComment(int $blog_id, int $comment_id) {
    
        $blog = BlogModel::findOrFail($blog_id);
        $comment = CommentModel::findOrFail($comment_id);

        if (!$blog) {
            return redirect()->route('blog.read', $blog_id)->with('failed', 'The blog you\'re trying to access does not exist!');
        }
        if (!$comment) {
            return redirect()->route('blog.read', $blog_id)->with('failed', 'The comment you\'re trying to access does not exist!');
        }

        $comment->delete();
        return redirect()->route('blog.read', $blog_id)->with('success', 'Your comment has been deleted.');
        
    }

}
