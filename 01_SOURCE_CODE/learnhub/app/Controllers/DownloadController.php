<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class DownloadController extends BaseController
{
    public function material(int $materialId): ResponseInterface
    {
        $db       = db_connect();
        $material = $db->table('materials m')
            ->select('m.*, c.instructor_id')
            ->join('courses c', 'c.id = m.course_id')
            ->where('m.id', $materialId)
            ->get()
            ->getRowArray();

        if (! $material || $material['type'] !== 'file' || empty($material['file_path'])) {
            throw PageNotFoundException::forPageNotFound('Berkas materi tidak ditemukan.');
        }

        $userId = (int) session()->get('user_id');
        $role   = (string) session()->get('role');

        if ($role === 'dosen' && (int) $material['instructor_id'] !== $userId) {
            return $this->response->setStatusCode(403)->setBody(view('errors/html/error_403', ['role' => $role, 'allowed' => ['dosen pengampu']]));
        }

        if ($role === 'mahasiswa') {
            $enrolled = $db->table('course_enrollments')
                ->where('course_id', (int) $material['course_id'])
                ->where('student_id', $userId)
                ->where('status', 'active')
                ->countAllResults();
            if ($enrolled === 0) {
                return $this->response->setStatusCode(403)->setBody(view('errors/html/error_403', ['role' => $role, 'allowed' => ['peserta kelas']]));
            }
        }

        $safeName = basename((string) $material['file_path']);
        $fullPath = WRITEPATH . 'uploads/materials/' . $safeName;
        if (! is_file($fullPath)) {
            throw PageNotFoundException::forPageNotFound('Berkas fisik materi tidak tersedia.');
        }

        return $this->response->download($fullPath, null)->setFileName($material['original_name'] ?: $safeName);
    }

    public function submission(int $submissionId): ResponseInterface
    {
        $db         = db_connect();
        $submission = $db->table('submissions s')
            ->select('s.*, a.course_id, c.instructor_id')
            ->join('assignments a', 'a.id = s.assignment_id')
            ->join('courses c', 'c.id = a.course_id')
            ->where('s.id', $submissionId)
            ->get()
            ->getRowArray();

        if (! $submission || empty($submission['file_path'])) {
            throw PageNotFoundException::forPageNotFound('Berkas pengumpulan tugas tidak ditemukan.');
        }

        $userId = (int) session()->get('user_id');
        $role   = (string) session()->get('role');

        $allowed = ($role === 'admin')
            || ($role === 'dosen' && (int) $submission['instructor_id'] === $userId)
            || ($role === 'mahasiswa' && (int) $submission['student_id'] === $userId);

        if (! $allowed) {
            return $this->response->setStatusCode(403)->setBody(view('errors/html/error_403', ['role' => $role, 'allowed' => ['pemilik / dosen pengampu']]));
        }

        $safeName = basename((string) $submission['file_path']);
        $fullPath = WRITEPATH . 'uploads/submissions/' . $safeName;
        if (! is_file($fullPath)) {
            throw PageNotFoundException::forPageNotFound('Berkas fisik pengumpulan tidak tersedia.');
        }

        return $this->response->download($fullPath, null)->setFileName($submission['original_name'] ?: $safeName);
    }
}
