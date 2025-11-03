<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    public $table = 'statff';
    protected $primaryKey = 'id';
    const CREATED_AT = "cdate";
   const UPDATED_AT = "upddated";
//    const username = "username";
}



