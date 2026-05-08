<?php

namespace App\Controllers;

use App\Models\ConsultationModel;

class Home extends BaseController
{
    public function index()
    {
        $consultationModel = new \App\Models\ConsultationModel();
        
        $data['consultations'] = $consultationModel->getConsultationsWithStats()->paginate(10);
        $data['pager'] = $consultationModel->pager;
        
        return view('home', $data);
    }
}
