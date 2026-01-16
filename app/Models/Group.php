<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $fillable = ['camp_id','name','sex','capacity'];

    public function camp()
    {
        return $this->belongsTo(Camp::class);
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }
}
