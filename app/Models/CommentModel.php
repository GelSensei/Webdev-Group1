<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class CommentModel extends Model
{

    /** @use HasFactory<\Database\Factories\CommentModelFactory> */
    use HasFactory;
    use SoftDeletes;

    protected $table = 'blog_comments';
    public const CREATED_AT = 'posted_at';
    public const UPDATED_AT = null;

    protected $fillable = [
        'blog_id',
        'blog_user_id',
        'comment'
    ];

    // * to 1
    public function blogs() {
        return $this -> belongsTo(BlogModel::class, 'blog_id', 'id');
    }

    public function users() {
        return $this -> belongsTo(UserModel::class, 'blog_user_id', 'id');
    }

}
