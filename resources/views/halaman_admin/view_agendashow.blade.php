@extends('adminindex')
@section('title', 'View Agenda')
@section('halaman', 'View Agenda')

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
                <td>Nama Guru</td>
                <td>:</td>
                <td>{{$jadwal->guru->nama_guru}}</td>
                </tr>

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
                <td>Semester</td>
                <td>:</td>
                <td>{{$jadwal->semester->semester}}</td>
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


<!-- Awal Daftar Agenda -->
    <div class="card shadow-sm my-2">
    <div class="card-header">
    <span class="fw-semibold">Agenda Terbaru</span>
    </div>
    <div class="card-body" style="padding: 0">
        <div class="fs-5 fw-bold text-decoration-none p-2 mx-1" style="color: #434343">

            <table class="table table-sm table-hover">
            <thead class="TableHeader">
                <tr>
                <th scope="col" class="text-center" style="width: 5%;">No</th>  
                <th scope="col" style="width: 15%;">Tanggal</th>
                <th scope="col" style="width: 25%;">Materi</th>
                <th scope="col" style="width: 15%;">Absen</th>
                <th scope="col" style="width: 25%;">Keterangan</th>
                <th scope="col" class="text-center" style="width: 15%;">Opsi</th>
                </tr>
            </thead>
            <tbody class="TableBody">
            @foreach ($agenda as $index=>$a)
                <tr>
                <td class="text-center">{{ $index + $agenda->firstItem() }}</td>
                <td>{{$a->tanggal}}</td>
                <td>{{$a->materi}}</td>
                <td>{{$a->absen}}</td>    
                <td>{{$a->keterangan}}</td>           
                <td  class="text-center">
                    <a href="/admin/agenda/edit/{{$a->id_agenda}}"  class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i><a>
                    <a href="/admin/agenda/hapus/{{$a->id_agenda}}" onclick="return confirm('Yakin mau dihapus?')" class="btn btn-sm btn-primary"><i class="bi bi-trash-fill"></i><a>
                </td>
                </tr>
            @endforeach
            </tbody>
            </table>
            {{ $agenda->links() }}
        </div>
    </div>
    </div>

@endsection