<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Guru;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function show()
    {
        $mapel = Mapel::orderby('mapel', 'ASC')
        ->paginate(5);

        $guru = Guru::orderby('nip', 'ASC')
        ->paginate(5);

        $agenda = Agenda::orderby('id_agenda', 'ASC')
        ->paginate(5);

        return view('halaman_admin/view_dashboard',['mapel'=>$mapel,'guru'=>$guru,'agenda'=>$agenda]);
    }

    public function showuser()
    {
        $nipUser = auth()->user()->id_guru; 

        $mapel = Mapel::whereHas('jadwal.guru', function ($query) use ($nipUser) {
            $query->where('nip', $nipUser);
        })
        ->paginate(5);

        $guru = Guru::orderby('nip', 'ASC')
        ->paginate(5);

        $agenda = Agenda::whereHas('jadwal.guru', function ($query) use ($nipUser) {
            $query->where('nip', $nipUser);
        })
        ->paginate(5);

        return view('halaman_user/view_dashboard',['mapel'=>$mapel,'guru'=>$guru,'agenda'=>$agenda]);
    }

    public function info()
    {
        $today = Carbon::now()->toDateString();

        $agenda = Agenda::whereDate('tanggal', $today)
        ->orderby('id_agenda', 'ASC')
        ->paginate(5);

        return view('halaman_admin/view_dashboard',['agenda'=>$agenda]);
    }

    public function infouser()
    {
        $today = Carbon::now()->toDateString();

        $agenda = Agenda::whereDate('tanggal', $today)
        ->orderby('id_agenda', 'ASC')
        ->paginate(5);

        return view('halaman_admin/view_dashboard',['agenda'=>$agenda]);
    }
}
