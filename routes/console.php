<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

\Illuminate\Support\Facades\Artisan::command(
    'daily-mart:password {username}',
    function (string $username) {
        $user = \Illuminate\Support\Facades\DB::selectOne(
            'SELECT iduser FROM `user` WHERE username = ?',
            [$username]
        );

        if ($user === null) {
            $this->error('Username tidak ditemukan.');

            return 1;
        }

        $password = $this->secret('Password baru');
        $konfirmasi = $this->secret('Ulangi password baru');

        if (
            !is_string($password)
            || strlen($password) < 8
            || strlen($password) > 72
            || str_contains($password, "\0")
            || $password !== $konfirmasi
        ) {
            $this->error('Gunakan password 8–72 byte dan pastikan konfirmasinya sama.');

            return 1;
        }

        \Illuminate\Support\Facades\DB::update(
            'UPDATE `user` SET password = ? WHERE iduser = ?',
            [
                \Illuminate\Support\Facades\Hash::driver('bcrypt')->make($password),
                $user->iduser,
            ]
        );

        $this->info("Password akun {$username} berhasil diperbarui.");

        return 0;
    }
)->purpose('Atur ulang password akun Daily Mart');
