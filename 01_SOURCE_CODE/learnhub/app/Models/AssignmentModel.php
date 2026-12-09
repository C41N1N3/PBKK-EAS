<?php

namespace App\Models;

use CodeIgniter\Model;

class AssignmentModel extends Model
{
    protected $table         = 'assignments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'course_id',
        'created_by',
        'title',
        'instructions',
        'due_date',
        'max_score',
        'allow_late',
    ];
}
