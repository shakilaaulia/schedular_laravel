<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;
    protected $table        = "jdwl_mengajar";
    protected $primaryKey   = "id_jadwal";
    protected $fillable     = ['id_jadwal','id_guru','id_mapel','id_kelas','id_semester','id_thn_ajaran','waktu_mulai','waktu_selesai'];
    public $incrementing = false;
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'nip');
    }

    public function mapels()
    {
        return $this->belongsTo(Mapel::class, 'id_mapel', 'id_mapel');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    public function tahun()
    {
        return $this->belongsTo(TahunAjaran::class, 'id_thn_ajaran', 'id_thn_ajaran');
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class, 'id_semester', 'id_semester');
    }

    public function agenda()
    {
        return $this->hasMany(Agenda::class, 'id_jadwal', 'id_jadwal');
    }
}
