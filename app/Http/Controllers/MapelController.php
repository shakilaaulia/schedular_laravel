<?php
 
namespace App\Http\Controllers;
 
use App\Models\Mapel;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
 
class MapelController extends Controller
{
    public function show()
    {
        $mapel = Mapel::orderby('mapel', 'ASC')
        ->paginate(5);

        return view('halaman_admin/view_mapel',['mapel'=>$mapel]);
    }
    
 
    public function create(Request $request)
    {
        $this->validate($request, [
            'id_mapel' => 'required',
            'mapel' => 'required'
        ]);
        
        Mapel::create([
            'id_mapel' => request('id_mapel'),
            'mapel' => request('mapel')
        ]);
 
        return redirect()->back();
    }

    public function update(Request $request, $id_mapel)
    {
        $mapel = Mapel::findOrFail($id_mapel);

        $data = [
            'id_mapel' => $request->id_mapel,
            'mapel' => $request->mapel
        ];

        $mapel ->update($data);
        return redirect()->back();
    }

    public function delete($id_mapel)
    {
        $mapel = Mapel::findOrFail($id_mapel);
        $mapel->delete();
        return redirect()->back();
    }

}