<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
    'document_id',
    'name',
    'email',
    'mobile',
    'amount',
    'razorpay_payment_id',
    'status'
];
public function document()
{
    return $this->belongsTo(Document::class);
}

}
