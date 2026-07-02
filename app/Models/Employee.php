<?php

namespace App\Models;
use HasFactory;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    

    protected $fillable = [
        'name',
        'email', 
        'designation',
        'basic_salary',
    ];
}
