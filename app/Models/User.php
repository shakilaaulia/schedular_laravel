<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'id_user','id_guru','id_admin','username','email','password','role'];

    public $incrementing = false;

    public function guru()
    {
    	return $this->belongsTo('App\Models\Guru', 'id_guru', 'nip');
    }

    public function admin()
    {
    	return $this->belongsTo('App\Models\Admin','id_admin', 'id_admin');
    }

}