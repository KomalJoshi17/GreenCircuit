<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasUuids;
    protected $table = 'inventories';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id','business_id','name','category','quantity','weight'];
}

