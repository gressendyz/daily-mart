<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class AksesRole
{
    public function handle(Request $request, Closure $next, string ...$roleDiizinkan): Response
    {
        $idUser = $request->session()->get('daily_mart_user.iduser');

        if ($idUser === null) {
            return redirect()->route('login');
        }

        $user = DB::selectOne(
            'SELECT r.idrole, u.username, r.nama_role
             FROM `user` AS u
             JOIN `role` AS r ON r.idrole = u.idrole
             WHERE u.iduser = ?',
            [$idUser]
        );

        if ($user === null) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        $idRole = (int) $user->idrole;

        abort_unless(
            $idRole === 5 || in_array((string) $idRole, $roleDiizinkan, true),
            403,
            'Role akunmu tidak punya akses ke halaman ini.'
        );

        $request->attributes->set('daily_mart_role', (int) $user->idrole);
        $request->attributes->set('daily_mart_username', $user->username);
        $request->attributes->set('daily_mart_role_name', $user->nama_role);

        return $next($request);
    }
}
