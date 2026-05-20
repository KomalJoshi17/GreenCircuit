<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    use HasUuids;
    protected $table = 'agencies';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id','name','logo','email','phone','address','is_verified','verification_status','total_bookings','total_waste_collected','rating'];
    protected $casts = ['address'=>'array'];
}

