<!DOCTYPE html>
<html>
<head>
    <title>Data Tiket</title>
</head>
<body>

<h1>Data Pembelian Tiket</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama Pemesan</th>
        <th>Tujuan</th>
        <th>Jumlah Tiket</th>
        <th>Harga</th>
        <th>Aksi</th>
    </tr>

    @foreach($tickets as $ticket)
    <tr>
        <td>{{ $ticket->nama_pemesan }}</td>
        <td>{{ $ticket->tujuan }}</td>
        <td>{{ $ticket->jumlah_tiket }}</td>
        <td>{{ $ticket->harga }}</td>
        <td>

    <a href="/tickets/edit/{{ $ticket->id }}">
        Edit
    </a>

    <form action="/tickets/delete/{{ $ticket->id }}" method="POST">

        @csrf
        @method('DELETE')

        <button type="submit">
            Hapus
        </button>

    </form>

</td>
    </tr>
    @endforeach

</table>

</body>
</html>