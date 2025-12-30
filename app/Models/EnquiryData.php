<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnquiryData extends Model
{
    protected $table = 'enquiry_data';

   protected $fillable = [
    'name',
    'email',
    'phone',
    
];
}
