@extends('pembayaran.layout')

@section('isi')
    <h1>Pembayaran</h1>
    <div class="kotak">{{ $package->name }}<div class="total">Rp {{ number_format($package->price, 0, ',', '.') }}</div></div>
    <form method="POST" action="{{ route('bayar.store', $package->slug) }}">
        @csrf
        <div class="kotak">
            <label>Nama lengkap <input name="customer_name" value="{{ old('customer_name') }}" required></label>
            <label>No. WhatsApp <input name="phone" type="tel" value="{{ old('phone') }}" required></label>
            <label>Tanggal acara <input name="event_date" type="date" value="{{ old('event_date') }}" required></label>
        </div>
        <div class="kotak">
            <h2>Metode pembayaran</h2>
            @foreach (config('pembayaran.bank') as $key => $bank)
                <label class="opsi"><input type="radio" name="method" value="{{ $key }}" required @checked(old('method') === $key)> Transfer Bank {{ $bank['nama'] }}</label>
            @endforeach
            <label class="opsi"><input type="radio" name="method" value="qris" @disabled(! $qrisReady)> QRIS {{ $qrisReady ? '' : '(belum tersedia)' }}</label>
        </div>
        <button class="tombol">Buat pesanan</button>
    </form>
@endsection