<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasUuids;
    protected $table = 'notifications';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id','user_id','type','title','message','icon','metadata'];
    protected $casts = ['metadata'=>'array'];
}

