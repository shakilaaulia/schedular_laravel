<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    public function show()
    {
        $guru = Guru::orderby('nama_guru', 'ASC')
        ->paginate(10);

        foreach ($guru as $g) {
        // Memecah nama guru menjadi array berdasarkan spasi
        $namaParts = explode(' ', $g->nama_guru);

        // Mengambil dua kata pertama dari array
        $firstName = $namaParts[0];
        $lastName = isset($namaParts[1]) ? $namaParts[1] : '';

        // Menggabungkan dua kata menjadi satu string
        $g->nama_guru = $firstName . ' ' . $lastName;
    }

        return view('halaman_admin/view_guru',['guru'=>$guru]);
    }

    public function showdetail($nip)
    {
        $guru = Guru::where('nip', $nip)
        ->first();

        return view('halaman_admin/view_gurudetail',['guru'=>$guru]);
    }
 
    public function createshow()
    {
        return view('halaman_admin/view_gurutambah');
    }    

    public function create(Request $request)
    {

       $request->validate([
        'foto' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $guru = Guru::create([
            'nip' => $request->input('nip'),
            'nama_guru' => $request->input('nama_guru'),
            'gender' => $request->input('gender'),
            'agama' => $request->input('agama'),
            'alamat' => $request->input('alamat'),
            'kontak' => $request->input('kontak'),
            'foto' => null
        ]);

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namaFoto = time().'.'.$foto->getClientOriginalExtension();
            $lokasiSimpan = public_path('images/');
            $foto->move($lokasiSimpan, $namaFoto);
            $guru->update(['foto' => $namaFoto]);
        }
        else {
       
        }


        $guru->user()->create([
            'id_user' => request('id_user'),
            'id_guru' => request('nip'),
            'username' => request('username'),
            'email' => request('email'),
            'password' => Hash::make(request('password'))
        ]);
 
        return redirect('admin/guru');
    }
    

    public function updateshow($nip)
    {
        $guru = Guru::where('nip', $nip)
        ->first();

        return view('halaman_admin/view_guruedit',['guru'=>$guru]);
    }

    public function update(Request $request, $nip)
    {
        $request->validate([
        'foto' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $guru = Guru::findOrFail($nip);

    if ($request->hasFile('foto')) {
    if ($guru->foto && file_exists(public_path('images/') . $guru->foto)) {
        unlink(public_path('images/') . $guru->foto);
    }
    $foto = $request->file('foto');
    $namaFoto = time() . '.' . $foto->getClientOriginalExtension();
    $lokasiSimpan = public_path('images/');
    $foto->move($lokasiSimpan, $namaFoto);

    $guru->foto = $namaFoto;
    } else {
        
    }

        $data = [
            'nip' => $request->nip,
            'id_user' => $request->id_user,
            'nama_guru' => $request->nama_guru,
            'gender' => $request->gender,
            'agama' => $request->agama,
            'alamat' => $request->alamat,
            'kontak' => $request->kontak
        ];

        $guru ->update($data);
        return redirect('admin/guru');
    }

    public function delete($nip)
    {
        $guru = Guru::findOrFail($nip);
        $guru->delete();
        return redirect()->back();
    }

    public function profil()
    {
        $nipUser = auth()->user()->id_guru; 

        $guru = Guru::where('nip', $nipUser)
        ->first();

        return view('halaman_user/view_profil',['guru'=>$guru]);
    }

    public function profileditshow($nip)
    {
        $guru = Guru::where('nip', $nip)
        ->first();

        return view('halaman_user/view_profiledit',['guru'=>$guru]);
    }

    public function profiledit(Request $request, $nip)
    {
        $request->validate([
        'foto' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $guru = Guru::findOrFail($nip);

    if ($request->hasFile('foto')) {
    if ($guru->foto && file_exists(public_path('images/') . $guru->foto)) {
        unlink(public_path('images/') . $guru->foto);
    }
    $foto = $request->file('foto');
    $namaFoto = time() . '.' . $foto->getClientOriginalExtension();
    $lokasiSimpan = public_path('images/');
    $foto->move($lokasiSimpan, $namaFoto);

    $guru->foto = $namaFoto;
    } else {
        
    }

        $data = [
            'nip' => $request->nip,
            'id_user' => $request->id_user,
            'nama_guru' => $request->nama_guru,
            'gender' => $request->gender,
            'agama' => $request->agama,
            'alamat' => $request->alamat,
            'kontak' => $request->kontak
        ];

        $guru ->update($data);
        return redirect('user/profil');
    }
}
