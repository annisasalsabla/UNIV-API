<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['code', 'name', 'credits'];

    // Hide unnecessary fields from API response
    protected $hidden = ['created_at', 'updated_at'];
}
