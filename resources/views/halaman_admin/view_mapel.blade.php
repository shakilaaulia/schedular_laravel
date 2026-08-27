@extends('adminindex')
@section('title', 'Mata Pelajaran')
@section('halaman', 'Mata Pelajaran')

@section('isihalaman')

<div class="row">

<div class="col col-6">
<div class="card shadow-sm">
    <div class="card-header">
    <span class="fw-semibold">Mata Pelajaran</span>
    </div>
    <div class="card-body" style="padding: 0">
        <div class="fs-5 fw-bold text-decoration-none p-2 mx-1" style="color: #434343">
        <div class="table-responsive">
            <table class="table table-sm table-hover">
            <thead class="TableHeader">
                <tr>
                <th scope="col" class="text-center">No</th>  
                <th scope="col">Mata Pelajaran</th>
                <th scope="col" class="text-center">Opsi</th>
                </tr>
            </thead>
            <tbody class="TableBody">
            @foreach ($mapel as $index=>$m)
                <tr>
                <td class="text-center" scope="row">{{ $index + $mapel->firstItem() }}</td>
                <td>{{$m->mapel}}</td>              
                <td  class="text-center">       
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalMapelEdit{{$m->id_mapel}}">
                     <i class="bi bi-pencil-square"></i>
                    </button>
                     <!-- Awal Modal Edit Mapel -->
        <div class="modal fade" id="modalMapelEdit{{$m->id_mapel}}" tabindex="-1" role="dialog" aria-labelledby="modalMapelEditLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalMapelEditLabel">Form Edit Mata Pelajaran</h5>
                    </div>
                    <div class="modal-body">

                        <form action="/admin/mapel/edit/{{$m->id_mapel}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        {{ method_field('PUT') }}
                            <div class="form-group row">
                                <label for="id_mapel" class="col-sm-4 col-form-label">Kode Mapel</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="id_mapel" name="id_mapel" value="{{$m->id_mapel}}">
                                </div>
                            </div>                

                            <p>
                            <div class="form-group row">
                                <label for="alamat" class="col-sm-4 col-form-label">Mapel</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="mapel" name="mapel" value="{{$m->mapel}}">
                                </div>
                            </div> 

                            <p>
                            <div class="modal-footer">
                                <button type="button" name="tutup" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
                                <button type="submit" name="mapeledit" class="btn btn-primary" onclick="return confirm('Yakin mau diubah?')">Edit</button>
                            </div>                                   
                        </form>
                        
                    </div>
                    
                </div>
            </div>
        </div>
        <!-- Akhir Modal Edit Mapel -->
                    <a href="/admin/mapel/hapus/{{$m->id_mapel}}"  class="btn btn-sm btn-primary" onclick="return confirm('Yakin mau dihapus?')"><i class="bi bi-trash-fill"></i><a> 
                </td>
                </tr>
            @endforeach
            </tbody>
            </table>
             {{ $mapel->links() }}     
        </div>           
        </div>
    </div>
    </div>
    </div>

    <!-- Awal Tambah Mapel -->
    <div class="col col-6">
<div class="card shadow-sm">
    <div class="card-header">
    <span class="fw-semibold">Tambah Mata Pelajaran</span>
    </div>
    <div class="card-body" style="padding: 0">
        <div class="fs-5 fw-bold text-decoration-none p-2 mx-1" style="color: #434343">
        <form class="mb-3" action="/admin/mapel/tambah" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col">
                    <div class="mb-2">
                        <label class="form-label fs-6">Kode Mata Pelajaran</label>
                        <input type="text" class="form-control form-control-sm" id="id_mapel" name="id_mapel">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fs-6">Mata Pelajaran</label>
                        <input type="text" class="form-control form-control-sm" id="mapel" name="mapel">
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
    <!-- Akhir Tambah Mapel -->
    </row>

@endsection