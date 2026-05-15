<!DOCTYPE html>
<html>
<head>
    <title>Tambah Tiket</title>
</head>
<body>

<h1>Tambah Data Tiket</h1>

<form action="/tickets/store" method="POST">

    @csrf

    <p>
        Nama Pemesan
        <input type="text" name="nama_pemesan">
    </p>

    <p>
        Tujuan
        <input type="text" name="tujuan">
    </p>

    <p>
        Jumlah Tiket
        <input type="number" name="jumlah_tiket">
    </p>

    <p>
        Harga
        <input type="number" name="harga">
    </p>

    <button type="submit">
        Simpan
    </button>

</form>

</body>
</html>