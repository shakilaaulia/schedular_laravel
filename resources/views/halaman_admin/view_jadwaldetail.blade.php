@extends('adminindex')
@section('title', 'Tambah Jadwal')
@section('halaman', 'Tambah Jadwal')

@section('isihalaman')
<div class="card shadow-sm">
    <div class="card-header">
    <span class="fw-semibold">Identitas Jadwal Mengajar</span>
    </div>
    <div class="card-body" style="padding: 0">
        <div class="row p-2 mx-1 my-0" style="color: #434343">
           <table class="table table-sm table-hover">
            <tbody class="TableBody">
                <tr>
                <td>Nama Mata Pelajaran</td>
                <td>:</td>
                <td>{{$jadwal->mapels->mapel}}</td>
                </tr>

                <tr>
                <td>Kelas</td>
                <td>:</td>
                <td>{{$jadwal->kelas->nama_kelas}}</td>
                </tr>

                <tr>
                <td>Jam Pembelajaran</td>
                <td>:</td>
                <td>{{$jadwal->waktu_mulai}}-{{$jadwal->waktu_selesai}}</td>
                </tr>

                <tr>
                <td>Tahun Ajaran</td>
                <td>:</td>
                <td>{{$jadwal->tahun->thn_ajaran}}</td>
                </tr>

                <tr>
                <td>
                    <a href="/admin/agenda" type="button" class="btn btn-sm btn-primary my-1"><i class="bi bi-caret-left-fill"></i> Kembali</a>
                    <a href="/admin/agenda/tambah/{{$jadwal->id_jadwal}}" type="button" class="btn btn-sm btn-primary my-1"><i class="bi bi-plus-square-fill"></i> Tambah Agenda</a>
                </td>
                <td></td>
                <td></td>
                </tr>
       
            </tbody>
</table>
    

        </div>
    </div>
</div>


@endsection