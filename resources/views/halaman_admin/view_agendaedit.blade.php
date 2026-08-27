@extends('adminindex')
@section('title', 'Edit Agenda')
@section('halaman', 'Edit Agenda')

@section('isihalaman')
<div class="card shadow-sm">
    <div class="card-body" style="padding: 0">
        <div class="row p-2 mx-1 my-2" style="color: #434343">
            <form class="mb-3" action="/admin/agenda/editaksi/{{$agenda->id_agenda}}" method="post" enctype="multipart/form-data">
            @csrf
            {{ method_field('PUT') }}
            @foreach ($jadwal as $j)
            @if ($j->id_jadwal == $agenda->id_jadwal)
            <input type="hidden" class="form-control form-control-sm" id="id_jadwal" name="id_jadwal" value="{{$j->id_jadwal}}">
            @else
            @endif
            @endforeach
            <div class="row">
                <div class="col">
                    <div class="mb-2">
                        <label class="form-label">Tanggal</label>
                        <input type="date" class="form-control form-control-sm" id="tanggal" name="tanggal" value="{{$agenda->tanggal}}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Waktu Mulai</label>
                        @foreach ($jadwal as $j)
                            @if ($j->id_jadwal == $agenda->id_jadwal)
                                <input type="text" class="form-control form-control-sm" value="{{$j->waktu_mulai}}" readonly>
                            @else
                            @endif
                        @endforeach
                    </div>
                </div>
                <div class="col">
                    <div class="mb-2">
                        <label class="form-label">Mata Pelajaran</label>
                        @foreach ($jadwal as $j)
                            @if ($j->id_jadwal == $agenda->id_jadwal)
                                <input type="text" class="form-control form-control-sm" value="{{$j->mapels->mapel}}" readonly>
                            @else
                            @endif
                        @endforeach
                    </div>
                    <div class="mb-2"> 
                        <label class="form-label">Waktu Selesai</label>
                        @foreach ($jadwal as $j)
                            @if ($j->id_jadwal == $agenda->id_jadwal)
                                <input type="text" class="form-control form-control-sm" value="{{$j->waktu_selesai}}" readonly>
                            @else
                            @endif
                        @endforeach
                    </div>
                </div>
                <div class="col">
                    <div class="mb-2">
                        <label class="form-label">Guru</label>
                        @foreach ($jadwal as $j)
                            @if ($j->id_jadwal == $agenda->id_jadwal)
                                <input type="text" class="form-control form-control-sm" value="{{$j->guru->nama_guru}}" readonly>
                            @else
                            @endif
                        @endforeach
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Kelas</label>
                        @foreach ($jadwal as $j)
                            @if ($j->id_jadwal == $agenda->id_jadwal)
                                 <input type="text" class="form-control form-control-sm" value="{{$j->kelas->nama_kelas}}" readonly>
                            @else
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col">
                    <div class="mb-2">
                        <label class="form-label">Jumlah Kehadiran Siswa</label>
                        <input type="text" class="form-control form-control-sm" id="absen" name="absen" value="{{$agenda->absen}}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Materi</label>
                        <textarea class="form-control" id="materi" name="materi" value="{{$agenda->materi}}" rows="3">{{$agenda->materi}}</textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Keterangan</label>
                        <textarea class="form-control"  id="keterangan" name="keterangan" value="{{$agenda->keterangan}}" rows="3">{{$agenda->keterangan}}</textarea>
                    </div>
            </div>
            <div class="d-flex justify-content-end mt-3 mb-1">
              <a href="/admin/agenda" type="button" class="btn btn btn-primary px-3 me-2"><i class="bi bi-caret-left-fill"></i> Kembali</a>
              <button type="submit" class="btn btn btn-primary px-3" onclick="return confirm('Yakin mau diubah?')">Edit Agenda</button>
            </div>
            </form>
    

        </div>
    </div>
</div>

@endsection