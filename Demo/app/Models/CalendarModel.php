<?php
namespace App\Models;
use CodeIgniter\Model;

class CalendarModel extends Model
{
    protected $table = 'calendar';
    protected $primaryKey = 'calendar_id';
    protected $allowedFields = ['org_id','created_date','login_time','logout_time'];
}
