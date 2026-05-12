<?php
namespace App\Models;
use CodeIgniter\Model;

class AttendanceModel extends Model
{
    protected $table            = 'attendances';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id', 'user_id', 'date', 'check_in', 'check_out', 
        'status', 'notes', 'image_proof', 'latitude', 'longitude',
        'is_approved', 'approved_by', 'approved_at'
    ];
    protected $useTimestamps    = true;
}
