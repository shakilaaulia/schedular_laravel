<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    use HasFactory;
    protected $table        = "thn_ajaran";
    protected $primaryKey   = "id_thn_ajaran";
    protected $fillable     = ['id_thn_ajaran','thn_ajaran','status'];
    public $incrementing = false;

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'id_thn_ajaran', 'id_thn_ajaran');
    }

}
