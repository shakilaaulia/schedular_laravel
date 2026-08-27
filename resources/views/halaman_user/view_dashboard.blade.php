@extends('userindex')
@section('title', 'Dashboard')
@section('halaman', 'Dashboard')

@section('isihalaman')
@if ($agenda->total() == 0)
    <div class="modal" id="agendaModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Isi Agenda Terlebih Dahulu!</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Belum ada agenda yang tersedia. Dimohon untuk mengisi agenda terlebih dahulu.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="redirectToAgendaForm()">Isi Agenda</button>
                </div>
            </div>
        </div>
    </div>
@endif
<div class="row">
        <div class="col-md-6 col-xl-6">
            <div class="card-a bg-c-blue1 cust-card">
                <div class="card-block">
                    <h4 class="m-b-20">Jumlah Agenda</h6>
                    <h2 class="text-left"><img class="icon f-right" src="{{ asset('icon') }}/db_agenda.svg" width="50" height="50"><span>{{ $agenda->total() }}</span></h2>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-xl-6">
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