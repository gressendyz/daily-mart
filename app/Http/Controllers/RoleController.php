<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function index()
    {
        $daftarRole = DB::select(
            'SELECT `No` AS idrole, `Role` AS nama_role
             FROM v_role
             ORDER BY `No` ASC'
        );

        return view('role.index', compact('daftarRole'));
    }

    public function create()
    {
        return view('role.form', ['role' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_role' => ['required', 'string', 'max:100'],
        ]);

        DB::insert(
            'INSERT INTO `role` (nama_role) VALUES (?)',
            [$data['nama_role']]
        );

        return redirect()
            ->route('role.index')
            ->with('berhasil', 'Role berhasil ditambahkan.');
    }

    public function edit(int|string $id)
    {
        $role = DB::selectOne(
            'SELECT idrole, nama_role FROM `role` WHERE idrole = ?',
            [$id]
        );

        abort_if($role === null, 404);

        return view('role.form', compact('role'));
    }

    public function update(Request $request, int|string $id)
    {
        $data = $request->validate([
            'nama_role' => ['required', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($id, $data) {
            $role = DB::selectOne(
                'SELECT idrole FROM `role` WHERE idrole = ? FOR UPDATE',
                [$id]
            );

            abort_if($role === null, 404);

            DB::update(
                'UPDATE `role` SET nama_role = ? WHERE idrole = ?',
                [$data['nama_role'], $id]
            );
        });

        return redirect()
            ->route('role.index')
            ->with('berhasil', 'Role berhasil diperbarui.');
    }

    public function destroy(int|string $id)
    {
        try {
            $terhapus = DB::transaction(function () use ($id) {
                $role = DB::selectOne(
                    'SELECT idrole FROM `role` WHERE idrole = ? FOR UPDATE',
                    [$id]
                );

                abort_if($role === null, 404);

                $user = DB::selectOne(
                    'SELECT iduser
                     FROM `user`
                     WHERE idrole = ?
                     LIMIT 1 FOR UPDATE',
                    [$id]
                );

                if ($user !== null) {
                    return false;
                }

                return DB::delete(
                    'DELETE FROM `role` WHERE idrole = ?',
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
                ->route('role.index')
                ->withErrors([
                    'hapus' => 'Role masih dipakai oleh user atau data terkait.',
                ]);
        }

        return redirect()
            ->route('role.index')
            ->with('berhasil', 'Role berhasil dihapus.');
    }
}
