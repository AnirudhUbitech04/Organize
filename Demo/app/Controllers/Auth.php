<?php
namespace App\Controllers;
use CodeIgniter\RESTful\ResourceController;
use App\Models\OrganizationModel;

class Auth extends ResourceController
{
    protected $format = 'json';

    public function login()
    {
        $rules = [
            'organization_name' => 'required',
            'email' => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $orgModel = new OrganizationModel();
        $org = $orgModel->where('organization_name', $this->request->getVar('organization_name'))
                        ->where('email', $this->request->getVar('email'))
                        ->first();

        if (!$org) {
            return $this->failNotFound('Organization or Email not found');
        }

        if (!password_verify($this->request->getVar('password'), $org['password'])) {
            return $this->fail('Invalid password');
        }

        return $this->respond([
            'status' => 200,
            'message' => 'Login successful',
            'data' => $org
        ]);
    }
}
