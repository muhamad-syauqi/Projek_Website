@extends('admin.layout')

@section('title', 'Histori Pembayaran')

@section('content')
    <p style="margin-bottom:14px">Total lunas: <b>Rp {{ number_format($totalLunas, 0, ',', '.') }}</b></p>

    <form method="GET" style="margin-bottom:14px">
        <select name="status" onchange="this.form.submit()" style="padding:8px">
            <option value="">Semua status</option>
            @foreach (\App\Models\Order::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </form>

    <div class="card" style="overflow-x:auto;padding:16px">
        <table style="width:100%;border-collapse:collapse;text-align:left">
            <tr><th>Pesanan</th><th>Pelanggan</th><th>Paket</th><th>Pembayaran</th><th>Bukti</th><th>Status</th></tr>
            @forelse ($orders as $order)
                <tr style="border-top:1px solid var(--line)">
                    <td style="padding:10px 8px 10px 0">{{ $order->code }}<br><small>{{ $order->created_at->format('d/m/Y H:i') }}</small></td>
                    <td>{{ $order->customer_name }}<br><small>{{ $order->phone }}</small></td>
                    <td>{{ $order->package_name }}<br><small>Acara {{ $order->event_date->format('d/m/Y') }}</small></td>
                    <td>Rp {{ number_format($order->amount, 0, ',', '.') }}<br><small>{{ $order->methodLabel() }}</small></td>
                    <td>@if ($order->proof) <a href="{{ route('admin.orders.proof', $order) }}" target="_blank"><u>Lihat</u></a> @else - @endif</td>
                    <td>
                        <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()" style="padding:6px">
                                @foreach (\App\Models\Order::STATUSES as $key => $label)
                                    <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="padding:16px 0">Belum ada pembayaran.</td></tr>
            @endforelse
        </table>
    </div>

    @if ($orders->hasPages())
        <p style="margin-top:14px">
            @if ($orders->previousPageUrl()) <a class="btn btn-line sm" href="{{ $orders->previousPageUrl() }}">Sebelumnya</a> @endif
            @if ($orders->nextPageUrl()) <a class="btn btn-line sm" href="{{ $orders->nextPageUrl() }}">Berikutnya</a> @endif
        </p>
    @endif
@endsection