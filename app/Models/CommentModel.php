<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class CommentModel extends Model
{

    use SoftDeletes;

    protected $table = 'comments';
    public const CREATED_AT = 'posted_at';
    public const UPDATED_AT = null;

    protected $fillable = [
        'blog_id',
        'user_id',
        'comment'
    ];

    // * to 1
    public function blogs() {
        return $this -> belongsTo(BlogModel::class, 'blog_id', 'id');
    }

    // * to 1
    public function users() {
        return $this -> belongsTo(UserModel::class, 'user_id', 'id');
    }

}
