<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusModel extends Model
{
    
    protected $table = 'statuses';

    // 1 to *
    public function users() {
        return $this -> hasMany(UserModel::class, 'status_id', 'id');
    }

}
