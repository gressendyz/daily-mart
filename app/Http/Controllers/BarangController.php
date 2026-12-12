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

        DB::insert(
            'INSERT INTO barang (nama, jenis, idsatuan, harga, status)
            VALUES (?, ?, ?, ?, ?)',
            [
                $data['nama'],
                $data['jenis'],
                $data['idsatuan'],
                $data['harga'],
                $data['status'],
            ]
        );

        return redirect()
            ->route('barang.index')
            ->with('berhasil', 'Barang berhasil ditambahkan.');
    }

    public function edit(int|string $id)
    {
        $barang = DB::selectOne(
            'SELECT idbarang, nama, jenis, idsatuan, harga, status
            FROM barang
            WHERE idbarang = ?',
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
        });

        return redirect()
            ->route('barang.index')
            ->with('berhasil', 'Barang berhasil diperbarui.');
    }

    public function destroy(int|string $id)
    {
        try {
            $hasil = DB::transaction(function () use ($id) {
                $barang = $this->kunciBarang($id);

                if ((int) $barang->status === 1) {
                    return 'aktif';
                }

                $referensi = DB::selectOne(
                    'SELECT (
                        EXISTS (SELECT 1 FROM detail_pengadaan WHERE idbarang = ?)
                        OR EXISTS (SELECT 1 FROM detail_penerimaan WHERE barang_idbarang = ?)
                        OR EXISTS (SELECT 1 FROM detail_penjualan WHERE idbarang = ?)
                        OR EXISTS (SELECT 1 FROM kartu_stok WHERE idbarang = ?)
                    ) AS dipakai',
                    [$id, $id, $id, $id]
                );

                if ((int) $referensi->dipakai === 1) {
                    return 'dipakai';
                }

                return DB::delete(
                    'DELETE FROM barang WHERE idbarang = ?',
                    [$id]
                ) === 1 ? 'terhapus' : 'dipakai';
            });
        } catch (QueryException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 1451) {
                throw $e;
            }

            $hasil = 'dipakai';
        }

        if ($hasil !== 'terhapus') {
            $pesan = $hasil === 'aktif'
                ? 'Barang masih berstatus Aktif. Nonaktifkan terlebih dahulu lewat Edit sebelum menghapus.'
                : 'Barang masih dipakai pada transaksi atau data terkait.';

            return redirect()
                ->route('barang.index')
                ->withErrors(['hapus' => $pesan]);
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

        return view('barang.form', [
            'barang' => $barang,
            'jenisBarang' => self::JENIS_BARANG,
            'daftarSatuan' => $daftarSatuan,
        ]);
    }

    private function validasiBarang(Request $request, bool $barangBaru): array
    {
        $aturan = [
            'nama' => ['required', 'string', 'max:45'],
            'jenis' => ['required', Rule::in(array_keys(self::JENIS_BARANG))],
            'idsatuan' => ['required', 'integer'],
            'status' => ['required', 'in:0,1'],
        ];

        if ($barangBaru) {
            $aturan['harga'] = ['required', 'integer', 'min:0', 'max:2147483647'];
        }

        $data = $request->validate($aturan, [], [
            'idsatuan' => 'satuan',
            'harga' => 'harga master',
        ]);

        $satuan = DB::selectOne(
            'SELECT idsatuan FROM satuan WHERE idsatuan = ?',
            [$data['idsatuan']]
        );

        if ($satuan === null) {
            throw ValidationException::withMessages([
                'idsatuan' => 'Satuan yang dipilih tidak tersedia.',
            ]);
        }

        return $data;
    }

    private function kunciBarang(int|string $id): object
    {
        $barang = DB::selectOne(
            'SELECT idbarang, status FROM barang WHERE idbarang = ? FOR UPDATE',
            [$id]
        );

        abort_if($barang === null, 404);

        return $barang;
    }
}
