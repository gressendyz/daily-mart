<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenerimaanController extends Controller
{

    public function index()
    {
        $daftarPenerimaan = DB::select(
            'SELECT p.idpenerimaan, p.idpengadaan, p.created_at,
                    vp.`Nama Vendor` AS nama_vendor
             FROM penerimaan AS p
             LEFT JOIN v_pengadaan AS vp ON vp.`No` = p.idpengadaan
             ORDER BY p.idpenerimaan DESC'
        );

        return view('penerimaan.index', compact('daftarPenerimaan'));
    }

    public function create(Request $request)
    {
        $idPengadaan = $request->integer('idpengadaan');

        $daftarPengadaan = DB::select(
            'SELECT vp.`No` AS idpengadaan, vp.`Nama Vendor` AS nama_vendor
             FROM v_pengadaan AS vp
             WHERE EXISTS (
                 SELECT 1
                 FROM detail_pengadaan AS d
                 WHERE d.idpengadaan = vp.`No`
                 GROUP BY d.idbarang
                 HAVING SUM(d.jumlah) > (
                     SELECT COALESCE(SUM(dp.jumlah_terima), 0)
                     FROM penerimaan AS p
                     JOIN detail_penerimaan AS dp
                         ON dp.idpenerimaan = p.idpenerimaan
                     WHERE p.idpengadaan = vp.`No`
                       AND dp.barang_idbarang = d.idbarang
                 )
             )
             ORDER BY vp.`No` DESC'
        );

        $detail = $idPengadaan > 0
            ? DB::select(
                'SELECT pesanan.idbarang, b.nama, b.harga AS harga_master, pesanan.jumlah_dipesan,
                        COALESCE(terima.sudah_diterima, 0) AS sudah_diterima,
                        pesanan.jumlah_dipesan
                            - COALESCE(terima.sudah_diterima, 0) AS sisa
                 FROM (
                     SELECT idbarang, SUM(jumlah) AS jumlah_dipesan
                     FROM detail_pengadaan
                     WHERE idpengadaan = ?
                     GROUP BY idbarang
                 ) AS pesanan
                 JOIN barang AS b ON b.idbarang = pesanan.idbarang
                 LEFT JOIN (
                     SELECT dp.barang_idbarang, SUM(dp.jumlah_terima) AS sudah_diterima
                     FROM penerimaan AS p
                     JOIN detail_penerimaan AS dp
                         ON dp.idpenerimaan = p.idpenerimaan
                     WHERE p.idpengadaan = ?
                     GROUP BY dp.barang_idbarang
                 ) AS terima ON terima.barang_idbarang = pesanan.idbarang
                 ORDER BY b.nama, b.idbarang',
                [$idPengadaan, $idPengadaan]
            )
            : [];

        return view('penerimaan.create', compact('daftarPengadaan', 'idPengadaan', 'detail'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'idpengadaan' => ['required', 'integer', 'min:1'],
            'barang' => ['required', 'array', 'min:1'],
            'barang.*.idbarang' => ['required', 'integer', 'min:1', 'distinct'],
            'barang.*.jumlah_terima' => ['nullable', 'integer', 'min:0', 'max:2147483647'],
            'barang.*.harga_satuan_terima' => ['nullable', 'integer', 'min:1', 'max:2147483647'],
        ]);

        $barangDiterima = [];

        foreach ($data['barang'] as $index => $baris) {
            $jumlah = (int) ($baris['jumlah_terima'] ?? 0);

            if ($jumlah === 0) {
                continue;
            }

            $harga = $baris['harga_satuan_terima'] ?? null;

            if ($harga === null) {
                throw ValidationException::withMessages([
                    "barang.{$index}.harga_satuan_terima" => 'Isi harga aktual barang yang diterima.',
                ]);
            }

            if ((int) $harga > intdiv(2147483647, $jumlah)) {
                throw ValidationException::withMessages([
                    "barang.{$index}.harga_satuan_terima" => 'Subtotal barang melebihi kapasitas kolom INT.',
                ]);
            }

            $barangDiterima[] = [$baris['idbarang'], $jumlah, $harga];
        }

        if ($barangDiterima === []) {
            throw ValidationException::withMessages([
                'barang' => 'Isi jumlah diterima untuk minimal satu barang.',
            ]);
        }

        // Urutkan ID barang agar penerimaan paralel mengunci barang dalam urutan yang sama.
        usort($barangDiterima, fn ($a, $b) => (int) $a[0] <=> (int) $b[0]);

        $idUser = (int) $request->session()->get('daily_mart_user.iduser');

        try {
            $idPenerimaan = DB::transaction(function () use ($data, $barangDiterima, $idUser) {
                $pengadaan = DB::selectOne(
                    'SELECT idpengadaan
                    FROM pengadaan
                    WHERE idpengadaan = ?
                    FOR UPDATE',
                    [$data['idpengadaan']]
                );

                if ($pengadaan === null) {
                    throw ValidationException::withMessages([
                        'idpengadaan' => 'Pengadaan tidak ditemukan.',
                    ]);
                }

                $user = DB::selectOne(
                    'SELECT iduser FROM `user` WHERE iduser = ? FOR UPDATE',
                    [$idUser]
                );

                if ($user === null) {
                    throw ValidationException::withMessages([
                        'penerimaan' => 'User penerimaan tidak ditemukan.',
                    ]);
                }

                foreach ($barangDiterima as [$idBarang, $jumlah, $harga]) {
                    $pesanan = DB::selectOne(
                        'SELECT COALESCE(SUM(jumlah), 0) AS jumlah_dipesan
                        FROM detail_pengadaan
                        WHERE idpengadaan = ? AND idbarang = ?
                        FOR UPDATE',
                        [$data['idpengadaan'], $idBarang]
                    );

                    $jumlahDipesan = (int) $pesanan->jumlah_dipesan;

                    if ($jumlahDipesan <= 0) {
                        throw ValidationException::withMessages([
                            'barang' => "Barang #{$idBarang} tidak dipesan pada pengadaan ini.",
                        ]);
                    }

                    $penerimaanBarang = DB::selectOne(
                        'SELECT COALESCE(SUM(d.jumlah_terima), 0) AS sudah_diterima
                        FROM detail_penerimaan AS d
                        JOIN penerimaan AS p ON p.idpenerimaan = d.idpenerimaan
                        WHERE p.idpengadaan = ? AND d.barang_idbarang = ?
                        FOR UPDATE',
                        [$data['idpengadaan'], $idBarang]
                    );

                    $sisa = max(0, $jumlahDipesan - (int) $penerimaanBarang->sudah_diterima);

                    if ($jumlah > $sisa) {
                        throw ValidationException::withMessages([
                            'barang' => "Jumlah terima barang #{$idBarang} melebihi sisa pesanan ({$sisa} unit).",
                        ]);
                    }
                }

                // SP membuat header dan mengembalikan id_penerimaan.
                $header = DB::selectOne(
                    'CALL sp_buat_penerimaan(?, ?)',
                    [$idUser, $data['idpengadaan']]
                );

                foreach ($barangDiterima as [$idBarang, $jumlah, $harga]) {
                    // Hitung sub_total_terima lewat fn_subtotal karena belum ada trigger BEFORE INSERT;
                    // AFTER INSERT tetap mencatat stok masuk dan memperbarui harga master di MySQL.
                    DB::insert(
                        'INSERT INTO detail_penerimaan
                            (idpenerimaan, barang_idbarang, jumlah_terima, harga_satuan_terima, sub_total_terima)
                         VALUES (?, ?, ?, ?, fn_subtotal(?, ?))',
                        [$header->id_penerimaan, $idBarang, $jumlah, $harga, $harga, $jumlah]
                    );
                }

                return $header->id_penerimaan;
            }, 3);
        } catch (QueryException $e) {
            if (($e->errorInfo[0] ?? null) !== '45000') {
                throw $e;
            }

            return redirect()
                ->route('penerimaan.create', ['idpengadaan' => $data['idpengadaan']])
                ->withInput()
                ->withErrors(['penerimaan' => $e->errorInfo[2]]);
        }

        return redirect()
            ->route('penerimaan.index')
            ->with('berhasil', "Penerimaan #{$idPenerimaan} berhasil disimpan.");
    }

    public function show(int|string $id)
{
    $penerimaan = DB::selectOne(
        'SELECT p.idpenerimaan, p.idpengadaan, p.created_at,
                vp.`Nama Vendor` AS nama_vendor
         FROM penerimaan AS p
         LEFT JOIN v_pengadaan AS vp ON vp.`No` = p.idpengadaan
         WHERE p.idpenerimaan = ?',
        [$id]
    );

    abort_if($penerimaan === null, 404);

    $detail = DB::select(
        'SELECT b.nama AS nama_barang,
                d.jumlah_terima,
                d.harga_satuan_terima,
                d.sub_total_terima
         FROM detail_penerimaan AS d
         LEFT JOIN barang AS b ON b.idbarang = d.barang_idbarang
         WHERE d.idpenerimaan = ?
         ORDER BY d.iddetail_penerimaan',
        [$id]
    );

    return view('penerimaan.show', compact('penerimaan', 'detail'));
}
}
