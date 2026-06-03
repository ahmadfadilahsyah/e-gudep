<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScoutGroup extends Model
{
    protected $fillable = [
        'gudep_id',
        'nama_regu',
        'jenis',
    ];

    public function gudep()
    {
        return $this->belongsTo(Gudep::class);
    }
}