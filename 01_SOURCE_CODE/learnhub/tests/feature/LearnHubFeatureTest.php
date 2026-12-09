<?php

namespace Tests\Feature;

use App\Database\Seeds\LearnHubSeeder;
use CodeIgniter\HTTP\DownloadResponse;
use CodeIgniter\Security\Exceptions\SecurityException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class LearnHubFeatureTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';
    protected $seed        = LearnHubSeeder::class;

    private function sessionForEmail(string $email): array
    {
        $user = db_connect()->table('users u')
            ->select('u.*, r.name AS role_name, r.label AS role_label')
            ->join('roles r', 'r.id = u.role_id')
            ->where('u.email', $email)
            ->get()
            ->getRowArray();

        return [
            'logged_in'       => true,
            'user_id'         => (int) $user['id'],
            'name'            => $user['name'],
            'email'           => $user['email'],
            'identifier_code' => $user['identifier_code'],
            'role'            => $user['role_name'],
            'role_label'      => $user['role_label'],
            'is_active'       => (int) $user['is_active'],
        ];
    }

    private function csrfPayload(): array
    {
        return [csrf_token() => csrf_hash()];
    }

    public function testLandingPageLoads(): void
    {
        $result = $this->get('/');
        $result->assertOK();
        $result->assertSee('LEARNHUB');
        $result->assertSee('Pemrograman Berbasis Kerangka Kerja');
    }

    public function testCsrfRejectsPostWithoutToken(): void
    {
        $this->expectException(SecurityException::class);
        $this->post('/login', [
            'email'    => 'admin@learnhub.ac.id',
            'password' => 'Admin123!',
        ]);
    }

    public function testLoginSuccessAndInactiveUserRejected(): void
    {
        $ok = $this->post('/login', array_merge($this->csrfPayload(), [
            'email'    => 'admin@learnhub.ac.id',
            'password' => 'Admin123!',
        ]));
        $ok->assertRedirectTo('/admin/dashboard');

        $inactive = $this->post('/login', array_merge($this->csrfPayload(), [
            'email'    => 'siti.rahmawati@learnhub.ac.id',
            'password' => 'Mahasiswa123!',
        ]));
        $inactive->assertRedirect();
        $this->assertFalse((bool) session()->get('logged_in'));
    }

    public function testStudentRegistrationHashesPasswordWithBcrypt(): void
    {
        $res = $this->post('/register', array_merge($this->csrfPayload(), [
            'name'             => 'Rina Kartika',
            'identifier_code'  => '5025241888',
            'email'            => 'rina.kartika@learnhub.ac.id',
            'password'         => 'Rahasia123!',
            'password_confirm' => 'Rahasia123!',
        ]));
        $res->assertRedirectTo('/login');

        $user = db_connect()->table('users')->where('email', 'rina.kartika@learnhub.ac.id')->get()->getRowArray();
        $this->assertNotNull($user);
        $this->assertTrue(password_verify('Rahasia123!', $user['password_hash']));
        $this->assertStringStartsWith('$2y$', $user['password_hash']);
    }

    public function testRbacReturns403ForCrossRoleAccess(): void
    {
        $studentSession = $this->sessionForEmail('nabilah@learnhub.ac.id');
        $dosenSession   = $this->sessionForEmail('fajar.baskoro@learnhub.ac.id');
        $adminSession   = $this->sessionForEmail('admin@learnhub.ac.id');

        $this->withSession($studentSession)->get('/admin/dashboard')->assertStatus(403);
        $this->withSession($studentSession)->get('/dosen/dashboard')->assertStatus(403);
        $this->withSession($dosenSession)->get('/admin/users')->assertStatus(403);
        $this->withSession($adminSession)->get('/mahasiswa/dashboard')->assertStatus(403);
    }

    public function testAdminCanCrudUsersAndCourses(): void
    {
        $admin = $this->sessionForEmail('admin@learnhub.ac.id');
        $this->withSession($admin)->get('/admin/dashboard')->assertOK();

        $studentRoleId = (int) db_connect()->table('roles')->where('name', 'mahasiswa')->get()->getRowArray()['id'];
        $createUser    = $this->withSession($admin)->post('/admin/users', array_merge($this->csrfPayload(), [
            'name'            => 'Andi Pratama',
            'email'           => 'andi.pratama@learnhub.ac.id',
            'role_id'         => $studentRoleId,
            'identifier_code' => '5025241777',
            'password'        => 'Password123!',
            'is_active'       => 1,
        ]));
        $createUser->assertRedirectTo('/admin/users');
        $this->seeInDatabase('users', ['email' => 'andi.pratama@learnhub.ac.id', 'is_active' => 1]);

        $created = db_connect()->table('users')->where('email', 'andi.pratama@learnhub.ac.id')->get()->getRowArray();
        $this->withSession($admin)->post('/admin/users/' . $created['id'] . '/toggle-status', $this->csrfPayload())
            ->assertRedirectTo('/admin/users');
        $this->seeInDatabase('users', ['id' => $created['id'], 'is_active' => 0]);

        $dosenId      = (int) db_connect()->table('users')->where('email', 'fajar.baskoro@learnhub.ac.id')->get()->getRowArray()['id'];
        $createCourse = $this->withSession($admin)->post('/admin/courses', array_merge($this->csrfPayload(), [
            'code'           => 'EF234999-Z',
            'title'          => 'Komputasi Awan Modern',
            'semester'       => 'Gasal 2026/2027',
            'credits'        => 3,
            'enrollment_key' => 'CLOUD2026Z',
            'instructor_id'  => $dosenId,
            'status'         => 'active',
            'description'    => 'Pengantar arsitektur cloud native dan containerization.',
        ]));
        $createCourse->assertRedirectTo('/admin/courses');
        $this->seeInDatabase('courses', ['code' => 'EF234999-Z', 'enrollment_key' => 'CLOUD2026Z']);
    }

    public function testAdminReportExportsPdfExcelAndCsv(): void
    {
        $admin = $this->sessionForEmail('admin@learnhub.ac.id');

        $pdf = $this->withSession($admin)->get('/admin/reports/export/pdf');
        $pdf->assertOK();
        $this->assertStringContainsString('application/pdf', $pdf->response()->getHeaderLine('Content-Type'));

        $xls = $this->withSession($admin)->get('/admin/reports/export/excel');
        $xls->assertOK();
        $this->assertStringContainsString('application/vnd.ms-excel', $xls->response()->getHeaderLine('Content-Type'));

        $csv = $this->withSession($admin)->get('/admin/reports/export/csv');
        $csv->assertOK();
        $this->assertStringContainsString('text/csv', $csv->response()->getHeaderLine('Content-Type'));
    }

    public function testDosenCanManageMaterialsAssignmentsAndGradeSubmissions(): void
    {
        $dosen    = $this->sessionForEmail('fajar.baskoro@learnhub.ac.id');
        $courseId = (int) db_connect()->table('courses')->where('code', 'EF234501-D')->get()->getRowArray()['id'];

        $addMat = $this->withSession($dosen)->post("/dosen/courses/{$courseId}/materials", array_merge($this->csrfPayload(), [
            'title'        => 'Referensi PHPUnit untuk CodeIgniter 4',
            'week_number'  => 10,
            'type'         => 'link',
            'external_url' => 'https://codeigniter.com/user_guide/testing/overview.html',
            'description'  => 'Panduan pengujian otomatis.',
        ]));
        $addMat->assertRedirectTo("/dosen/courses/{$courseId}");
        $this->seeInDatabase('materials', ['title' => 'Referensi PHPUnit untuk CodeIgniter 4']);

        $addTask = $this->withSession($dosen)->post("/dosen/courses/{$courseId}/assignments", array_merge($this->csrfPayload(), [
            'title'        => 'Tugas 3: Pengujian Integrasi PHPUnit',
            'instructions' => 'Buat minimal 8 skenario feature test yang memvalidasi RBAC dan CSRF.',
            'due_date'     => date('Y-m-d\T23:59', strtotime('+10 days')),
            'max_score'    => 100,
            'allow_late'   => 1,
        ]));
        $addTask->assertRedirectTo("/dosen/courses/{$courseId}");
        $this->seeInDatabase('assignments', ['title' => 'Tugas 3: Pengujian Integrasi PHPUnit']);

        $budiId = (int) db_connect()->table('users')->where('email', 'budi.santoso@learnhub.ac.id')->get()->getRowArray()['id'];
        $sub    = db_connect()->table('submissions')->where('student_id', $budiId)->get()->getRowArray();
        $this->assertNotNull($sub);

        $gradeRes = $this->withSession($dosen)->post('/dosen/submissions/' . $sub['id'] . '/grade', array_merge($this->csrfPayload(), [
            'score'    => 88.5,
            'feedback' => 'Implementasi autentikasi sudah sesuai, lengkapi unit test.',
        ]));
        $gradeRes->assertRedirect();
        $this->seeInDatabase('grades', ['submission_id' => $sub['id'], 'score' => '88.50']);
        $this->seeInDatabase('submissions', ['id' => $sub['id'], 'status' => 'graded']);

        $gbCsv = $this->withSession($dosen)->get("/dosen/courses/{$courseId}/gradebook/csv");
        $gbCsv->assertOK();
        $this->assertStringContainsString('text/csv', $gbCsv->response()->getHeaderLine('Content-Type'));
    }

    public function testMahasiswaCanJoinByCodeSubmitOnTimeAndDownloadAuthorizedMaterial(): void
    {
        $student = $this->sessionForEmail('nabilah@learnhub.ac.id');

        $joinRes = $this->withSession($student)->post('/mahasiswa/courses/join-code', array_merge($this->csrfPayload(), [
            'enrollment_key' => 'RPL2026C',
        ]));
        $rplCourse = db_connect()->table('courses')->where('code', 'EF234605-C')->get()->getRowArray();
        $joinRes->assertRedirectTo('/mahasiswa/courses/' . $rplCourse['id']);
        $this->seeInDatabase('course_enrollments', [
            'course_id'  => $rplCourse['id'],
            'student_id' => $student['user_id'],
            'status'     => 'active',
        ]);

        // Submit upcoming PBKK Tugas 2 (on-time)
        $task2  = db_connect()->table('assignments')->like('title', 'Tugas 2:')->get()->getRowArray();
        $subRes = $this->withSession($student)->post('/mahasiswa/assignments/' . $task2['id'] . '/submit', array_merge($this->csrfPayload(), [
            'answer_text' => 'Repositori final project LEARNHUB telah selesai diuji dan dilengkapi dokumentasi.',
        ]));
        $subRes->assertRedirectTo('/mahasiswa/assignments/' . $task2['id']);
        $this->seeInDatabase('submissions', [
            'assignment_id' => $task2['id'],
            'student_id'    => $student['user_id'],
            'is_late'       => 0,
        ]);

        // Secure material download for enrolled student returns DownloadResponse
        $mat = db_connect()->table('materials')->where('type', 'file')->get()->getRowArray();
        $dl  = $this->withSession($student)->get('/materials/' . $mat['id'] . '/download');
        $dl->assertStatus(200);
        $this->assertInstanceOf(DownloadResponse::class, $dl->response());

        // Grades page loads with scores
        $grades = $this->withSession($student)->get('/mahasiswa/grades');
        $grades->assertOK();
        $grades->assertSee('95.00');
    }

    public function testLateSubmissionDetectedAndNonEnrolledDownloadBlocked(): void
    {
        // Callista is NOT enrolled in EF234401-B (SBDL)
        $callista = $this->sessionForEmail('callista@learnhub.ac.id');
        $sbdl     = db_connect()->table('courses')->where('code', 'EF234401-B')->get()->getRowArray();
        $sbdlMat  = db_connect()->table('materials')->where('course_id', $sbdl['id'])->where('type', 'file')->get()->getRowArray();

        $this->withSession($callista)->get('/materials/' . $sbdlMat['id'] . '/download')->assertStatus(403);

        // Budi is enrolled in SBDL; SBDL Tugas 1 due_date is in the past -> submitting marks is_late = 1
        $budi     = $this->sessionForEmail('budi.santoso@learnhub.ac.id');
        $sbdlTask = db_connect()->table('assignments')->where('course_id', $sbdl['id'])->get()->getRowArray();

        $lateRes = $this->withSession($budi)->post('/mahasiswa/assignments/' . $sbdlTask['id'] . '/submit', array_merge($this->csrfPayload(), [
            'answer_text' => 'Pengumpulan susulan rancangan ERD 3NF.',
        ]));
        $lateRes->assertRedirectTo('/mahasiswa/assignments/' . $sbdlTask['id']);
        $this->seeInDatabase('submissions', [
            'assignment_id' => $sbdlTask['id'],
            'student_id'    => $budi['user_id'],
            'is_late'       => 1,
        ]);
    }
}
