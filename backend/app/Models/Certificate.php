<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasUuids;
    protected $table = 'certificates';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id','user_id','booking_id','agency_id','issue_date','total_weight','items_recycled','environmental_impact'];
    protected $casts = ['items_recycled'=>'array','environmental_impact'=>'array'];
}

