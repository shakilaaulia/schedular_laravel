<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AkunController extends Controller
{
    public function show()
    {
        $guru = Guru::orderby('nama_guru', 'ASC')
        ->paginate(10);

        $admin = Admin::orderby('nama', 'ASC')
        ->paginate(10);

        // Memotong password guru
        foreach ($guru as $g) {
        if ($g->user) {
            $g->user->password = isset($g->user->password) ? substr($g->user->password, 0, 3) . '...' : 'N/A';
        }
        }


        // Memotong password admin
        foreach ($admin as $a) {
            if ($a->user) {
            $a->user->password = isset($a->user->password) ? substr($a->user->password, 0, 3) . '...' : 'N/A';
        }}


        return view('halaman_admin/view_user',['guru'=>$guru],['admin'=>$admin]);
    }

    public function create()
    {
        $admin = Admin::create([
            'id_admin' => request('id_admin'),
            'nama' => request('nama'),
            'kontak' => request('kontak')
        ]);


        $admin->user()->create([
            'id_user' => request('id_user'),
            'id_admin' => request('id_admin'),
            'username' => request('username'),
            'email' => request('email'),
            'password' => Hash::make(request('password')),
            'role' => request('role')
        ]);
 
        return redirect('admin/user');
    }

    public function updateuser(Request $request, $nip)
    {
        $guru = Guru::findOrFail($nip);

        $dataakun = [
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ];

        $guru->user()->update($dataakun);
        return redirect('admin/user');
    }

    public function updateadmin(Request $request, $id_admin)
    {
        $admin = Admin::findOrFail($id_admin);

        $data = [
            'nama' => $request->nama,
            'kontak' => $request->kontak,
        ];

        $dataakun = [
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ];

        $admin->update($data);
        $admin->user()->update($dataakun);
        return redirect('admin/user');
    }

    public function delete($id_admin)
    {
        $admin = Admin::findOrFail($id_admin);
        $admin->delete();
        return redirect()->back();
    }

}
