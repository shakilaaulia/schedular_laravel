@extends('adminindex')
@section('title', 'Kelas')
@section('halaman', 'Kelas')

@section('isihalaman')

<div class="row">

<div class="col col-8">
<div class="card shadow-sm">
    <div class="card-header">
    <span class="fw-semibold">Kelas</span>
    </div>
    <div class="card-body" style="padding: 0">
        <div class="fs-5 fw-bold text-decoration-none p-2 mx-1" style="color: #434343">
        <div class="table-responsive">
            <table class="table table-sm table-hover">
            <thead class="TableHeader">
                <tr>
                <th scope="col" class="text-center">No</th>  
                <th scope="col">Kelas</th>
                <th scope="col">Jumlah Siswa</th>
                <th scope="col" class="text-center">Opsi</th>
                </tr>
            </thead>
            <tbody class="TableBody">
            @foreach ($kelas as $index=>$kls)
                <tr>
                <td class="text-center">{{ $index + $kelas->firstItem() }}</td>
                <td>{{$kls->nama_kelas}}</td>    
                <td>{{$kls->jmlh_siswa}}</td>           
                <td  class="text-center">       
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalKelasEdit{{$kls->id_kelas}}">
                     <i class="bi bi-pencil-square"></i>
                    </button>
                    <!-- Awal Modal Edit Kelas -->
        <div class="modal fade" id="modalKelasEdit{{$kls->id_kelas}}" tabindex="-1" role="dialog" aria-labelledby="modalKelasEditLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalKelasEditLabel">Form Edit Data Petugas</h5>
                    </div>
                    <div class="modal-body">

                        <form action="/admin/kelas/edit/{{$kls->id_kelas}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            {{ method_field('PUT') }}
                            <div class="form-group row">
                                <label for="idpetugas" class="col-sm-4 col-form-label">Kelas</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" value="{{$kls->nama_kelas}}">
                                </div>
                            </div>                

                            <p>
                            <div class="form-group row">
                                <label for="alamat" class="col-sm-4 col-form-label">Jmlh Siswa</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="jmlh_siswa" name="jmlh_siswa" value="{{$kls->jmlh_siswa}}">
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
        <!-- Akhir Modal Edit Kelas -->
                    <a href="/admin/kelas/hapus/{{$kls->id_kelas}}"  class="btn btn-sm btn-primary" onclick="return confirm('Yakin mau dihapus?')"><i class="bi bi-trash-fill"></i><a>                 
                </td>
                </tr>
            @endforeach
            </tbody>
            </table>
        </div>
            
        </div>
    </div>
    </div>
    </div>
<!-- Awal Tambah Tahun -->
    <div class="col col-4">
<div class="card shadow-sm">
    <div class="card-header">
    <span class="fw-semibold">Tambah Kelas</span>
    </div>
    <div class="card-body" style="padding: 0">
        <div class="fs-5 fw-bold text-decoration-none p-2 mx-1" style="color: #434343">
        <form class="mb-3" action="/admin/kelas/tambah" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col">
                    <div class="mb-2">
                        <label class="form-label fs-6">Kode Kelas</label>
                        <input type="text" class="form-control form-control-sm" id="id_kelas" placeholder="Tidak Perlu Diisi" name="id_kelas"  disabled>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fs-6">Nama Kelas</label>
                        <input type="text" class="form-control form-control-sm" id="nama_kelas" name="nama_kelas">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fs-6">Jumlah Siswa</label>
                        <input type="number" class="form-control form-control-sm" id="jmlh_siswa" name="jmlh_siswa">
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end mt-1">
              <button type="submit" class="btn btn-sm btn-primary px-3">Simpan</button>
            </div>
        </form>
        </div>
    </div>
    </div>
    </div>
 <!-- Akhir Tambah Tahun -->
    </row>
@endsection