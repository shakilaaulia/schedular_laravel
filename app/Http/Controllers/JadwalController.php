<?php
 
namespace App\Http\Controllers;
 
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Agenda;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Semester;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
 
class JadwalController extends Controller
{
    public function show()
    {
        $jadwal = Jadwal::orderby('waktu_mulai', 'ASC')
        ->paginate(10);

        foreach ($jadwal as $j) {
            $j->waktu_mulai = substr($j->waktu_mulai, 0, 5) ;
            $j->waktu_selesai = substr($j->waktu_selesai, 0, 5) ;
        }

        $guru   = Guru::all();
        $mapel  = Mapel::all();
        $kelas  = Kelas::all();
        $semester  = Semester::all();
        $tahun = TahunAjaran::where('status', 'Aktif')->get();

        return view('halaman_admin/view_jadwal',['jadwal'=>$jadwal, 'guru'=>$guru, 'mapel'=>$mapel, 'kelas'=>$kelas,'semester'=>$semester,'tahun'=>$tahun]);
    }

    public function showuser()
    {
        $nipUser = auth()->user()->id_guru;

        $jadwal = Jadwal::whereHas('guru', function ($query) use ($nipUser) {
            $query->where('nip', $nipUser);
        })->orderby('waktu_mulai', 'ASC')
        ->paginate(10);

        foreach ($jadwal as $j) {
            $j->waktu_mulai = substr($j->waktu_mulai, 0, 5) ;
            $j->waktu_selesai = substr($j->waktu_selesai, 0, 5) ;
        }

        $guru = Guru::where('nip', $nipUser)
        ->first();
        $mapel  = Mapel::all();
        $kelas  = Kelas::all();
        $semester  = Semester::all();
        $tahun = TahunAjaran::where('status', 'Aktif')->get();

        return view('halaman_user/view_jadwal',['jadwal'=>$jadwal, 'guru'=>$guru, 'mapel'=>$mapel, 'kelas'=>$kelas,'semester'=>$semester,'tahun'=>$tahun]);
    }
 
    public function create()
    {
        Jadwal::create([
            'id_jadwal' => request('id_jadwal'),
            'id_guru' => request('id_guru'),
            'id_mapel' => request('id_mapel'),
            'id_kelas' => request('id_kelas'),
            'id_semester' => request('id_semester'),
            'id_thn_ajaran' => request('id_thn_ajaran'),
            'waktu_mulai' => request('waktu_mulai'),
            'waktu_selesai' => request('waktu_selesai'),
        ]);
 
        return redirect()->back();
    }

    public function createuser()
    {
        Jadwal::create([
            'id_jadwal' => request('id_jadwal'),
            'id_guru' => request('id_guru'),
            'id_mapel' => request('id_mapel'),
            'id_kelas' => request('id_kelas'),
            'id_semester' => request('id_semester'),
            'id_thn_ajaran' => request('id_thn_ajaran'),
            'waktu_mulai' => request('waktu_mulai'),
            'waktu_selesai' => request('waktu_selesai'),
        ]);
 
        return redirect()->back();
    }

    public function update(Request $request, $id_jadwal)
    {
        $jadwal = Jadwal::findOrFail($id_jadwal);

        $data = [
            'id_jadwal' => request('id_jadwal'),
            'id_guru' => request('id_guru'),
            'id_mapel' => request('id_mapel'),
            'id_kelas' => request('id_kelas'),
            'id_semester' => request('id_semester'),
            'id_thn_ajaran' => request('id_thn_ajaran'),
            'waktu_mulai' => request('waktu_mulai'),
            'waktu_selesai' => request('waktu_selesai')
        ];

        $jadwal ->update($data);
        return redirect()->back();
    }

    public function updateuser(Request $request, $id_jadwal)
    {
        $jadwal = Jadwal::findOrFail($id_jadwal);

        $data = [
            'id_jadwal' => request('id_jadwal'),
            'id_guru' => request('id_guru'),
            'id_mapel' => request('id_mapel'),
            'id_kelas' => request('id_kelas'),
            'id_semester' => request('id_semester'),
            'id_thn_ajaran' => request('id_thn_ajaran'),
            'waktu_mulai' => request('waktu_mulai'),
            'waktu_selesai' => request('waktu_selesai')
        ];

        $jadwal ->update($data);
        return redirect()->back();
    }

    public function delete($id_jadwal)
    {
        $jadwal = Jadwal::findOrFail($id_jadwal);
        $jadwal->delete();
        return redirect()->back();
    }

    public function deleteuser($id_jadwal)
    {
        $jadwal = Jadwal::findOrFail($id_jadwal);
        $jadwal->delete();
        return redirect()->back();
    }
}