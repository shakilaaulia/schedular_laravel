<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TahunAjaran;

class TahunAjaranController extends Controller
{
    public function show()
    {
         $tahunajar = TahunAjaran::orderby('thn_ajaran', 'ASC')
        ->paginate(5);

        return view('halaman_admin/view_tahun',['tahunajar'=>$tahunajar]);
    }
 
    public function create()
    {
       TahunAjaran::create([
            'id_thn_ajaran' => request('id_thn_ajaran'),
            'thn_ajaran' => request('thn_ajaran'),
            'status' => request('status')
        ]);
 
        return redirect()->back();
    }

    public function update(Request $request, $id_thn_ajaran)
    {
       $tahun = TahunAjaran::findOrFail($id_thn_ajaran);

        $data = [
            'id_thn_ajaran' => $request->id_thn_ajaran,
            'thn_ajaran' => $request->thn_ajaran,
            'status' => $request->status
        ];

        $tahun ->update($data);
        return redirect()->back();
    }

    public function delete($id_thn_ajaran)
    {
        $tahun = TahunAjaran::findOrFail($id_thn_ajaran);
        $tahun->delete();
        return redirect()->back();
    }
}
