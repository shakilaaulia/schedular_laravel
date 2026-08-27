@extends('adminindex')
@section('title', 'Tahun Ajaran')
@section('halaman', 'Tahun Ajaran')

@section('isihalaman')

<div class="row">

<div class="col col-6">
<div class="card shadow-sm">
    <div class="card-header">
    <span class="fw-semibold">Tahun Ajaran</span>
    </div>
    <div class="card-body" style="padding: 0">
        <div class="fs-5 fw-bold text-decoration-none p-2 mx-1" style="color: #434343">
        <div class="table-responsive">
            <table class="table table-sm table-hover">
            <thead class="TableHeader">
                <tr>
                <th scope="col" class="text-center">No</th>  
                <th scope="col">Tahun Ajaran</th>
                <th scope="col">Status</th>
                <th scope="col" class="text-center">Opsi</th>
                </tr>
            </thead>
            <tbody class="TableBody">
            @foreach ($tahunajar as $index=>$tahun)
                <tr>
                <td class="text-center"  scope="row">{{ $index + $tahunajar->firstItem() }}</td>
                <td>{{$tahun->thn_ajaran}}</td>  
                <td>{{$tahun->status}}</td>            
                <td  class="text-center">       
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalTahunEdit{{$tahun->id_thn_ajaran}}">
                     <i class="bi bi-pencil-square"></i>
                    </button>
                     <!-- Awal Modal Edit Mapel -->
        <div class="modal fade" id="modalTahunEdit{{$tahun->id_thn_ajaran}}" tabindex="-1" role="dialog" aria-labelledby="modalTahunEditLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTahunEditLabel">Form Edit Tahun Ajaran</h5>
                    </div>
                    <div class="modal-body">

                        <form action="/admin/tahun/edit/{{$tahun->id_thn_ajaran}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        {{ method_field('PUT') }}
                            <div class="form-group row">
                                <label for="idpetugas" class="col-sm-4 col-form-label">Tahun Ajaran</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="thn_ajaran" name="thn_ajaran" value="{{$tahun->thn_ajaran}}">
                                </div>
                            </div>
                            
                              
                            <p>
                            <div class="form-group row">
                                <label for="alamat" class="col-sm-4 col-form-label">Status</label>
                                <div class="col-sm-8">
                                    <select type="text" class="form-select form-select-sm" aria-label="Default select example" id="status" name="status">
                                    <option selected>{{$tahun->status}}</option>
                                    <option value="1">Aktif</option>
                                    <option value="2">Tidak Aktif</option>
                                    </select>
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
                    <a href="/admin/tahun/hapus/{{$tahun->id_thn_ajaran}}"  class="btn btn-sm btn-primary" onclick="return confirm('Yakin mau dihapus?')"><i class="bi bi-trash-fill"></i><a>                 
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
    <div class="col col-6">
<div class="card shadow-sm">
    <div class="card-header">
    <span class="fw-semibold">Tambah Tahun Ajaran</span>
    </div>
    <div class="card-body" style="padding: 0">
        <div class="fs-5 fw-bold text-decoration-none p-2 mx-1" style="color: #434343">
        <form class="mb-3" action="/admin/tahun/tambah" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col">
                    <div class="mb-2">
                        <label class="form-label fs-6">Kode Tahun Ajaran</label>
                        <input type="text" class="form-control form-control-sm" id="id_thn_ajaran" placeholder="Tidak Perlu Diisi" name="id_thn_ajaran" disabled>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fs-6">Tahun Ajaran</label>
                        <input type="text" class="form-control form-control-sm" id="thn_ajaran" name="thn_ajaran" placeholder="ex : 2023/2024">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fs-6">Status</label>
                        <select type="text" class="form-select form-select-sm" aria-label="Default select example" id="status" name="status">
                                    <option value="1">Aktif</option>
                                    <option value="2">Tidak Aktif</option>
                        </select>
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