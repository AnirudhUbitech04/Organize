<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ModuleModel;

class ModuleController extends BaseController
{
    public function getModules($org_id)
    {
        $model = new ModuleModel();
        $modules = $model->where('org_id', $org_id)->findAll();
        return $this->response->setJSON($modules);
    }

    public function activateModule($org_id, $mod_id)
    {
        $model = new ModuleModel();

        $model->where('org_id', $org_id)
              ->set(['status' => 'inactive'])
              ->update();

        $model->update($mod_id, ['status' => 'active']);

        return $this->response->setJSON(['status'=>'success']);
    }
}