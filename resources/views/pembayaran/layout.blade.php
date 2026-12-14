<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran - Fahira Wedding</title>
    @include('partials.favicon')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pembayaran.css') }}">
</head>
<body>
@include('partials.header')
<main class="bayar">
    @if (session('success')) <p class="kotak">{{ session('success') }}</p> @endif
    @foreach ($errors->all() as $error) <p class="galat">{{ $error }}</p> @endforeach
    @yield('isi')
</main>
<script src="{{ asset('js/home.js') }}"></script>
</body>
</html>