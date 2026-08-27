<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function show()
    {
        $agenda = Agenda::orderBy('tanggal', 'ASC')
        ->paginate(5, ['*'], 'agenda_page');
        $jadwal = Jadwal::orderby('waktu_mulai', 'ASC')
        ->paginate(5, ['*'], 'jadwal_page');

        foreach ($jadwal as $j) {
            $j->waktu_mulai = substr($j->waktu_mulai, 0, 5) ;
            $j->waktu_selesai = substr($j->waktu_selesai, 0, 5) ;

            $namaParts = explode(' ', $j->guru->nama_guru);

            // Mengambil dua kata pertama dari array
            $firstName = $namaParts[0];
            $lastName = isset($namaParts[1]) ? $namaParts[1] : '';

            // Menggabungkan dua kata menjadi satu string
            $j->guru->nama_guru = $firstName . ' ' . $lastName;
        }

        foreach ($agenda as $a) {

            $namaParts = explode(' ', $a->jadwal->guru->nama_guru);

            // Mengambil dua kata pertama dari array
            $firstName = $namaParts[0];
            $lastName = isset($namaParts[1]) ? $namaParts[1] : '';

            // Menggabungkan dua kata menjadi satu string
            $a->jadwal->guru->nama_guru = $firstName . ' ' . $lastName;
        }


        return view('halaman_admin/view_agenda', ['agenda'=>$agenda,'jadwal'=>$jadwal]);
    }

    public function showuser()
    {
        $nipUser = auth()->user()->id_guru; 

        $agenda = Agenda::whereHas('jadwal.guru', function ($query) use ($nipUser) {
            $query->where('nip', $nipUser);
        })->orderBy('tanggal', 'ASC')
        ->paginate(5, ['*'], 'agenda_page');
        $jadwal = Jadwal::whereHas('guru', function ($query) use ($nipUser) {
            $query->where('nip', $nipUser);
        })->orderby('waktu_mulai', 'ASC')
        ->paginate(5, ['*'], 'jadwal_page');

        foreach ($jadwal as $j) {
            $j->waktu_mulai = substr($j->waktu_mulai, 0, 5) ;
            $j->waktu_selesai = substr($j->waktu_selesai, 0, 5) ;

            $namaParts = explode(' ', $j->guru->nama_guru);

            // Mengambil dua kata pertama dari array
            $firstName = $namaParts[0];
            $lastName = isset($namaParts[1]) ? $namaParts[1] : '';

            // Menggabungkan dua kata menjadi satu string
            $j->guru->nama_guru = $firstName . ' ' . $lastName;
        }

        foreach ($agenda as $a) {

            $namaParts = explode(' ', $a->jadwal->guru->nama_guru);

            // Mengambil dua kata pertama dari array
            $firstName = $namaParts[0];
            $lastName = isset($namaParts[1]) ? $namaParts[1] : '';

            // Menggabungkan dua kata menjadi satu string
            $a->jadwal->guru->nama_guru = $firstName . ' ' . $lastName;
        }


        return view('halaman_user/view_agenda', ['agenda'=>$agenda,'jadwal'=>$jadwal]);
    }

    public function agendashow($id_jadwal)
    {
        $agenda = Agenda::where('id_jadwal', $id_jadwal)
        ->orderBy('tanggal', 'DESC')
        ->paginate(5);
        $jadwal = Jadwal::where('id_jadwal', $id_jadwal)
        ->first();
  
        $jadwal->waktu_mulai = substr($jadwal->waktu_mulai, 0, 5) ;
        $jadwal->waktu_selesai = substr($jadwal->waktu_selesai, 0, 5) ;
        

        return view('halaman_admin/view_agendashow', ['agenda'=>$agenda,'jadwal'=>$jadwal]);
    }

    public function agendashowuser($id_jadwal)
    {
        $nipUser = auth()->user()->id_guru; 
        $agenda = Agenda::whereHas('jadwal.guru', function ($query) use ($nipUser) {
            $query->where('nip', $nipUser);
        })->where('id_jadwal', $id_jadwal)
        ->orderBy('tanggal', 'ASC')
        ->paginate(5);
        $jadwal = Jadwal::whereHas('guru', function ($query) use ($nipUser) {
            $query->where('nip', $nipUser);
        })->where('id_jadwal', $id_jadwal)
        ->first();
  
        $jadwal->waktu_mulai = substr($jadwal->waktu_mulai, 0, 5) ;
        $jadwal->waktu_selesai = substr($jadwal->waktu_selesai, 0, 5) ;
        

        return view('halaman_user/view_agendashow', ['agenda'=>$agenda,'jadwal'=>$jadwal]);
    }


    public function createshow($id_jadwal)
    {
        $jadwal = Jadwal::where('id_jadwal', $id_jadwal)
        ->first();

        $jadwal->waktu_mulai = substr($jadwal->waktu_mulai, 0, 5) ;
        $jadwal->waktu_selesai = substr($jadwal->waktu_selesai, 0, 5) ;

        return view('halaman_admin/view_agendatambah', ['jadwal'=>$jadwal]);
    }

    public function createshowuser($id_jadwal)
    {
        $jadwal = Jadwal::where('id_jadwal', $id_jadwal)
        ->first();

        $jadwal->waktu_mulai = substr($jadwal->waktu_mulai, 0, 5) ;
        $jadwal->waktu_selesai = substr($jadwal->waktu_selesai, 0, 5) ;

        return view('halaman_user/view_agendatambah', ['jadwal'=>$jadwal]);
    }

    public function create()
    {
        Agenda::create([
            'id_agenda' => request('id_agenda'),
            'id_jadwal' => request('id_jadwal'),
            'tanggal' => request('tanggal'),
            'materi' => request('materi'),
            'keterangan' => request('keterangan')
        ]);
 
        return redirect()->route('agendashow', ['id_jadwal' => request('id_jadwal')]);
    }

    public function createuser()
    {
        Agenda::create([
            'id_agenda' => request('id_agenda'),
            'id_jadwal' => request('id_jadwal'),
            'tanggal' => request('tanggal'),
            'materi' => request('materi'),
            'keterangan' => request('keterangan')
        ]);
 
        return redirect()->route('agendashowuser', ['id_jadwal' => request('id_jadwal')]);
    }

    public function updateshow($id_agenda)
    {
        $agenda = Agenda::where('id_agenda', $id_agenda)
        ->first();

        $jadwal  = Jadwal::all();

        return view('halaman_admin/view_agendaedit',['agenda'=>$agenda,'jadwal'=>$jadwal]);
    }

    public function updateshowuser($id_agenda)
    {
        $agenda = Agenda::where('id_agenda', $id_agenda)
        ->first();

        $jadwal  = Jadwal::all();

        return view('halaman_user/view_agendaedit',['agenda'=>$agenda,'jadwal'=>$jadwal]);
    }

    public function update(Request $request, $id_agenda)
    {
        $agenda = Agenda::findOrFail($id_agenda);

        $data = [
            'id_agenda' => request('id_agenda'),
            'id_jadwal' => request('id_jadwal'),
            'tanggal' => request('tanggal'),
            'materi' => request('materi'),
            'keterangan' => request('keterangan')
        ];

        $agenda ->update($data);
        return redirect()->route('agendashow', ['id_jadwal' => request('id_jadwal')]);
    }

    public function updateuser(Request $request, $id_agenda)
    {
        $agenda = Agenda::findOrFail($id_agenda);

        $data = [
            'id_agenda' => request('id_agenda'),
            'id_jadwal' => request('id_jadwal'),
            'tanggal' => request('tanggal'),
            'materi' => request('materi'),
            'keterangan' => request('keterangan')
        ];

        $agenda ->update($data);
        return redirect()->route('agendashowuser', ['id_jadwal' => request('id_jadwal')]);
    }


    public function delete($id_agenda)
    {
        $agenda = Agenda::findOrFail($id_agenda);
        $agenda->delete();
        return redirect()->back();
    }
}
