<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'snack_id',
        'quantity',
        'amount',
        'phone',
        'mpesa_receipt',
        'status',
        'merchant_request_id',
        'checkout_request_id',
        'callback_data'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'callback_data' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function snack()
    {
        return $this->belongsTo(Snack::class);
    }

    // Method to mark payment as successful and reduce stock
    public function markAsSuccessful($mpesaReceipt = null)
    {
        $this->status = 'successful';
        if ($mpesaReceipt) {
            $this->mpesa_receipt = $mpesaReceipt;
        }
        $this->save();

        // Reduce stock
        if ($this->snack) {
            $this->snack->reduceStock($this->quantity);
        }
    }
}