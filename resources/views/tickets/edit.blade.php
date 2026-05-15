<!DOCTYPE html>
<html>
<head>
    <title>Edit Tiket</title>
</head>
<body>

<h1>Edit Data Tiket</h1>

<form action="/tickets/update/{{ $ticket->id }}" method="POST">

    @csrf
    @method('PUT')

    <p>
        Nama Pemesan
        <input type="text" name="nama_pemesan" value="{{ $ticket->nama_pemesan }}">
    </p>

    <p>
        Tujuan
        <input type="text" name="tujuan" value="{{ $ticket->tujuan }}">
    </p>

    <p>
        Jumlah Tiket
        <input type="number" name="jumlah_tiket" value="{{ $ticket->jumlah_tiket }}">
    </p>

    <p>
        Harga
        <input type="number" name="harga" value="{{ $ticket->harga }}">
    </p>

    <button type="submit">
        Update
    </button>

</form>

</body>
</html>