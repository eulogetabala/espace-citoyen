<?php

namespace App\Models;

use CodeIgniter\Model;

class ConsultationModel extends Model
{
    protected $table      = 'consultations';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['title', 'description', 'image_url', 'status', 'theme_slug', 'appreciations'];

    protected $useTimestamps = false;

    public function getConsultationsWithStats()
    {
        return $this->select('consultations.*')
                    ->select('(SELECT COUNT(*) FROM opinions o WHERE o.consultation_id = consultations.id) AS nb_responses')
                    ->select('(SELECT COUNT(DISTINCT o.user_id) FROM opinions o WHERE o.consultation_id = consultations.id) AS nb_participants')
                    ->orderBy('consultations.created_at', 'DESC');
    }
}
