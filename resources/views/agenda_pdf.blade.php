<!DOCTYPE html>
<html>
<head>
	<title>Schedular |  Laporan</title>
	<style>
    body {
        font-family: sans-serif;
    }

    a {
        color: #000066;
        text-decoration: none;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 1em 0;
        border: 1px solid #ddd; /* warna border */
    }

    thead {
        background-color: #00C1F0;
        color: white;
    }

    tfoot {
        font-weight: bold;
        text-align: center;
    }

    th,
    td {
        border: 1px solid #ddd; /* warna border */
        padding: 0.8em;
        text-align: left;
    }

    th {
        background-color: #00C1F0;
        color: white;
    }

    img {
        margin: 0.2em;
        vertical-align: middle;
    }
</style>
</head>
<body>
	<h2 style="text-align: center; margin-bottom:20px">Laporan Agenda Mengajar Guru</h2>
	<table class='table table-bordered'>
		<thead>
			<tr>
				<th>No</th>
                <th>Tanggal</th>
				<th>Nama Guru</th>
                <th>Mata Pelajaran</th>
                <th>Kelas</th>
				<th>Materi</th>
				<th>Keterangan</th>
			</tr>
		</thead>
		<tbody>
            @php $i=1 @endphp
			@foreach($agenda as $a)
			<tr>
				<td>{{ $i++ }}</td>
				<td>{{$a->tanggal}}</td>
                <td>{{$a->jadwal->guru->nama_guru}}</td>
                <td>{{$a->jadwal->mapels->mapel}}</td>
                <td>{{$a->jadwal->kelas->nama_kelas}}</td>        
                <td>{{$a->materi}}</td>
                <td>{{$a->keterangan}}</td>
			</tr>
			@endforeach
		</tbody>
	</table>
 
</body>
</html>