@extends('pembayaran.layout')

@section('judul', \App\Models\Order::STATUSES[$order->status])
@section('sub', 'Kode pesanan ' . $order->code)
@section('langkah', in_array($order->status, ['menunggu_verifikasi', 'lunas']) ? 3 : 2)

@section('isi')
    @php
        $bank = config('pembayaran.bank.' . $order->method);
        $pesan = "Halo Fahira Wedding, saya sudah melakukan pembayaran.\n"
            . "Kode: {$order->code}\n"
            . "Nama: {$order->customer_name}\n"
            . "Pesanan: {$order->package_name}\n"
            . 'Nominal: Rp ' . number_format($order->amount, 0, ',', '.') . "\n"
            . "Bank: {$order->methodLabel()}\n"
            . 'Mohon dicek, terima kasih.';
        $wa = 'https://wa.me/' . config('kalkulator.whatsapp') . '?text=' . rawurlencode($pesan);
    @endphp

    <div class="by-grid">
        <div>
            @if (in_array($order->status, ['menunggu_verifikasi', 'lunas']))
                <div class="by-card" style="text-align:center">
                    @if ($order->status === 'lunas')
                        <i class="fa-solid fa-circle-check" style="font-size:56px;color:#1f7a45"></i>
                        <h2>Pembayaran diterima</h2>
                        <p>Terima kasih telah mempercayakan acara Anda kepada Fahira Wedding.</p>
                    @else
                        <i class="fa-solid fa-hourglass-half" style="font-size:56px;color:#b29b45"></i>
                        <h2>Bukti sedang diverifikasi</h2>
                        <p>Bukti transfer sudah kami terima. Konfirmasi ke admin lewat WhatsApp agar bisa segera dicek.</p>
                    @endif
                    <a class="by-btn by-wa" href="{{ $wa }}" target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-whatsapp"></i> Lanjut ke WhatsApp Fahira
                    </a>
                </div>
            @elseif ($bank)
                @if ($order->status === 'ditolak')
                    <div class="by-info by-galat">Bukti sebelumnya ditolak. Silakan upload ulang.</div>
                @endif
                <div class="by-card">
                    <h2><i class="fa-solid fa-building-columns"></i> Transfer ke {{ $bank['nama'] }}</h2>
                    <div class="by-norek">{{ $bank['rekening'] }}</div>
                    <p>a.n. {{ $bank['pemilik'] }}</p>
                    <button type="button" class="by-salin" onclick="navigator.clipboard.writeText('{{ $bank['rekening'] }}').then(() => this.textContent = 'Tersalin')">Salin nomor</button>
                </div>
                <form class="by-card" method="POST" action="{{ route('bayar.bukti', $order) }}" enctype="multipart/form-data">
                    @csrf
                    <h2><i class="fa-solid fa-upload"></i> Upload bukti transfer</h2>
                    <label>Gambar, maksimal 4 MB <input type="file" name="proof" accept="image/*" required></label>
                    <button class="by-btn">Kirim Bukti</button>
                </form>
            @endif
        </div>
        <aside>
            <div class="by-total">
                <small>{{ $order->package_name }}</small>
                <b>Rp {{ number_format($order->amount, 0, ',', '.') }}</b>
                <em>Acara {{ $order->event_date->format('d/m/Y') }} · {{ $order->customer_name }}</em>
            </div>
            <p>Simpan alamat halaman ini untuk mengecek status pesanan.</p>
        </aside>
    </div>
@endsection