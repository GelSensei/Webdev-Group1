<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryModel extends Model
{

    protected $table = 'categories';

    // belongsToMany( [MODEL], [PIVOT_TABLE], [FOREIGN_PIVOT], [RELATED_PIVOT] );
    // 1 to *
    public function blogs() {
        return $this -> hasMany(BlogModel::class, 'category_id', 'id');
    }

}
