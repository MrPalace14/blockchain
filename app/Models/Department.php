<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    
    protected $fillable = ['name','email','faculty_id'];

    public function faculty()
{
    return $this->belongsTo(Faculty::class);
}
public function options()
{
    return $this->hasMany(Option::class);
}
}
