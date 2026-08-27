@extends('adminindex')
@section('title', 'Tambah Guru')
@section('halaman', 'Tambah Guru')

@section('isihalaman')

<div class="card shadow-sm">
    <div class="card-body" style="padding: 0">
        <div class="row p-2 mx-1 my-2" style="color: #434343">
           <form class="mb-3" action="/admin/guru/tambahaksi" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <h5 class="fw-semibold mb-2">Data Guru</h5>
                <hr>
                <div class="col">
                    <div class="mb-2">
                        <label class="form-label">NIP</label>
                        <input type="number" class="form-control form-control-sm" id="nip" name="nip" maxlength="18" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Lengkap Guru</label>
                        <input type="text" class="form-control form-control-sm" id="nama_guru" name="nama_guru" required>
                    </div>
                </div>
                <div class="col">
                    <div class="mb-2">
                        <label class="form-label">Kontak</label>
                        <input type="number" class="form-control form-control-sm" id="kontak" name="kontak" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Alamat</label>
                        <input type="text" class="form-control form-control-sm" id="alamat" name="alamat" required>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="mb-2">
                        <label class="form-label">Gender</label>
                        <select type="text" class="form-select form-select-sm" aria-label="Default select example" id="gender" name="gender" required>
                            <option selected></option>
                            <option value="Perempuan">Perempuan</option>
                            <option value="Laki-Laki">Laki-Laki</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Agama</label>
                        <select type="text" class="form-select form-select-sm" aria-label="Default select example" id="agama" name="agama" required>
                            <option selected></option>
                            <option value="Islam">Islam</option>
                            <option value="Kristen Katolik">Kristen Katolik</option>
                            <option value="Kristen Protestan">Kristen Protestan</option>
                            <option value="4">Hindu</option>
                            <option value="5">Buddha</option>
                            <option value="6">Konghucu</option>
                        </select>
                    </div>
                </div>
                <div class="col">
                    <div class="mb-2">
                        <label class="form-label">Foto</label>
                        <input type="file" class="form-control form-control-sm mb-2" id="foto" name="foto" onchange="previewImage(this)">
                        <img id="preview" class="rounded-circle img-fluid" src="{{ asset('icon') }}/default.png" alt="Default Foto" style="width: 80px; height :80px;">
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <h5 class="fw-semibold mb-2">Data User Guru</h5>
                <hr>
                <div class="col">
                    <input type="hidden" class="form-control form-control-sm" id="id_admin" name="id_admin">
                    <div class="mb-2">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control form-control-sm" id="username" name="username" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control form-control-sm" id="email" name="email" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Password</label>
                        <input type="text" class="form-control form-control-sm" id="password" name="password" required>
                    </div>
                    <!-- <div class="mb-2">
                        <label class="form-label">Role</label>
                        <select type="text" class="form-select form-select-sm" aria-label="Default select example" id="role" name="role">
                            <option selected></option>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div> -->
                </div>
            <div class="row">
            <div class="d-flex justify-content-end mt-3 mb-1">
              <a href="/admin/guru" type="button" class="btn btn btn-primary px-3 me-2"><i class="bi bi-caret-left-fill"></i> Kembali</a>
              <button type="submit" class="btn btn btn-primary px-3">Tambah Guru</button>
            </div>
            </form>
    

        </div>
    </div>
</div>
<script>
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
            preview.src = "";
        }
    }
</script>
@endsection