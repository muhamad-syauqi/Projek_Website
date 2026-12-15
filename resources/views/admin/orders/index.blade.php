@extends('admin.layout')

@section('title', 'Histori Pembayaran')
@section('crumb', 'Admin / Histori')

@section('content')
    @php($warna = ['menunggu_bayar' => '#7a746a', 'menunggu_verifikasi' => '#a86f00', 'lunas' => '#1d5b2e', 'ditolak' => '#b50f32'])

    <div class="page-head">
        <div>
            <h2 class="serif">Histori Pembayaran</h2>
            <p>Cek bukti transfer dan ubah status pesanan pelanggan.</p>
        </div>
        <a class="btn btn-wine" href="{{ route('admin.orders.export', $f) }}">Unduh CSV</a>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:14px;margin-bottom:18px">
        <div class="card" style="padding:18px;background:linear-gradient(100deg,#650b20,#c31538);color:#fff">
            Total lunas
            <div class="serif" style="font-size:26px;font-weight:700">Rp {{ number_format($totalLunas, 0, ',', '.') }}</div>
        </div>
        @foreach (\App\Models\Order::STATUSES as $key => $label)
            <div class="card" style="padding:18px;border-top:4px solid {{ $warna[$key] }}">
                {{ $label }}
                <div class="serif" style="font-size:28px;font-weight:700;color:{{ $warna[$key] }}">{{ $jumlah[$key] ?? 0 }}</div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <form class="bar" method="GET" action="{{ route('admin.orders.index') }}" style="flex-wrap:wrap">
            <label class="search">
                <x-admin.icon name="search" />
                <input type="text" name="q" value="{{ $f['q'] ?? '' }}" placeholder="Cari kode, nama, atau WA…">
            </label>
            <select class="sel" name="status">
                <option value="">Semua status</option>
                @foreach (\App\Models\Order::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(($f['status'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select class="sel" name="source">
                <option value="">Semua sumber</option>
                <option value="paket" @selected(($f['source'] ?? '') === 'paket')>Paket</option>
                <option value="kalkulator" @selected(($f['source'] ?? '') === 'kalkulator')>Kalkulator</option>
            </select>
            <input class="sel" type="date" name="dari" value="{{ $f['dari'] ?? '' }}" aria-label="Dari tanggal">
            <input class="sel" type="date" name="sampai" value="{{ $f['sampai'] ?? '' }}" aria-label="Sampai tanggal">
            <button class="btn btn-wine sm">Cari</button>
            <a class="btn btn-line sm" href="{{ route('admin.orders.index') }}">Reset</a>
        </form>

        <div class="tbl">
            <table>
                <thead>
                    <tr><th>Bukti</th><th>Pelanggan</th><th>Pesanan</th><th>Nominal</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td style="width:90px">
                                @if ($order->proof)
                                    <a href="{{ route('admin.orders.proof', $order) }}" target="_blank">
                                        <img src="{{ route('admin.orders.proof', $order) }}" alt="Bukti" style="width:70px;height:70px;object-fit:cover;border-radius:8px">
                                    </a>
                                @else
                                    <small>Belum ada</small>
                                @endif
                            </td>
                            <td><b>{{ $order->customer_name }}</b><br><small>{{ $order->phone }}</small></td>
                            <td>{{ $order->package_name }}<br><small>{{ $order->code }} · Acara {{ $order->event_date->format('d/m/Y') }}</small></td>
                            <td><b>Rp {{ number_format($order->amount, 0, ',', '.') }}</b><br><small>{{ $order->methodLabel() }}</small></td>
                            <td><span style="display:inline-block;padding:4px 12px;border-radius:20px;color:#fff;font-size:13px;background:{{ $warna[$order->status] }}">{{ \App\Models\Order::STATUSES[$order->status] }}</span></td>
                            <td><a class="btn btn-line sm" href="{{ route('admin.orders.show', $order) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;padding:30px">Belum ada data pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <p style="margin-top:14px">
        @if ($orders->previousPageUrl()) <a class="btn btn-line sm" href="{{ $orders->previousPageUrl() }}">Sebelumnya</a> @endif
        @if ($orders->nextPageUrl()) <a class="btn btn-line sm" href="{{ $orders->nextPageUrl() }}">Berikutnya</a> @endif
    </p>
@endsection