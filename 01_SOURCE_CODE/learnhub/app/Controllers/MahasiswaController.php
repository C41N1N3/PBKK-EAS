<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Models\AssignmentModel;
use App\Models\CourseModel;
use App\Models\EnrollmentModel;
use App\Models\SubmissionModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class MahasiswaController extends BaseController
{
    public function dashboard(): string
    {
        $studentId = (int) session()->get('user_id');
        $db        = db_connect();

        $myCourses = $db->table('course_enrollments ce')
            ->select('c.*, u.name AS instructor_name,
                (SELECT COUNT(*) FROM materials m WHERE m.course_id = c.id) AS material_count,
                (SELECT COUNT(*) FROM assignments a WHERE a.course_id = c.id) AS assignment_count')
            ->join('courses c', 'c.id = ce.course_id')
            ->join('users u', 'u.id = c.instructor_id')
            ->where('ce.student_id', $studentId)
            ->where('ce.status', 'active')
            ->orderBy('c.code', 'ASC')
            ->get()
            ->getResultArray();

        $courseIds   = array_column($myCourses, 'id');
        $assignments = [];
        if ($courseIds !== []) {
            $assignments = $db->table('assignments a')
                ->select('a.*, c.code AS course_code, c.title AS course_title, s.id AS submission_id, s.status AS submission_status, s.is_late, g.score')
                ->join('courses c', 'c.id = a.course_id')
                ->join('submissions s', 's.assignment_id = a.id AND s.student_id = ' . $studentId, 'left')
                ->join('grades g', 'g.submission_id = s.id', 'left')
                ->whereIn('a.course_id', $courseIds)
                ->orderBy('a.due_date', 'ASC')
                ->get()
                ->getResultArray();
        }

        $announcements = $db->table('announcements ann')
            ->select('ann.*, c.code AS course_code, u.name AS author_name')
            ->join('courses c', 'c.id = ann.course_id', 'left')
            ->join('users u', 'u.id = ann.author_id')
            ->groupStart()
                ->where('ann.course_id IS NULL', null, false)
                ->orWhereIn('ann.course_id', $courseIds !== [] ? $courseIds : [0])
            ->groupEnd()
            ->orderBy('ann.is_pinned', 'DESC')
            ->orderBy('ann.created_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        $gradedScores = array_values(array_filter(array_column($assignments, 'score'), static fn ($v) => $v !== null));
        $avgScore     = $gradedScores !== [] ? array_sum(array_map('floatval', $gradedScores)) / count($gradedScores) : 0.0;

        return view('mahasiswa/dashboard', [
            'title'         => 'Dashboard Mahasiswa — LEARNHUB',
            'myCourses'     => $myCourses,
            'assignments'   => $assignments,
            'announcements' => $announcements,
            'avgScore'      => $avgScore,
        ]);
    }

    public function courses(): string
    {
        $studentId  = (int) session()->get('user_id');
        $db         = db_connect();
        $allCourses = (new CourseModel())->listWithStats();

        $enrolledIds = array_map(
            'intval',
            array_column(
                $db->table('course_enrollments')
                    ->select('course_id')
                    ->where('student_id', $studentId)
                    ->where('status', 'active')
                    ->get()
                    ->getResultArray(),
                'course_id'
            )
        );

        return view('mahasiswa/courses/index', [
            'title'       => 'Katalog & Kelas Saya — LEARNHUB',
            'courses'     => $allCourses,
            'enrolledIds' => $enrolledIds,
        ]);
    }

    public function joinByCode(): RedirectResponse
    {
        $code = strtoupper(trim((string) $this->request->getPost('enrollment_key')));
        if ($code === '') {
            return redirect()->back()->with('error', 'Masukkan kode kelas terlebih dahulu.');
        }

        $course = (new CourseModel())->where('enrollment_key', $code)->where('status', 'active')->first();
        if (! $course) {
            return redirect()->back()->with('error', 'Kode kelas tidak ditemukan atau kelas sudah diarsipkan.');
        }

        return $this->performEnroll((int) $course['id'], $course['title']);
    }

    public function enroll(int $courseId): RedirectResponse
    {
        $course = (new CourseModel())->where('id', $courseId)->where('status', 'active')->first();
        if (! $course) {
            throw PageNotFoundException::forPageNotFound('Mata kuliah tidak ditemukan.');
        }

        return $this->performEnroll($courseId, $course['title']);
    }

    private function performEnroll(int $courseId, string $courseTitle): RedirectResponse
    {
        $studentId       = (int) session()->get('user_id');
        $enrollmentModel = new EnrollmentModel();
        $existing        = $enrollmentModel->where('course_id', $courseId)->where('student_id', $studentId)->first();

        if ($existing) {
            if ($existing['status'] !== 'active') {
                $enrollmentModel->update((int) $existing['id'], ['status' => 'active', 'enrolled_at' => date('Y-m-d H:i:s')]);
            }

            return redirect()->to("/mahasiswa/courses/{$courseId}")->with('info', 'Anda sudah terdaftar pada kelas ' . $courseTitle . '.');
        }

        $enrollmentModel->insert([
            'course_id'   => $courseId,
            'student_id'  => $studentId,
            'status'      => 'active',
            'enrolled_at' => date('Y-m-d H:i:s'),
        ]);

        ActivityLogger::log('COURSE_ENROLL', 'Bergabung ke kelas ' . $courseTitle, 'course', $courseId);

        return redirect()->to("/mahasiswa/courses/{$courseId}")->with('success', 'Berhasil bergabung ke kelas ' . $courseTitle . '!');
    }

    public function courseDetail(int $courseId): string
    {
        $studentId = (int) session()->get('user_id');
        $db        = db_connect();
        $course    = (new CourseModel())->findDetail($courseId);
        if (! $course) {
            throw PageNotFoundException::forPageNotFound('Mata kuliah tidak ditemukan.');
        }

        $enrolled = $db->table('course_enrollments')
            ->where('course_id', $courseId)
            ->where('student_id', $studentId)
            ->where('status', 'active')
            ->countAllResults();

        if ($enrolled === 0) {
            throw new \CodeIgniter\Security\Exceptions\SecurityException('Anda belum terdaftar pada mata kuliah ini.', 403);
        }

        $materials = $db->table('materials')
            ->where('course_id', $courseId)
            ->orderBy('week_number', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $assignments = $db->table('assignments a')
            ->select('a.*, s.id AS submission_id, s.submitted_at, s.is_late, s.status AS submission_status, g.score, g.feedback')
            ->join('submissions s', 's.assignment_id = a.id AND s.student_id = ' . $studentId, 'left')
            ->join('grades g', 'g.submission_id = s.id', 'left')
            ->where('a.course_id', $courseId)
            ->orderBy('a.due_date', 'ASC')
            ->get()
            ->getResultArray();

        $announcements = $db->table('announcements')
            ->where('course_id', $courseId)
            ->orderBy('is_pinned', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('mahasiswa/courses/detail', [
            'title'         => $course['code'] . ' — ' . $course['title'],
            'course'        => $course,
            'materials'     => $materials,
            'assignments'   => $assignments,
            'announcements' => $announcements,
        ]);
    }

    public function assignmentDetail(int $assignmentId): string
    {
        $studentId  = (int) session()->get('user_id');
        $db         = db_connect();
        $assignment = (new AssignmentModel())->find($assignmentId);
        if (! $assignment) {
            throw PageNotFoundException::forPageNotFound('Tugas tidak ditemukan.');
        }

        $courseId = (int) $assignment['course_id'];
        $enrolled = $db->table('course_enrollments')
            ->where('course_id', $courseId)
            ->where('student_id', $studentId)
            ->where('status', 'active')
            ->countAllResults();

        if ($enrolled === 0) {
            throw new \CodeIgniter\Security\Exceptions\SecurityException('Anda tidak terdaftar di kelas untuk tugas ini.', 403);
        }

        $course     = (new CourseModel())->findDetail($courseId);
        $submission = $db->table('submissions s')
            ->select('s.*, g.score, g.feedback, g.graded_at')
            ->join('grades g', 'g.submission_id = s.id', 'left')
            ->where('s.assignment_id', $assignmentId)
            ->where('s.student_id', $studentId)
            ->get()
            ->getRowArray();

        return view('mahasiswa/assignments/detail', [
            'title'      => $assignment['title'] . ' — LEARNHUB',
            'course'     => $course,
            'assignment' => $assignment,
            'submission' => $submission,
        ]);
    }

    public function submitAssignment(int $assignmentId): RedirectResponse
    {
        $studentId  = (int) session()->get('user_id');
        $db         = db_connect();
        $assignment = (new AssignmentModel())->find($assignmentId);
        if (! $assignment) {
            throw PageNotFoundException::forPageNotFound('Tugas tidak ditemukan.');
        }

        $enrolled = $db->table('course_enrollments')
            ->where('course_id', (int) $assignment['course_id'])
            ->where('student_id', $studentId)
            ->where('status', 'active')
            ->countAllResults();

        if ($enrolled === 0) {
            throw new \CodeIgniter\Security\Exceptions\SecurityException('Anda tidak terdaftar di kelas untuk tugas ini.', 403);
        }

        $now    = date('Y-m-d H:i:s');
        $isLate = strtotime($now) > strtotime((string) $assignment['due_date']) ? 1 : 0;

        if ($isLate === 1 && (int) $assignment['allow_late'] === 0) {
            return redirect()->back()->with('error', 'Tenggat waktu pengumpulan tugas telah berakhir dan pengumpulan terlambat tidak diizinkan.');
        }

        $answerText = trim((string) $this->request->getPost('answer_text'));
        $file       = $this->request->getFile('submission_file');
        $hasFile    = $file && $file->getError() !== UPLOAD_ERR_NO_FILE;

        if ($answerText === '' && ! $hasFile) {
            return redirect()->back()->withInput()->with('error', 'Isi catatan jawaban atau unggah berkas tugas minimal salah satu.');
        }

        if ($hasFile) {
            $rules = [
                'submission_file' => 'uploaded[submission_file]|max_size[submission_file,10240]|ext_in[submission_file,pdf,doc,docx,ppt,pptx,txt,zip]',
            ];
            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
        }

        $submissionModel = new SubmissionModel();
        $existing        = $submissionModel->where('assignment_id', $assignmentId)->where('student_id', $studentId)->first();

        $payload = [
            'assignment_id' => $assignmentId,
            'student_id'    => $studentId,
            'answer_text'   => $answerText,
            'submitted_at'  => $now,
            'is_late'       => $isLate,
            'status'        => $existing && $existing['status'] === 'graded' ? 'graded' : 'submitted',
        ];

        if ($hasFile && $file->isValid() && ! $file->hasMoved()) {
            $dir = WRITEPATH . 'uploads/submissions';
            if (! is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            $newName = $file->getRandomName();
            $file->move($dir, $newName);

            $payload['file_path']     = $newName;
            $payload['original_name'] = $file->getClientName();
            $payload['mime_type']     = $file->getClientMimeType();
            $payload['file_size']     = $file->getSize();
        }

        if ($existing) {
            $submissionModel->update((int) $existing['id'], $payload);
            $subId = (int) $existing['id'];
        } else {
            $subId = (int) $submissionModel->insert($payload, true);
        }

        $statusLabel = $isLate ? 'Terlambat' : 'Tepat Waktu';
        ActivityLogger::log('ASSIGNMENT_SUBMIT', "Mengumpulkan tugas {$assignment['title']} ({$statusLabel}).", 'submission', $subId);

        return redirect()->to("/mahasiswa/assignments/{$assignmentId}")
            ->with('success', "Tugas berhasil dikumpulkan ({$statusLabel}).");
    }

    public function grades(): string
    {
        $studentId = (int) session()->get('user_id');
        $rows      = db_connect()->table('submissions s')
            ->select('c.code AS course_code, c.title AS course_title, a.title AS assignment_title, a.due_date, a.max_score, s.submitted_at, s.is_late, s.status, g.score, g.feedback, g.graded_at')
            ->join('assignments a', 'a.id = s.assignment_id')
            ->join('courses c', 'c.id = a.course_id')
            ->join('grades g', 'g.submission_id = s.id', 'left')
            ->where('s.student_id', $studentId)
            ->orderBy('c.code', 'ASC')
            ->orderBy('a.due_date', 'DESC')
            ->get()
            ->getResultArray();

        $graded = array_values(array_filter($rows, static fn (array $r): bool => $r['score'] !== null));
        $avg    = $graded !== [] ? array_sum(array_map(static fn (array $r): float => (float) $r['score'], $graded)) / count($graded) : 0.0;

        return view('mahasiswa/grades/index', [
            'title' => 'Transkrip Nilai & Feedback — LEARNHUB',
            'rows'  => $rows,
            'avg'   => $avg,
        ]);
    }
}
