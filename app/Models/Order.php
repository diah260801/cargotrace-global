<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'order_type',
        'user_id',
        'recipient_name',
        'recipient_phone',
        'destination_country',
        'transport_mode',
        'incoterms',
        'shipping_address',
        'notes',
        'subtotal_amount',
        'shipping_fee',
        'quoted_shipping_fee',
        'quoted_total_amount',
        'quote_notes',
        'quoted_by',
        'quoted_at',
        'customer_approved_at',
        'total_amount',
        'status',
        'payment_status',
        'preparation_status',
        'shipment_id',
    ];

    protected function casts(): array
    {
        return [
            'subtotal_amount' => 'float',
            'shipping_fee' => 'float',
            'quoted_shipping_fee' => 'float',
            'quoted_total_amount' => 'float',
            'total_amount' => 'float',
            'quoted_at' => 'datetime',
            'customer_approved_at' => 'datetime',
        ];
    }

    public static function statusLabels(): array
    {
        return [
            'MENUNGGU_PENINJAUAN' => 'Menunggu Peninjauan',
            'MENUNGGU_PENAWARAN' => 'Menunggu Penawaran',
            'MENUNGGU_PERSETUJUAN_CUSTOMER' => 'Menunggu Persetujuan Customer',
            'MENUNGGU_PEMBAYARAN' => 'Menunggu Pembayaran',
            'PENDING_PAYMENT' => 'Menunggu Pembayaran',
            'PEMBAYARAN_DIVERIFIKASI' => 'Pembayaran Diverifikasi',
            'PAID' => 'Pembayaran Diverifikasi',
            'PERSIAPAN_BARANG' => 'Persiapan Barang',
            'PROCESSING' => 'Persiapan Barang',
            'SIAP_DIKIRIM' => 'Siap Dikirim',
            'DALAM_PENGIRIMAN' => 'Dalam Pengiriman',
            'SHIPPED' => 'Dalam Pengiriman',
            'TERKIRIM' => 'Terkirim',
            'SELESAI' => 'Selesai',
            'COMPLETED' => 'Selesai',
            'DIBATALKAN' => 'Dibatalkan',
            'CANCELLED' => 'Dibatalkan',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statusLabels()[$this->status] ?? $this->status;
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }

    public function quotedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'quoted_by');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }
}
