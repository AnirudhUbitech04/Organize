<?php

namespace App\Controllers;
use CodeIgniter\RESTful\ResourceController;
use App\Models\CountryModel;
use App\Models\StateModel;
use App\Models\CityModel;
use App\Models\CandidateModel;

class ApiController extends ResourceController
{
    public function getCountries() {
        $model = new CountryModel();
        return $this->respond($model->findAll());
    }

    public function getStates($country_id) {
        $model = new StateModel();
        return $this->respond($model->where('country_id', $country_id)->findAll());
    }

    public function getCities($state_id) {
        $model = new CityModel();
        return $this->respond($model->where('state_id', $state_id)->findAll());
    }

    public function saveCandidateStep1()
    {
        $candidateModel = new CandidateModel();
        $json = $this->request->getJSON(true);

        if (!$json || empty($json['full_name']) || empty($json['email']) || empty($json['phone']) || empty($json['org_id'])) {
            return $this->respond([
                'status' => 400,
                'error' => 'Step 1 fields are required'
            ], 400);
        }

        $data = [
            'full_name' => $json['full_name'],
            'email'     => $json['email'],
            'phone'     => $json['phone'],
            'org_id'    => $json['org_id']   
        ];

        if (!empty($json['candidate_id'])) {
            $candidateModel->update($json['candidate_id'], $data);

            return $this->respond([
                'status' => 'success',
                'candidate_id' => $json['candidate_id'],
                'message' => 'Step 1 updated successfully'
            ]);
        }
        $id = $candidateModel->insert($data);

        return $this->respond([
            'status' => 'success',
            'candidate_id' => $id,
            'message' => 'Step 1 inserted successfully'
        ]);
    }

    public function updateCandidateStep2($id)
    {
        $candidateModel = new CandidateModel();

        $org_id = $this->request->getPost('org_id'); 

        $data = [
            'address'    => $this->request->getPost('address'),
            'country_id' => $this->request->getPost('country_id'),
            'state_id'   => $this->request->getPost('state_id'),
            'city_id'    => $this->request->getPost('city_id'),
            'pincode'    => $this->request->getPost('pincode'),
            'org_id'     => $org_id
        ];

      
        $file = $this->request->getFile('profile_image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/', $newName);
            $data['profile_image'] = $newName;
        }

        $candidateModel->update($id, $data);

        return $this->respond([
            'status' => 'success',
            'candidate_id' => $id,
            'message' => 'Step 2 updated successfully'
        ]);
    }

   
    public function getLastCandidate($org_id)
    {
        $candidateModel = new CandidateModel();

        $candidate = $candidateModel->where('org_id', $org_id)
            ->orderBy('id', 'DESC')
            ->first();

        return $this->respond([
            'status' => 'success',
            'candidate' => $candidate
        ]);
    }
}
