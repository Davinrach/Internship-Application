<?php
namespace App\Models;
use CodeIgniter\Model;

class RoleMenuModel extends Model
{
    protected $table            = 'role_menus';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['role_id', 'menu_id'];
    protected $useTimestamps    = true;
}
