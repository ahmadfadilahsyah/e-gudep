<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberProfile extends Model
{
    protected $fillable = [
        'user_id',
        'gudep_id',
        'scout_group_id',
        'golongan',
        'nta',
        'nis',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'kelas',
        'regu',
        'angkatan',
        'tanggal_masuk',
        'tingkatan',
        'jabatan',
        'jabatan_regu',
        'jabatan_dewan',
        'is_penguji',
        'masa_bakti_mulai',
        'masa_bakti_selesai',
        'nama_wali',
        'no_telp_wali',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function gudep()
    {
        return $this->belongsTo(Gudep::class);
    }

    public function scoutGroup()
    {
        return $this->belongsTo(ScoutGroup::class);
    }
}