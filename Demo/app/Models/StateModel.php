<?php
namespace App\Models;
use CodeIgniter\Model;

class StateModel extends Model {
    protected $table = 'state_master';
    protected $primaryKey = 'id'; 
    protected $allowedFields = ['country_id','state_name'];
}

