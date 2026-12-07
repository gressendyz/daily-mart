<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardStaffController extends Controller
{
    private const BATAS_STOK = 5;

    public function index(Request $request)
    {
        $role = (int) $request->attributes->get('daily_mart_role');

        if ($role === 5) {
            return redirect()->route('dashboard.owner');
        }

        $idUser = (int) $request->session()->get('daily_mart_user.iduser');

        $dashboard = match ($role) {
            1 => $this->admin(),
            2 => $this->pengadaan(),
            3 => $this->gudang(),
            4 => $this->kasir($idUser),
            default => abort(403),
        };

        return view('dashboard.staff', $dashboard);
    }

    private function admin(): array
    {
        $ringkasan = DB::selectOne(
            "SELECT
                (SELECT COUNT(*) FROM barang WHERE status = 1) AS barang,
                (SELECT COUNT(*) FROM vendor WHERE status = '1') AS vendor,
                (SELECT COUNT(*) FROM `user`) AS akun,
                (SELECT COUNT(*) FROM margin_penjualan WHERE status = 1) AS jumlah_margin,
                (SELECT MAX(persen) FROM margin_penjualan WHERE status = 1) AS persen"
        );

        $margin = match ((int) $ringkasan->jumlah_margin) {
            0 => 'Belum aktif',
            1 => $ringkasan->persen === null ? 'Belum valid'
                : rtrim(rtrim(number_format($ringkasan->persen, 2, ',', ''), '0'), ',') . '%',
            default => 'Lebih dari satu',
        };

        return [
            'judul' => 'Dashboard Admin',
            'kartu' => [
                ['Barang Aktif', $ringkasan->barang],
                ['Vendor Aktif', $ringkasan->vendor],
                ['Akun Pengguna', $ringkasan->akun],
                ['Margin Aktif', $margin],
            ],
            'pintasan' => [
                ['Kelola Barang', route('barang.index')],
                ['Kelola User', route('user.index')],
                ['Margin Penjualan', route('margin-penjualan.index')],
            ],
            'panel' => [],
        ];
    }

    private function pengadaan(): array
    {
        $menunggu = $this->pengadaanMenunggu();
        $stok = DB::select(
            'SELECT b.nama, COALESCE(ks.stock, 0) AS saldo, COUNT(*) OVER () AS jumlah
             FROM barang AS b
             LEFT JOIN kartu_stok AS ks ON ks.idkartu_stok = (
                 SELECT k.idkartu_stok FROM kartu_stok AS k
                 WHERE k.idbarang = b.idbarang
                 ORDER BY k.idkartu_stok DESC LIMIT 1
             )
             WHERE b.status = 1 AND COALESCE(ks.stock, 0) <= ?
             ORDER BY saldo, b.nama, b.idbarang LIMIT 5',
            [self::BATAS_STOK]
        );

        return [
            'judul' => 'Dashboard Petugas Pengadaan',
            'kartu' => [
                ['Barang Stok Rendah', $stok[0]->jumlah ?? 0],
                ['Pengadaan Menunggu Penerimaan', $menunggu[0]->jumlah ?? 0],
            ],
            'pintasan' => [
                ['Buat Pengadaan', route('pengadaan.create')],
                ['Daftar Pengadaan', route('pengadaan.index')],
                ['Kartu Stok', route('kartu-stok.index')],
            ],
            'panel' => [
                [
                    'judul' => 'Barang dengan Saldo Maksimal ' . self::BATAS_STOK,
                    'kolom' => ['Barang', 'Saldo'],
                    'baris' => array_map(fn ($r) => [[$r->nama, $r->saldo], null], $stok),
                ],
                [
                    'judul' => 'Pengadaan Menunggu Penerimaan',
                    'kolom' => ['No. Pengadaan', 'Vendor', 'Jumlah Belum Diterima'],
                    'baris' => array_map(fn ($r) => [
                        [sprintf('PGD-%06d', $r->idpengadaan), $r->vendor ?? '—', $r->sisa],
                        ['Lihat Detail', route('pengadaan.show', $r->idpengadaan)],
                    ], $menunggu),
                ],
            ],
        ];
    }

    private function gudang(): array
    {
        $menunggu = $this->pengadaanMenunggu();
        $ringkasan = DB::selectOne(
            'SELECT
                (SELECT COUNT(*) FROM penerimaan
                 WHERE created_at >= CURRENT_DATE()
                   AND created_at < CURRENT_DATE() + INTERVAL 1 DAY) AS penerimaan,
                (SELECT COUNT(*) FROM retur
                 WHERE created_at >= CURRENT_DATE()
                   AND created_at < CURRENT_DATE() + INTERVAL 1 DAY) AS retur'
        );

        return [
            'judul' => 'Dashboard Petugas Gudang',
            'kartu' => [
                ['Pengadaan Menunggu Penerimaan', $menunggu[0]->jumlah ?? 0],
                ['Penerimaan Hari Ini', $ringkasan->penerimaan],
                ['Retur Hari Ini', $ringkasan->retur],
            ],
            'pintasan' => [
                ['Buat Penerimaan', route('penerimaan.create')],
                ['Retur ke Vendor', route('retur.index')],
                ['Kartu Stok', route('kartu-stok.index')],
            ],
            'panel' => [[
                'judul' => 'Pengadaan Menunggu Penerimaan',
                'kolom' => ['No. Pengadaan', 'Vendor', 'Jumlah Belum Diterima'],
                'baris' => array_map(fn ($r) => [
                    [sprintf('PGD-%06d', $r->idpengadaan), $r->vendor ?? '—', $r->sisa],
                    ['Terima Barang', route('penerimaan.create', ['idpengadaan' => $r->idpengadaan])],
                ], $menunggu),
            ]],
        ];
    }

    private function kasir(int $idUser): array
    {
        $ringkasan = DB::selectOne(
            'SELECT COUNT(*) AS transaksi, COALESCE(SUM(total_nilai), 0) AS total
             FROM penjualan WHERE iduser = ?
               AND created_at >= CURRENT_DATE()
               AND created_at < CURRENT_DATE() + INTERVAL 1 DAY',
            [$idUser]
        );

        $penjualan = DB::select(
            'SELECT idpenjualan, created_at, total_nilai FROM penjualan
             WHERE iduser = ? ORDER BY idpenjualan DESC LIMIT 5',
            [$idUser]
        );

        return [
            'judul' => 'Dashboard Kasir',
            'kartu' => [
                ['Transaksi Saya Hari Ini', $ringkasan->transaksi],
                ['Penjualan Saya Hari Ini', $this->rupiah($ringkasan->total)],
            ],
            'pintasan' => [
                ['Buat Penjualan', route('penjualan.create')],
                ['Riwayat Penjualan', route('penjualan.index')],
                ['Kartu Stok', route('kartu-stok.index')],
            ],
            'panel' => [[
                'judul' => 'Penjualan Terakhir Saya',
                'kolom' => ['No. Penjualan', 'Tanggal', 'Total'],
                'baris' => array_map(fn ($r) => [
                    [sprintf('PJL-%06d', $r->idpenjualan), $r->created_at ?? '—', $this->rupiah($r->total_nilai)],
                    ['Lihat Detail', route('penjualan.show', $r->idpenjualan)],
                ], $penjualan),
            ]],
        ];
    }

    private function pengadaanMenunggu(): array
    {
        return DB::select(
            'SELECT p.idpengadaan, v.nama_vendor AS vendor, s.sisa, COUNT(*) OVER () AS jumlah
             FROM pengadaan AS p
             LEFT JOIN vendor AS v ON v.idvendor = p.vendor_idvendor
             JOIN (
                 SELECT pesanan.idpengadaan,
                        SUM(GREATEST(pesanan.jumlah - COALESCE(terima.jumlah, 0), 0)) AS sisa
                 FROM (
                     SELECT idpengadaan, idbarang, SUM(jumlah) AS jumlah
                     FROM detail_pengadaan
                     GROUP BY idpengadaan, idbarang
                 ) AS pesanan
                 LEFT JOIN (
                     SELECT p.idpengadaan, d.barang_idbarang, SUM(d.jumlah_terima) AS jumlah
                     FROM penerimaan AS p
                     JOIN detail_penerimaan AS d ON d.idpenerimaan = p.idpenerimaan
                     GROUP BY p.idpengadaan, d.barang_idbarang
                 ) AS terima ON terima.idpengadaan = pesanan.idpengadaan
                            AND terima.barang_idbarang = pesanan.idbarang
                 GROUP BY pesanan.idpengadaan
             ) AS s ON s.idpengadaan = p.idpengadaan
             WHERE s.sisa > 0
             ORDER BY p.idpengadaan DESC LIMIT 5'
        );
    }

    private function rupiah($nilai): string
    {
        return 'Rp' . number_format($nilai ?? 0, 0, ',', '.');
    }
}
