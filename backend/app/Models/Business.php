<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    use HasUuids;
    protected $table = 'businesses';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id','user_id','company_name','email','phone','industry','address','total_waste_processed','co2_saved'];
    protected $casts = ['address'=>'array'];
}

