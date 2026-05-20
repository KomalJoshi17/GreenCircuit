<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class BusinessCertificate extends Model
{
    use HasUuids;
    protected $table = 'business_certificates';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id','business_id','booking_id','agency_id','type','title','items','total_weight','total_items','co2_saved','materials_recovered','compliance_standards','disposal_method','issued_by','status','valid_until','issued_at'];
    protected $casts = ['items'=>'array','materials_recovered'=>'array','compliance_standards'=>'array','issued_by'=>'array'];
}

