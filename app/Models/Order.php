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
        'code', 'package_id', 'package_name', 'amount', 'customer_name',
        'phone', 'event_date', 'method', 'proof', 'status',
    ];

    protected function casts(): array
    {
        return ['event_date' => 'date', 'amount' => 'integer'];
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function methodLabel(): string
    {
        return $this->method === 'qris' ? 'QRIS' : 'Transfer ' . strtoupper($this->method);
    }
}