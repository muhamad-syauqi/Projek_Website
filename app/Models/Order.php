<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUSES = [
        'menunggu_bayar' => 'Menunggu pembayaran',
        'menunggu_verifikasi' => 'Menunggu verifikasi',
        'lunas' => 'Lunas',
        'ditolak' => 'Ditolak',
    ];

    protected $fillable = [
        'code', 'package_id', 'package_name', 'amount', 'customer_name', 'phone',
        'event_date', 'method', 'proof', 'status', 'source', 'detail', 'admin_note', 'paid_at',
    ];

    protected function casts(): array
    {
        return ['event_date' => 'date', 'amount' => 'integer', 'detail' => 'array', 'paid_at' => 'datetime'];
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function methodLabel(): string
    {
        return 'Transfer ' . strtoupper($this->method);
    }

    public function scopeFilter($query, array $f)
    {
        return $query
            ->when($f['q'] ?? null, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('code', 'like', "%$v%")
                ->orWhere('customer_name', 'like', "%$v%")
                ->orWhere('phone', 'like', "%$v%")))
            ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($f['source'] ?? null, fn ($q, $v) => $q->where('source', $v))
            ->when($f['dari'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($f['sampai'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '<=', $v));
    }
}