<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class BalaiScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        // Jika belum login atau adalah Super Admin, tampilkan semua data
        if (Auth::check() && Auth::user()->role !== 'super_admin') {
            // Filter berdasarkan balai_pusat_id yang ada di tabel users
            $builder->whereHas('user', function ($query) {
                $query->where('balai_pusat_id', Auth::user()->balai_pusat_id);
            });
        }
    }
}
