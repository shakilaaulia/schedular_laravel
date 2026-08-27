<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    use HasFactory;

    protected $table        = "semester";
    protected $primaryKey   = "id_semester";
    protected $fillable     = ['id_semester','semester'];
    public $incrementing = false;

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'id_semester', 'id_semester');
    }
}
