<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReturController extends Controller
{
    private const ID_USER_SEMENTARA = 2;

    public function index()
    {
        $daftarPenerimaan = DB::select(
            'SELECT p.idpenerimaan, p.created_at,
                    vp.`Nama Vendor` AS nama_vendor
            FROM penerimaan AS p
            LEFT JOIN v_pengadaan AS vp ON vp.`No` = p.idpengadaan
            WHERE EXISTS (
                SELECT 1
                FROM detail_penerimaan AS dp
                WHERE dp.idpenerimaan = p.idpenerimaan
            )
            ORDER BY p.idpenerimaan DESC'
        );

        $daftarRetur = DB::select(
            'SELECT r.*, vp.`Nama Vendor` AS nama_vendor
            FROM retur AS r
            LEFT JOIN penerimaan AS p ON p.idpenerimaan = r.idpenerimaan
            LEFT JOIN v_pengadaan AS vp ON vp.`No` = p.idpengadaan
            ORDER BY r.idretur DESC'
        );

        return view('retur.index', compact('daftarPenerimaan', 'daftarRetur'));
    }

    public function pilihPenerimaan(Request $request)
    {
        $data = $request->validate([
            'idpenerimaan' => ['required', 'integer', 'min:1'],
        ]);

        return redirect()->route('retur.create', [
            'id' => $data['idpenerimaan'],
        ]);
    }

    public function create(string $id)
    {
        $penerimaan = DB::selectOne(
            'SELECT idpenerimaan FROM penerimaan WHERE idpenerimaan = ?',
            [$id]
        );

        abort_if($penerimaan === null, 404);

        $daftarBarang = DB::select(
            'SELECT d.iddetail_penerimaan, b.nama,
                    GREATEST(0, LEAST(
                        COALESCE(d.jumlah_terima, 0) - COALESCE((
                            SELECT SUM(dr.jumlah)
                            FROM detail_retur AS dr
                            WHERE dr.iddetail_penerimaan = d.iddetail_penerimaan
                        ), 0),
                        COALESCE((
                            SELECT ks.stock
                            FROM kartu_stok AS ks
                            WHERE ks.idbarang = b.idbarang
                            ORDER BY ks.idkartu_stok DESC
                            LIMIT 1
                        ), 0)
                    )) AS batas_retur
             FROM detail_penerimaan AS d
             JOIN barang AS b ON b.idbarang = d.barang_idbarang
             WHERE d.idpenerimaan = ?
             HAVING batas_retur > 0
             ORDER BY b.nama, d.iddetail_penerimaan',
            [$id]
        );

        return view('retur.create', compact('penerimaan', 'daftarBarang'));
    }

    public function store(Request $request, string $id)
    {
        $data = $request->validate([
            'iddetail_penerimaan' => ['required', 'integer', 'min:1'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'alasan' => ['required', 'string', 'max:200'],
        ]);

        $idUser = (int) $request->session()->get('daily_mart_user.iduser');

        $idRetur = DB::transaction(function () use ($data, $id, $idUser) {
            $user = DB::selectOne(
                'SELECT iduser FROM `user` WHERE iduser = ? FOR UPDATE',
                [$idUser]
            );

            if ($user === null) {
                throw ValidationException::withMessages([
                    'retur' => 'User retur tidak ditemukan.',
                ]);
            }

            $detail = DB::selectOne(
                'SELECT barang_idbarang, jumlah_terima
                 FROM detail_penerimaan
                 WHERE iddetail_penerimaan = ? AND idpenerimaan = ?
                 FOR UPDATE',
                [$data['iddetail_penerimaan'], $id]
            );

            if ($detail === null || $detail->barang_idbarang === null) {
                throw ValidationException::withMessages([
                    'iddetail_penerimaan' => 'Barang tidak ditemukan pada penerimaan ini.',
                ]);
            }

            $barang = DB::selectOne(
                'SELECT idbarang FROM barang WHERE idbarang = ? FOR UPDATE',
                [$detail->barang_idbarang]
            );

            if ($barang === null) {
                throw ValidationException::withMessages([
                    'iddetail_penerimaan' => 'Data barang sudah tidak tersedia.',
                ]);
            }

            $riwayat = DB::selectOne(
                'SELECT COALESCE(SUM(jumlah), 0) AS jumlah_retur
                 FROM detail_retur
                 WHERE iddetail_penerimaan = ?
                 FOR UPDATE',
                [$data['iddetail_penerimaan']]
            );

            $sisa = max(0, (int) $detail->jumlah_terima - (int) $riwayat->jumlah_retur);

            if ((int) $data['jumlah'] > $sisa) {
                throw ValidationException::withMessages([
                    'jumlah' => "Jumlah retur melebihi sisa penerimaan ({$sisa} unit).",
                ]);
            }

            $saldo = DB::selectOne(
                'SELECT stock
                 FROM kartu_stok
                 WHERE idbarang = ?
                 ORDER BY idkartu_stok DESC
                 LIMIT 1 FOR UPDATE',
                [$barang->idbarang]
            );

            $stok = (int) ($saldo->stock ?? 0);

            if ((int) $data['jumlah'] > $stok) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok tidak cukup untuk retur. Tersedia {$stok} unit.",
                ]);
            }

            $retur = DB::selectOne(
                'CALL sp_buat_retur(?, ?, ?, ?, ?)',
                [
                    $idUser,
                    $id,
                    $data['iddetail_penerimaan'],
                    $data['jumlah'],
                    $data['alasan'],
                ]
            );

            return $retur->id_retur;
        }, 3);

        return redirect()
            ->route('retur.show', $idRetur)
             ->with('berhasil', 'Retur berhasil dikonfirmasi.');
    }

    public function show(string $id)
    {
        $retur = DB::selectOne(
            'SELECT r.*, vp.`Nama Vendor` AS nama_vendor
            FROM retur AS r
            LEFT JOIN penerimaan AS p ON p.idpenerimaan = r.idpenerimaan
            LEFT JOIN v_pengadaan AS vp ON vp.`No` = p.idpengadaan
            WHERE r.idretur = ?',
            [$id]
        );

        abort_if($retur === null, 404);

        $detail = DB::select(
            'SELECT d.*, b.nama AS nama_barang
            FROM detail_retur AS d
            LEFT JOIN detail_penerimaan AS dp
                ON dp.iddetail_penerimaan = d.iddetail_penerimaan
            LEFT JOIN barang AS b ON b.idbarang = dp.barang_idbarang
            WHERE d.idretur = ?
            ORDER BY d.iddetail_retur',
            [$id]
        );

        return view('retur.show', compact('retur', 'detail'));
    }
}
