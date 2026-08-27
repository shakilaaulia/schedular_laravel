@extends('userindex')
@section('title', 'Agenda')
@section('halaman', 'Agenda Mengajar')

@section('isihalaman')
<div class="card shadow-sm">
    <div class="card-header">
    <span class="fw-semibold">Daftar Agenda Guru</span>
    </div>
    <div class="card-body" style="padding: 0">
        <div class="fs-5 fw-bold text-decoration-none p-2 mx-1" style="color: #434343">
        <div class="table-responsive">
            <table class="table table-sm table-hover">
            <thead class="TableHeader">
                <tr>
                <th scope="col" class="text-center">No</th>  
                <th scope="col">Guru</th>
                <th scope="col">Mata Pelajaran</th>
                <th scope="col">Jam Pembelajaran</th>
                <th scope="col">Kelas</th>
                <th scope="col" class="text-center">Opsi</th>
                </tr>
            </thead>
            <tbody class="TableBody">

                <tr>
                @foreach ($jadwal as $index=>$j)
                <tr>
                <td class="text-center">{{ $index + $jadwal->firstItem() }}</td>
                <td>{{$j->guru->nama_guru}}</td>
                <td>{{$j->mapels->mapel}}</td>
                <td>{{$j->waktu_mulai}}-{{$j->waktu_selesai}}</td>
                <td>{{$j->kelas->nama_kelas}}</td>              
                <td  class="text-center">
                    <a href="/user/agenda/show/{{$j->id_jadwal}}" class="btn btn-sm btn-primary"><i class="bi bi-calendar2-plus-fill"></i> View Agenda<a>
                </td>
                </tr>
                @endforeach
            </tbody>
            </table>
            {{ $jadwal->appends(['jadwal_page' => $jadwal->currentPage()])->links('pagination::default') }}
        </div>
                 
      
           
        </div>
    </div>
    </div>

@endsection