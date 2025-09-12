<?php

namespace App\Models;
use CodeIgniter\Model;

class CandidateModel extends Model
{
    protected $table = 'candidates';
    protected $primaryKey = 'id';     

    protected $allowedFields = [
        'full_name',
        'email',
        'phone',
        'address',
        'country_id',
        'state_id',
        'city_id',
        'pincode',
        'profile_image',
        'org_id'  
    ];
}
