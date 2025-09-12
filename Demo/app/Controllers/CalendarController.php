<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\CalendarModel;
use App\Models\TodoModel;

class CalendarController extends ResourceController
{
    protected $format = 'json';

    protected $calendarModel;
    protected $todoModel;

    public function __construct()
    {
        $this->calendarModel = new CalendarModel();
        $this->todoModel = new TodoModel();
    }

  
    public function getLogs($date)
    {
       $session = session();
$orgId = $session->get('user_id');

if (!$orgId) {
    return $this->failUnauthorized('Not logged in');
}


        $logs = $this->calendarModel->where('org_id', $orgId)
                                   ->where('created_date', $date)
                                   ->findAll();

        return $this->respond($logs);
    }

  
    public function insertLog()
    {
        $session = session();
        $orgId = $session->get('user_id');

        if (!$orgId) {
            return $this->failUnauthorized('Not logged in');
        }

        $data = $this->request->getJSON(true);
        $date = $data['created_date'] ?? date('Y-m-d');

     
        $existingLog = $this->calendarModel->where('org_id', $orgId)
                                           ->where('created_date', $date)
                                           ->first();

        if ($existingLog) {
            $updateData = [];
            if (isset($data['login_time'])) $updateData['login_time'] = $data['login_time'];
            if (isset($data['logout_time'])) $updateData['logout_time'] = $data['logout_time'];

            if (!empty($updateData)) {
                $this->calendarModel->update($existingLog['calendar_id'], $updateData);
                return $this->respondUpdated(['message' => 'Log updated successfully']);
            }

            return $this->respond(['message' => 'Log already exists for this date']);
        }

        
        $insertData = [
            'org_id'       => $orgId,
            'created_date' => $date,
            'login_time'   => $data['login_time'] ?? null,
            'logout_time'  => $data['logout_time'] ?? null,
        ];

        $this->calendarModel->insert($insertData);

        return $this->respondCreated(['message' => 'Log inserted successfully']);
    }

   
    public function todos()
    {
        return $this->respond($this->todoModel->findAll());
    }


    public function insertTodo()
    {
        $data = $this->request->getJSON(true);
        $this->todoModel->insert($data);
        return $this->respondCreated($data);
    }

    public function updateTodo($id = null)
    {
        $data = $this->request->getJSON(true);
        $this->todoModel->update($id, $data);
        return $this->respond($data);
    }
}
