<?php

namespace App\Controllers;

use App\Models\CourseModel;

class Home extends BaseController
{
    public function index(): string
    {
        $db          = db_connect();
        $courseModel = new CourseModel();

        $stats = [
            'courses'     => $db->table('courses')->where('status', 'active')->countAllResults(),
            'students'    => $db->table('users')->join('roles', 'roles.id = users.role_id')->where('roles.name', 'mahasiswa')->countAllResults(),
            'instructors' => $db->table('users')->join('roles', 'roles.id = users.role_id')->where('roles.name', 'dosen')->countAllResults(),
            'materials'   => $db->table('materials')->countAllResults(),
        ];

        return view('home/index', [
            'title'   => 'LEARNHUB — Learning Management System',
            'stats'   => $stats,
            'courses' => array_slice($courseModel->listWithStats(), 0, 4),
        ]);
    }
}
