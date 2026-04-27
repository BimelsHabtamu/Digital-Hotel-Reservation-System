<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'amount',
        'method',
        'status',
        'transaction_id',
        // Stripe
        'stripe_payment_intent_id',
        'stripe_client_secret',
        // PayPal
        'paypal_order_id',
        'paypal_payer_id',
        // Chapa
        'chapa_tx_ref',
        // Bank transfer
        'bank_reference',
        'bank_transfer_date',
        // Cash
        'received_by',
        // General
        'notes',
        'failure_reason',
        'paid_at',
    ];

    protected $hidden = ['stripe_client_secret'];

    protected $casts = [
        'amount'             => 'decimal:2',
        'method'             => PaymentMethod::class,
        'status'             => PaymentStatus::class,
        'bank_transfer_date' => 'date',
        'paid_at'            => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function isPaid(): bool
    {
        return $this->status === PaymentStatus::Paid;
    }

    public function markPaid(string $transactionId = null): void
    {
        $this->update([
            'status'         => PaymentStatus::Paid,
            'transaction_id' => $transactionId ?? $this->transaction_id,
            'paid_at'        => now(),
        ]);
    }
}
