<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gudep extends Model
{
    protected $fillable = [
        'nama_gudep',
        'nomor_gudep',
        'jenis',
        'pangkalan',
        'alamat',
        'kamabigus',
        'ka_gudep',
        'status',
    ];

    public function members()
    {
        return $this->hasMany(MemberProfile::class);
    }

    public function scoutGroups()
    {
        return $this->hasMany(ScoutGroup::class);
    }
}