<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodePenilaian extends Model
{
    protected $table = 'periode_penilaian';
    protected $guarded = ['id'];

    public function skpDocuments()
    {
        return $this->hasMany(SkpDocument::class, 'periode_id');
    }
}
