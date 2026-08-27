@extends('userindex')
@section('title', 'Edit Laporan')
@section('halaman', 'Edit Laporan')

@section('isihalaman')
<div class="card shadow-sm">
    <div class="card-body" style="padding: 0">
        <div class="row p-2 mx-1 my-2" style="color: #434343">

           <form class="mb-3" action="/user/laporan/editaksi/{{$laporan->id_laporan}}" method="post" enctype="multipart/form-data">
            @csrf
            {{ method_field('PUT') }}
            <div class="col">
                <input type="hidden" class="form-control form-control-sm" id="id_agenda" name="id_agenda" value="{{ $laporan->agenda->id_agenda }}">
                @if ($laporan->mengajar)
                    <div class="mb-2">
                        <label class="form-label">Materi yang diajarkan</label>
                        <input type="text" class="form-control form-control-sm" id="materi" name="materi" value="{{ $laporan->mengajar->materi }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Jumlah Kehadiran Siswa</label>
                        <input type="text" class="form-control form-control-sm" id="absen" name="absen" value="{{ $laporan->mengajar->absen }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="1">{{ $laporan->mengajar->keterangan }}</textarea>
                    </div>
                @elseif ($laporan->tidakmengajar)
                    <div class="mb-2">
                        <label class="form-label">Judul Kegiatan</label>
                        <input type="text" class="form-control form-control-sm" id="judul_kegiatan" name="judul_kegiatan" value="{{ $laporan->tidakmengajar->judul_kegiatan }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Isi Kegiatan</label>
                        <input type="text" class="form-control form-control-sm" id="isi_kegiatan" name="isi_kegiatan"  value="{{ $laporan->tidakmengajar->isi_kegiatan }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="1" placeholder="Isi jika diperlukan">{{ $laporan->tidakmengajar->keterangan }}</textarea>
                    </div>
                @endif
            </div>
            <div class="d-flex justify-content-end mt-3 mb-1">
              <a href="javascript:history.back()" type="button" class="btn btn btn-primary px-3 me-2"><i class="bi bi-caret-left-fill"></i> Kembali</a>
              <button type="submit" class="btn btn btn-primary px-3">Tambah Agenda</button>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection
