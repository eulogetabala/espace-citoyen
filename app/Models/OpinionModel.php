<?php

namespace App\Models;

use CodeIgniter\Model;

class OpinionModel extends Model
{
    protected $table      = 'opinions';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['consultation_id', 'user_id', 'content'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
}
