<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Libraries\PdfExport;
use App\Libraries\SpreadsheetExport;
use App\Models\CourseModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class AdminController extends BaseController
{
    public function dashboard(): string
    {
        $db = db_connect();

        $kpis = [
            'total_users'       => $db->table('users')->countAllResults(),
            'active_users'      => $db->table('users')->where('is_active', 1)->countAllResults(),
            'total_courses'     => $db->table('courses')->countAllResults(),
            'active_courses'    => $db->table('courses')->where('status', 'active')->countAllResults(),
            'total_assignments' => $db->table('assignments')->countAllResults(),
            'total_submissions' => $db->table('submissions')->countAllResults(),
            'avg_score'         => (float) ($db->table('grades')->selectAvg('score')->get()->getRowArray()['score'] ?? 0),
        ];

        $roleDistribution = $db->table('roles r')
            ->select('r.label, COUNT(u.id) AS total')
            ->join('users u', 'u.role_id = r.id', 'left')
            ->groupBy('r.id')
            ->orderBy('r.id', 'ASC')
            ->get()
            ->getResultArray();

        $courseStats = $db->table('courses c')
            ->select('c.code, c.title, COUNT(DISTINCT ce.id) AS students, COUNT(DISTINCT s.id) AS submissions')
            ->join('course_enrollments ce', 'ce.course_id = c.id AND ce.status = "active"', 'left')
            ->join('assignments a', 'a.course_id = c.id', 'left')
            ->join('submissions s', 's.assignment_id = a.id', 'left')
            ->groupBy('c.id')
            ->orderBy('c.id', 'ASC')
            ->get()
            ->getResultArray();

        $recentLogs = $db->table('activity_logs al')
            ->select('al.*, u.name AS user_name')
            ->join('users u', 'u.id = al.user_id', 'left')
            ->orderBy('al.created_at', 'DESC')
            ->limit(8)
            ->get()
            ->getResultArray();

        return view('admin/dashboard', [
            'title'            => 'Dashboard Admin — LEARNHUB',
            'kpis'             => $kpis,
            'roleDistribution' => $roleDistribution,
            'courseStats'      => $courseStats,
            'recentLogs'       => $recentLogs,
        ]);
    }

    public function users(): string
    {
        $roleFilter = $this->request->getGet('role');
        $search     = $this->request->getGet('q');
        $userModel  = new UserModel();

        return view('admin/users/index', [
            'title'      => 'Manajemen Pengguna — LEARNHUB',
            'users'      => $userModel->listWithRoles(is_string($roleFilter) ? $roleFilter : null, is_string($search) ? $search : null),
            'roleFilter' => is_string($roleFilter) ? $roleFilter : '',
            'search'     => is_string($search) ? $search : '',
        ]);
    }

    public function createUserForm(): string
    {
        $roles = db_connect()->table('roles')->orderBy('id', 'ASC')->get()->getResultArray();

        return view('admin/users/form', [
            'title' => 'Tambah Pengguna — LEARNHUB',
            'roles' => $roles,
            'user'  => null,
        ]);
    }

    public function storeUser(): RedirectResponse
    {
        $rules = [
            'name'            => 'required|min_length[3]|max_length[120]',
            'email'           => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'role_id'         => 'required|is_natural_no_zero',
            'identifier_code' => 'permit_empty|max_length[32]',
            'password'        => 'required|min_length[8]|max_length[100]',
            'is_active'       => 'in_list[0,1]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $id        = $userModel->insert([
            'role_id'         => (int) $this->request->getPost('role_id'),
            'name'            => trim((string) $this->request->getPost('name')),
            'email'           => strtolower(trim((string) $this->request->getPost('email'))),
            'identifier_code' => trim((string) $this->request->getPost('identifier_code')),
            'password_hash'   => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'bio'             => trim((string) $this->request->getPost('bio')),
            'is_active'       => (int) ($this->request->getPost('is_active') ?? 1),
        ], true);

        ActivityLogger::log('USER_CREATE', 'Menambahkan pengguna baru: ' . trim((string) $this->request->getPost('name')), 'user', (int) $id);

        return redirect()->to('/admin/users')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function editUserForm(int $id): string
    {
        $userModel = new UserModel();
        $user      = $userModel->findWithRoleById($id);
        if (! $user) {
            throw PageNotFoundException::forPageNotFound('Pengguna tidak ditemukan.');
        }

        $roles = db_connect()->table('roles')->orderBy('id', 'ASC')->get()->getResultArray();

        return view('admin/users/form', [
            'title' => 'Edit Pengguna — LEARNHUB',
            'roles' => $roles,
            'user'  => $user,
        ]);
    }

    public function updateUser(int $id): RedirectResponse
    {
        $userModel = new UserModel();
        $user      = $userModel->find($id);
        if (! $user) {
            throw PageNotFoundException::forPageNotFound('Pengguna tidak ditemukan.');
        }

        $rules = [
            'name'            => 'required|min_length[3]|max_length[120]',
            'email'           => "required|valid_email|max_length[150]|is_unique[users.email,id,{$id}]",
            'role_id'         => 'required|is_natural_no_zero',
            'identifier_code' => 'permit_empty|max_length[32]',
            'password'        => 'permit_empty|min_length[8]|max_length[100]',
            'is_active'       => 'in_list[0,1]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'role_id'         => (int) $this->request->getPost('role_id'),
            'name'            => trim((string) $this->request->getPost('name')),
            'email'           => strtolower(trim((string) $this->request->getPost('email'))),
            'identifier_code' => trim((string) $this->request->getPost('identifier_code')),
            'bio'             => trim((string) $this->request->getPost('bio')),
            'is_active'       => (int) ($this->request->getPost('is_active') ?? 1),
        ];

        $password = (string) $this->request->getPost('password');
        if ($password !== '') {
            $data['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $userModel->update($id, $data);
        ActivityLogger::log('USER_UPDATE', 'Memperbarui data pengguna: ' . $data['name'], 'user', $id);

        return redirect()->to('/admin/users')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggleUserStatus(int $id): RedirectResponse
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $userModel = new UserModel();
        $user      = $userModel->find($id);
        if (! $user) {
            throw PageNotFoundException::forPageNotFound('Pengguna tidak ditemukan.');
        }

        $newStatus = (int) $user['is_active'] === 1 ? 0 : 1;
        $userModel->update($id, ['is_active' => $newStatus]);
        ActivityLogger::log('USER_STATUS', ($newStatus ? 'Mengaktifkan' : 'Menonaktifkan') . ' akun ' . $user['name'], 'user', $id);

        return redirect()->to('/admin/users')->with('success', 'Status akun ' . $user['name'] . ' berhasil diperbarui.');
    }

    public function deleteUser(int $id): RedirectResponse
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $userModel = new UserModel();
        $user      = $userModel->find($id);
        if (! $user) {
            throw PageNotFoundException::forPageNotFound('Pengguna tidak ditemukan.');
        }

        $teaches = db_connect()->table('courses')->where('instructor_id', $id)->countAllResults();
        if ($teaches > 0) {
            return redirect()->to('/admin/users')->with('error', 'Dosen masih mengampu mata kuliah. Pindahkan pengampu terlebih dahulu.');
        }

        $userModel->delete($id);
        ActivityLogger::log('USER_DELETE', 'Menghapus pengguna: ' . $user['name'], 'user', $id);

        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil dihapus.');
    }

    public function courses(): string
    {
        $search      = $this->request->getGet('q');
        $courseModel = new CourseModel();

        return view('admin/courses/index', [
            'title'   => 'Manajemen Mata Kuliah — LEARNHUB',
            'courses' => $courseModel->listWithStats(null, is_string($search) ? $search : null),
            'search'  => is_string($search) ? $search : '',
        ]);
    }

    public function createCourseForm(): string
    {
        return view('admin/courses/form', [
            'title'       => 'Tambah Mata Kuliah — LEARNHUB',
            'instructors' => (new UserModel())->getInstructors(),
            'course'      => null,
        ]);
    }

    public function storeCourse(): RedirectResponse
    {
        $rules = [
            'code'           => 'required|min_length[3]|max_length[24]|is_unique[courses.code]',
            'title'          => 'required|min_length[3]|max_length[160]',
            'semester'       => 'required|max_length[40]',
            'credits'        => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[6]',
            'enrollment_key' => 'required|min_length[4]|max_length[32]|is_unique[courses.enrollment_key]',
            'instructor_id'  => 'required|is_natural_no_zero',
            'status'         => 'required|in_list[active,archived]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $courseModel = new CourseModel();
        $id          = $courseModel->insert([
            'code'           => strtoupper(trim((string) $this->request->getPost('code'))),
            'title'          => trim((string) $this->request->getPost('title')),
            'description'    => trim((string) $this->request->getPost('description')),
            'semester'       => trim((string) $this->request->getPost('semester')),
            'credits'        => (int) $this->request->getPost('credits'),
            'enrollment_key' => strtoupper(trim((string) $this->request->getPost('enrollment_key'))),
            'instructor_id'  => (int) $this->request->getPost('instructor_id'),
            'status'         => (string) $this->request->getPost('status'),
        ], true);

        ActivityLogger::log('COURSE_CREATE', 'Menambahkan mata kuliah: ' . trim((string) $this->request->getPost('title')), 'course', (int) $id);

        return redirect()->to('/admin/courses')->with('success', 'Mata kuliah baru berhasil dibuat.');
    }

    public function editCourseForm(int $id): string
    {
        $course = (new CourseModel())->find($id);
        if (! $course) {
            throw PageNotFoundException::forPageNotFound('Mata kuliah tidak ditemukan.');
        }

        return view('admin/courses/form', [
            'title'       => 'Edit Mata Kuliah — LEARNHUB',
            'instructors' => (new UserModel())->getInstructors(),
            'course'      => $course,
        ]);
    }

    public function updateCourse(int $id): RedirectResponse
    {
        $courseModel = new CourseModel();
        $course      = $courseModel->find($id);
        if (! $course) {
            throw PageNotFoundException::forPageNotFound('Mata kuliah tidak ditemukan.');
        }

        $rules = [
            'code'           => "required|min_length[3]|max_length[24]|is_unique[courses.code,id,{$id}]",
            'title'          => 'required|min_length[3]|max_length[160]',
            'semester'       => 'required|max_length[40]',
            'credits'        => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[6]',
            'enrollment_key' => "required|min_length[4]|max_length[32]|is_unique[courses.enrollment_key,id,{$id}]",
            'instructor_id'  => 'required|is_natural_no_zero',
            'status'         => 'required|in_list[active,archived]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $courseModel->update($id, [
            'code'           => strtoupper(trim((string) $this->request->getPost('code'))),
            'title'          => trim((string) $this->request->getPost('title')),
            'description'    => trim((string) $this->request->getPost('description')),
            'semester'       => trim((string) $this->request->getPost('semester')),
            'credits'        => (int) $this->request->getPost('credits'),
            'enrollment_key' => strtoupper(trim((string) $this->request->getPost('enrollment_key'))),
            'instructor_id'  => (int) $this->request->getPost('instructor_id'),
            'status'         => (string) $this->request->getPost('status'),
        ]);

        ActivityLogger::log('COURSE_UPDATE', 'Memperbarui mata kuliah: ' . trim((string) $this->request->getPost('title')), 'course', $id);

        return redirect()->to('/admin/courses')->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function deleteCourse(int $id): RedirectResponse
    {
        $courseModel = new CourseModel();
        $course      = $courseModel->find($id);
        if (! $course) {
            throw PageNotFoundException::forPageNotFound('Mata kuliah tidak ditemukan.');
        }

        $courseModel->delete($id);
        ActivityLogger::log('COURSE_DELETE', 'Menghapus mata kuliah: ' . $course['title'], 'course', $id);

        return redirect()->to('/admin/courses')->with('success', 'Mata kuliah berhasil dihapus.');
    }

    private function buildReportRows(): array
    {
        return db_connect()->table('courses c')
            ->select('c.code, c.title, c.semester, u.name AS instructor_name,
                (SELECT COUNT(*) FROM course_enrollments ce WHERE ce.course_id = c.id AND ce.status = "active") AS student_count,
                (SELECT COUNT(*) FROM materials m WHERE m.course_id = c.id) AS material_count,
                (SELECT COUNT(*) FROM assignments a WHERE a.course_id = c.id) AS assignment_count,
                (SELECT COUNT(*) FROM submissions s JOIN assignments a2 ON a2.id = s.assignment_id WHERE a2.course_id = c.id) AS submission_count,
                (SELECT ROUND(COALESCE(AVG(g.score), 0), 2) FROM grades g JOIN submissions s2 ON s2.id = g.submission_id JOIN assignments a3 ON a3.id = s2.assignment_id WHERE a3.course_id = c.id) AS avg_score')
            ->join('users u', 'u.id = c.instructor_id')
            ->orderBy('c.code', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function reports(): string
    {
        $db         = db_connect();
        $reportRows = $this->buildReportRows();
        $logs       = $db->table('activity_logs al')
            ->select('al.*, u.name AS user_name')
            ->join('users u', 'u.id = al.user_id', 'left')
            ->orderBy('al.created_at', 'DESC')
            ->limit(25)
            ->get()
            ->getResultArray();

        return view('admin/reports/index', [
            'title'      => 'Monitoring & Laporan Akademik — LEARNHUB',
            'reportRows' => $reportRows,
            'logs'       => $logs,
        ]);
    }

    public function exportPdf(): ResponseInterface
    {
        $rows = $this->buildReportRows();
        $html = view('admin/reports/pdf', [
            'rows'        => $rows,
            'generatedAt' => date('d M Y H:i') . ' WIB',
        ]);

        return PdfExport::download($this->response, 'LEARNHUB_Rekap_Akademik_' . date('Ymd') . '.pdf', $html, 'landscape');
    }

    public function exportExcel(): ResponseInterface
    {
        $rows    = $this->buildReportRows();
        $columns = [
            ['title' => 'Kode MK', 'key' => 'code'],
            ['title' => 'Nama Mata Kuliah', 'key' => 'title'],
            ['title' => 'Semester', 'key' => 'semester'],
            ['title' => 'Dosen Pengampu', 'key' => 'instructor_name'],
            ['title' => 'Mahasiswa', 'key' => 'student_count', 'type' => 'number'],
            ['title' => 'Materi', 'key' => 'material_count', 'type' => 'number'],
            ['title' => 'Tugas', 'key' => 'assignment_count', 'type' => 'number'],
            ['title' => 'Pengumpulan', 'key' => 'submission_count', 'type' => 'number'],
            ['title' => 'Rata-Rata Nilai', 'key' => 'avg_score', 'type' => 'number'],
        ];

        return SpreadsheetExport::downloadExcel(
            $this->response,
            'LEARNHUB_Rekap_Akademik_' . date('Ymd') . '.xls',
            'Rekap Monitoring Kelas & Nilai — LEARNHUB LMS',
            $columns,
            $rows
        );
    }

    public function exportCsv(): ResponseInterface
    {
        $rows    = $this->buildReportRows();
        $columns = [
            ['title' => 'Kode MK', 'key' => 'code'],
            ['title' => 'Nama Mata Kuliah', 'key' => 'title'],
            ['title' => 'Semester', 'key' => 'semester'],
            ['title' => 'Dosen Pengampu', 'key' => 'instructor_name'],
            ['title' => 'Mahasiswa', 'key' => 'student_count'],
            ['title' => 'Materi', 'key' => 'material_count'],
            ['title' => 'Tugas', 'key' => 'assignment_count'],
            ['title' => 'Pengumpulan', 'key' => 'submission_count'],
            ['title' => 'Rata-Rata Nilai', 'key' => 'avg_score'],
        ];

        return SpreadsheetExport::downloadCsv(
            $this->response,
            'LEARNHUB_Rekap_Akademik_' . date('Ymd') . '.csv',
            $columns,
            $rows
        );
    }
}
