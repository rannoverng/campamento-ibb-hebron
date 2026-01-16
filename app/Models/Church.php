<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Church extends Model
{
    protected $fillable = ['name','city'];

    public function campers()
    {
        return $this->hasMany(Camper::class);
    }
}
