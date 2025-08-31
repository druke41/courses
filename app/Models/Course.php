<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $casts = [
        'start_datetime' => 'datetime',
    ];

    protected $fillable = [
        'name',
        'description',
        'image',
        'language_id',
        'capacity',
        'start_datetime',
    ];

    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id');
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}
