<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    protected $fillable = [
        'nama_prodi',
        'nama_kaprodi',
        'alias_prodi',
        'photo_kaprodi'
    ];

    public function fakultas(){
        return $this->belongsTo(Fakultas::class, 'fakultas_id');
    }
}