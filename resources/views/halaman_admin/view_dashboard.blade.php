@extends('adminindex')
@section('title', 'Dashboard')
@section('halaman', 'Dashboard')

@section('isihalaman')
<div class="row">
        <div class="col-md-4 col-xl-4">
            <div class="card-a bg-c-blue1 cust-card">
                <div class="card-block">
                    <h4 class="m-b-20">Jumlah Agenda</h6>
                    <h2 class="text-left"><img class="icon f-right" src="{{ asset('icon') }}/db_agenda.svg" width="50" height="50"><span>{{ $agenda->total() }}</span></h2>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 col-xl-4">
            <div class="card-a bg-c-blue2 cust-card">
                <div class="card-block">
                    <h4 class="m-b-20">Jumlah Guru</h6>
                    <h2 class="text-left"><img class="icon f-right" src="{{ asset('icon') }}/db_guru.svg" width="50" height="50"><span>{{ $guru->total() }}</span></h2>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 col-xl-4">
            <div class="card-a bg-c-blue3 cust-card">
                <div class="card-block">
                    <h4 class="m-b-20">Jumlah Mapel</h6>
                    <h2 class="text-left"><img class="icon f-right" src="{{ asset('icon') }}/db_mapel.svg" width="50" height="50"></i><span>{{ $mapel->total() }}</span></h2>
                </div>
            </div>
        </div>
        
	</div>

    <div class="card shadow-sm">
    <div class="card-body" style="padding: 0">
        <div class="row fs-5 fw-bold text-decoration-none p-2 mx-1" style="color: #434343">
            <table class="table table-hover">
    <thead class="TableHeader">
        <tr>
        <th scope="col">Informasi Terkini</th>
        <th scope="col"></th>
        </tr>
    </thead>
    <tbody class="TableBody">
        @foreach ($agenda as $index=>$a)
        <tr>
        <td>{{$a->jadwal->waktu_mulai}} - {{$a->jadwal->waktu_selesai}}</td>
        <td>Pembelajaran {{$a->jadwal->mapels->mapel}} di {{$a->jadwal->kelas->nama_kelas}}</td>
        </tr>
        @endforeach
    </tbody>
</table>
        </div>
    </div>
    </div>
@endsection