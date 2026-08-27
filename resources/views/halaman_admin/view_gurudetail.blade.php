@extends('adminindex')
@section('title', 'Detail Guru')
@section('halaman', 'Detail Guru')

@section('isihalaman')
<div class="card shadow-sm">
    <div class="card-body" style="padding: 0">
        <div class="row p-2 mx-1" style="color: #434343">
       
          <div class="card-body text-center">
            @if($guru->foto)
                    <img class="rounded-circle img-fluid" src="{{ asset('images') }}/{{ $guru->foto }}" alt="avatar" style="width: 100px; height :100px;">
                    @else
                    <img class="rounded-circle img-fluid" src="{{ asset('icon') }}/default.png" alt="Default Foto" style="width: 100px; height :100px;">
            @endif
            
          </div>

           <form class="mb-3">
            <div class="row">
                <div class="col col-6">
                    <div class="mb-2">
                        <label class="form-label">NIP</label>
                        <input type="text" class="form-control form-control-sm" id="nip" name="nip" value="{{$guru->nip}}" readonly>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control form-control-sm" id="nama_guru" name="nama_guru" value="{{$guru->nama_guru}}" readonly>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Gender</label>
                        <input type="text" class="form-control form-control-sm" id="gender" name="gender" value="{{$guru->gender}}" readonly>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Email</label>
                        <input type="text" class="form-control form-control-sm" id="email" name="email" value="{{$guru->user->email}}" readonly>
                    </div>
                </div>
                 <div class="col col-6">
                    <div class="mb-2">
                        <label class="form-label">Agama</label>
                        <input type="text" class="form-control form-control-sm" id="agama" name="agama" value="{{$guru->agama}}" readonly>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Kontak</label>
                        <input type="text" class="form-control form-control-sm" id="kontak" name="kontak" value="{{$guru->kontak}}" readonly>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Alamat</label>
                        <textarea  type="text" class="form-control form-control-sm" id="alamat" name="alamat" readonly>{{$guru->alamat}}</textarea>
                    <div class="d-flex justify-content-end mt-3 mb-1">
                    <a href="/admin/guru" type="button" class="btn btn btn-primary px-3 me-2"><i class="bi bi-caret-left-fill"></i> Kembali</a>
                    </div>
                    </div>             
                </div>
    
            </div>
            </form>
    

        </div>
    </div>
</div>


@endsection