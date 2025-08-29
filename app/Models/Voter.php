<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Voter extends Model
{
    use HasFactory, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'first_name', 'last_name', 'dob', 'mobile', 'email',
        'address', 'taluk', 'district', 'state'
    ];

    protected $casts = [
        'dob' => 'date:Y-m-d', // Optional: cast for formatting or native date
        'created_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id = (string) Str::uuid(); // Assign UUID automatically
        });
    }

    // Optional accessor if you want custom formatted DOB
    public function getDobAttribute($value)
    {
        return Carbon::parse($value)->format('Y-m-d'); // Or 'm/d/Y' as needed
    }
}
