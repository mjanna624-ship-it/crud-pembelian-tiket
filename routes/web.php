<?php

use Illuminate\Support\Facades\Route;
use App\Models\Ticket;
use Illuminate\Http\Request;

Route::get('/tickets', function () {

    $tickets = Ticket::all();

    return view('tickets.index', compact('tickets'));
});
Route::get('/tickets/create', function () {
    return view('tickets.create');
});
Route::get('/tickets/edit/{id}', function ($id) {

    $ticket = Ticket::find($id);

    return view('tickets.edit', compact('ticket'));

});
Route::post('/tickets/store', function (Request $request) {

    Ticket::create([
        'nama_pemesan' => $request->nama_pemesan,
        'tujuan' => $request->tujuan,
        'jumlah_tiket' => $request->jumlah_tiket,
        'harga' => $request->harga,
    ]);

    return redirect('/tickets');

});
Route::delete('/tickets/delete/{id}', function ($id) {

    Ticket::find($id)->delete();

    return redirect('/tickets');

});
Route::put('/tickets/update/{id}', function (Request $request, $id) {

    $ticket = Ticket::find($id);

    $ticket->update([
        'nama_pemesan' => $request->nama_pemesan,
        'tujuan' => $request->tujuan,
        'jumlah_tiket' => $request->jumlah_tiket,
        'harga' => $request->harga,
    ]);

    return redirect('/tickets');

});