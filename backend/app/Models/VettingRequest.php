<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class VettingRequest extends Model
{
    use HasUuids;
    protected $table = 'vetting_requests';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id','agency_id','user_id','type','status','submitted_at','assigned_to','notes','documents'];
    protected $casts = ['documents'=>'array'];
}

