@extends('adminindex')
@section('title', 'Data User')
@section('halaman', 'Data User')

@section('isihalaman')

<div class="row">
<div class="col col-6">
<div class="card shadow-sm">
    <div class="card-header">
    <span class="fw-semibold">Data Guru</span>
    </div>
    <div class="card-body" style="padding: 0">
        <div class="fs-5 fw-bold text-decoration-none p-2 mx-1" style="color: #434343">
        <div class="table-responsive">
            <table class="table table-sm table-hover table-user">
            <thead class="TableHeader">
                <tr>
                <th scope="col" class="text-center">No</th>  
                <th scope="col">NIP</th>
                <th scope="col">Username</th>
                <th scope="col">Email</th>
                <th scope="col">Password</th>
                <th scope="col" class="text-center">Opsi</th>
                </tr>
            </thead>
            <tbody class="TableBody">
                @foreach ($guru as $index=>$g)
                <tr>
                <td class="text-center">{{ $index + $guru->firstItem() }}</td>
                <td>{{$g->nip}}</td>   
                <td>{{$g->user->username}}</td>
                <td>{{$g->user->email}}</td>
                <td>{{$g->user->password}}</td>                
                <td  class="text-center">       
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalUserEdit{{$g->nip}}">
                     <i class="bi bi-pencil-square"></i>
                    </button>    
                    <!-- Awal Modal Edit Mapel -->
        <div class="modal fade" id="modalUserEdit{{$g->nip}}" tabindex="-1" role="dialog" aria-labelledby="modalMapelEditLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalMapelEditLabel">Form Edit User Guru</h5>
                    </div>
                    <div class="modal-body">

                        <form action="/admin/user/edit/akun/{{$g->nip}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            {{ method_field('PUT') }}

                        <div class="form-group row">
                            <label for="hp" class="col-sm-4 col-form-label">Username</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="username" name="username" value="{{$g->user->username}}">
                            </div>
                        </div>

                        <p>
                        <div class="form-group row">
                            <label for="hp" class="col-sm-4 col-form-label">Email</label>
                            <div class="col-sm-8">
                                <input type="email" class="form-control" id="email" name="email" value="{{$g->user->email}}">
                            </div>
                        </div>

                        <p>
                        <div class="form-group row">
                            <label for="hp" class="col-sm-4 col-form-label">Password</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="password" name="password" value="{{$g->user->password}}">
                            </div>
                        </div>            
                        <div class="modal-footer">
                            <button type="button" name="tutup" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" name="petugastambah" class="btn btn-primary" onclick="return confirm('Yakin mau diubah?')">Edit</button>
                        </div>    
                        </form>
                        
                    </div>
                </div>
            </div>
        </div>
        <!-- Akhir Modal Edit Mapel -->
                </td>
                </tr>
                @endforeach
            </tbody>
            </table>
            {{ $guru->links() }}
        </div>
            
        </div>
    </div>
    </div>
    </div>

    <div class="col col-6">
<div class="card shadow-sm">
    <div class="card-header">
    <span class="fw-semibold">Data Admin</span>
    </div>
    <div class="card-body" style="padding: 0">
        <div class="fs-5 fw-bold text-decoration-none p-2 mx-1" style="color: #434343">
        <div class="mb-2">
              <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalPetugasTambah"><i class="bi bi-plus-square-fill"></i> User Admin</button>
              <!-- Awal Modal tambah data admin -->
    <div class="modal fade" id="modalPetugasTambah" tabindex="-1" role="dialog" aria-labelledby="modalPetugasTambahLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalPetugasTambahLabel">Form Input Data Admin</h5>
                </div>
                <div class="modal-body">

                    <form name="formpetugastambah" id="formpetugastambah" action="/admin/user/tambah " method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group row">
                            <label for="idpetugas" class="col-sm-4 col-form-label">Kode Admin</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="id_admin" name="id_admin" placeholder="Masukkan NIP Jika Ada">
                            </div>
                        </div>
                        
                        <p>
                        <div class="form-group row">
                            <label for="alamat" class="col-sm-4 col-form-label">Nama</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="nama" name="nama">
                            </div>
                        </div>

                        <p>
                        <div class="form-group row">
                            <label for="hp" class="col-sm-4 col-form-label">Kontak</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="kontak" name="kontak">
                            </div>
                        </div>

                        <p>
                        <div class="form-group row">
                            <label for="hp" class="col-sm-4 col-form-label">Username</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="username" name="username">
                            </div>
                        </div>

                        <p>
                        <div class="form-group row">
                            <label for="hp" class="col-sm-4 col-form-label">Email</label>
                            <div class="col-sm-8">
                                <input type="email" class="form-control" id="email" name="email">
                            </div>
                        </div>

                        <p>
                        <div class="form-group row">
                            <label for="hp" class="col-sm-4 col-form-label">Password</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="password" name="password">
                            </div>
                        </div>

                       
                        <input type="hidden" class="form-control" id="role" name="role" value="admin">
                          
                        <p>
                        <div class="modal-footer">
                            <button type="button" name="tutup" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" name="bukutambah" class="btn btn-primary">Tambah</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Akhir Modal tambah data admin -->
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover table-user">
            <thead class="TableHeader">
                <tr>
                <th scope="col" class="text-center">No</th>  
                <th scope="col">Nama</th>
                <th scope="col">Username</th>
                <th scope="col">Email</th>
                <th scope="col">Password</th>
                <th scope="col" class="text-center">Opsi</th>
                </tr>
            </thead>
            <tbody class="TableBody">
                @foreach ($admin as $index=>$adm)
                <tr>
                <td class="text-center">{{ $index + $admin->firstItem() }}</td>
                <td>{{$adm->nama}}</td>   
                <td>{{$adm->user->username}}</td>
                <td>{{$adm->user->email}}</td>
                <td>{{$adm->user->password}}</td>                
                <td  class="text-center">       
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAdminEdit{{$adm->id_admin}}">
                     <i class="bi bi-pencil-square"></i>
                    </button>
                    <!-- Awal Modal Edit Mapel -->
        <div class="modal fade" id="modalAdminEdit{{$adm->id_admin}}" tabindex="-1" role="dialog" aria-labelledby="modalAdminEditLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalAdminEditLabel">Form Edit Data Admin</h5>
                    </div>
                    <div class="modal-body">

                        <form action="/admin/user/edit/{{$adm->id_admin}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            {{ method_field('PUT') }}
                            <div class="form-group row">
                            <label for="idpetugas" class="col-sm-4 col-form-label">Kode Admin</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="id_admin" name="id_admin" value="{{$adm->id_admin}}" readonly>
                            </div>
                        </div>
                    
                        <p>
                        <div class="form-group row">
                            <label for="alamat" class="col-sm-4 col-form-label">Nama</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="nama" name="nama" value="{{$adm->nama}}">
                            </div>
                        </div>

                        <p>
                        <div class="form-group row">
                            <label for="hp" class="col-sm-4 col-form-label">Kontak</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="kontak" name="kontak" value="{{$adm->kontak}}">
                            </div>
                        </div>

                        <p>
                        <div class="form-group row">
                            <label for="hp" class="col-sm-4 col-form-label">Username</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="username" name="username" value="{{$adm->user->username}}">
                            </div>
                        </div>

                        <p>
                        <div class="form-group row">
                            <label for="hp" class="col-sm-4 col-form-label">Email</label>
                            <div class="col-sm-8">
                                <input type="email" class="form-control" id="email" name="email" value="{{$adm->user->email}}">
                            </div>
                        </div>

                        <p>
                        <div class="form-group row">
                            <label for="hp" class="col-sm-4 col-form-label">Password</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="password" name="password" value="{{$adm->user->password}}">
                            </div>
                        </div>   
                        
                        <p>
                        <div class="modal-footer">
                            <button type="button" name="tutup" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" name="petugastambah" class="btn btn-primary" onclick="return confirm('Yakin mau diubah?')">Edit</button>
                        </div>    
                        </form>
                        
                    </div>
                    
                </div>
            </div>
        </div>
        <!-- Akhir Modal Edit Mapel -->
                    <a href="/admin/user/hapus/{{$adm->id_admin}}"  class="btn btn-sm btn-primary" onclick="return confirm('Yakin mau dihapus?')"><i class="bi bi-trash-fill"></i><a>                 
                </td>
                </tr>
                @endforeach
            </tbody>
            </table>
            {{ $admin->links() }}
        </div>
            
        </div>
    </div>
    </div>
</div>

<div class="row mt-3">

    </div>

</div>

    

@endsection