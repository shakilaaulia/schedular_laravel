<?php
 
namespace App\Http\Controllers;
 
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
 
class KelasController extends Controller
{
    public function show()
    {
        $kelas = Kelas::orderby('nama_kelas', 'ASC')
        ->paginate(5);

        $tahunajaran = Kelas::get();

        return view('halaman_admin/view_kelas',['kelas'=>$kelas]);
    }
 
    public function create()
    {
        Kelas::create([
            'id_kelas' => request('id_kelas'),
            'nama_kelas' => request('nama_kelas'),
            'jmlh_siswa' => request('jmlh_siswa')
        ]);
 
        return redirect()->back();
    }

    public function update(Request $request, $id_kelas)
    {
       $kelas = Kelas::findOrFail($id_kelas);

        $data = [
            'id_kelas' => $request->id_kelas,
            'nama_kelas' => $request->nama_kelas,
            'jmlh_siswa' => $request->jmlh_siswa
        ];

        $kelas ->update($data);
        return redirect()->back();
    }

    public function delete($id_kelas)
    {
        $kelas = Kelas::findOrFail($id_kelas);
        $kelas->delete();
        return redirect()->back();
    }
}