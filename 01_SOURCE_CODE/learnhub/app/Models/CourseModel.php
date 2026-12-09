<?php

namespace App\Models;

use CodeIgniter\Model;

class CourseModel extends Model
{
    protected $table         = 'courses';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'code',
        'title',
        'description',
        'semester',
        'credits',
        'enrollment_key',
        'instructor_id',
        'status',
    ];

    public function listWithStats(?int $instructorId = null, ?string $search = null): array
    {
        $builder = $this->db->table('courses c')
            ->select('c.*, u.name AS instructor_name, u.email AS instructor_email,
                (SELECT COUNT(*) FROM course_enrollments ce WHERE ce.course_id = c.id AND ce.status = "active") AS student_count,
                (SELECT COUNT(*) FROM materials m WHERE m.course_id = c.id) AS material_count,
                (SELECT COUNT(*) FROM assignments a WHERE a.course_id = c.id) AS assignment_count')
            ->join('users u', 'u.id = c.instructor_id');

        if ($instructorId !== null) {
            $builder->where('c.instructor_id', $instructorId);
        }

        if ($search !== null && trim($search) !== '') {
            $q = trim($search);
            $builder->groupStart()
                ->like('c.code', $q)
                ->orLike('c.title', $q)
                ->orLike('u.name', $q)
                ->groupEnd();
        }

        return $builder->orderBy('c.id', 'ASC')->get()->getResultArray();
    }

    public function findDetail(int $courseId): ?array
    {
        return $this->db->table('courses c')
            ->select('c.*, u.name AS instructor_name, u.email AS instructor_email, u.identifier_code AS instructor_code')
            ->join('users u', 'u.id = c.instructor_id')
            ->where('c.id', $courseId)
            ->get()
            ->getRowArray();
    }
}
