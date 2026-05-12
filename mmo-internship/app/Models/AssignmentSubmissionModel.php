<?php

namespace App\Models;

use CodeIgniter\Model;

class AssignmentSubmissionModel extends Model
{
    protected $table            = 'assignment_submissions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id', 'assignment_id', 'user_id', 'submission_link', 
        'submission_file', 'feedback', 'score', 'status'
    ];
    protected $useTimestamps    = true;
}
