<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BarangController extends Controller
{
    private const JENIS_BARANG = [
        'S' => 'Sembako',
        'M' => 'Minuman',
        'K' => 'Makanan Kemasan',
        'R' => 'Kebutuhan Rumah Tangga',
        'A' => 'Alat Tulis',
    ];

    public function index()
    {
        $daftarBarang = DB::select(
            'SELECT * FROM v_barang ORDER BY `No` ASC'
        );

        return view('barang.index', compact('daftarBarang'));
    }

    public function create()
    {
        return $this->tampilkanForm(null);
    }

    public function store(Request $request)
    {
        $data = $this->validasiBarang($request, true);

        DB::transaction(function () use ($data) {
            $vendor = DB::selectOne(
                'SELECT idvendor FROM vendor WHERE idvendor = ? FOR UPDATE',
                [$data['idvendor']]
            );

            if ($vendor === null) {
                throw ValidationException::withMessages([
                    'idvendor' => 'Vendor yang dipilih tidak tersedia.',
                ]);
            }

            $katalog = DB::selectOne(
                'SELECT idbarang FROM vendor_barang
                WHERE idvendor = ?
                LIMIT 1 FOR UPDATE',
                [$data['idvendor']]
            );

            $jenisTersedia = DB::selectOne(
                'SELECT jenis FROM v_jenis_vendor
                WHERE idvendor = ? AND jenis = ?
                LIMIT 1',
                [$data['idvendor'], $data['jenis']]
            );

            if ($katalog !== null && $jenisTersedia === null) {
                throw ValidationException::withMessages([
                    'jenis' => 'Jenis barang ini belum tersedia di katalog vendor.',
                ]);
            }

            DB::statement(
                'CALL sp_tambah_barang_vendor(?, ?, ?, ?, ?, ?)',
                [
                    $data['nama'],
                    $data['jenis'],
                    $data['idsatuan'],
                    $data['harga'],
                    $data['status'],
                    $data['idvendor'],
                ]
            );
        }, 3);

        return redirect()
            ->route('barang.index')
            ->with('berhasil', 'Barang berhasil ditambahkan.');
    }

    public function edit(int|string $id)
    {
        $barang = DB::selectOne(
            'SELECT b.idbarang, b.nama, b.jenis, b.idsatuan,
                    b.harga, b.status, vb.idvendor
             FROM barang AS b
             LEFT JOIN vendor_barang AS vb ON vb.idbarang = b.idbarang
             WHERE b.idbarang = ?
             LIMIT 1',
            [$id]
        );

        abort_if($barang === null, 404);

        return $this->tampilkanForm($barang);
    }

    public function update(Request $request, int|string $id)
    {
        $data = $this->validasiBarang($request, false);

        DB::transaction(function () use ($data, $id) {
            $this->kunciBarang($id);

            DB::update(
                'UPDATE barang
                 SET nama = ?, jenis = ?, idsatuan = ?, status = ?
                 WHERE idbarang = ?',
                [
                    $data['nama'],
                    $data['jenis'],
                    $data['idsatuan'],
                    $data['status'],
                    $id,
                ]
            );

            $katalog = DB::selectOne(
                'SELECT idvendor
                 FROM vendor_barang
                 WHERE idbarang = ?
                 LIMIT 1',
                [$id]
            );

            if ((int) $katalog?->idvendor !== (int) $data['idvendor']) {
                DB::delete(
                    'DELETE FROM vendor_barang WHERE idbarang = ?',
                    [$id]
                );

                DB::insert(
                    'INSERT INTO vendor_barang (idbarang, idvendor) VALUES (?, ?)',
                    [$id, $data['idvendor']]
                );
            }
        });

        return redirect()
            ->route('barang.index')
            ->with('berhasil', 'Barang berhasil diperbarui.');
    }

    public function destroy(int|string $id)
    {
        try {
            DB::transaction(function () use ($id) {
                $this->kunciBarang($id);

                DB::delete(
                    'DELETE FROM vendor_barang WHERE idbarang = ?',
                    [$id]
                );

                DB::delete(
                    'DELETE FROM barang WHERE idbarang = ?',
                    [$id]
                );
            });
        } catch (QueryException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 1451) {
                throw $e;
            }

            return redirect()
                ->route('barang.index')
                ->withErrors([
                    'hapus' => 'Barang masih dipakai pada data terkait. Kamu bisa menonaktifkannya lewat Edit.',
                ]);
        }

        return redirect()
            ->route('barang.index')
            ->with('berhasil', 'Barang berhasil dihapus.');
    }

    private function tampilkanForm(?object $barang)
    {
        $daftarSatuan = DB::select(
            'SELECT idsatuan, nama_satuan
             FROM satuan
             ORDER BY nama_satuan, idsatuan'
        );

        $daftarVendor = DB::select(
            'SELECT v.idvendor, v.nama_vendor,
                    EXISTS (
                        SELECT 1
                        FROM vendor_barang AS vb
                        WHERE vb.idvendor = v.idvendor
                    ) AS punya_barang
             FROM vendor AS v
             ORDER BY v.nama_vendor, v.idvendor'
        );

        $jenisPerVendor = collect(
            DB::select('SELECT idvendor, jenis FROM v_jenis_vendor')
        )
            ->groupBy('idvendor')
            ->map(fn ($baris) => $baris->pluck('jenis')->all());

        return view('barang.form', [
            'barang' => $barang,
            'jenisBarang' => self::JENIS_BARANG,
            'daftarSatuan' => $daftarSatuan,
            'daftarVendor' => $daftarVendor,
            'jenisPerVendor' => $jenisPerVendor,
        ]);
    }

    private function validasiBarang(Request $request, bool $barangBaru): array
    {
        $aturan = [
            'nama' => ['required', 'string', 'max:45'],
            'jenis' => ['required', Rule::in(array_keys(self::JENIS_BARANG))],
            'idsatuan' => ['required', 'integer'],
            'idvendor' => ['required', 'integer'],
            'status' => ['required', 'in:0,1'],
        ];

        if ($barangBaru) {
            $aturan['harga'] = ['required', 'integer', 'min:0', 'max:2147483647'];
        }

        $data = $request->validate($aturan, [], [
            'idsatuan' => 'satuan',
            'idvendor' => 'vendor',
            'harga' => 'harga master',
        ]);

        $satuan = DB::selectOne(
            'SELECT idsatuan FROM satuan WHERE idsatuan = ?',
            [$data['idsatuan']]
        );

        $vendor = DB::selectOne(
            'SELECT idvendor FROM vendor WHERE idvendor = ?',
            [$data['idvendor']]
        );

        $pesan = [];

        if ($satuan === null) {
            $pesan['idsatuan'] = 'Satuan yang dipilih tidak tersedia.';
        }

        if ($vendor === null) {
            $pesan['idvendor'] = 'Vendor yang dipilih tidak tersedia.';
        }

        if ($pesan !== []) {
            throw ValidationException::withMessages($pesan);
        }

        return $data;
    }

    private function kunciBarang(int|string $id): void
    {
        $barang = DB::selectOne(
            'SELECT idbarang FROM barang WHERE idbarang = ? FOR UPDATE',
            [$id]
        );

        abort_if($barang === null, 404);
    }
}
