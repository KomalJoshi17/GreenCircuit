<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    use HasUuids;
    protected $table = 'rewards';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id','title','description','points_required','stock'];
}

