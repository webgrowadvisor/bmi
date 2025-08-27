<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserReport extends Model
{
    use HasFactory;

    protected $table = 'user_reports';

    protected $fillable = [
        'full_name',
        'gender',
        'dob',
        'height',
        'weight',
        'body_type',
        'email',
        'phone_no',
        'bmi',
        'kwd_token',
        'product_id',
        'unique_token',
        'country',
        'state',
        'city',
        'device_type',
        'os_type',
        'browser',
    ];

    public function product()
    {
        return $this->belongsTo(Blog::class, 'product_id');
    }
    
}
