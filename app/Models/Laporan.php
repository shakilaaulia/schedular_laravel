<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $table        = "laporan_harian";
    protected $primaryKey   = "id_laporan";
    protected $fillable     = ['id_laporan','id_agenda','id_mengajar','id_tdkmengajar','tanggal'];
    public $incrementing = false;

    public function agenda()
    {
        return $this->belongsTo(Agenda::class, 'id_agenda', 'id_agenda');
    }

    public function tidakmengajar()
    {
        return $this->belongsTo(TidakMengajar::class, 'id_tdkmengajar', 'id_tdkmengajar');
    }

    public function mengajar()
    {
        return $this->belongsTo(Mengajar::class, 'id_mengajar', 'id_mengajar');
    }
    
}
