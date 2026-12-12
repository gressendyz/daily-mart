<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PengadaanController extends Controller
{

    public function index()
    {
        $daftarPengadaan = DB::select(
            'SELECT
                `No` AS idpengadaan,
                `Tanggal Pengadaan` AS tanggal_pengadaan,
                `Nama Vendor` AS nama_vendor,
                `Subtotal` AS subtotal_nilai,
                `PPN` AS ppn,
                `Total` AS total_nilai
             FROM v_pengadaan
             ORDER BY `No` DESC'
        );

        return view('pengadaan.index', compact('daftarPengadaan'));
    }

    public function create(Request $request)
    {
        $idVendor = $request->integer('idvendor');

        $vendors = DB::select(
            "SELECT idvendor, nama_vendor
             FROM vendor
             WHERE status = '1'
             ORDER BY nama_vendor, idvendor"
        );

        $vendorDipilihAktif = $idVendor > 0 && DB::selectOne(
            "SELECT idvendor FROM vendor WHERE idvendor = ? AND status = '1'",
            [$idVendor]
        ) !== null;

        $barangs = $vendorDipilihAktif ? DB::select(
            'SELECT b.idbarang, b.nama, b.harga, s.nama_satuan
             FROM barang AS b
             JOIN satuan AS s ON s.idsatuan = b.idsatuan
             WHERE b.status = 1
             ORDER BY b.nama, b.idbarang'
        ) : [];

        return view('pengadaan.create', compact('vendors', 'barangs', 'idVendor'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'idvendor' => ['required', 'integer', 'min:1'],
            'barang' => ['required', 'array', 'min:1'],
            'barang.*.idbarang' => ['required', 'integer', 'min:1', 'distinct'],
            'barang.*.jumlah' => ['required', 'integer', 'min:1', 'max:2147483647'],
        ], [
            'barang.*.idbarang.required' => 'Pilih barang di setiap baris.',
            'barang.*.idbarang.distinct' => 'Barang yang sama cukup dipilih sekali. Sesuaikan jumlahnya.',
            'barang.*.jumlah.min' => 'Jumlah setiap barang harus minimal 1.',
        ]);

        $idUser = (int) $request->session()->get('daily_mart_user.iduser');

        $idPengadaan = DB::transaction(function () use ($data, $idUser) {
            $user = DB::selectOne(
                'SELECT iduser FROM `user` WHERE iduser = ? FOR UPDATE',
                [$idUser]
            );

            if ($user === null) {
                throw ValidationException::withMessages([
                    'pengadaan' => 'User pengadaan tidak ditemukan.',
                ]);
            }

            $vendor = DB::selectOne(
                "SELECT idvendor FROM vendor
                WHERE idvendor = ? AND status = '1'
                FOR UPDATE",
                [$data['idvendor']]
            );

            if ($vendor === null) {
                throw ValidationException::withMessages([
                    'idvendor' => 'Vendor tidak ditemukan atau tidak aktif.',
                ]);
            }

            foreach ($data['barang'] as $index => $baris) {
                $barang = DB::selectOne(
                    'SELECT harga
                    FROM barang
                    WHERE idbarang = ?
                    AND status = 1
                    LIMIT 1 FOR UPDATE',
                    [$baris['idbarang']]
                );

                if ($barang === null || (int) $barang->harga <= 0) {
                    throw ValidationException::withMessages([
                        "barang.{$index}.idbarang" =>
                            'Barang tidak ditemukan, tidak aktif, atau harga belum valid.',
                    ]);
                }

                if ((int) $barang->harga > intdiv(2147483647, (int) $baris['jumlah'])) {
                    throw ValidationException::withMessages([
                        "barang.{$index}.jumlah" => 'Jumlah terlalu besar untuk harga barang ini.',
                    ]);
                }
            }

            $header = DB::selectOne(
                'CALL sp_buat_pengadaan(?, ?)',
                [$idUser, $data['idvendor']]
            );

            $idPengadaan = $header->id_pengadaan;

            foreach ($data['barang'] as $baris) {
                DB::insert(
                    'INSERT INTO detail_pengadaan (idpengadaan, idbarang, jumlah)
                    VALUES (?, ?, ?)',
                    [$idPengadaan, $baris['idbarang'], $baris['jumlah']]
                );
            }

            return $idPengadaan;
        }, 3);

        return redirect()
            ->route('pengadaan.index')
            ->with('berhasil', "Pengadaan #{$idPengadaan} berhasil disimpan.");
    }

    public function show(int|string $id)
    {
        $pengadaan = DB::selectOne(
            'SELECT
                `No` AS idpengadaan,
                `Tanggal Pengadaan` AS tanggal_pengadaan,
                `Nama Vendor` AS nama_vendor,
                `Subtotal` AS subtotal_nilai,
                `PPN` AS ppn,
                `Total` AS total_nilai
             FROM v_pengadaan
             WHERE `No` = ?',
            [$id]
        );

        abort_if($pengadaan === null, 404);

        $detail = DB::select(
            'SELECT
                d.iddetail_pengadaan,
                b.nama AS nama_barang,
                d.harga_satuan,
                d.jumlah,
                d.sub_total,
                EXISTS (
                    SELECT 1
                    FROM penerimaan AS p
                    JOIN detail_penerimaan AS dp ON dp.idpenerimaan = p.idpenerimaan
                    WHERE p.idpengadaan = d.idpengadaan
                    AND dp.barang_idbarang = d.idbarang
                ) AS sudah_diterima
            FROM detail_pengadaan AS d
            JOIN barang AS b ON b.idbarang = d.idbarang
            WHERE d.idpengadaan = ?
            ORDER BY d.iddetail_pengadaan DESC',
            [$id]
        );

        return view('pengadaan.show', compact('pengadaan', 'detail'));
    }

    public function updateDetail(Request $request, int|string $id, int|string $detail)
    {
        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:2147483647'],
        ]);

        $diubah = DB::transaction(function () use ($id, $detail, $data) {
            $barang = $this->kunciDetailPengadaan($id, $detail);
            $this->pastikanBelumDiterima($id, $barang->idbarang, 'jumlah');

            if ((int) $barang->harga_satuan > intdiv(2147483647, (int) $data['jumlah'])) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Jumlah terlalu besar untuk harga barang ini.',
                ]);
            }

            return DB::update(
                'UPDATE detail_pengadaan
                SET jumlah = ?
                WHERE idpengadaan = ? AND iddetail_pengadaan = ?
                AND NOT (jumlah <=> ?)',
                [$data['jumlah'], $id, $detail, $data['jumlah']]
            );
        }, 3);

        return redirect()
            ->route('pengadaan.show', $id)
            ->with('berhasil', $diubah > 0
                ? 'Jumlah barang berhasil diubah.'
                : 'Jumlah barang masih sama.');
    }

    public function destroyDetail(int|string $id, int|string $detail)
    {
        return DB::transaction(function () use ($id, $detail) {
            $barang = $this->kunciDetailPengadaan($id, $detail);
            $this->pastikanBelumDiterima($id, $barang->idbarang, 'hapus');

            DB::delete(
                'DELETE FROM detail_pengadaan
                WHERE idpengadaan = ? AND iddetail_pengadaan = ?',
                [$id, $detail]
            );

            $sisaBarang = DB::selectOne(
                'SELECT iddetail_pengadaan
                FROM detail_pengadaan
                WHERE idpengadaan = ?
                LIMIT 1 FOR UPDATE',
                [$id]
            );

            if ($sisaBarang !== null) {
                return redirect()
                    ->route('pengadaan.show', $id)
                    ->with('berhasil', 'Barang berhasil dihapus dari pengadaan.');
            }

            $penerimaan = DB::selectOne(
                'SELECT idpenerimaan
                FROM penerimaan
                WHERE idpengadaan = ?
                LIMIT 1 FOR UPDATE',
                [$id]
            );

            if ($penerimaan !== null) {
                throw ValidationException::withMessages([
                    'hapus' => 'Barang terakhir tidak bisa dihapus karena pengadaan ini masih dirujuk penerimaan.',
                ]);
            }

            DB::delete('DELETE FROM pengadaan WHERE idpengadaan = ?', [$id]);

            return redirect()
                ->route('pengadaan.index')
                ->with('berhasil', "Barang terakhir dan pengadaan #{$id} berhasil dihapus.");
        }, 3);
    }

    private function kunciDetailPengadaan(int|string $id, int|string $detail): object
    {
        $pengadaan = DB::selectOne(
            'SELECT idpengadaan FROM pengadaan WHERE idpengadaan = ? FOR UPDATE',
            [$id]
        );

        abort_if($pengadaan === null, 404);

        $barang = DB::selectOne(
            'SELECT idbarang, harga_satuan
            FROM detail_pengadaan
            WHERE idpengadaan = ? AND iddetail_pengadaan = ?
            FOR UPDATE',
            [$id, $detail]
        );

        abort_if($barang === null, 404);

        return $barang;
    }

    private function pastikanBelumDiterima(
        int|string $idPengadaan,
        int|string $idBarang,
        string $kolomError
    ): void {
        $penerimaan = DB::selectOne(
            'SELECT dp.iddetail_penerimaan
            FROM penerimaan AS p
            JOIN detail_penerimaan AS dp ON dp.idpenerimaan = p.idpenerimaan
            WHERE p.idpengadaan = ? AND dp.barang_idbarang = ?
            LIMIT 1 FOR UPDATE',
            [$idPengadaan, $idBarang]
        );

        if ($penerimaan !== null) {
            throw ValidationException::withMessages([
                $kolomError => 'Barang ini sudah diterima. Jumlahnya tidak bisa diubah dan barisnya tidak bisa dihapus.',
            ]);
        }
    }
}
