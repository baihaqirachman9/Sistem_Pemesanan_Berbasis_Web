<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    public const PENDING_PAYMENT = 'pending_payment';
    public const WAITING_CONFIRMATION = 'waiting_confirmation';
    public const PROCESSING = 'processing';
    public const COMPLETED = 'completed';
    public const REJECTED = 'rejected';
    public const CANCELLED = 'cancelled';

    protected $fillable = [
        'user_id',
        'customer_name',
        'order_code',
        'table_number',
        'status',
        'total_amount',
        'created_by',
        'expires_at',
        'paid_at',
        'completed_at',
        'rejected_reason',
        'meta',
        'source',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'expires_at' => 'datetime',
        'paid_at' => 'datetime',
        'completed_at' => 'datetime',
        'meta' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', self::COMPLETED);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::PENDING_PAYMENT => 'Menunggu pembayaran',
            self::WAITING_CONFIRMATION => 'Menunggu konfirmasi',
            self::PROCESSING => 'Diproses',
            self::COMPLETED => 'Selesai',
            self::REJECTED => 'Ditolak',
            self::CANCELLED => 'Dibatalkan',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            self::PENDING_PAYMENT => 'warning',
            self::WAITING_CONFIRMATION => 'info',
            self::PROCESSING => 'primary',
            self::COMPLETED => 'success',
            self::REJECTED, self::CANCELLED => 'danger',
            default => 'secondary',
        };
    }

    public function isExpired(): bool
    {
        return $this->status === self::PENDING_PAYMENT
            && $this->expires_at
            && $this->expires_at->isPast();
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
