<?php
namespace App\Models;
use CodeIgniter\Model;

class CountryModel extends Model {
    protected $table = 'country_master';
    protected $primaryKey = 'id';   
    protected $allowedFields = ['country_name'];
}

