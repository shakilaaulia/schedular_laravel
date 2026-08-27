@extends('adminindex')
@section('title', 'Tambah Agenda')
@section('halaman', 'Tambah Agenda')

@section('isihalaman')
<div class="card shadow-sm">
    <div class="card-body" style="padding: 0">
        <div class="row p-2 mx-1 my-2" style="color: #434343">

           <form class="mb-3" action="/admin/agenda/tambahaksi" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <input type="hidden" class="form-control form-control-sm" id="id_agenda" name="id_agenda">
                <input type="hidden" class="form-control form-control-sm" id="id_jadwal" name="id_jadwal" value="{{$jadwal->id_jadwal}}">
                <div class="col">
                    <div class="mb-2">
                        <label class="form-label">Tanggal</label>
                        <input type="date" class="form-control form-control-sm" id="tanggal" name="tanggal" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Waktu Mulai</label>
                        <input type="text" class="form-control form-control-sm" value="{{$jadwal->waktu_mulai}}" readonly>
                    </div>
                </div>
                <div class="col">
                    <div class="mb-2">
                        <label class="form-label">Mata Pelajaran</label>
                        <input type="text" class="form-control form-control-sm" value="{{$jadwal->mapels->mapel}}" readonly>
                    </div> 
                    <div class="mb-2">
                        <label class="form-label">Waktu Selesai</label>
                        <input type="text" class="form-control form-control-sm" value="{{$jadwal->waktu_selesai}}" readonly>
                    </div>
                </div>
                  <div class="col">
                    <div class="mb-2">
                        <label class="form-label">Guru</label>
                        <input type="text" class="form-control form-control-sm" value="{{$jadwal->guru->nama_guru}}" readonly>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Kelas</label>
                        <input type="text" class="form-control form-control-sm" value="{{$jadwal->kelas->nama_kelas}}" readonly>
                    </div>
                </div>
            </div>
            <div class="col">
                    <div class="mb-2">
                        <label class="form-label">Jumlah Kehadiran Siswa</label>
                        <input type="text" class="form-control form-control-sm" id="absen" name="absen">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Materi</label>
                        <textarea class="form-control" id="materi" name="materi" rows="3"></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
                    </div>
            </div>
            <div class="d-flex justify-content-end mt-3 mb-1">
              <a href="/admin/agenda/show/{{$jadwal->id_jadwal}}" type="button" class="btn btn btn-primary px-3 me-2"><i class="bi bi-caret-left-fill"></i> Kembali</a>
              <button type="submit" class="btn btn btn-primary px-3">Tambah Agenda</button>
            </div>
            </form>
    

        </div>
    </div>
</div>

@endsection