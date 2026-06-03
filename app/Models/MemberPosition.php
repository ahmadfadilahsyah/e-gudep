<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberPosition extends Model
{
    protected $fillable = [
        'nama_jabatan',
        'kategori'
    ];

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'member_position_user'
        );
    }
}

