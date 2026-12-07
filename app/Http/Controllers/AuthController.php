<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (session()->has('daily_mart_user')) {
            return redirect()->route('daily-mart.home');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:45'],
            'password' => ['required', 'string'],
        ]);

        $user = DB::selectOne(
            'SELECT u.iduser, u.username, u.password, r.idrole, r.nama_role
             FROM `user` AS u
             JOIN `role` AS r ON r.idrole = u.idrole
             WHERE u.username = ?
             LIMIT 1',
            [$data['username']]
        );

        if (
            $user === null
            || !in_array((int) $user->idrole, [1, 2, 3, 4, 5], true)
            || !Hash::driver('bcrypt')->check($data['password'], $user->password)
        ) {
            throw ValidationException::withMessages([
                'username' => 'Username atau password salah.',
            ]);
        }

        $request->session()->regenerate();
        $request->session()->put('daily_mart_user', [
            'iduser' => (int) $user->iduser,
        ]);

        return redirect()->route('daily-mart.home');
    }

    public function home(Request $request): RedirectResponse
    {
        $idUser = $request->session()->get('daily_mart_user.iduser');

        if ($idUser === null) {
            return redirect()->route('login');
        }

        $user = DB::selectOne(
            'SELECT idrole FROM `user` WHERE iduser = ?',
            [$idUser]
        );

        $tujuan = match ((int) ($user->idrole ?? 0)) {
            1 => 'user.index',
            2 => 'pengadaan.index',
            3 => 'penerimaan.index',
            4 => 'penjualan.create',
            5 => 'dashboard.owner',
            default => null,
        };

        if ($tujuan === null) {
            return $this->logout($request);
        }

        return redirect()->route($tujuan);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
