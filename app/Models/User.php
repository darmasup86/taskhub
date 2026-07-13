<?php

namespace App\Models;
use App\Models\Project;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;


#[Fillable(['name', 'email', 'password', 'role', 'balai_pusat_id', 'katimker_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function balai()
    {
        return $this->belongsTo(BalaiPusat::class, 'balai_pusat_id');
    }

    public function profile()
    {
        return $this->hasOne(PegawaiProfile::class);
    }

    // Relasi untuk mengetahui siapa Katimkernya
    public function katimker()
    {
        return $this->belongsTo(User::class, 'katimker_id');
    }

    // Relasi untuk Katimker mengetahui siapa saja bawahannya
    public function bawahan()
    {
        return $this->hasMany(User::class, 'katimker_id');
    }
 public function skpDocuments(): HasMany
    {
        // Asumsi: tabel 'skp_documents' memiliki kolom 'user_id' sebagai foreign key
        return $this->hasMany(SkpDocument::class, 'user_id');
    }

}
