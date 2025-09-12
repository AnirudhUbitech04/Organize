<?php
namespace App\Models;
use CodeIgniter\Model;

class CityModel extends Model {
    protected $table = 'city_master';
    protected $primaryKey = 'id'; 
    protected $allowedFields = ['state_id','city_name'];
}

