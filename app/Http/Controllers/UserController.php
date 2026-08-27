<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{

    public function index()
    {      
        return view('halaman_user/view_dashboard');
    }

    public function profil()
    {      
        return view('halaman_user/view_profil');
    }

    public function profiledit()
    {      
        return view('halaman_user/view_profiledit');
    }

    public function agenda()
    {      
        return view('halaman_user/view_agenda');
    }

    public function agendatambah()
    {      
        return view('halaman_user/view_agendatambah');
    }

    public function agendaedit()
    {      
        return view('halaman_user/view_agendaedit');
    }

    public function agendadetail()
    {      
        return view('halaman_user/view_agendadetail');
    }
    
    public function jadwal()
    {      
        return view('halaman_user/view_jadwal');
    }

    
    
    public function __construct()
    {
        $this->middleware('auth');
    }

    

}
