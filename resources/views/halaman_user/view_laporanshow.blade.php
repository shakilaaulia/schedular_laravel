@extends('userindex')
@section('title', 'Laporan Agenda')
@section('halaman', 'Laporan Agenda')

@section('isihalaman')
<div class="card shadow-sm">
    <div class="card-header">
    <span class="fw-semibold">Laporan Harian Agenda</span>
    </div>
    <div class="card-body" style="padding: 0">
        <div class="row p-2 mx-1 my-0" style="color: #434343">
           <table class="table table-sm table-hover">
            <tbody class="TableBody">
            @foreach ($agenda as $index=>$a)
                <tr>
                <td>Nama Guru</td>
                <td>:</td>
                <td>{{$a->jadwal->guru->nama_guru}}</td>
                </tr>

                <tr>
                <td>Nama Mata Pelajaran</td>
                <td>:</td>
                <td>{{$a->jadwal->mapels->mapel}}</td>
                </tr>

                <tr>
                <td>Jam Pembelajaran</td>
                <td>:</td>
                <td>{{$a->jadwal->waktu_mulai}}-{{$a->jadwal->waktu_selesai}}</td>
                </tr>

                <tr>
                <td>Semester</td>
                <td>:</td>
                <td>{{$a->jadwal->semester->semester}}</td>
                </tr>

                <tr>
                <td>Tahun Ajaran</td>
                <td>:</td>
                <td>{{$a->jadwal->tahun->thn_ajaran}}</td>
                </tr>

                <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td>{{$a->tanggal}}</td>
                </tr>

                <tr>
                <td>
                    <a href="javascript:history.back()" type="button" class="btn btn-sm btn-primary my-1"><i class="bi bi-caret-left-fill"></i> Kembali</a>
                    <a href="/user/laporan/tambah/mengajar/{{$a->id_agenda}}" type="button" class="btn btn-sm btn-primary my-1"><i class="bi bi-person-fill-up"></i> Laporan Mengajar</a>
                    <a href="/user/laporan/tambah/tidakmengajar/{{$a->id_agenda}}" type="button" class="btn btn-sm btn-primary my-1"><i class="bi bi-person-fill-x"></i> Laporan Tidak Mengajar</a>
                </td>
                <td></td>
                <td></td>
                </tr>
            @endforeach
            </tbody>
</table>
    

        </div>
    </div>
</div>


<!-- Awal Detail Agenda -->
    <div class="card shadow-sm my-2">
    <div class="card-header">
    <span class="fw-semibold">Detail Agenda</span>
    </div>
    <div class="card-body" style="padding: 0">
        <div class="fs-5 fw-bold text-decoration-none p-2 mx-1" style="color: #434343">

            <table class="table table-sm table-borderless">
            <thead class="TableHeader">
                <tr>
                <th scope="col" class="text-center" style="width: 5%;">No</th>  
                <th scope="col" style="width: 15%;">Tanggal</th>
                <th scope="col" style="width: 25%;">Kegiatan</th>
                <th scope="col" style="width: 25%;">Keterangan</th>
                <th scope="col" class="text-center" style="width: 15%;">Opsi</th>
                </tr>
            </thead>
            <tbody class="TableBody">
            @foreach ($agenda as $index=>$a)
                <tr>
                <td class="text-center">{{ $index + $agenda->firstItem() }}</td>
                <td>{{$a->tanggal}}</td>
                <td>
                    <div class="card card-sm">
                    <div class="card-header fw-semibold">Materi :</div>
                    <div class="card-body custom-card-body">
                        <p class="card-text">{{$a->materi}}</p>
                    </div>
                    </div>
                </td>   
                <td>         
                    <div class="card card-sm">
                    <div class="card-header fw-semibold">Keterangan Materi :</div>
                    <div class="card-body custom-card-body">
                        <p class="card-text">{{$a->keterangan}}</p>
                    </div>
                    </div>
                </td> 
                <td  class="text-center">
                    @foreach ($laporan as $l)
                    <a href="/user/laporan/edit/{{$l->id_laporan}}"  class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i><a>
                    <a href="/user/laporan/hapus/{{$l->id_laporan}}" onclick="return confirm('Yakin mau dihapus?')" class="btn btn-sm btn-primary"><i class="bi bi-trash-fill"></i><a>
                    @endforeach
                </td>
                </tr>
                  
                <tr>
                <td class="text-center"></td>
                <td class="fw-bold">Mengajar</td>
                @foreach ($laporan as $l)
                @if ($l->mengajar)
                <td> 
                    <div class="card card-sm">
                    <div class="card-header fw-semibold">Materi yang diajarkan :</div>
                    <div class="card-body custom-card-body">  
                        <p class="card-text">{{$l->mengajar->materi}}</p>
                    </div>
                    </div>
                </td>
                <td>
                    <div class="card card-sm mb-1">
                    <div class="card-header">
                        <span class="fw-semibold">Absen :</span> <span class="card-text">{{$l->mengajar->absen}}</span>                          
                    </div>
                    </div> 
                    <div class="card card-sm">
                    <div class="card-header fw-semibold">Keterangan :</div>
                    <div class="card-body custom-card-body">
                        <p class="card-text">{{$l->mengajar->keterangan}}</p>
                    </div>
                    </div>
                </td>        
                <td></td>
                @else
                    
                @endif
                </tr>
                @endforeach
                <tr>
                <td class="text-center"></td>
                <td class="fw-bold">Tidak Mengajar</td>
                @foreach ($laporan as $l)
                @if ($l->tidakmengajar)
                    <td>
                        <div class="card card-sm">
                            <div class="card-header fw-semibold">Judul Kegiatan :</div>
                            <div class="card-body custom-card-body">
                                <p class="card-text">{{$l->tidakmengajar->judul_kegiatan}}</p>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="card card-sm mb-1">
                            <div class="card-header fw-semibold">Isi Kegiatan :</div>
                            <div class="card-body custom-card-body">
                                <p class="card-text">{{$l->tidakmengajar->isi_kegiatan}}</p>
                            </div>
                        </div>
                        <div class="card card-sm">
                            <div class="card-header fw-semibold">Keterangan :</div>
                            <div class="card-body custom-card-body">
                                <p class="card-text">{{$l->tidakmengajar->keterangan}}</p>
                            </div>
                    </div>
                    </td>        
                    <td></td>
            @else
                
            @endif
             </tr>
            @endforeach
                
            @endforeach
            </tbody>
            </table>
            {{ $agenda->links() }}
        </div>
    </div>
    </div>

@endsection