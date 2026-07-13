<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BalaiPusat extends Model
{protected $table = 'balai_pusat';

    protected $guarded = ['id'];
    public function users()
    {
        return $this->hasMany(User::class);
    }
    //
}
