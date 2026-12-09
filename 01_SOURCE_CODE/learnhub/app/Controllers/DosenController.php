<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Libraries\SpreadsheetExport;
use App\Models\AnnouncementModel;
use App\Models\AssignmentModel;
use App\Models\CourseModel;
use App\Models\GradeModel;
use App\Models\MaterialModel;
use App\Models\SubmissionModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class DosenController extends BaseController
{
    private function assertOwnsCourse(int $courseId): array
    {
        $course = (new CourseModel())->findDetail($courseId);
        if (! $course) {
            throw PageNotFoundException::forPageNotFound('Mata kuliah tidak ditemukan.');
        }
        if ((int) $course['instructor_id'] !== (int) session()->get('user_id')) {
            throw new \CodeIgniter\Security\Exceptions\SecurityException('Anda bukan dosen pengampu mata kuliah ini.', 403);
        }

        return $course;
    }

    public function dashboard(): string
    {
        $userId      = (int) session()->get('user_id');
        $db          = db_connect();
        $courses     = (new CourseModel())->listWithStats($userId);
        $courseIds   = array_column($courses, 'id');
        $pendingSubs = [];

        if ($courseIds !== []) {
            $pendingSubs = $db->table('submissions s')
                ->select('s.*, u.name AS student_name, u.identifier_code AS student_nrp, a.title AS assignment_title, a.id AS assignment_id, c.code AS course_code')
                ->join('assignments a', 'a.id = s.assignment_id')
                ->join('courses c', 'c.id = a.course_id')
                ->join('users u', 'u.id = s.student_id')
                ->whereIn('c.id', $courseIds)
                ->where('s.status', 'submitted')
                ->orderBy('s.submitted_at', 'DESC')
                ->limit(10)
                ->get()
                ->getResultArray();
        }

        $totalStudents    = array_sum(array_map('intval', array_column($courses, 'student_count')));
        $totalMaterials   = array_sum(array_map('intval', array_column($courses, 'material_count')));
        $totalAssignments = array_sum(array_map('intval', array_column($courses, 'assignment_count')));

        return view('dosen/dashboard', [
            'title'            => 'Dashboard Dosen — LEARNHUB',
            'courses'          => $courses,
            'pendingSubs'      => $pendingSubs,
            'totalStudents'    => $totalStudents,
            'totalMaterials'   => $totalMaterials,
            'totalAssignments' => $totalAssignments,
        ]);
    }

    public function courses(): string
    {
        $userId  = (int) session()->get('user_id');
        $courses = (new CourseModel())->listWithStats($userId);

        return view('dosen/courses/index', [
            'title'   => 'Kelas yang Diampu — LEARNHUB',
            'courses' => $courses,
        ]);
    }

    public function courseDetail(int $courseId): string
    {
        $course = $this->assertOwnsCourse($courseId);
        $db     = db_connect();

        $materials = $db->table('materials')
            ->where('course_id', $courseId)
            ->orderBy('week_number', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $assignments = $db->table('assignments a')
            ->select('a.*,
                (SELECT COUNT(*) FROM submissions s WHERE s.assignment_id = a.id) AS submission_count,
                (SELECT COUNT(*) FROM submissions s2 WHERE s2.assignment_id = a.id AND s2.status = "graded") AS graded_count')
            ->where('a.course_id', $courseId)
            ->orderBy('a.due_date', 'ASC')
            ->get()
            ->getResultArray();

        $students = $db->table('course_enrollments ce')
            ->select('u.id, u.name, u.email, u.identifier_code, ce.enrolled_at')
            ->join('users u', 'u.id = ce.student_id')
            ->where('ce.course_id', $courseId)
            ->where('ce.status', 'active')
            ->orderBy('u.name', 'ASC')
            ->get()
            ->getResultArray();

        $announcements = $db->table('announcements')
            ->where('course_id', $courseId)
            ->orderBy('is_pinned', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('dosen/courses/detail', [
            'title'         => $course['code'] . ' — ' . $course['title'],
            'course'        => $course,
            'materials'     => $materials,
            'assignments'   => $assignments,
            'students'      => $students,
            'announcements' => $announcements,
        ]);
    }

    public function storeAnnouncement(int $courseId): RedirectResponse
    {
        $this->assertOwnsCourse($courseId);

        $rules = [
            'title'   => 'required|min_length[3]|max_length[180]',
            'content' => 'required|min_length[5]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new AnnouncementModel())->insert([
            'course_id' => $courseId,
            'author_id' => (int) session()->get('user_id'),
            'title'     => trim((string) $this->request->getPost('title')),
            'content'   => trim((string) $this->request->getPost('content')),
            'is_pinned' => $this->request->getPost('is_pinned') ? 1 : 0,
        ]);

        ActivityLogger::log('ANNOUNCEMENT_CREATE', 'Membuat pengumuman kelas: ' . trim((string) $this->request->getPost('title')), 'course', $courseId);

        return redirect()->to("/dosen/courses/{$courseId}")->with('success', 'Pengumuman kelas berhasil dipublikasikan.');
    }

    public function createMaterialForm(int $courseId): string
    {
        $course = $this->assertOwnsCourse($courseId);

        return view('dosen/materials/form', [
            'title'    => 'Tambah Materi — ' . $course['code'],
            'course'   => $course,
            'material' => null,
        ]);
    }

    public function storeMaterial(int $courseId): RedirectResponse
    {
        $this->assertOwnsCourse($courseId);
        $type = (string) $this->request->getPost('type');

        $rules = [
            'title'       => 'required|min_length[3]|max_length[180]',
            'week_number' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[16]',
            'type'        => 'required|in_list[file,link]',
        ];

        if ($type === 'link') {
            $rules['external_url'] = 'required|valid_url_strict|max_length[500]';
        } else {
            $rules['material_file'] = 'uploaded[material_file]|max_size[material_file,10240]|ext_in[material_file,pdf,doc,docx,ppt,pptx,txt,zip]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'course_id'   => $courseId,
            'uploaded_by' => (int) session()->get('user_id'),
            'title'       => trim((string) $this->request->getPost('title')),
            'description' => trim((string) $this->request->getPost('description')),
            'week_number' => (int) $this->request->getPost('week_number'),
            'type'        => $type,
        ];

        if ($type === 'link') {
            $data['external_url'] = trim((string) $this->request->getPost('external_url'));
        } else {
            $file = $this->request->getFile('material_file');
            $dir  = WRITEPATH . 'uploads/materials';
            if (! is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            $newName = $file->getRandomName();
            $file->move($dir, $newName);

            $data['file_path']     = $newName;
            $data['original_name'] = $file->getClientName();
            $data['mime_type']     = $file->getClientMimeType();
            $data['file_size']     = $file->getSize();
        }

        $id = (new MaterialModel())->insert($data, true);
        ActivityLogger::log('MATERIAL_UPLOAD', 'Menambahkan materi: ' . $data['title'], 'material', (int) $id);

        return redirect()->to("/dosen/courses/{$courseId}")->with('success', 'Materi pembelajaran berhasil ditambahkan.');
    }

    public function editMaterialForm(int $materialId): string
    {
        $material = (new MaterialModel())->find($materialId);
        if (! $material) {
            throw PageNotFoundException::forPageNotFound('Materi tidak ditemukan.');
        }
        $course = $this->assertOwnsCourse((int) $material['course_id']);

        return view('dosen/materials/form', [
            'title'    => 'Edit Materi — ' . $course['code'],
            'course'   => $course,
            'material' => $material,
        ]);
    }

    public function updateMaterial(int $materialId): RedirectResponse
    {
        $materialModel = new MaterialModel();
        $material      = $materialModel->find($materialId);
        if (! $material) {
            throw PageNotFoundException::forPageNotFound('Materi tidak ditemukan.');
        }
        $courseId = (int) $material['course_id'];
        $this->assertOwnsCourse($courseId);

        $type  = (string) $this->request->getPost('type');
        $rules = [
            'title'       => 'required|min_length[3]|max_length[180]',
            'week_number' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[16]',
            'type'        => 'required|in_list[file,link]',
        ];

        $file = $this->request->getFile('material_file');
        if ($type === 'link') {
            $rules['external_url'] = 'required|valid_url_strict|max_length[500]';
        } elseif ($file && $file->isValid()) {
            $rules['material_file'] = 'max_size[material_file,10240]|ext_in[material_file,pdf,doc,docx,ppt,pptx,txt,zip]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'title'       => trim((string) $this->request->getPost('title')),
            'description' => trim((string) $this->request->getPost('description')),
            'week_number' => (int) $this->request->getPost('week_number'),
            'type'        => $type,
        ];

        if ($type === 'link') {
            $data['external_url'] = trim((string) $this->request->getPost('external_url'));
        } elseif ($file && $file->isValid() && ! $file->hasMoved()) {
            $dir = WRITEPATH . 'uploads/materials';
            if (! is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            $newName = $file->getRandomName();
            $file->move($dir, $newName);
            $data['file_path']     = $newName;
            $data['original_name'] = $file->getClientName();
            $data['mime_type']     = $file->getClientMimeType();
            $data['file_size']     = $file->getSize();
            $data['external_url']  = null;
        }

        $materialModel->update($materialId, $data);
        ActivityLogger::log('MATERIAL_UPDATE', 'Memperbarui materi: ' . $data['title'], 'material', $materialId);

        return redirect()->to("/dosen/courses/{$courseId}")->with('success', 'Materi berhasil diperbarui.');
    }

    public function deleteMaterial(int $materialId): RedirectResponse
    {
        $materialModel = new MaterialModel();
        $material      = $materialModel->find($materialId);
        if (! $material) {
            throw PageNotFoundException::forPageNotFound('Materi tidak ditemukan.');
        }
        $courseId = (int) $material['course_id'];
        $this->assertOwnsCourse($courseId);

        if (! empty($material['file_path'])) {
            $path = WRITEPATH . 'uploads/materials/' . basename((string) $material['file_path']);
            if (is_file($path)) {
                @unlink($path);
            }
        }

        $materialModel->delete($materialId);
        ActivityLogger::log('MATERIAL_DELETE', 'Menghapus materi: ' . $material['title'], 'material', $materialId);

        return redirect()->to("/dosen/courses/{$courseId}")->with('success', 'Materi berhasil dihapus.');
    }

    public function createAssignmentForm(int $courseId): string
    {
        $course = $this->assertOwnsCourse($courseId);

        return view('dosen/assignments/form', [
            'title'      => 'Buat Tugas Baru — ' . $course['code'],
            'course'     => $course,
            'assignment' => null,
        ]);
    }

    public function storeAssignment(int $courseId): RedirectResponse
    {
        $this->assertOwnsCourse($courseId);

        $rules = [
            'title'        => 'required|min_length[3]|max_length[180]',
            'instructions' => 'required|min_length[10]',
            'due_date'     => 'required',
            'max_score'    => 'required|integer|greater_than_equal_to[10]|less_than_equal_to[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $dueRaw = str_replace('T', ' ', (string) $this->request->getPost('due_date'));
        if (strlen($dueRaw) === 16) {
            $dueRaw .= ':00';
        }

        $id = (new AssignmentModel())->insert([
            'course_id'    => $courseId,
            'created_by'   => (int) session()->get('user_id'),
            'title'        => trim((string) $this->request->getPost('title')),
            'instructions' => trim((string) $this->request->getPost('instructions')),
            'due_date'     => $dueRaw,
            'max_score'    => (int) $this->request->getPost('max_score'),
            'allow_late'   => $this->request->getPost('allow_late') ? 1 : 0,
        ], true);

        ActivityLogger::log('ASSIGNMENT_CREATE', 'Membuat tugas baru: ' . trim((string) $this->request->getPost('title')), 'assignment', (int) $id);

        return redirect()->to("/dosen/courses/{$courseId}")->with('success', 'Tugas baru berhasil dibuat.');
    }

    public function editAssignmentForm(int $assignmentId): string
    {
        $assignment = (new AssignmentModel())->find($assignmentId);
        if (! $assignment) {
            throw PageNotFoundException::forPageNotFound('Tugas tidak ditemukan.');
        }
        $course = $this->assertOwnsCourse((int) $assignment['course_id']);

        return view('dosen/assignments/form', [
            'title'      => 'Edit Tugas — ' . $course['code'],
            'course'     => $course,
            'assignment' => $assignment,
        ]);
    }

    public function updateAssignment(int $assignmentId): RedirectResponse
    {
        $assignmentModel = new AssignmentModel();
        $assignment      = $assignmentModel->find($assignmentId);
        if (! $assignment) {
            throw PageNotFoundException::forPageNotFound('Tugas tidak ditemukan.');
        }
        $courseId = (int) $assignment['course_id'];
        $this->assertOwnsCourse($courseId);

        $rules = [
            'title'        => 'required|min_length[3]|max_length[180]',
            'instructions' => 'required|min_length[10]',
            'due_date'     => 'required',
            'max_score'    => 'required|integer|greater_than_equal_to[10]|less_than_equal_to[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $dueRaw = str_replace('T', ' ', (string) $this->request->getPost('due_date'));
        if (strlen($dueRaw) === 16) {
            $dueRaw .= ':00';
        }

        $assignmentModel->update($assignmentId, [
            'title'        => trim((string) $this->request->getPost('title')),
            'instructions' => trim((string) $this->request->getPost('instructions')),
            'due_date'     => $dueRaw,
            'max_score'    => (int) $this->request->getPost('max_score'),
            'allow_late'   => $this->request->getPost('allow_late') ? 1 : 0,
        ]);

        ActivityLogger::log('ASSIGNMENT_UPDATE', 'Memperbarui tugas: ' . trim((string) $this->request->getPost('title')), 'assignment', $assignmentId);

        return redirect()->to("/dosen/courses/{$courseId}")->with('success', 'Tugas berhasil diperbarui.');
    }

    public function deleteAssignment(int $assignmentId): RedirectResponse
    {
        $assignmentModel = new AssignmentModel();
        $assignment      = $assignmentModel->find($assignmentId);
        if (! $assignment) {
            throw PageNotFoundException::forPageNotFound('Tugas tidak ditemukan.');
        }
        $courseId = (int) $assignment['course_id'];
        $this->assertOwnsCourse($courseId);

        $assignmentModel->delete($assignmentId);
        ActivityLogger::log('ASSIGNMENT_DELETE', 'Menghapus tugas: ' . $assignment['title'], 'assignment', $assignmentId);

        return redirect()->to("/dosen/courses/{$courseId}")->with('success', 'Tugas berhasil dihapus.');
    }

    public function submissions(int $assignmentId): string
    {
        $assignment = (new AssignmentModel())->find($assignmentId);
        if (! $assignment) {
            throw PageNotFoundException::forPageNotFound('Tugas tidak ditemukan.');
        }
        $course = $this->assertOwnsCourse((int) $assignment['course_id']);

        $submissions = db_connect()->table('submissions s')
            ->select('s.*, u.name AS student_name, u.identifier_code AS student_nrp, u.email AS student_email, g.id AS grade_id, g.score, g.feedback, g.graded_at')
            ->join('users u', 'u.id = s.student_id')
            ->join('grades g', 'g.submission_id = s.id', 'left')
            ->where('s.assignment_id', $assignmentId)
            ->orderBy('s.submitted_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('dosen/submissions/index', [
            'title'       => 'Pengumpulan Tugas — ' . $assignment['title'],
            'course'      => $course,
            'assignment'  => $assignment,
            'submissions' => $submissions,
        ]);
    }

    public function gradeSubmission(int $submissionId): RedirectResponse
    {
        $db         = db_connect();
        $submission = $db->table('submissions s')
            ->select('s.*, a.course_id, a.max_score, a.title AS assignment_title')
            ->join('assignments a', 'a.id = s.assignment_id')
            ->where('s.id', $submissionId)
            ->get()
            ->getRowArray();

        if (! $submission) {
            throw PageNotFoundException::forPageNotFound('Pengumpulan tugas tidak ditemukan.');
        }

        $this->assertOwnsCourse((int) $submission['course_id']);

        $maxScore = (int) $submission['max_score'];
        $rules    = [
            'score'    => "required|numeric|greater_than_equal_to[0]|less_than_equal_to[{$maxScore}]",
            'feedback' => 'permit_empty|max_length[1000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $score      = (float) $this->request->getPost('score');
        $feedback   = trim((string) $this->request->getPost('feedback'));
        $gradeModel = new GradeModel();
        $existing   = $gradeModel->where('submission_id', $submissionId)->first();

        $gradePayload = [
            'submission_id' => $submissionId,
            'graded_by'     => (int) session()->get('user_id'),
            'score'         => $score,
            'feedback'      => $feedback,
            'graded_at'     => date('Y-m-d H:i:s'),
        ];

        if ($existing) {
            $gradeModel->update((int) $existing['id'], $gradePayload);
        } else {
            $gradeModel->insert($gradePayload);
        }

        (new SubmissionModel())->update($submissionId, ['status' => 'graded']);
        ActivityLogger::log('SUBMISSION_GRADE', "Memberikan nilai {$score} pada tugas {$submission['assignment_title']}.", 'submission', $submissionId);

        return redirect()->to('/dosen/assignments/' . $submission['assignment_id'] . '/submissions')
            ->with('success', 'Nilai dan feedback mahasiswa berhasil disimpan.');
    }

    private function buildGradebookData(int $courseId): array
    {
        $db          = db_connect();
        $assignments = $db->table('assignments')->where('course_id', $courseId)->orderBy('id', 'ASC')->get()->getResultArray();
        $students    = $db->table('course_enrollments ce')
            ->select('u.id, u.name, u.identifier_code, u.email')
            ->join('users u', 'u.id = ce.student_id')
            ->where('ce.course_id', $courseId)
            ->where('ce.status', 'active')
            ->orderBy('u.name', 'ASC')
            ->get()
            ->getResultArray();

        $scoresRaw = $db->table('submissions s')
            ->select('s.student_id, s.assignment_id, g.score, s.is_late')
            ->join('assignments a', 'a.id = s.assignment_id')
            ->join('grades g', 'g.submission_id = s.id', 'left')
            ->where('a.course_id', $courseId)
            ->get()
            ->getResultArray();

        $scoreMap = [];
        foreach ($scoresRaw as $row) {
            $scoreMap[(int) $row['student_id']][(int) $row['assignment_id']] = [
                'score'   => $row['score'] !== null ? (float) $row['score'] : null,
                'is_late' => (int) $row['is_late'],
            ];
        }

        return ['assignments' => $assignments, 'students' => $students, 'scoreMap' => $scoreMap];
    }

    public function gradebook(int $courseId): string
    {
        $course = $this->assertOwnsCourse($courseId);
        $data   = $this->buildGradebookData($courseId);

        return view('dosen/gradebook/index', [
            'title'       => 'Rekap Nilai — ' . $course['code'],
            'course'      => $course,
            'assignments' => $data['assignments'],
            'students'    => $data['students'],
            'scoreMap'    => $data['scoreMap'],
        ]);
    }

    public function exportGradebookCsv(int $courseId): ResponseInterface
    {
        $course  = $this->assertOwnsCourse($courseId);
        $data    = $this->buildGradebookData($courseId);
        $columns = [
            ['title' => 'NRP', 'key' => 'nrp'],
            ['title' => 'Nama Mahasiswa', 'key' => 'name'],
        ];
        foreach ($data['assignments'] as $a) {
            $columns[] = ['title' => $a['title'], 'key' => 'a_' . $a['id']];
        }
        $columns[] = ['title' => 'Rata-Rata', 'key' => 'avg'];

        $rows = [];
        foreach ($data['students'] as $st) {
            $row    = ['nrp' => $st['identifier_code'], 'name' => $st['name']];
            $scores = [];
            foreach ($data['assignments'] as $a) {
                $cell = $data['scoreMap'][(int) $st['id']][(int) $a['id']] ?? null;
                if ($cell && $cell['score'] !== null) {
                    $row['a_' . $a['id']] = number_format($cell['score'], 2);
                    $scores[]             = $cell['score'];
                } else {
                    $row['a_' . $a['id']] = '-';
                }
            }
            $row['avg'] = $scores !== [] ? number_format(array_sum($scores) / count($scores), 2) : '0.00';
            $rows[]     = $row;
        }

        return SpreadsheetExport::downloadCsv(
            $this->response,
            'Gradebook_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $course['code']) . '.csv',
            $columns,
            $rows
        );
    }
}
