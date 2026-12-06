<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index()
    {
        $daftarPenjualan = DB::select(
            'SELECT
                `No` AS idpenjualan,
                `Tanggal Penjualan` AS tanggal_penjualan,
                `Nama User` AS nama_user,
                `Margin` AS margin,
                `Subtotal` AS subtotal_nilai,
                `PPN` AS ppn,
                `Total` AS total_nilai
             FROM v_penjualan
             ORDER BY `No` DESC'
        );

        return view('penjualan.index', compact('daftarPenjualan'));
        }

        public function create()
        {
            $marginAktif = DB::select(
                'SELECT persen
                FROM margin_penjualan
                WHERE status = 1
                ORDER BY idmargin_penjualan
                LIMIT 2'
            );

            $marginValid = count($marginAktif) === 1
                && $marginAktif[0]->persen !== null
                && (float) $marginAktif[0]->persen >= 0;

            $daftarBarang = $marginValid ? DB::select(
                'SELECT b.idbarang, b.nama,
                        fn_harga_jual(b.harga, ?) AS harga_jual,
                        COALESCE((
                            SELECT ks.stock
                            FROM kartu_stok AS ks
                            WHERE ks.idbarang = b.idbarang
                            ORDER BY ks.idkartu_stok DESC
                            LIMIT 1
                        ), 0) AS stok
                FROM barang AS b
                WHERE b.status = 1 AND b.harga > 0
                HAVING stok > 0
                ORDER BY b.nama, b.idbarang',
                [$marginAktif[0]->persen]
            ) : [];

            return view('penjualan.create', compact('daftarBarang', 'marginValid'));
        }

        public function store(Request $request)
        {
            $data = $request->validate([
                'barang' => ['required', 'array', 'min:1'],
                'barang.*.idbarang' => ['required', 'integer', 'min:1', 'distinct'],
                'barang.*.jumlah' => ['nullable', 'integer', 'min:0', 'max:2147483647'],
            ]);

            $barangDijual = array_filter(
                $data['barang'],
                fn (array $baris) => (int) ($baris['jumlah'] ?? 0) > 0
            );

            if ($barangDijual === []) {
                throw ValidationException::withMessages([
                    'barang' => 'Isi jumlah penjualan untuk minimal satu barang.',
                ]);
            }

            // Urutan penguncian barang konsisten saat ada transaksi bersamaan.
            usort(
                $barangDijual,
                fn (array $a, array $b) => (int) $a['idbarang'] <=> (int) $b['idbarang']
            );

            $idUser = (int) $request->session()->get('daily_mart_user.iduser');

            $idPenjualan = DB::transaction(function () use ($idUser, $barangDijual) {
                $user = DB::selectOne(
                    'SELECT iduser FROM `user` WHERE iduser = ? FOR UPDATE',
                    [$idUser]
                );

                if ($user === null) {
                    throw ValidationException::withMessages([
                        'penjualan' => 'User penjualan tidak ditemukan.',
                    ]);
                }

                $marginAktif = DB::select(
                    'SELECT idmargin_penjualan, persen
                    FROM margin_penjualan
                    WHERE status = 1
                    ORDER BY idmargin_penjualan
                    FOR UPDATE'
                );

                if (count($marginAktif) !== 1) {
                    throw ValidationException::withMessages([
                        'penjualan' => 'Harus ada tepat satu margin penjualan aktif.',
                    ]);
                }

                if ($marginAktif[0]->persen === null || $marginAktif[0]->persen < 0) {
                    throw ValidationException::withMessages([
                        'penjualan' => 'Persentase margin aktif belum valid.',
                    ]);
                }

                foreach ($barangDijual as $baris) {
                    $barang = DB::selectOne(
                        'SELECT idbarang, nama, harga, status
                        FROM barang
                        WHERE idbarang = ?
                        FOR UPDATE',
                        [$baris['idbarang']]
                    );

                    if ($barang === null || (int) $barang->status !== 1) {
                        throw ValidationException::withMessages([
                            'barang' => 'Barang yang dipilih tidak ditemukan atau tidak aktif.',
                        ]);
                    }

                    if ((int) $barang->harga <= 0) {
                        throw ValidationException::withMessages([
                            'barang' => "Harga master {$barang->nama} belum valid.",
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

                    if ((int) $baris['jumlah'] > $stok) {
                        throw ValidationException::withMessages([
                            'barang' => "Stok {$barang->nama} tidak mencukupi. Tersedia {$stok}.",
                        ]);
                    }
                }

                $header = DB::selectOne(
                    'CALL sp_buat_penjualan(?)',
                    [$idUser]);

                $idPenjualan = $header->id_penjualan;

                foreach ($barangDijual as $baris) {
                    DB::insert(
                        'INSERT INTO detail_penjualan
                            (penjualan_idpenjualan, idbarang, jumlah)
                        VALUES (?, ?, ?)',
                        [$idPenjualan, $baris['idbarang'], $baris['jumlah']]
                    );
                }

                return $idPenjualan;
            }, 3);

            return redirect()
                ->route('penjualan.index')
                ->with('berhasil', "Penjualan #{$idPenjualan} berhasil disimpan.");
        }

        public function show(string $id)
        {
            $penjualan = DB::selectOne(
                'SELECT `No` AS idpenjualan,
                        `Tanggal Penjualan` AS tanggal_penjualan,
                        `Nama User` AS nama_user,
                        `Subtotal` AS subtotal_nilai,
                        `PPN` AS ppn,
                        `Total` AS total_nilai
                FROM v_penjualan
                WHERE `No` = ?',
                [$id]
            );

            abort_if($penjualan === null, 404);

            $detail = DB::select(
                'SELECT b.nama AS nama_barang, d.jumlah, d.harga_satuan, d.subtotal
                FROM detail_penjualan AS d
                LEFT JOIN barang AS b ON b.idbarang = d.idbarang
                WHERE d.penjualan_idpenjualan = ?
                ORDER BY d.iddetail_penjualan',
                [$id]
            );

            return view('penjualan.show', compact('penjualan', 'detail'));
        }

}
