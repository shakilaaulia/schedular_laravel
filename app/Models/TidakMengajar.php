<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TidakMengajar extends Model
{
    use HasFactory;

    protected $table        = "tidak_mengajar";
    protected $primaryKey   = "id_tdkmengajar";
    protected $fillable     = ['id_tdkmengajar','judul_kegiatan','isi_kegiatan','keterangan'];
    public $incrementing = false;

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_tdkmengajar', 'id_tdkmengajar');
    }
}
