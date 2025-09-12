<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\OrganizationModel;

class OrganizationController extends BaseController
{
    protected $model;
    protected $session;

    public function __construct()
    {
        $this->model = new OrganizationModel();
        $this->session = session(); 
    }

    public function login()
    {
        $json = $this->request->getJSON(true);

        if (!isset($json['org_name'], $json['email'], $json['password'])) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'org_name, email and password are required'
            ])->setStatusCode(400);
        }

      
        $today = date('w'); 
        $dayOfMonth = date('j');
        $weekOfMonth = ceil($dayOfMonth / 7); 

        if ($today == 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Login is not allowed on Sundays!'
            ])->setStatusCode(403);
        }

        if ($today == 6 && ($weekOfMonth == 1 || $weekOfMonth == 3)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Login is not allowed on 1st and 3rd Saturday!'
            ])->setStatusCode(403);
        }

      
        $user = $this->model
                     ->where('email', $json['email'])
                     ->where('org_name', $json['org_name'])
                     ->first();

        if (!$user || $user['password'] !== $json['password']) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid credentials'
            ])->setStatusCode(401);
        }

       
        $this->model->update($user['id'], [
            'login_time'  => date('Y-m-d H:i:s'),
            'logout_time' => null
        ]);

        $this->session->set([
            'user_id'   => $user['id'],
            'org_id'    => $user['id'],
            'org_name'  => $user['org_name'],
            'email'     => $user['email'],
            'isLoggedIn'=> true
        ]);

        $token = base64_encode($json['email'] . ':' . time());

        return $this->response->setJSON([
            'status' => 'success',
            'token'  => $token,
            'user'   => [
                'id'       => $user['id'],
                'org_name' => $user['org_name'],
                'email'    => $user['email']
            ]
        ]);
    }

    public function logout()
    {
        $json = $this->request->getJSON(true);
        $userId = $json['user_id'] ?? null;

        if (!$userId) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'user_id is required for logout'
            ])->setStatusCode(400);
        }

        $user = $this->model->find($userId);
        if (!$user) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'User not found'
            ])->setStatusCode(404);
        }


        $this->model->update($userId, [
            'logout_time' => date('Y-m-d H:i:s')
        ]);

        $this->session->destroy();

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Logged out successfully'
        ]);
    }
}
