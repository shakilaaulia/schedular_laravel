<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mengajar extends Model
{
    use HasFactory;

    protected $table        = "mengajar";
    protected $primaryKey   = "id_mengajar";
    protected $fillable     = ['id_mengajar','materi','absen','keterangan'];
    public $incrementing = false;

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_mengajar', 'id_mengajar');
    }
}
