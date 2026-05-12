<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table            = 'notifications';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['id', 'user_id', 'title', 'message', 'link', 'is_read'];
    protected $useTimestamps    = true;
    protected $updatedField     = ''; // No updated_at needed
}
