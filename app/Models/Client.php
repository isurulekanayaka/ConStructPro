<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'nic_no',
        'f_name',
        'l_name',
        'dob',
        'address',
        'gender',
        'primary_contact',
        'secondary_contact',
        'email',
        'profile_img',
        'nic_img',
        'bank_img',
        'agreement',
        'site_plan',
        'note',
    ];
}
