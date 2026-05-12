<?php
namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['role_id', 'username', 'password', 'full_name', 'email', 'phone_number', 'school_origin', 'position', 'avatar'];
    protected $useTimestamps    = true;
}
