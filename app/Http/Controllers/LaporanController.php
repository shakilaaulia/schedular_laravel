<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Kegiatan;
use App\Models\Laporan;
use App\Models\Mengajar;
use App\Models\TidakMengajar;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Carbon;

class LaporanController extends Controller
{

    public function cari(Request $request)
    {
        $nipUser = auth()->user()->id_guru; 

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
      
        $startDate = $startDate ?: Carbon::now()->toDateString();
    
        $endDate = $endDate ?: Carbon::now()->toDateString();
       
        $agenda = Agenda::whereHas('jadwal.guru', function ($query) use ($nipUser) {
            $query->where('nip', $nipUser);
        })->whereBetween('tanggal', [$startDate, $endDate])
            ->orderby('tanggal', 'ASC')->paginate();

        return view('halaman_user/view_laporan', ['agenda' => $agenda]);
    }

    public function show()
    {
        $nipUser = auth()->user()->id_guru; 

        $today = Carbon::now()->toDateString();

        $agenda = Agenda::whereHas('jadwal.guru', function ($query) use ($nipUser) {
            $query->where('nip', $nipUser);
        })->where('tanggal','like',"%".$today."%")->orderby('tanggal', 'ASC')
        ->paginate(10);
       
        return view('halaman_user/view_laporan', ['agenda'=>$agenda]);
    }

    public function showadmin()
    {

        $today = Carbon::now()->toDateString();

        $agenda = Agenda::where('tanggal','like',"%".$today."%")->orderby('tanggal', 'ASC')
        ->paginate(10);
       
        return view('halaman_admin/view_laporan', ['agenda'=>$agenda]);
    }

    public function showagenda($id_agenda)
    {
        $nipUser = auth()->user()->id_guru; 

        $agenda = Agenda::whereHas('jadwal.guru', function ($query) use ($nipUser) {
        $query->where('nip', $nipUser);
        })->where('id_agenda', $id_agenda)
        ->paginate(5);
        $laporan = Laporan::where('id_agenda',$id_agenda)->paginate(5);
        $mengajar = Mengajar::paginate(5);
        $tidakmengajar = TidakMengajar::paginate(5);
       
        return view('halaman_user/view_laporanshow', ['agenda'=>$agenda,'laporan'=>$laporan,'mengajar'=>$mengajar,'tidakmengajar'=>$tidakmengajar]);
    }
    

    public function showagendaadmin($id_agenda)
    {
        $agenda = Agenda::where('id_agenda', $id_agenda)
        ->paginate(5);
        $laporan = Laporan::where('id_agenda',$id_agenda)->paginate(5);
        $mengajar = Mengajar::paginate(5);
        $tidakmengajar = TidakMengajar::paginate(5);
       
        return view('halaman_admin/view_laporanshow', ['agenda'=>$agenda,'laporan'=>$laporan,'mengajar'=>$mengajar,'tidakmengajar'=>$tidakmengajar]);
    }

    
    public function showtambahmengajar($id_agenda)
    {
        $agenda = Agenda::where('id_agenda', $id_agenda)
        ->first();
       
        $agenda->jadwal->waktu_mulai = substr($agenda->jadwal->waktu_mulai, 0, 5) ;
        $agenda->jadwal->waktu_selesai = substr($agenda->jadwal->waktu_selesai, 0, 5) ;
        
        return view('halaman_user/view_laporanmengajar', ['agenda'=>$agenda]);
    }

    public function showtambahtidak($id_agenda)
    {
        $agenda = Agenda::where('id_agenda', $id_agenda)
        ->first();

        return view('halaman_user/view_laporantidak', ['agenda'=>$agenda]);
    }

    public function createmengajar()
    {
        $id_agenda = request('id_agenda');
        
        $id_mengajar = Mengajar::insertGetId([
            'id_mengajar' => request('id_mengajar'),
            'materi' => request('materi'),
            'absen' => request('absen'),
            'keterangan' => request('keterangan')
        ]);

        Laporan::create([
        'id_laporan' => request('id_laporan'),
        'id_agenda' => $id_agenda,
        'id_mengajar' => $id_mengajar,
        'tanggal' => request('tanggal')
        ]);

    
 
        return redirect()->route('showagenda', ['id_agenda' => request('id_agenda')]);
    }

    public function createtidakmengajar()
    {
        $id_agenda = request('id_agenda');
        
        $id_tdkmengajar = TidakMengajar::insertGetId([
            'id_tdkmengajar' => request('id_tdkmengajar'),
            'judul_kegiatan' => request('judul_kegiatan'),
            'isi_kegiatan' => request('isi_kegiatan'),
            'keterangan' => request('keterangan')
        ]);

        Laporan::create([
        'id_laporan' => request('id_laporan'),
        'id_agenda' => $id_agenda,
        'id_tdkmengajar' => $id_tdkmengajar,
        'tanggal' => request('tanggal')
        ]);
 
        return redirect()->route('showagenda', ['id_agenda' => request('id_agenda')]);
    }

    public function updateshow($id_laporan)
    {
        $laporan = Laporan::with('mengajar', 'tidakmengajar')->find($id_laporan);
        $agenda = Agenda::first();

        return view('halaman_user/view_laporanedit',['laporan'=>$laporan,'agenda'=>$agenda]);
    }

    public function update(Request $request, $id_laporan)
    {
        $laporan = Laporan::findOrFail($id_laporan);
        $id_agenda = request('id_agenda');

        $laporan->mengajar()->update([
            'materi' => $request->input('materi'),
            'absen' => $request->input('absen'),
            'keterangan' => $request->input('keterangan')
        ]);

        
        $laporan->tidakmengajar()->update([
            'judul_kegiatan' => $request->input('judul_kegiatan'),
            'isi_kegiatan' => $request->input('isi_kegiatan'),
            'keterangan' => $request->input('keterangan')
        ]);

        return redirect()->route('showagenda', ['id_agenda' => $id_agenda]);
    }


    public function delete($id_laporan)
    {
        $laporan = Laporan::findOrFail($id_laporan);
        $laporan->delete();

        return redirect()->back();
    }

    public function cetak_pdf()
    {
        $mpdf = new \Mpdf\Mpdf();
        $agenda = Agenda::orderBy('tanggal', 'asc')->get();
        $mpdf->WriteHTML(view('agenda_pdf',['agenda'=>$agenda]));
        $mpdf->Output('laporan-agenda.pdf','D');
    }

    public function cetak_pdfuser()
    {
        $mpdf = new \Mpdf\Mpdf();
        $nipUser = auth()->user()->id_guru; 
        $id_agenda = request('id_agenda');

        $agenda = Agenda::whereHas('jadwal.guru', function ($query) use ($nipUser) {
            $query->where('nip', $nipUser);
        })->orderBy('tanggal', 'asc')->get();
        $laporan = Laporan::where('id_agenda',$id_agenda)->get();
        $mpdf->WriteHTML(view('agenda_pdf',['agenda'=>$agenda, 'laporan'=>$laporan]));
        $mpdf->Output('laporan-agenda.pdf','D');
    }
}
