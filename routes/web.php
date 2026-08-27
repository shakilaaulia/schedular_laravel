<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;


Route::get('/', 'LoginController@login')->name('login');
Route::post('login', 'LoginController@login_action')->name('login.action');
Route::get('logout', 'LoginController@logout')->name('logout');


Route::group(['middleware' => ['auth', 'CheckRole:admin']], function() {
    Route::get('admin/home', 'AdminController@index');
    Route::get('admin/home', 'DashboardController@show')->name('show');
    Route::get('DashboardController@info')->name('info');

    Route::get('admin/profil', 'AdminController@profil')->name('profil');
    Route::get('admin/profil/edit', 'AdminController@profiledit')->name('profil');

    Route::get('admin/agenda', 'AgendaController@show')->name('show');
    Route::get('admin/agenda/show/{id_jadwal}', 'AgendaController@agendashow')->name('agendashow');
    Route::get('admin/agenda/tambah/{id_jadwal}', 'AgendaController@createshow')->name('createshow');
    Route::post('admin/agenda/tambahaksi', 'AgendaController@create')->name('create');
    Route::get('admin/agenda/edit/{id_agenda}', 'AgendaController@updateshow')->name('updateshow');
    Route::put('admin/agenda/editaksi/{id_agenda}', 'AgendaController@update')->name('update');
    Route::get('admin/agenda/hapus/{id_agenda}', 'AgendaController@delete')->name('delete');

    Route::get('admin/jadwal', 'JadwalController@show')->name('show');
    Route::post('admin/jadwal/tambah', 'JadwalController@create')->name('create');
    Route::put('admin/jadwal/edit/{id_jadwal}', 'JadwalController@update')->name('update');
    Route::get('admin/jadwal/hapus/{id_jadwal}', 'JadwalController@delete')->name('delete');
   

    Route::get('admin/mapel', 'MapelController@show')->name('show');
    Route::post('admin/mapel/tambah', 'MapelController@create')->name('create');
    Route::get('admin/mapel/hapus/{id_mapel}', 'MapelController@delete')->name('delete');
    Route::put('admin/mapel/edit/{id_mapel}', 'MapelController@update')->name('update');

    Route::get('admin/tahun', 'TahunAjaranController@show')->name('show');
    Route::post('admin/tahun/tambah', 'TahunAjaranController@create')->name('create');
    Route::get('admin/tahun/hapus/{id_thn_ajaran}', 'TahunAjaranController@delete')->name('delete');
    Route::put('admin/tahun/edit/{id_thn_ajaran}', 'TahunAjaranController@update')->name('update');

    Route::get('admin/kelas', 'KelasController@show')->name('show');
    Route::post('admin/kelas/tambah', 'KelasController@create')->name('create');
    Route::get('admin/kelas/hapus/{id_kelas}', 'KelasController@delete')->name('delete');
    Route::put('admin/kelas/edit/{id_kelas}', 'KelasController@update')->name('update');

    Route::get('admin/guru', 'GuruController@show')->name('show');
    Route::get('admin/guru/detail/{nip}', 'GuruController@showdetail')->name('showdetail');
    Route::get('admin/guru/tambah', 'GuruController@createshow')->name('createshow');
    Route::get('admin/guru/hapus/{nip}', 'GuruController@delete')->name('delete');
    Route::post('admin/guru/tambahaksi', 'GuruController@create')->name('create');
    Route::get('admin/guru/edit/{nip}', 'GuruController@updateshow')->name('updateshow');
    Route::put('admin/guru/editaksi/{nip}', 'GuruController@update')->name('update');

    Route::get('admin/user', 'AkunController@show')->name('show');
    Route::post('admin/user/tambah', 'AkunController@create')->name('create');
    Route::put('admin/user/edit/{id_admin}', 'AkunController@updateadmin')->name('updateadmin');
    Route::put('admin/user/edit/akun/{nip}', 'AkunController@updateuser')->name('updateuser');
    Route::get('admin/user/hapus/{id_admin}', 'AkunController@delete')->name('delete');

    Route::get('admin/laporan', 'LaporanController@showadmin')->name('showadmin');
    Route::get('admin/laporan/show/{id_agenda}', 'LaporanController@showagendaadmin')->name('showagendaadmin');
    Route::get('admin/laporan/cetak_pdf', 'LaporanController@cetak_pdf')->name('cetak_pdf');
});

Route::group(['middleware' => ['auth', 'CheckRole:user']], function() {
    Route::get('user/home', 'UserController@index');
    Route::get('user/home', 'DashboardController@showuser')->name('showuser');
    Route::get('DashboardController@infouser')->name('infouser');

    Route::get('user/profil', 'GuruController@profil')->name('profil');
    Route::get('user/profil/edit/{nip}', 'GuruController@profileditshow')->name('profileditshow');
    Route::put('user/profil/editaksi/{nip}', 'GuruController@profiledit')->name('profiledit');

    Route::get('user/jadwal', 'JadwalController@showuser')->name('showuser');
    Route::post('user/jadwal/tambah', 'JadwalController@createuser')->name('createuser');
    Route::put('user/jadwal/edit/{id_jadwal}', 'JadwalController@updateuser')->name('update');
    Route::get('user/jadwal/hapus/{id_jadwal}', 'JadwalController@deleteuser')->name('deleteuser');

    Route::get('user/agenda', 'AgendaController@showuser')->name('showuser');
    Route::get('user/agenda/show/{id_jadwal}', 'AgendaController@agendashowuser')->name('agendashowuser');
    Route::get('user/agenda/tambah/{id_jadwal}', 'AgendaController@createshowuser')->name('createshowuser');
    Route::post('user/agenda/tambahaksi', 'AgendaController@createuser')->name('createuser');
    Route::get('user/agenda/edit/{id_agenda}', 'AgendaController@updateshowuser')->name('updateshowuser');
    Route::put('user/agenda/editaksi/{id_agenda}', 'AgendaController@updateuser')->name('updateuser');
    Route::get('user/agenda/hapus/{id_agenda}', 'AgendaController@delete')->name('delete');

    Route::get('user/laporan', 'LaporanController@show')->name('show');
    Route::get('user/laporan/cari','LaporanController@cari')->name('tanggalcari');
    Route::get('user/laporan/show/{id_agenda}', 'LaporanController@showagenda')->name('showagenda');
    Route::get('user/laporan/tambah/mengajar/{id_agenda}', 'LaporanController@showtambahmengajar')->name('showtambahmengajar');
    Route::post('user/laporan/mengajar/tambahaksi', 'LaporanController@createmengajar')->name('createmengajar');
    Route::get('user/laporan/tambah/tidakmengajar/{id_agenda}', 'LaporanController@showtambahtidak')->name('showtambahtidak');
    Route::post('user/laporan/mengajar/tambahaksi', 'LaporanController@createmengajar')->name('createmengajar');
    Route::post('user/laporan/tidakmengajar/tambahaksi', 'LaporanController@createtidakmengajar')->name('createtidakmengajar');
    Route::get('user/laporan/hapus/{id_laporan}', 'LaporanController@delete')->name('delete');
    Route::get('user/laporan/edit/{id_laporan}', 'LaporanController@updateshow')->name('updateshow');
    Route::put('user/laporan/editaksi/{id_laporan}', 'LaporanController@update')->name('update');
    Route::get('user/laporan/cetak_pdf', 'LaporanController@cetak_pdfuser')->name('cetak_pdfuser');
});