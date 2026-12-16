<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TagModel extends Model
{

    /** @use HasFactory<\Database\Factories\TagModelFactory> */
    use HasFactory;

    protected $table = 'blog_tags';

    // belongsToMany( [MODEL], [PIVOT_TABLE], [FOREIGN_PIVOT], [RELATED_PIVOT] );
    // * to *
    public function blogs() {
        return $this -> belongsToMany(BlogModel::class) -> as('blogs');
        // return $this -> belongsToMany(BlogModel::class, 'blog_tag_table', 'blog_tags_id', 'blogs_id');
    }

}
