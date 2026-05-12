<?php
namespace App\Models;

use CodeIgniter\Model;

class LogbookModel extends Model
{
    protected $table            = 'logbooks';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id', 'user_id', 'tanggal', 'detail_kegiatan',
        'catatan_kendala', 'lampiran', 'status', 'feedback_pembimbing',
        'reviewed_by', 'reviewed_at'
    ];
    protected $useTimestamps    = true;
}
