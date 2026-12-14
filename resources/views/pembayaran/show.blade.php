@extends('pembayaran.layout')

@section('isi')
    <h1>{{ \App\Models\Order::STATUSES[$order->status] }}</h1>
    <p>Kode pesanan <b>{{ $order->code }}</b>. Simpan alamat halaman ini untuk mengecek status.</p>
    <div class="kotak">{{ $order->package_name }}<div class="total">Rp {{ number_format($order->amount, 0, ',', '.') }}</div></div>
    @if ($order->status !== 'lunas')
        <div class="kotak">
            <h2>{{ $order->methodLabel() }}</h2>
            @if ($order->method === 'qris')
                <img class="qris" src="{{ asset(config('pembayaran.qris')) }}" alt="Kode QRIS Fahira Wedding">
                <p>Scan dengan m-banking atau e-wallet, lalu masukkan nominal sesuai total.</p>
            @else
                @php($bank = config('pembayaran.bank.' . $order->method))
                <div class="norek">{{ $bank['rekening'] }}</div>
                <p>a.n. {{ $bank['pemilik'] }}</p>
                <button type="button" class="salin" onclick="navigator.clipboard.writeText('{{ $bank['rekening'] }}').then(() => this.textContent = 'Tersalin')">Salin nomor</button>
            @endif
        </div>
        <form class="kotak" method="POST" action="{{ route('bayar.bukti', $order) }}" enctype="multipart/form-data">
            @csrf
            <label>Upload bukti pembayaran (gambar, maks. 4 MB) <input type="file" name="proof" accept="image/*" required></label>
            <button class="tombol">Kirim bukti</button>
        </form>
    @endif
@endsection