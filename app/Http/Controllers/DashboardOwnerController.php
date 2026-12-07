<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardOwnerController extends Controller
{
    private const BATAS_STOK_RENDAH = 5;

    public function index()
    {
        $ringkasan = DB::selectOne(
            'SELECT COUNT(*) AS transaksi, COALESCE(SUM(total_nilai), 0) AS penjualan
             FROM penjualan
             WHERE created_at >= CURRENT_DATE()
               AND created_at < CURRENT_DATE() + INTERVAL 1 DAY'
        );

        $penjualanTerbaru = DB::select('SELECT * FROM v_penjualan ORDER BY `No` DESC LIMIT 5');

        $stokRendah = DB::select(
            'SELECT b.nama, COALESCE(ks.stock, 0) AS saldo
             FROM barang AS b
             LEFT JOIN kartu_stok AS ks ON ks.idkartu_stok = (
                 SELECT k.idkartu_stok FROM kartu_stok AS k
                 WHERE k.idbarang = b.idbarang
                 ORDER BY k.idkartu_stok DESC LIMIT 1
             )
             WHERE b.status = 1 AND COALESCE(ks.stock, 0) <= ?
             ORDER BY saldo, b.nama, b.idbarang',
            [self::BATAS_STOK_RENDAH]
        );

        return view('dashboard.owner', [
            'ringkasan' => $ringkasan,
            'penjualanTerbaru' => $penjualanTerbaru,
            'stokRendah' => $stokRendah,
            'batasStokRendah' => self::BATAS_STOK_RENDAH,
        ]);
    }
}
