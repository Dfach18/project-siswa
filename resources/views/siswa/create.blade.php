<!DOCTYPE html>
<html>
<head>
<title>Tambah Siswa</title>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">
<h1>Tambah Data</h1>

<form method="POST" action="/siswa">
@csrf
<input name="nama" placeholder="Nama">
<input name="umur" placeholder="Umur">
<input name="nilai" placeholder="Nilai">
<button>Simpan</button>
</form>

</div>
</body>
</html>