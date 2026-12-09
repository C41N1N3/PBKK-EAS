<?php

namespace App\Models;

use CodeIgniter\Model;

class SubmissionModel extends Model
{
    protected $table         = 'submissions';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'assignment_id',
        'student_id',
        'answer_text',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'submitted_at',
        'is_late',
        'status',
    ];
}
