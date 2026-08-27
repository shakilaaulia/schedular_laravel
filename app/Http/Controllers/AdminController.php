<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Session;

class AdminController extends Controller
{
    public function index()
    {      
        return view('halaman_admin/view_dashboard');
    }

    public function show()
    {      
        return view('halaman_admin/view_user');
    }

    public function profil()
    {      
        return view('halaman_admin/view_profil');
    }

    public function profiledit()
    {      
        return view('halaman_admin/view_profiledit');
    }

    public function agenda()
    {      
        return view('halaman_admin/view_agenda');
    }

    public function agendatambah()
    {      
        return view('halaman_admin/view_agendatambah');
    }

    public function agendaedit()
    {      
        return view('halaman_admin/view_agendaedit');
    }

    public function agendadetail()
    {      
        return view('halaman_admin/view_agendadetail');
    }
    
    public function jadwal()
    {      
        return view('halaman_admin/view_jadwal');
    }


    public function bank()
    {      
        return view('halaman_admin/view_bank');
    }

    
    
    
    public function __construct()
    {
        $this->middleware('auth');
    }
}