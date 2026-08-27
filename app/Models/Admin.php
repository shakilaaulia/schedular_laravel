<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;
    protected $table        = "admin";
    protected $primaryKey   = "id_admin";
    protected $fillable     = ['id_admin','id_guru','nama','kontak'];
    public $incrementing = false;
    public function user()
    {
    	return $this->hasOne('App\Models\User', 'id_admin', 'id_admin');
    }
}
