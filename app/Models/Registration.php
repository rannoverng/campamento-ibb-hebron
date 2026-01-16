<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    public $timestamps = false;

    protected $fillable = ['camp_id','camper_id','registered_at','status'];

    protected $casts = [
        'registered_at' => 'datetime',
    ];

    public function camp()
    {
        return $this->belongsTo(Camp::class);
    }

    public function camper()
    {
        return $this->belongsTo(Camper::class);
    }
}
