<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryModel extends Model
{

    /** @use HasFactory<\Database\Factories\CategoryModelFactory> */
    use HasFactory;

    protected $table = 'blog_categories';

    // belongsToMany( [MODEL], [PIVOT_TABLE], [FOREIGN_PIVOT], [RELATED_PIVOT] );
    // 1 to *
    public function blogs() {
        return $this -> hasMany(BlogModel::class, 'blog_category_id', 'id');
    }

}
