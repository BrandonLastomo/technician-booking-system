<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $fillable = [
      'customer_id','technician_id','item_type','description','booking_date','status'
    ];

    public function customer(){ return $this->belongsTo(User::class,'customer_id'); }
    public function technician(){ return $this->belongsTo(User::class,'technician_id'); }
    public function invoice(){ return $this->hasOne(Invoice::class,'booking_id'); }
}