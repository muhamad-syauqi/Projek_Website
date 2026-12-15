@extends('admin.layout')

@section('title', 'Detail Pesanan')
@section('crumb', 'Admin / Histori / Detail')

@section('content')
    @php
        $warna = ['menunggu_bayar' => '#7a746a', 'menunggu_verifikasi' => '#a86f00', 'lunas' => '#1d5b2e', 'ditolak' => '#b50f32'];
        $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $wa = 'https://wa.me/' . preg_replace('/^0/', '62', preg_replace('/\D/', '', $order->phone));
    @endphp

    <style>
        .dt-grid { display: grid; grid-template-columns: 1.4fr 1fr; gap: 18px; align-items: start; }
        .dt-card { padding: 22px; margin-bottom: 18px; }
        .dt-card h3 { margin: 0 0 12px; color: var(--wine); font: 700 21px var(--serif); }
        .dt-row { display: flex; justify-content: space-between; gap: 16px; padding: 9px 0; border-bottom: 1px solid var(--line); }
        .dt-row span { color: var(--muted); }
        .dt-row b { text-align: right; }
        .dt-input { box-sizing: border-box; width: 100%; margin-bottom: 10px; padding: 11px; border: 1px solid var(--line); border-radius: 8px; font: inherit; }
        @media (max-width: 900px) { .dt-grid { grid-template-columns: 1fr; } }
    </style>

    <div class="page-head">
        <div>
            <h2 class="serif">{{ $order->code }}</h2>
            <p>Dibuat {{ $order->created_at->format('d/m/Y H:i') }}</p>
        </div>
        <a class="btn btn-line" href="{{ route('admin.orders.index') }}">← Kembali</a>
    </div>

    <div class="card dt-card" style="background:linear-gradient(100deg,#650b20,#c31538);color:#fff;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
        <div>
            {{ $order->package_name }}
            <div class="serif" style="font-size:34px;font-weight:700">{{ $rp($order->amount) }}</div>
        </div>
        <span style="padding:6px 16px;border-radius:20px;background:#fff;font-weight:700;color:{{ $warna[$order->status] }}">
            {{ \App\Models\Order::STATUSES[$order->status] }}
        </span>
    </div>

    <div class="dt-grid">
        <div>
            <div class="card dt-card">
                <h3>Data Pelanggan</h3>
                <div class="dt-row"><span>Nama</span><b>{{ $order->customer_name }}</b></div>
                <div class="dt-row"><span>WhatsApp</span><b>{{ $order->phone }}</b></div>
                <div class="dt-row"><span>Tanggal acara</span><b>{{ $order->event_date->format('d/m/Y') }}</b></div>
                <div class="dt-row"><span>Pembayaran</span><b>{{ $order->methodLabel() }}</b></div>
                <div class="dt-row"><span>Lunas pada</span><b>{{ $order->paid_at?->format('d/m/Y H:i') ?? '-' }}</b></div>
                <a class="btn btn-wine" style="margin-top:14px" href="{{ $wa }}" target="_blank" rel="noopener">Hubungi via WhatsApp</a>
            </div>

            @if ($order->detail)
                <div class="card dt-card">
                    <h3>Rincian Kalkulator</h3>
                    <p>{{ $order->detail['concept'] }} · {{ $order->detail['venue'] }} · {{ $order->detail['duration'] }} · {{ $order->detail['guests'] }} tamu</p>
                    @foreach (array_merge($order->detail['lines'], $order->detail['addons']) as $line)
                        <div class="dt-row">
                            <span>{{ $line['label'] }}{{ isset($line['tier']) ? ' (' . $line['tier'] . ')' : '' }}</span>
                            <b>{{ $rp($line['amount']) }}</b>
                        </div>
                    @endforeach
                    <div class="dt-row"><span>Total</span><b>{{ $rp($order->detail['total']) }}</b></div>
                </div>
            @endif
        </div>

        <div>
            <div class="card dt-card">
                <h3>Bukti Transfer</h3>
                @if ($order->proof)
                    <a href="{{ route('admin.orders.proof', $order) }}" target="_blank">
                        <img src="{{ route('admin.orders.proof', $order) }}" alt="Bukti transfer" style="display:block;width:100%;max-height:420px;object-fit:contain;border-radius:10px;background:var(--cream)">
                    </a>
                @else
                    <p style="padding:30px;text-align:center;border:2px dashed var(--line);border-radius:10px">Belum diupload.</p>
                @endif
            </div>

            <form class="card dt-card" method="POST" action="{{ route('admin.orders.update', $order) }}">
                @csrf @method('PATCH')
                <h3>Verifikasi</h3>
                <select class="dt-input" name="status">
                    @foreach (\App\Models\Order::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <textarea class="dt-input" name="admin_note" rows="3" placeholder="Catatan admin">{{ $order->admin_note }}</textarea>
                <button class="btn btn-wine">Simpan Perubahan</button>
            </form>

            <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" onsubmit="return confirm('Hapus pesanan ini permanen?')">
                @csrf @method('DELETE')
                <button class="btn btn-line sm" style="color:#b50f32">Hapus pesanan</button>
            </form>
        </div>
    </div>
@endsection