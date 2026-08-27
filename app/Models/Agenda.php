<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use HasFactory;

    protected $table        = "agenda_belajar";
    protected $primaryKey   = "id_agenda";
    protected $fillable     = ['id_agenda','id_jadwal','tanggal','materi','keterangan'];
    public $incrementing = false;

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'id_jadwal', 'id_jadwal');
    }

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_agenda', 'id_agenda');
    }
}
