<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class BlogModel extends Model
{

    use SoftDeletes;

    protected $table = 'blogs';
    public const CREATED_AT = 'published_at';
    public const UPDATED_AT = 'modified_at';

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'content',
    ];

    // * to 1
    public function users() {
        return $this -> belongsTo(UserModel::class, 'user_id', 'id')->withTrashed();
    }

    // * to 1
    public function categories() {
        return $this -> belongsTo(CategoryModel::class, 'category_id', 'id');
    }

    // belongsToMany( [MODEL], [PIVOT_TABLE], [FOREIGN_PIVOT], [RELATED_PIVOT] );
    // * to *
    public function tags() {
        return $this -> belongsToMany(TagModel::class, 'blog_tag_table', 'blog_id', 'tag_id')->as('tags');
    }

    // 1 to *
    public function comments() {
        return $this -> hasMany(CommentModel::class, 'blog_id', 'id');
    }

}

/**
 * 
 * NOTES:
 * 
 * 1. '$users = User::whereAttachedTo($role)->get();' where it will retrieve
 *    '$users' who are associated with '$role'. 
 * 
 * 2. '$posts = Post::doesntHave('comments')->get();' inverse of #1.
 * 
 * 3. '$posts = Post::whereDoesntHave('comments.author', function (Builder $query) {
 *     $query->where('banned', 1);
 *     })->get();', similar to #2 but apparently better.
 * 
 */