<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'kelas'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    public function absensis()
    {
        return $this->hasMany(Absensi::class, 'siswa_id');
    }
}