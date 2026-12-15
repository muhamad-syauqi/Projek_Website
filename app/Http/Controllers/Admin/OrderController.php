<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $f = $this->filters($request);

        return view('admin.orders.index', [
            'f' => $f,
            'orders' => Order::filter($f)->latest()->paginate(15)->withQueryString(),
            'jumlah' => Order::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'totalLunas' => Order::where('status', 'lunas')->sum('amount'),
        ]);
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);
        $data['paid_at'] = $data['status'] === 'lunas' ? ($order->paid_at ?? now()) : null;
        $order->update($data);

        return back()->with('success', 'Pesanan diperbarui.');
    }

    public function proof(Order $order)
    {
        abort_unless($order->proof && Storage::disk('local')->exists($order->proof), 404);

        return response()->file(Storage::disk('local')->path($order->proof));
    }

    public function destroy(Order $order)
    {
        if ($order->proof) {
            Storage::disk('local')->delete($order->proof);
        }
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Pesanan dihapus.');
    }

    public function export(Request $request)
    {
        $orders = Order::filter($this->filters($request))->latest()->get();
        // Cegah isian pelanggan dibaca sebagai rumus di Excel
        $aman = fn ($v) => preg_match('/^[=+\-@]/', (string) $v) ? "'" . $v : $v;

        return response()->streamDownload(function () use ($orders, $aman) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Kode', 'Tanggal', 'Nama', 'WhatsApp', 'Pesanan', 'Acara', 'Bank', 'Nominal', 'Status', 'Lunas pada']);
            foreach ($orders as $o) {
                fputcsv($out, array_map($aman, [
                    $o->code, $o->created_at->format('d/m/Y H:i'), $o->customer_name, $o->phone,
                    $o->package_name, $o->event_date->format('d/m/Y'), strtoupper($o->method),
                    $o->amount, Order::STATUSES[$o->status], $o->paid_at?->format('d/m/Y H:i'),
                ]));
            }
            fclose($out);
        }, 'histori-pembayaran.csv', ['Content-Type' => 'text/csv']);
    }

    private function filters(Request $request): array
    {
        return $request->validate([
            'q' => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', 'string'],
            'source' => ['nullable', 'string'],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
        ]);
    }
}