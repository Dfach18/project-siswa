<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">
<h1>Data Siswa</h1>

<a href="/siswa/create" class="button">+ Tambah Data</a>

<table>
<tr>
<th>Nama</th>
<th>Umur</th>
<th>Nilai</th>
<th>Aksi</th>
</tr>

@foreach($data as $s)
<tr>
<td>{{ $s->nama }}</td>
<td>{{ $s->umur }}</td>
<td>{{ $s->nilai }}</td>
<td>
<a href="/siswa/{{ $s->id }}/edit" class="button">Edit</a>

<form action="/siswa/{{ $s->id }}" method="POST" style="display:inline">
@csrf
@method('DELETE')
<button class="delete">Hapus</button>
</form>
</td>
</tr>
@endforeach
</table>
</div>

</body>
</html>