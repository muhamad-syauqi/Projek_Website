<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function create(string $slug)
    {
        return view('pembayaran.form', [
            'package' => Package::where('slug', $slug)->where('is_active', true)->firstOrFail(),
            'qrisReady' => is_file(public_path(config('pembayaran.qris'))),
        ]);
    }

    public function store(Request $request, string $slug)
    {
        $package = Package::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $methods = array_keys(config('pembayaran.bank'));
        if (is_file(public_path(config('pembayaran.qris')))) {
            $methods[] = 'qris';
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^[0-9+ ]{9,20}$/'],
            'event_date' => ['required', 'date', 'after:today'],
            'method' => ['required', Rule::in($methods)],
        ]);

        $order = Order::create($data + [
            'code' => 'FW' . Str::upper(Str::random(16)),
            'package_id' => $package->id,
            'package_name' => $package->name,
            'amount' => $package->price,
        ]);

        return redirect()->route('bayar.show', $order);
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
}