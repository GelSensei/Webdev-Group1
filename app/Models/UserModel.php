<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class UserModel extends Model
{

    use SoftDeletes;

    // Set table name to be used. As by default it will use the model
    // name as the table name. Example: 'UserModel' -> 'user_model'.
    protected $table = 'blog_users';
    
    protected $fillable = [
        'fullname',
        'email',
        'status'
    ];

    public $timestamps = false;

    // 1 to *
    public function blogs() {
        return $this -> hasMany(BlogModel::class);
    }

    /**
     * For the following entries:
     * 
     * 1. blogs_countBlogs() is to be used in 
     *    'Blog::withCount(' [FUNCTION] [as NAME_TO_USE] ')->get()' 
     *    in controller to retrieve 'BlogModel' with the number of blogs.
     *    If [as NAME_TO_USE] is null, it will use the '[FUNCTION_NAME]_count'
     *    as its variable name (I think).
     * 
     * 2. hasMany( [MODEL], [FOREIGN_KEY], [LOCAL_KEY] ), where:
     *    [MODEL] is model,
     *    [FOREIGN_KEY] replaces the pregenerated foreign key value in queries
     *    (in which is based from the name of this model), and
     *    [LOCAL_KEY] replaces the pregenerated primary key ('id') in queries.
     *    Should be used when receiving 'SQLSTATE[42S22]: Column not found'.
     */

    // 1 to *
    public function blogs_countBlogs() {
        return $this -> hasMany(BlogModel::class, 'blog_user_id');
    }

    // 1 to *
    public function comments() {
        return $this -> hasMany(CommentModel::class, 'blog_user_id', 'id');
    }

}
