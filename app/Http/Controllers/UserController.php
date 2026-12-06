<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index()
    {
        $daftarUser = DB::select(
            'SELECT `No User` AS iduser, `Nama` AS username, `Role` AS nama_role
             FROM v_user
             ORDER BY `No User`'
        );

        return view('user.index', compact('daftarUser'));
    }

    public function create()
    {
        return $this->tampilkanForm(null);
    }

    public function store(Request $request)
    {
        $data = $this->validasiUser($request);

        DB::insert(
            'INSERT INTO `user` (username, password, idrole)
             VALUES (?, ?, ?)',
            [
                $data['username'],
                Hash::driver('bcrypt')->make($data['password']),
                $data['idrole'],
            ]
        );

        return redirect()
            ->route('user.index')
            ->with('berhasil', 'User berhasil ditambahkan.');
    }

    public function edit(int|string $id)
    {
        $user = DB::selectOne(
            'SELECT iduser, username, idrole FROM `user` WHERE iduser = ?',
            [$id]
        );

        abort_if($user === null, 404);

        return $this->tampilkanForm($user);
    }

    public function update(Request $request, int|string $id)
    {
        $data = $this->validasiUser($request, $id);

        DB::transaction(function () use ($id, $data) {
            $this->kunciUser($id);

            if (($data['password'] ?? null) !== null) {
                DB::update(
                    'UPDATE `user`
                     SET username = ?, idrole = ?, password = ?
                     WHERE iduser = ?',
                    [
                        $data['username'],
                        $data['idrole'],
                        Hash::driver('bcrypt')->make($data['password']),
                        $id,
                    ]
                );
            } else {
                DB::update(
                    'UPDATE `user`
                     SET username = ?, idrole = ?
                     WHERE iduser = ?',
                    [$data['username'], $data['idrole'], $id]
                );
            }
        });

        return redirect()
            ->route('user.index')
            ->with('berhasil', 'User berhasil diperbarui.');
    }

    public function destroy(int|string $id)
    {
        if ((int) $id === 2) {
            return redirect()->route('user.index')->withErrors([
                'hapus' => 'User ini masih dipakai sebagai petugas pengadaan sementara.',
            ]);
        }

        try {
            $terhapus = DB::transaction(function () use ($id) {
                $this->kunciUser($id);

                $referensi = DB::selectOne(
                    'SELECT (
                        EXISTS (SELECT 1 FROM margin_penjualan WHERE iduser = ?)
                        OR EXISTS (SELECT 1 FROM penerimaan WHERE iduser = ?)
                        OR EXISTS (SELECT 1 FROM pengadaan WHERE user_iduser = ?)
                        OR EXISTS (SELECT 1 FROM penjualan WHERE iduser = ?)
                        OR EXISTS (SELECT 1 FROM retur WHERE iduser = ?)
                    ) AS dipakai',
                    [$id, $id, $id, $id, $id]
                );

                if ((int) $referensi->dipakai === 1) {
                    return false;
                }

                return DB::delete(
                    'DELETE FROM `user` WHERE iduser = ?',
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
            return redirect()->route('user.index')->withErrors([
                'hapus' => 'User masih dipakai di transaksi atau pengaturan margin.',
            ]);
        }

        return redirect()
            ->route('user.index')
            ->with('berhasil', 'User berhasil dihapus.');
    }

    private function tampilkanForm(?object $user)
    {
        $daftarRole = DB::select(
            'SELECT idrole, nama_role FROM `role` ORDER BY nama_role, idrole'
        );

        return view('user.form', compact('user', 'daftarRole'));
    }

    private function kunciUser(int|string $id): void
    {
        $user = DB::selectOne(
            'SELECT iduser FROM `user` WHERE iduser = ? FOR UPDATE',
            [$id]
        );

        abort_if($user === null, 404);
    }

    private function validasiUser(Request $request, int|string|null $id = null): array
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:45'],
            'idrole' => ['required', 'integer'],
            'password' => [
                'bail',
                $id === null ? 'required' : 'nullable',
                'string',
                'min:8',
                'confirmed',
                function (string $attribute, string $value, \Closure $fail): void {
                    if (strlen($value) > 72) {
                        $fail('Password maksimal 72 byte.');
                    }

                    if (str_contains($value, "\0")) {
                        $fail('Password mengandung karakter yang tidak didukung.');
                    }
                },
            ],
        ], [
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $sql = 'SELECT iduser FROM `user` WHERE username = ?';
        $parameter = [$data['username']];

        if ($id !== null) {
            $sql .= ' AND iduser <> ?';
            $parameter[] = $id;
        }

        $usernameDipakai = DB::selectOne($sql . ' LIMIT 1', $parameter);

        $role = DB::selectOne(
            'SELECT idrole FROM `role` WHERE idrole = ?',
            [$data['idrole']]
        );

        $pesan = [];

        if ($usernameDipakai !== null) {
            $pesan['username'] = 'Username sudah dipakai.';
        }

        if ($role === null) {
            $pesan['idrole'] = 'Role yang dipilih tidak tersedia.';
        }

        if ($pesan !== []) {
            throw ValidationException::withMessages($pesan);
        }

        return $data;
    }
}
