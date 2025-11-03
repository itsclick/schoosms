<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class payment extends Model
{
    use HasFactory;
    public $table='payment';
    protected $primaryKey = 'id';
    const CREATED_AT = "cdate";
   const UPDATED_AT = "upddate";
}
