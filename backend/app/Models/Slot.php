<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Slot extends Model
{
    use HasUuids;
    protected $table = 'slots';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id','start_time','end_time','status','capacity','booked_by','booking_id'];
}

