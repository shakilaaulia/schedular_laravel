@extends('adminindex')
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
                    <a href="/admin/agenda/show/{{$j->id_jadwal}}" class="btn btn-sm btn-primary"><i class="bi bi-calendar2-plus-fill"></i> View Agenda<a>
                </td>
                </tr>
                @endforeach
            </tbody>
            </table>
            {{ $jadwal->appends(['jadwal_page' => $jadwal->currentPage()])->links() }}
        </div>
                 
      
           
        </div>
    </div>
    </div>
     
    <!-- Awal Daftar Agenda Terbaru -->
    <div class="card shadow-sm my-2">
    <div class="card-header">
    <span class="fw-semibold">Agenda Terbaru</span>
    </div>
    <div class="card-body" style="padding: 0">
        <div class="fs-5 fw-bold text-decoration-none p-2 mx-1" style="color: #434343">
        <div class="table-responsive">
            <table class="table table-sm table-hover">
            <thead class="TableHeader">
                <tr>
                <th scope="col" class="text-center" style="width: 5%;">No</th>  
                <th scope="col" style="width: 15%;">Tanggal</th>
                <th scope="col" style="width: 15%;">Guru</th>
                <th scope="col" style="width: 20%;">Mata Pelajaran</th>
                <th scope="col" style="width: 15%;">Kelas</th>
                <th scope="col" style="width: 20%;">Materi</th>
                <th scope="col" style="width: 15%;">Absen</th>
                <th scope="col" class="text-center" style="width: 15%;">Opsi</th>
                </tr>
            </thead>
            <tbody class="TableBody">
                @foreach ($agenda as $index=>$a)
                <tr>
                <td class="text-center">{{ $index + $agenda->firstItem() }}</td>
                <td>{{$a->tanggal}}</td>
                <td>{{$a->jadwal->guru->nama_guru}}</td>
                <td>{{$a->jadwal->mapels->mapel}}</td>
                <td>{{$a->jadwal->kelas->nama_kelas}}</td>              
                <td>{{$a->materi}}</td>
                <td>{{$a->absen}}</td>
                <td  class="text-center">
                    <a href="/admin/agenda/show/{{$a->id_jadwal}}" class="btn btn-sm btn-primary"><i class="bi bi-eye-fill"></i></a>
                    <a href="/admin/agenda/edit/{{$a->id_agenda}}" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i><a>
                    <a href="/admin/agenda/hapus/{{$a->id_agenda}}" onclick="return confirm('Yakin mau dihapus?')" class="btn btn-sm btn-primary"><i class="bi bi-trash-fill"></i><a>
                </td>
                </tr>
                @endforeach
            </tbody>
            </table>
             {{ $agenda->appends(['agenda_page' => $agenda->currentPage()])->links() }}            
        </div>
                
        </div>
    </div>
    </div>

@endsection