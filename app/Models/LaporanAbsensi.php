<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class LaporanAbsensi extends Model
{
    protected $table = 'laporan_absensis';

    protected $fillable = [
        'admin_id',
        'guru_id',
        'tanggal_pengiriman'
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }
}
