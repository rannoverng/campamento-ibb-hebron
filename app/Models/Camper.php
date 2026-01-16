<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Camper extends Model
{   
    use HasFactory;
    protected $fillable = [
        'church_id','dni','first_name','last_name','birth_date','sex',
        'believer','education_level','phone','notes'
    ];

    protected $casts = [
        'believer' => 'boolean',
        'birth_date' => 'date',
    ];

    public function church()
    {
        return $this->belongsTo(Church::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}
