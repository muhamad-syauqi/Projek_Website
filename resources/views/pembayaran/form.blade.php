@extends('pembayaran.layout')

@section('judul', 'Lengkapi Pesanan')
@section('sub', 'Satu langkah lagi menuju hari bahagia Anda')

@section('isi')
    <form class="by-grid" method="POST" action="{{ $action }}">
        @csrf
        <div>
            <div class="by-card">
                <h2><i class="fa-solid fa-user"></i> Data pemesan</h2>
                <label>Nama lengkap <input name="customer_name" value="{{ old('customer_name') }}" required></label>
                <label>No. WhatsApp <input name="phone" type="tel" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required></label>
                <label>Tanggal acara <input name="event_date" type="date" value="{{ old('event_date') }}" required></label>
            </div>
            <div class="by-card">
                <h2><i class="fa-solid fa-building-columns"></i> Pilih bank tujuan</h2>
                @foreach (config('pembayaran.bank') as $key => $bank)
                    <label class="by-opsi">
                        <input type="radio" name="method" value="{{ $key }}" required @checked(old('method') === $key)>
                        <b>{{ $bank['nama'] }}</b> Transfer Bank
                    </label>
                @endforeach
            </div>
        </div>
        <aside>
            <div class="by-total">
                <small>{{ $item['package_name'] }}</small>
                <b>Rp {{ number_format($item['amount'], 0, ',', '.') }}</b>
                <em>Total pembayaran</em>
            </div>
            <button class="by-btn">Buat Pesanan <i class="fa-solid fa-arrow-right"></i></button>
        </aside>
    </form>
@endsection