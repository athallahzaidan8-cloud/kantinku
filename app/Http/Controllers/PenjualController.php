<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenjualController extends Controller
{
    /**
     * Tenant milik penjual yang sedang login.
     */
    private function tenantSaya()
    {
        return Auth::user()->tenant;
    }

    /**
     * Pesanan hanya boleh diubah oleh penjual pemilik tenant-nya.
     */
    private function pesananTenantSaya(Order $order)
    {
        $tenant = $this->tenantSaya();
        if (!$tenant || (int) $order->tenant_id !== (int) $tenant->id) {
            abort(404);
        }
        return $tenant;
    }

    /**
     * Dashboard penjual: pesanan aktif dan rekap hari ini.
     */
    public function index()
    {
        $tenant = $this->tenantSaya();
        $pesanan = collect();
        $rekap = ['jumlah' => 0, 'pendapatan' => 0];

        if ($tenant) {
            $pesanan = $tenant->orders()
                ->with('user', 'items.menu')
                ->whereIn('status', ['menunggu', 'diproses', 'siap'])
                ->orderBy('jam_ambil')
                ->orderBy('id')
                ->get();

            $selesai_hari_ini = $tenant->orders()->where('status', 'selesai')->whereDate('created_at', today());
            $rekap = [
                'jumlah' => (clone $selesai_hari_ini)->count(),
                'pendapatan' => (clone $selesai_hari_ini)->sum('total'),
            ];
        }

        $menunggu = $pesanan->where('status', 'menunggu')->count();
        $perlu_dicek = $pesanan->filter(fn ($o) => $o->status === 'menunggu' || $o->status_bayar === 'menunggu')->count();

        return view('penjual.index', compact('tenant', 'pesanan', 'rekap', 'menunggu', 'perlu_dicek'));
    }

    /**
     * Dipanggil berkala (AJAX) untuk mengecek pesanan atau pembayaran baru.
     */
    public function cekPesanan()
    {
        $tenant = $this->tenantSaya();
        $jumlah = $tenant
            ? $tenant->orders()->where(fn ($q) => $q->where('status', 'menunggu')->orWhere('status_bayar', 'menunggu'))->count()
            : 0;

        return response()->json(['jumlah' => $jumlah]);
    }

    /**
     * Membuka atau menutup tenant.
     */
    public function statusTenant()
    {
        $tenant = $this->tenantSaya();
        if ($tenant) {
            $tenant->update(['status' => $tenant->buka() ? 'tutup' : 'buka']);
            $this->pesan('success', $tenant->buka() ? 'Tenant sekarang buka.' : 'Tenant sekarang tutup.');
        }
        return redirect()->route('penjual.index');
    }

    /**
     * Mengubah status pesanan: terima, tolak, siap diambil, selesai.
     */
    public function statusPesanan(Request $request, Order $order)
    {
        $tenant = $this->pesananTenantSaya($order);
        $baru = $request->input('status');

        if ($baru === 'selesai' && $order->qris() && $order->status_bayar !== 'lunas') {
            $this->pesan('warning', 'Pembayaran QRIS pesanan ini belum dikonfirmasi.');
            return redirect()->route('penjual.index');
        }
        if (!in_array($baru, Order::ALUR_STATUS[$order->status] ?? [], true)) {
            $this->pesan('warning', 'Status pesanan sudah berubah, periksa kembali.');
            return redirect()->route('penjual.index');
        }

        $data = ['status' => $baru];
        if ($baru === 'selesai') {
            // pesanan tunai dibayar saat diambil
            $data['status_bayar'] = 'lunas';
        }
        // Hanya diubah kalau statusnya belum diubah orang lain di tab/perangkat lain
        $diubah = Order::where('id', $order->id)->where('status', $order->status)->update($data);
        if (!$diubah) {
            $this->pesan('warning', 'Status pesanan sudah berubah, periksa kembali.');
            return redirect()->route('penjual.index');
        }

        $id = $order->id;
        $isi = [
            'diproses'   => "Pesanan #$id diterima dan sedang disiapkan." . ($order->qris() ? ' Silakan bayar lewat QRIS.' : ''),
            'siap'       => "Makananmu sudah siap! Ambil pesanan #$id di {$tenant->nama_tenant}.",
            'dibatalkan' => "Maaf, pesanan #$id ditolak oleh penjual.",
            'selesai'    => "Pesanan #$id selesai. Selamat makan!",
        ][$baru];
        Notifikasi::create(['user_id' => $order->user_id, 'order_id' => $id, 'pesan' => $isi]);

        $this->pesan('success', "Pesanan #$id: " . Order::STATUS[$baru]['label'] . '.');
        return redirect()->route('penjual.index');
    }

    /**
     * Penjual mengecek pembayaran QRIS: diterima atau belum masuk.
     */
    public function pembayaran(Request $request, Order $order)
    {
        $this->pesananTenantSaya($order);
        $diterima = $request->input('hasil') === 'diterima';

        if ($order->qris() && $order->status_bayar !== 'lunas' && in_array($order->status, ['diproses', 'siap'])) {
            $order->update(['status_bayar' => $diterima ? 'lunas' : 'belum']);
            Notifikasi::create([
                'user_id' => $order->user_id,
                'order_id' => $order->id,
                'pesan' => $diterima
                    ? "Pembayaran pesanan #{$order->id} sudah diterima."
                    : "Pembayaran pesanan #{$order->id} belum masuk. Silakan cek lalu bayar lagi.",
            ]);
            $this->pesan('success', $diterima
                ? "Pembayaran pesanan #{$order->id} lunas."
                : "Pembayaran pesanan #{$order->id} dikembalikan ke belum dibayar.");
        }
        return redirect()->route('penjual.index');
    }
}
