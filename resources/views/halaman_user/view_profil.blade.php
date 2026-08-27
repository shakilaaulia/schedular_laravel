@extends('userindex')
@section('title', 'Profil')
@section('halaman', 'Profil')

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
            <div class="d-flex justify-content-center mt-3 mb-1">
              <a href="/user/profil/edit/{{$guru->nip}}" class="btn btn-sm btn-primary px-4"><i class="bi bi-pencil-square"></i> Edit Profil</a>
            </div>
          </div>

           <form class="mb-3">
            <div class="row">
                <div class="col col-6">
                    <div class="mb-2">
                        <label class="form-label">NIP</label>
                        <input type="text" class="form-control form-control-sm" value="{{$guru->nip}}" readonly>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control form-control-sm" value="{{$guru->nama_guru}}" readonly>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Gender</label>
                        <input type="text" class="form-control form-control-sm" value="{{$guru->gender}}" readonly>
                    </div>
                </div>
                 <div class="col col-6">
                    <div class="mb-2">
                        <label class="form-label">Agama</label>
                        <input type="text" class="form-control form-control-sm" value="{{$guru->agama}}" readonly>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Alamat</label>
                        <input type="text" class="form-control form-control-sm" value="{{$guru->alamat}}" readonly>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Kontak</label>
                        <input type="text" class="form-control form-control-sm" value="{{$guru->kontak}}" readonly>
                    </div>
                </div>
    
            </div>
            </form>
    

        </div>
    </div>
</div>

@endsection