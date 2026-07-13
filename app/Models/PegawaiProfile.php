<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\BalaiScope; // <--- JANGAN LUPA IMPORT INI

class PegawaiProfile extends Model
{
    protected $guarded = ['id'];

    protected static function booted(): void
    {
        static::addGlobalScope(new BalaiScope);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
