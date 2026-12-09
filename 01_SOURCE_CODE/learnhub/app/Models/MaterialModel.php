<?php

namespace App\Models;

use CodeIgniter\Model;

class MaterialModel extends Model
{
    protected $table         = 'materials';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'course_id',
        'uploaded_by',
        'title',
        'description',
        'week_number',
        'type',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'external_url',
    ];
}
