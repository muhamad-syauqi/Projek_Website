<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran - Fahira Wedding</title>
    @include('partials.favicon')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/paket.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kalkulator.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pembayaran.css') }}?v={{ filemtime(public_path('css/pembayaran.css')) }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Alegreya:wght@400;500;600;700&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body class="paket-page kalkulator-page">
    @include('partials.header')

    <section class="kw-hero">
        <div class="kw-hero-in">
            <div>
                <div class="kw-kic">Pembayaran</div>
                <h1>@yield('judul')</h1>
                <p>@yield('sub')</p>
            </div>
        </div>
    </section>

    <main class="by-wrap">
        @php($aktif = (int) trim($__env->yieldContent('langkah', '1')))
        <ol class="by-langkah">
            @foreach (['Isi data', 'Transfer', 'Verifikasi'] as $i => $nama)
                <li class="{{ $i + 1 <= $aktif ? 'on' : '' }}"><span>{{ $i + 1 }}</span>{{ $nama }}</li>
            @endforeach
        </ol>

        @if (session('success')) <div class="by-info">{{ session('success') }}</div> @endif
        @if ($errors->any()) <div class="by-info by-galat">@foreach ($errors->all() as $e) {{ $e }}<br> @endforeach</div> @endif

        @yield('isi')
    </main>

    <script src="{{ asset('js/home.js') }}"></script>
</body>
</html>