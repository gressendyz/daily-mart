<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    public function index()
    {
        $daftarVendor = DB::select(
            "SELECT
                `No` AS idvendor,
                `Vendor` AS nama_vendor,
                `Badan Hukum` AS badan_hukum,
                CASE `Status` COLLATE utf8mb4_unicode_ci
                    WHEN 'Aktif' THEN '1'
                    WHEN 'Tidak Aktif' THEN '0'
                    ELSE NULL
                END AS status
            FROM v_vendor
            ORDER BY `No`"
        );

        return view('vendor.index', compact('daftarVendor'));
    }

    public function create()
    {
        return view('vendor.form', ['vendor' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validasiVendor($request);

        DB::insert(
            'INSERT INTO vendor (nama_vendor, badan_hukum, status)
             VALUES (?, ?, ?)',
            [$data['nama_vendor'], $data['badan_hukum'], $data['status']]
        );

        return redirect()
            ->route('vendor.index')
            ->with('berhasil', 'Vendor berhasil ditambahkan.');
    }

    public function edit(int|string $id)
    {
        return view('vendor.form', ['vendor' => $this->cariVendor($id)]);
    }

    public function update(Request $request, int|string $id)
    {
        $this->cariVendor($id);
        $data = $this->validasiVendor($request);

        DB::update(
            'UPDATE vendor
             SET nama_vendor = ?, badan_hukum = ?, status = ?
             WHERE idvendor = ?',
            [$data['nama_vendor'], $data['badan_hukum'], $data['status'], $id]
        );

        return redirect()
            ->route('vendor.index')
            ->with('berhasil', 'Vendor berhasil diperbarui.');
    }

    public function destroy(int|string $id)
    {
        try {
            $terhapus = DB::transaction(function () use ($id) {
                $vendor = DB::selectOne(
                    'SELECT idvendor FROM vendor WHERE idvendor = ? FOR UPDATE',
                    [$id]
                );

                abort_if($vendor === null, 404);

                $katalog = DB::selectOne(
                    'SELECT idbarang
                     FROM vendor_barang
                     WHERE idvendor = ?
                     LIMIT 1 FOR UPDATE',
                    [$id]
                );

                if ($katalog !== null) {
                    return false;
                }

                $pengadaan = DB::selectOne(
                    'SELECT idpengadaan
                     FROM pengadaan
                     WHERE vendor_idvendor = ?
                     LIMIT 1 FOR UPDATE',
                    [$id]
                );

                if ($pengadaan !== null) {
                    return false;
                }

                return DB::delete(
                    'DELETE FROM vendor WHERE idvendor = ?',
                    [$id]
                ) === 1;
            });
        } catch (QueryException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 1451) {
                throw $e;
            }

            $terhapus = false;
        }

        if (!$terhapus) {
            return redirect()
                ->route('vendor.index')
                ->withErrors([
                    'hapus' => 'Vendor masih punya katalog barang, riwayat pengadaan, atau data terkait. Kamu bisa menonaktifkannya lewat Edit.',
                ]);
        }

        return redirect()
            ->route('vendor.index')
            ->with('berhasil', 'Vendor berhasil dihapus.');
    }

    private function cariVendor(int|string $id): object
    {
        $vendor = DB::selectOne(
            'SELECT idvendor, nama_vendor, badan_hukum, status
             FROM vendor
             WHERE idvendor = ?',
            [$id]
        );

        abort_if($vendor === null, 404);

        return $vendor;
    }

    private function validasiVendor(Request $request): array
    {
        return $request->validate([
            'nama_vendor' => ['required', 'string', 'max:100'],
            'badan_hukum' => ['required', 'in:1,2'],
            'status' => ['required', 'in:0,1'],
        ]);
    }
}
