@extends('adminindex')
@section('title', 'Jadwal')
@section('halaman', 'Jadwal Mengajar')

@section('isihalaman')

<div class="row">

<div class="col col-9">
<div class="card shadow-sm">
    <div class="card-header">
    <span class="fw-semibold">Jadwal Mengajar</span>
    </div>
    <div class="card-body" style="padding: 0">
        <div class="fs-5 fw-bold text-decoration-none p-2 mx-1" style="color: #434343">
        <div class="table-responsive">
            <table class="table table-sm table-hover">
            <thead class="TableHeader">
                <tr>
                <th scope="col" class="text-center">No</th>  
                <th scope="col">Mapel</th>
                <th scope="col">Jam Pembelajaran</th>
                <th scope="col">Kelas</th>
                <th scope="col" class="text-center">Opsi</th>
                </tr>
            </thead>
            <tbody class="TableBody">
            @foreach ($jadwal as $index=>$j)
                <tr>
                <td class="text-center">{{ $index + $jadwal->firstItem() }}</td>
                <td>{{$j->mapels->mapel}}</td>
                <td>{{$j->waktu_mulai}}-{{$j->waktu_selesai}}</td>
                <td>{{$j->kelas->nama_kelas}}</td>               
                <td class="text-center">
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalJadwalEdit{{$j->id_jadwal}}"><i class="bi bi-pencil-square"></i></button>
                    <!-- Awal Modal Edit Jadwal -->
        <div class="modal fade" id="modalJadwalEdit{{$j->id_jadwal}}" tabindex="-1" role="dialog" aria-labelledby="modalJadwalEditLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalJadwalEditLabel">Form Edit Data Jadwal</h5>
                    </div>
                    <div class="modal-body">

                        <form action="/admin/jadwal/edit/{{$j->id_jadwal}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            {{ method_field('PUT') }}
                            <div class="form-group row">
                                <label for="idpetugas" class="col-sm-5 col-form-label">Kode Jadwal</label>
                                <div class="col-sm-7">
                                    <input type="text" class="form-control" id="nama" name="nama" value="{{$j->id_jadwal}}" readonly>
                                </div>
                            </div> 
                            
                            <p>
                            <div class="form-group row">
                                <label for="alamat" class="col-sm-5 col-form-label">Guru</label>
                                <div class="col-sm-7">
                                    <select type="text" class="form-control" id="id_guru" name="id_guru" placeholder="Pilih Nama Petugas">
                                        @foreach ($guru as $g)
                                            @if ($g->nip == $j->id_guru)
                                                <option value="{{ $g->nip }}" selected>{{ $g->nama_guru }}</option>
                                            @else
                                                <option value="{{ $g->nip }}">{{ $g->nama_guru }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>  

                            <p>
                            <div class="form-group row">
                                <label for="alamat" class="col-sm-5 col-form-label">Mata Pelajaran</label>
                                <div class="col-sm-7">
                                    <select type="text" class="form-control" id="id_mapel" name="id_mapel" placeholder="Pilih Nama Petugas">
                                        @foreach ($mapel as $m)
                                            @if ($m->id_mapel == $j->id_mapel)
                                                <option value="{{ $m->id_mapel }}" selected>{{ $m->mapel }}</option>
                                            @else
                                                <option value="{{ $m->id_mapel }}">{{ $m->mapel }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>   

                            <p>
                            <div class="form-group row">
                                <label for="alamat" class="col-sm-5 col-form-label">Kelas</label>
                                <div class="col-sm-7">
                                    <select type="text" class="form-control" id="id_kelas" name="id_kelas" placeholder="Pilih Nama Petugas">
                                        @foreach ($kelas as $k)
                                            @if ($k->id_kelas == $j->id_kelas)
                                                <option value="{{ $k->id_kelas }}" selected>{{ $k->nama_kelas }}</option>
                                            @else
                                                <option value="{{ $k->id_kelas }}">{{ $k->nama_kelas }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>  

                            <p>
                            <div class="form-group row">
                                <label for="alamat" class="col-sm-5 col-form-label">Semester</label>
                                <div class="col-sm-7">
                                    <select type="text" class="form-control" id="id_semester" name="id_semester" placeholder="Pilih Nama Petugas">
                                        @foreach ($semester as $s)
                                            @if ($s->id_semester == $j->id_semester)
                                                <option value="{{ $s->id_semester }}" selected>{{ $s->semester }}</option>
                                            @else
                                                <option value="{{ $s->id_semester }}">{{ $s->semester }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div> 

                            <p>
                            <div class="form-group row">
                                <label for="alamat" class="col-sm-5 col-form-label">Tahun Ajaran</label>
                                <div class="col-sm-7">
                                    <select type="text" class="form-control" id="id_thn_ajaran" name="id_thn_ajaran" placeholder="Pilih Nama Petugas">
                                        @foreach ($tahun as $t)
                                            @if ($t->id_thn_ajaran == $j->id_thn_ajaran)
                                                <option value="{{ $t->id_thn_ajaran }}" selected>{{ $t->thn_ajaran }}</option>
                                            @else
                                                <option value="{{ $t->id_thn_ajaran }}">{{ $t->thn_ajaran }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div> 
                            
                            <p>
                            <div class="form-group row">
                                <label for="alamat" class="col-sm-5 col-form-label">Waktu Mulai</label>
                                <div class="col-sm-7">
                                    <input type="time" class="form-control" id="waktu_mulai" name="waktu_mulai" value="{{$j->waktu_mulai}}">
                                </div>
                            </div> 

                            <p>
                            <div class="form-group row">
                                <label for="alamat" class="col-sm-5 col-form-label">Waktu Selesai</label>
                                <div class="col-sm-7">
                                    <input type="time" class="form-control" id="waktu_selesai" name="waktu_selesai"  value="{{$j->waktu_selesai}}">
                                </div>
                            </div>

                            <p> 
                            <div class="modal-footer">
                        <button type="button" name="tutup" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" name="petugastambah" class="btn btn-primary">Edit</button>
                    </div>
                        </form>
                        
                    </div>
                </div>
            </div>
        </div>
        <!-- Akhir Modal Edit Jadwal -->
                    <a href="/admin/jadwal/hapus/{{$j->id_jadwal}}"  class="btn btn-sm btn-primary" onclick="return confirm('Yakin mau dihapus?')"><i class="bi bi-trash-fill"></i><a>
                </td>
                </tr>
            @endforeach
            </tbody>
            </table>
            {{ $jadwal->links() }}
        </div>
            
        </div>
    </div>
    </div>
    </div>

<!-- Awal Tambah Mapel -->
    <div class="col col-3">
<div class="card shadow-sm">
    <div class="card-header">
    <span class="fw-semibold">Tambah Jadwal Mengajar</span>
    </div>
    <div class="card-body" style="padding: 0">
        <div class="fs-5 fw-bold text-decoration-none p-2 mx-1" style="color: #434343">
        <form class="mb-3" action="/admin/jadwal/tambah" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col">
                    <div class="mb-2">
                        <label class="form-label fs-6">Kode Jadwal</label>
                        <input type="text" class="form-control form-control-sm disabled" id="id_jadwal" name="id_jadwal" placeholder="Tidak Perlu Diisi" disabled>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fs-6">Guru</label>
                        <select type="text" class="form-control form-control-sm" id="id_guru" name="id_guru" placeholder="Pilih Nama Petugas">
                                        <option></option>
                                        @foreach($guru as $g)
                                            <option value="{{ $g->nip }}">{{ $g->nama_guru }}</option>
                                        @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fs-6">Mata Pelajaran</label>
                        <select type="text" class="form-control form-control-sm" id="id_mapel" name="id_mapel" placeholder="Pilih Nama Petugas">
                                        <option></option>
                                        @foreach($mapel as $m)
                                            <option value="{{ $m->id_mapel }}">{{ $m->mapel }}</option>
                                        @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fs-6">Kelas</label>
                        <select type="text" class="form-control form-control-sm" id="id_kelas" name="id_kelas" placeholder="Pilih Nama Petugas">
                                        <option></option>
                                        @foreach($kelas as $k)
                                            <option value="{{ $k->id_kelas }}">{{ $k->nama_kelas }}</option>
                                        @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fs-6">Semester</label>
                        <select type="text" class="form-control form-control-sm" id="id_semester" name="id_semester" placeholder="Pilih Nama Petugas">
                                        <option></option>
                                        @foreach($semester as $s)
                                            <option value="{{ $s->id_semester }}">{{ $s->semester }}</option>
                                        @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fs-6">Tahun Ajaran</label>
                        <select type="text" class="form-control form-control-sm" id="id_thn_ajaran" name="id_thn_ajaran" placeholder="Pilih Nama Petugas">
                                        <option></option>
                                        @foreach($tahun as $t)
                                            <option value="{{ $t->id_thn_ajaran }}">{{ $t->thn_ajaran }}</option>
                                        @endforeach
                        </select>
                    </div>
                     <div class="mb-2">
                        <label class="form-label fs-6">Waktu Mulai</label>
                        <input type="time" class="form-control form-control-sm" id="waktu_mulai" name="waktu_mulai">
                    </div>
                     <div class="mb-2">
                        <label class="form-label fs-6">Waktu Selesai</label>
                        <input type="time" class="form-control form-control-sm" id="waktu_selesai" name="waktu_selesai">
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