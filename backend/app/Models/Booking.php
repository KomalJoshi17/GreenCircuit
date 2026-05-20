<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasUuids;
    protected $table = 'bookings';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id','user_id','agency_id','slot_id','booking_id','items','scheduled_date','scheduled_time','pickup_address','notes','status','eco_points_earned','completed_at'];
    protected $casts = [
        'items' => 'array',
        'pickup_address' => 'array'
    ];
}

