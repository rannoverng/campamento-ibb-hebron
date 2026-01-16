<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    public $timestamps = false;

    protected $fillable = ['camp_id','group_id','camper_id','assigned_at'];

    protected $casts = [
        'assigned_at' => 'datetime',
    ];

    public function camp()
    {
        return $this->belongsTo(Camp::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function camper()
    {
        return $this->belongsTo(Camper::class);
    }
}
