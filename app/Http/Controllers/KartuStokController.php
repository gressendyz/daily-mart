<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    public function index()
    {
        $mutasiStok = DB::select(
            'SELECT ks.created_at, b.nama AS nama_barang,
                    ks.jenis_transaksi, ks.idtransaksi,
                    ks.masuk, ks.keluar, ks.stock
             FROM kartu_stok AS ks
             LEFT JOIN barang AS b ON b.idbarang = ks.idbarang
             ORDER BY ks.idkartu_stok DESC'
        );

        return view('kartu-stok.index', compact('mutasiStok'));
    }
}
