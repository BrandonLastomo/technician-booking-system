<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;
    protected $fillable = [
      'booking_id','invoice_no','service_fee','parts_fee','total_amount','parts_list','payment_method','status'
    ];

    public function booking(){ return $this->belongsTo(Booking::class); }
}