<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MarginPenjualanController extends Controller
{

    public function index()
    {
        $daftarMargin = DB::select(
            "SELECT
                `No` AS idmargin_penjualan,
                `Persen` AS persen,
                CASE `Status` COLLATE utf8mb4_unicode_ci
                    WHEN 'Aktif' THEN 1
                    WHEN 'Tidak Aktif' THEN 0
                    ELSE NULL
                END AS status
            FROM v_margin_penjualan"
        );

        return view('margin-penjualan.index', compact('daftarMargin'));
    }

    public function create()
    {
        return view('margin-penjualan.form', [
            'margin' => null,
            'sudahDipakai' => false,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasiMargin($request);
        $idUser = (int) $request->session()->get('daily_mart_user.iduser');

        DB::transaction(function () use ($data, $idUser) {
            $this->kunciPerubahanMargin($idUser);

            if ((int) $data['status'] === 1) {
                $this->nonaktifkanMarginAktif();
            }

            DB::insert(
                'INSERT INTO margin_penjualan
                    (persen, status, iduser, created_at, updated_at)
                 VALUES (?, ?, ?, NOW(), NOW())',
                [$data['persen'], $data['status'], $idUser]
            );
        }, 3);

        return redirect()
            ->route('margin-penjualan.index')
            ->with('berhasil', 'Margin berhasil ditambahkan.');
    }

    public function edit(int|string $id)
    {
        $margin = $this->cariMargin($id);
        $sudahDipakai = $this->dipakaiPenjualan($id);

        return view('margin-penjualan.form', compact('margin', 'sudahDipakai'));
    }

    public function update(Request $request, int|string $id)
    {
        DB::transaction(function () use ($request, $id) {
            $this->kunciPerubahanMargin();

            $margin = $this->cariMargin($id, true);
            $sudahDipakai = $this->dipakaiPenjualan($id);
            $data = $this->validasiMargin($request, $sudahDipakai);
            $status = (int) $data['status'];

            if ((int) $margin->status === 1 && $status === 0) {
                throw ValidationException::withMessages([
                    'status' => 'Aktifkan margin pengganti untuk menonaktifkan margin ini.',
                ]);
            }

            if ($status === 1) {
                $this->nonaktifkanMarginAktif($id);
            }

            if ($sudahDipakai) {
                DB::update(
                    'UPDATE margin_penjualan
                     SET status = ?, updated_at = NOW()
                     WHERE idmargin_penjualan = ?',
                    [$status, $id]
                );
            } else {
                DB::update(
                    'UPDATE margin_penjualan
                     SET persen = ?, status = ?, updated_at = NOW()
                     WHERE idmargin_penjualan = ?',
                    [$data['persen'], $status, $id]
                );
            }
        }, 3);

        return redirect()
            ->route('margin-penjualan.index')
            ->with('berhasil', 'Margin berhasil diperbarui.');
    }

    public function destroy(int|string $id)
    {
        try {
            DB::transaction(function () use ($id) {
                $this->kunciPerubahanMargin();
                $margin = $this->cariMargin($id, true);

                if ((int) $margin->status === 1) {
                    throw ValidationException::withMessages([
                        'hapus' => 'Aktifkan margin pengganti sebelum menghapus margin aktif.',
                    ]);
                }

                if ($this->dipakaiPenjualan($id)) {
                    throw ValidationException::withMessages([
                        'hapus' => 'Margin ini sudah dipakai penjualan dan harus disimpan sebagai riwayat.',
                    ]);
                }

                DB::delete(
                    'DELETE FROM margin_penjualan WHERE idmargin_penjualan = ?',
                    [$id]
                );
            }, 3);
        } catch (QueryException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 1451) {
                throw $e;
            }

            return redirect()
                ->route('margin-penjualan.index')
                ->withErrors(['hapus' => 'Margin masih dipakai oleh data terkait.']);
        }

        return redirect()
            ->route('margin-penjualan.index')
            ->with('berhasil', 'Margin berhasil dihapus.');
    }

    private function validasiMargin(Request $request, bool $sudahDipakai = false): array
    {
        $aturan = [
            'status' => ['required', 'in:0,1'],
        ];

        if (!$sudahDipakai) {
            $aturan['persen'] = ['required', 'numeric', 'min:0'];
        }

        return $request->validate($aturan, [
            'persen.required' => 'Isi persentase margin.',
            'persen.numeric' => 'Persentase margin harus berupa angka.',
            'persen.min' => 'Persentase margin minimal 0.',
            'status.in' => 'Pilih status Aktif atau Nonaktif.',
        ]);
    }

    private function cariMargin(int|string $id, bool $kunci = false): object
    {
        $sql = 'SELECT idmargin_penjualan, persen, status
                FROM margin_penjualan
                WHERE idmargin_penjualan = ?';

        if ($kunci) {
            $sql .= ' FOR UPDATE';
        }

        $margin = DB::selectOne($sql, [$id]);

        abort_if($margin === null, 404);

        return $margin;
    }

    private function dipakaiPenjualan(int|string $id): bool
    {
        return DB::selectOne(
            'SELECT idmargin_penjualan
             FROM penjualan
             WHERE idmargin_penjualan = ?
             LIMIT 1',
            [$id]
        ) !== null;
    }

    private function kunciPerubahanMargin(?int $idUser = null): void
    {
        if ($idUser !== null) {
            $user = DB::selectOne(
                'SELECT iduser FROM `user` WHERE iduser = ? FOR UPDATE',
                [$idUser]
            );

            abort_if($user === null, 409, 'User yang login tidak ditemukan.');
        }

        DB::select('SELECT idmargin_penjualan FROM margin_penjualan FOR UPDATE');
    }

    private function nonaktifkanMarginAktif(int|string|null $kecualiId = null): void
    {
        if ($kecualiId === null) {
            DB::update(
                'UPDATE margin_penjualan
                 SET status = 0, updated_at = NOW()
                 WHERE status = 1'
            );

            return;
        }

        DB::update(
            'UPDATE margin_penjualan
             SET status = 0, updated_at = NOW()
             WHERE status = 1 AND idmargin_penjualan <> ?',
            [$kecualiId]
        );
    }
}
