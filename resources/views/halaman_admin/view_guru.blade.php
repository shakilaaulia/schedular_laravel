@extends('adminindex')
@section('title', 'Data Guru')
@section('halaman', 'Data Guru')

@section('isihalaman')

<div class="card shadow-sm">
    <div class="card-body" style="padding: 0">
        <div class="fs-5 fw-bold text-decoration-none p-2 mx-1" style="color: #434343">
        <div class="my-2">
              <a href="/admin/guru/tambah" type="button" class="btn btn btn-primary"><i class="bi bi-plus-square-fill"></i> Tambah Data Guru</a>
        </div>
            <table class="table table-sm table-hover">
            <thead class="TableHeader">
                <tr>
                <th scope="col" class="text-center">No</th>  
                <th scope="col">NIP</th>
                <th scope="col">Nama</th>
                <th scope="col">Gender</th>
                <th scope="col">Agama</th>
                <th scope="col">Kontak</th>
                <th scope="col">Foto</th>
                <th scope="col" class="text-center">Opsi</th>
                </tr>
            </thead>
            <tbody class="TableBody">
            @foreach ($guru as $index=>$g)
                <tr>
                <td class="text-center">{{ $index + $guru->firstItem() }}</td>
                <td>{{$g->nip}}</td>
                <td>{{$g->nama_guru}}</td>
                <td>{{$g->gender}}</td>  
                <td>{{$g->agama}}</td>
                <td>{{$g->kontak}}</td>
                <td>
                    @if($g->foto)
                    <img class="rounded-circle img-fluid" src="{{ asset('images') }}/{{ $g->foto }}" alt="avatar" style="width: 50px; height :50px;">
                    @else
                    <img class="rounded-circle img-fluid" src="{{ asset('icon') }}/default.png" alt="Default Foto" style="width: 50px; height :50px;">
                    @endif
                </td>                
                <td  class="text-center">
                    <a href="/admin/guru/detail/{{$g->nip}}" class="btn btn-sm btn-primary"><i class="bi bi-eye-fill"></i><a>
                    <a href="/admin/guru/edit/{{$g->nip}}"  class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i><a>
                    <a href="/admin/guru/hapus/{{$g->nip}}" class="btn btn-sm btn-primary" onclick="return confirm('Yakin mau dihapus?')"><i class="bi bi-trash-fill"></i><a>
                </td>
                </tr>
            @endforeach
            </tbody>
            </table>
            {{ $guru->links() }}
        </div>
    </div>
    </div>

@endsection