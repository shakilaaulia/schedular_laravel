@extends('userindex')
@section('title', 'Bank Agenda')
@section('halaman', 'Laporan Agenda Mengajar')

@section('isihalaman')
    <div class="card shadow-sm my-2">
    <div class="card-header">
    <span class="fw-semibold">Laporan Kegiatan Harian</span>
    </div>
    <div class="card-body" style="padding: 0">
        <div class="fs-5 fw-bold text-decoration-none p-2 mx-1" style="color: #434343">
        <form action="/user/laporan/cari" method="GET">
        <div class="row mb-3">
        <div class="col-md-4">
        <div class="form-group row">
            <h6 class="col-6" for="start_date">Mulai tanggal :</h6>
            <div class="col-sm-6">
            <input type="date" name="start_date" id="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
        </div>
        </div>
        <div class="col-md-4">
        <div class="form-group row">
            <h6  class="col-6" for="end_date">Sampai Tanggal :</h6>
            <div class="col-sm-6">
            <input type="date" name="end_date" id="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
        </div>
        </div>
        <div class="col-md-1">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
        <div class="col-md-3">
            <a href="/user/laporan/cetak_pdf" type="button" class="btn btn btn-primary float-end"><i class="bi bi-file-earmark-arrow-down-fill"></i> Cetak Laporan</a>
        </div>
        </div>
        </form>
        <div class="table-responsive">
            <table class="table table-sm table-hover">
            <thead class="TableHeader">
                <tr>
                <th scope="col" class="text-center" style="width: 5%;">No</th>  
                <th scope="col" style="width: 12%;">Tanggal</th>
                <th scope="col" style="width: 15%;">Guru</th>
                <th scope="col" style="width: 20%;">Mata Pelajaran</th>
                <th scope="col" style="width: 15%;">Kelas</th>
                <th scope="col" style="width: 15%;">Materi</th>
                <th scope="col" class="text-center" style="width: 20%;">Opsi</th>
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
                <td  class="text-center">
                    <a href="/user/laporan/show/{{$a->id_agenda}}" class="btn btn-sm btn-primary"><i class="bi bi-calendar2-plus-fill"></i> View Agenda<a>
                </td>
                </tr>
                @endforeach
            </tbody>
            </table>
            {{$agenda->links()}}          
        </div>
                
        </div>
    </div>
    </div>
@endsection