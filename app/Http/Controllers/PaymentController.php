<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Package;
use App\Support\WeddingEstimator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function create(string $slug)
    {
        return view('pembayaran.form', [
            'item' => $this->paket($slug),
            'action' => route('bayar.store', $slug),
        ]);
    }

    public function store(Request $request, string $slug)
    {
        return $this->simpan($request, $this->paket($slug));
    }

    public function createKalkulator(WeddingEstimator $estimator)
    {
        if (! $item = $this->kalkulator($estimator)) {
            return redirect()->route('kalkulator.intro');
        }

        return view('pembayaran.form', ['item' => $item, 'action' => route('bayar.kalkulator.store')]);
    }

    public function storeKalkulator(Request $request, WeddingEstimator $estimator)
    {
        if (! $item = $this->kalkulator($estimator)) {
            return redirect()->route('kalkulator.intro');
        }

        return $this->simpan($request, $item);
    }

    public function show(Order $order)
    {
        return view('pembayaran.show', compact('order'));
    }

    public function upload(Request $request, Order $order)
    {
        abort_if($order->status === 'lunas', 403);
        $request->validate(['proof' => ['required', 'image', 'max:4096']]);

        if ($order->proof) {
            Storage::disk('local')->delete($order->proof);
        }

        $order->update([
            'proof' => $request->file('proof')->store('bukti', 'local'),
            'status' => 'menunggu_verifikasi',
        ]);

        return back()->with('success', 'Bukti pembayaran terkirim. Admin akan memverifikasi.');
    }

    private function paket(string $slug): array
    {
        $p = Package::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return ['package_id' => $p->id, 'package_name' => $p->name, 'amount' => $p->price, 'source' => 'paket', 'detail' => null];
    }

    // Harga dihitung ulang di server, bukan dari browser.
    private function kalkulator(WeddingEstimator $estimator): ?array
    {
        if (session('kalkulator.progress', 0) < 3) {
            return null;
        }

        $e = $estimator->calculate(array_replace($estimator->defaults(), session('kalkulator.state', [])));

        return [
            'package_id' => null,
            'package_name' => "Wedding Calculator - {$e['concept']} ({$e['guests']} tamu)",
            'amount' => $e['total'],
            'source' => 'kalkulator',
            'detail' => $e,
        ];
    }

    private function simpan(Request $request, array $item)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^[0-9+ ]{9,20}$/'],
            'event_date' => ['required', 'date', 'after:today'],
            'method' => ['required', Rule::in(array_keys(config('pembayaran.bank')))],
        ]);

        $order = Order::create($data + $item + ['code' => 'FW' . Str::upper(Str::random(16))]);

        return redirect()->route('bayar.show', $order);
    }
}