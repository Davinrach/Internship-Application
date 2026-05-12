<?php
namespace App\Models;
use CodeIgniter\Model;

class MenuGroupModel extends Model
{
    protected $table            = 'menu_groups';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'icon', 'order_no'];
    protected $useTimestamps    = true;
}
