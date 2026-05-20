<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Redemption extends Model
{
    use HasUuids;
    protected $table = 'redemptions';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id','user_id','reward_id','status','points_used','details'];
    protected $casts = ['details'=>'array'];
}

