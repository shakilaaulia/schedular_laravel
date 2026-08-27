@extends('adminindex')
@section('title', 'Edit Guru')
@section('halaman', 'Edit Guru')

@section('isihalaman')

<div class="card shadow-sm">
    <div class="card-body" style="padding: 0">
        <div class="row p-2 mx-1 my-2" style="color: #434343">
           <form class="mb-3" action="/admin/guru/editaksi/{{$guru->nip}}" method="post" enctype="multipart/form-data">
            @csrf
            {{ method_field('PUT') }}
            <div class="row">
                <div class="col">
                    <div class="mb-2">
                        <label class="form-label">NIP</label>
                        <input type="text" class="form-control form-control-sm" id="nip" name="nip" value="{{$guru->nip}}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Lengkap Guru</label>
                        <input type="text" class="form-control form-control-sm" id="nama_guru" name="nama_guru" value="{{$guru->nama_guru}}">
                    </div>
                </div>
                <div class="col">
                    <div class="mb-2">
                        <label class="form-label">Gender</label>
                        <select type="text" class="form-select form-select-sm" aria-label="Default select example" id="gender" name="gender">
                            <option selected>{{$guru->gender}}</option>
                            <option value="Perempuan">Perempuan</option>
                            <option value="Laki-Laki">Laki-Laki</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Agama</label>
                        <select type="text" class="form-select form-select-sm" aria-label="Default select example" id="agama" name="agama">
                            <option selected>{{$guru->agama}}</option>
                            <option value="Islam">Islam</option>
                            <option value="Kristen Katolik">Kristen Katolik</option>
                            <option value="Kristen Protestan">Kristen Protestan</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Buddha">Buddha</option>
                            <option value="Konghucu">Konghucu</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="mb-2">
                        <label class="form-label">Alamat</label>
                        <input type="text" class="form-control form-control-sm" id="alamat" name="alamat" value="{{$guru->alamat}}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Kontak</label>
                        <input type="text" class="form-control form-control-sm" id="kontak" name="kontak" value="{{$guru->kontak}}">
                    </div>
                </div>
                <div class="col">
                    <div class="mb-2">
                        <label class="form-label">Foto</label>
                        <input type="file" class="form-control form-control-sm mb-2" id="foto" name="foto" value="{{$guru->foto}}" onchange="previewImage(this)">
                        @if($guru->foto)
                        <img id="preview" class="rounded-circle img-fluid" src="{{ asset('images') }}/{{ $guru->foto }}" alt="avatar" style="width: 80px; height :80px;">
                        @else
                        <img id="preview" class="rounded-circle img-fluid" src="{{ asset('icon') }}/default.png" alt="Default Foto" style="width: 80px; height :80px;">
                        @endif
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end mt-3 mb-1">
              <a href="/admin/guru" type="button" class="btn btn btn-primary px-3 me-2"><i class="bi bi-caret-left-fill"></i> Kembali</a>
              <button type="submit" class="btn btn btn-primary px-3">Edit Agenda</button>
            </div>
            </form>
    

        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var preview = document.getElementById('preview');
    var fotoInput = document.getElementById('foto');
    
    if (fotoInput.files.length > 0) {
        var file = fotoInput.files[0];
        var reader = new FileReader();

        reader.onloadend = function () {
            preview.src = reader.result;
        };

        reader.readAsDataURL(file);
    }
});

function previewImage(input) {
    var preview = document.getElementById('preview');
    var file = input.files[0];
    var reader = new FileReader();

    reader.onloadend = function () {
        preview.src = reader.result;
    };

    if (file) {
        reader.readAsDataURL(file);
    } else {
        preview.src = "{{ asset('icon') }}/default.png";
    }
}
</script>
@endsection