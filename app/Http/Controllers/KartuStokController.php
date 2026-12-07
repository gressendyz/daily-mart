<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'barang' => ['nullable', 'integer', 'min:1'],
            'mutasi' => ['nullable', 'in:M,K,R'],
        ]);

        $idBarang = $filter['barang'] ?? null;
        $jenisMutasi = $filter['mutasi'] ?? null;

        $daftarBarang = DB::select(
            'SELECT idbarang, nama FROM barang ORDER BY nama, idbarang'
        );

        $mutasiStok = DB::select(
            'SELECT ks.created_at, b.nama AS nama_barang,
                    ks.jenis_transaksi, ks.idtransaksi,
                    ks.masuk, ks.keluar, ks.stock
             FROM kartu_stok AS ks
             LEFT JOIN barang AS b ON b.idbarang = ks.idbarang
             WHERE (? IS NULL OR ks.idbarang = ?)
               AND (? IS NULL OR ks.jenis_transaksi = ?)
             ORDER BY ks.idkartu_stok DESC',
            [$idBarang, $idBarang, $jenisMutasi, $jenisMutasi]
        );

        return view('kartu-stok.index', compact(
            'mutasiStok', 'daftarBarang', 'idBarang', 'jenisMutasi'
        ));
    }
}
