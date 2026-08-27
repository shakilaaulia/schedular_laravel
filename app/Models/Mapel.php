<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    use HasFactory;
    protected $table        = "mata_pelajaran";
    protected $primaryKey   = "id_mapel";
    protected $fillable     = ['id_mapel','mapel'];

    public $incrementing = false;

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'id_mapel', 'id_mapel');
    }

}
