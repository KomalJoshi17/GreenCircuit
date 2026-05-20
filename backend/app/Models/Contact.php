<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasUuids;
    protected $table = 'contacts';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id','name','email','subject','message'];
}

