<!DOCTYPE html>
<html>
<head>
<title>Edit Siswa</title>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">
<h1>Edit Data</h1>

<form method="POST" action="/siswa/{{ $siswa->id }}">
@csrf
@method('PUT')
<input name="nama" value="{{ $siswa->nama }}">
<input name="umur" value="{{ $siswa->umur }}">
<input name="nilai" value="{{ $siswa->nilai }}">
<button>Update</button>
</form>

</div>
</body>
</html>