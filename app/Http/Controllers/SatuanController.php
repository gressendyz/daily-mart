<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    public function index()
    {
        $satuan = DB::select('SELECT * FROM v_satuan ORDER BY `No`');

        return view('satuan.index', compact('satuan'));
    }

    public function create()
    {
        return view('satuan.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_satuan' => ['required', 'string', 'max:45'],
            'status' => ['required', 'in:0,1'],
        ]);

        DB::insert(
            'INSERT INTO satuan (nama_satuan, status) VALUES (?, ?)',
            [$data['nama_satuan'], $data['status']]
        );

        return redirect()
            ->route('satuan.index')
            ->with('berhasil', 'Satuan berhasil ditambahkan.');
    }

    public function edit(int|string $id)
    {
        return view('satuan.form', ['item' => $this->cariSatuan($id)]);
    }

    public function update(Request $request, int|string $id)
    {
        $this->cariSatuan($id);

        $data = $request->validate([
            'nama_satuan' => ['required', 'string', 'max:45'],
            'status' => ['required', 'in:0,1'],
        ]);

        DB::update(
            'UPDATE satuan SET nama_satuan = ?, status = ? WHERE idsatuan = ?',
            [$data['nama_satuan'], $data['status'], $id]
        );

        return redirect()
            ->route('satuan.index')
            ->with('berhasil', 'Satuan berhasil diperbarui.');
    }

    public function destroy(int|string $id)
    {
        try {
            $hasil = DB::transaction(function () use ($id) {
                $item = DB::selectOne(
                    'SELECT idsatuan, status FROM satuan WHERE idsatuan = ? FOR UPDATE',
                    [$id]
                );

                abort_if($item === null, 404);

                if ((int) $item->status === 1) {
                    return 'aktif';
                }

                $barang = DB::selectOne(
                    'SELECT idbarang
                     FROM barang
                     WHERE idsatuan = ?
                     LIMIT 1 FOR UPDATE',
                    [$id]
                );

                if ($barang !== null) {
                    return 'dipakai';
                }

                return DB::delete(
                    'DELETE FROM satuan WHERE idsatuan = ?',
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
                ? 'Satuan masih berstatus Aktif. Nonaktifkan terlebih dahulu lewat Edit sebelum menghapus.'
                : 'Satuan masih dipakai barang atau data terkait.';

            return redirect()
                ->route('satuan.index')
                ->withErrors(['hapus' => $pesan]);
        }

        return redirect()
            ->route('satuan.index')
            ->with('berhasil', 'Satuan berhasil dihapus.');
    }

    private function cariSatuan(int|string $id): object
    {
        $item = DB::selectOne(
            'SELECT idsatuan, nama_satuan, status
             FROM satuan
             WHERE idsatuan = ?',
            [$id]
        );

        abort_if($item === null, 404);

        return $item;
    }
}
