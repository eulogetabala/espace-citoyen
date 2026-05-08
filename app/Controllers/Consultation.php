<?php

namespace App\Controllers;

use App\Models\ConsultationModel;
use App\Models\OpinionModel;

class Consultation extends BaseController
{
    public function show($id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('consultations c');
        $builder->select('c.*');
        $builder->select('(SELECT COUNT(*) FROM opinions o WHERE o.consultation_id = c.id) AS nb_responses');
        $builder->select('(SELECT COUNT(DISTINCT o.user_id) FROM opinions o WHERE o.consultation_id = c.id) AS nb_participants');
        $builder->where('c.id', $id);
        
        $consultation = $builder->get()->getRowArray();

        if (!$consultation) {
            return redirect()->to('/');
        }

        $isClosed = ($consultation['status'] === 'closed');
        $data['msg'] = '';

        if ($this->request->getMethod() === 'POST' && session()->has('user_id') && !$isClosed) {
            $content = trim($this->request->getPost('content') ?? '');
            if ($content !== '') {
                $opinionModel = new OpinionModel();
                $opinionModel->insert([
                    'consultation_id' => $id,
                    'user_id'         => session()->get('user_id'),
                    'content'         => $content,
                ]);
                $data['msg'] = 'Votre contribution a été publiée avec succès !';
                
                // Refresh consultation data
                return redirect()->to("consultation/$id")->with('success', $data['msg']);
            } else {
                $data['msg'] = 'Le contenu ne peut pas être vide.';
            }
        }

        $data['consultation'] = $consultation;
        $data['isClosed'] = $isClosed;
        
        // Fetch comments
        $builder = $db->table('opinions o');
        $builder->select('o.*, TRIM(CONCAT(COALESCE(u.prenom, ""), " ", COALESCE(u.nom, ""))) AS author_name');
        $builder->join('users u', 'o.user_id = u.id');
        $builder->where('o.consultation_id', $id);
        $builder->orderBy('o.created_at', 'DESC');
        $data['comments'] = $builder->get()->getResultArray();

        $data['title'] = $consultation['title'];
        
        return view('consultation_detail', $data);
    }
}
