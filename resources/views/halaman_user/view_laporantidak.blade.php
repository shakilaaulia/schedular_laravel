@extends('userindex')
@section('title', 'Tambah Laporan')
@section('halaman', 'Tambah Laporan')

@section('isihalaman')
<div class="card shadow-sm">
    <div class="card-body" style="padding: 0">
        <div class="row p-2 mx-1 my-2" style="color: #434343">

           <form class="mb-3" action="/user/laporan/tidakmengajar/tambahaksi" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <input type="hidden" class="form-control form-control-sm" id="id_agenda" name="id_agenda" value="{{$agenda->id_agenda}}">
                <input type="hidden" class="form-control form-control-sm" id="id_tdkmengajar" name="id_tdkmengajar">
                <div class="col">
                    <div class="mb-2">
                        <label class="form-label">Tanggal</label>
                        <input type="date" class="form-control form-control-sm" id="tanggal" name="tanggal" value="{{$agenda->tanggal}}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Waktu Mulai</label>
                        <input type="text" class="form-control form-control-sm" value="{{$agenda->jadwal->waktu_mulai}}" readonly>
                    </div>
                </div>
                <div class="col">
                    <div class="mb-2">
                        <label class="form-label">Mata Pelajaran</label>
                        <input type="text" class="form-control form-control-sm" value="{{$agenda->jadwal->mapels->mapel}}" readonly>
                    </div> 
                    <div class="mb-2">
                        <label class="form-label">Waktu Selesai</label>
                        <input type="text" class="form-control form-control-sm" value="{{$agenda->jadwal->waktu_selesai}}" readonly>
                    </div>
                </div>
                  <div class="col">
                    <div class="mb-2">
                        <label class="form-label">Guru</label>
                        <input type="text" class="form-control form-control-sm" value="{{$agenda->jadwal->guru->nama_guru}}" readonly>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Kelas</label>
                        <input type="text" class="form-control form-control-sm" value="{{$agenda->jadwal->kelas->nama_kelas}}" readonly>
                    </div>
                </div>
            </div>
            <div class="col">
                    <input type="hidden" class="form-control form-control-sm" id="id_kegiatan" name="id_kegiatan">
                    <div class="mb-2">
                        <label class="form-label">Judul Kegiatan</label>
                        <input type="text" class="form-control form-control-sm" id="judul_kegiatan" name="judul_kegiatan" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Isi Kegiatan</label>
                        <input type="text" class="form-control form-control-sm" id="isi_kegiatan" name="isi_kegiatan" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="1" placeholder="Isi jika diperlukan"></textarea>
                    </div>
            </div>
            <div class="d-flex justify-content-end mt-3 mb-1">
              <a href="/user/laporan/show/{{$agenda->id_agenda}}" type="button" class="btn btn btn-primary px-3 me-2"><i class="bi bi-caret-left-fill"></i> Kembali</a>
              <button type="submit" class="btn btn btn-primary px-3">Tambah Agenda</button>
            </div>
            </form>
    

        </div>
    </div>
</div>

@endsection