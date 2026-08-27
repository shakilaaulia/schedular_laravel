<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;
    protected $table        = "guru";
    protected $primaryKey   = "nip";
    protected $fillable     = ['nip','nama_guru','gender','agama','alamat','kontak','foto'];
    public $incrementing = false;

    public function user()
    {
    	return $this->hasOne('App\Models\User', 'id_guru', 'nip');
    }

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'id_guru', 'nip');
    }


}
