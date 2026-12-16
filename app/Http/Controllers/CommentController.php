<?php

namespace App\Http\Controllers;

use App\Models\CommentModel;
use App\Models\BlogModel;
use Illuminate\Http\Request;

class CommentController extends Controller
{

    public function createComment(Request $request, int $blog_id) {

        $validated = $request -> validate([
            'commenter' => ['required'],
            'comment' => ['required']
        ]);

        $comment = CommentModel::create([
            'blog_id' => $blog_id,
            'blog_user_id' => $validated['commenter'],
            'comment' => $validated['comment']
        ]);

        return redirect()->route('blog.read', $blog_id)->with('comment_posted'. 'Your comment has been posted.');

    }

    public function deleteComment(int $blog_id, int $comment_id) {
    
        $blog = BlogModel::find($blog_id);
        $comment = CommentModel::find($comment_id);

        if (!$blog) {
            return redirect()->route('blog.read', $blog_id)->with('no_blogs', 'The blog you\'re trying to access does not exist!');
        }
        if (!$comment) {
            return redirect()->route('blog.read', $blog_id)->with('no_comments', 'The comment you\'re trying to access does not exist!');
        }

        $comment->delete();
        return redirect()->route('blog.read', $blog_id)->with('comment_deleted', 'Your comment has been deleted.');
        
    }

}
