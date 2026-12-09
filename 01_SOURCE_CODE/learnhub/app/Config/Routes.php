<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Authentication
$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');
$routes->get('register', 'AuthController::registerForm');
$routes->post('register', 'AuthController::register');
$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);

// Authenticated common routes
$routes->get('dashboard', 'AuthController::redirectDashboard', ['filter' => 'auth']);
$routes->get('profile', 'ProfileController::index', ['filter' => 'auth']);
$routes->post('profile', 'ProfileController::update', ['filter' => 'auth']);

// Secure authenticated downloads (role & ownership verified inside controller)
$routes->get('materials/(:num)/download', 'DownloadController::material/$1', ['filter' => 'auth']);
$routes->get('submissions/(:num)/download', 'DownloadController::submission/$1', ['filter' => 'auth']);

// Admin routes
$routes->group('admin', ['filter' => ['auth', 'role:admin']], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'AdminController::dashboard');

    $routes->get('users', 'AdminController::users');
    $routes->get('users/create', 'AdminController::createUserForm');
    $routes->post('users', 'AdminController::storeUser');
    $routes->get('users/(:num)/edit', 'AdminController::editUserForm/$1');
    $routes->post('users/(:num)/update', 'AdminController::updateUser/$1');
    $routes->post('users/(:num)/toggle-status', 'AdminController::toggleUserStatus/$1');
    $routes->post('users/(:num)/delete', 'AdminController::deleteUser/$1');

    $routes->get('courses', 'AdminController::courses');
    $routes->get('courses/create', 'AdminController::createCourseForm');
    $routes->post('courses', 'AdminController::storeCourse');
    $routes->get('courses/(:num)/edit', 'AdminController::editCourseForm/$1');
    $routes->post('courses/(:num)/update', 'AdminController::updateCourse/$1');
    $routes->post('courses/(:num)/delete', 'AdminController::deleteCourse/$1');

    $routes->get('reports', 'AdminController::reports');
    $routes->get('reports/export/pdf', 'AdminController::exportPdf');
    $routes->get('reports/export/excel', 'AdminController::exportExcel');
    $routes->get('reports/export/csv', 'AdminController::exportCsv');
});

// Dosen (Instructor) routes
$routes->group('dosen', ['filter' => ['auth', 'role:dosen']], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'DosenController::dashboard');
    $routes->get('courses', 'DosenController::courses');
    $routes->get('courses/(:num)', 'DosenController::courseDetail/$1');
    $routes->post('courses/(:num)/announcements', 'DosenController::storeAnnouncement/$1');

    $routes->get('courses/(:num)/materials/create', 'DosenController::createMaterialForm/$1');
    $routes->post('courses/(:num)/materials', 'DosenController::storeMaterial/$1');
    $routes->get('materials/(:num)/edit', 'DosenController::editMaterialForm/$1');
    $routes->post('materials/(:num)/update', 'DosenController::updateMaterial/$1');
    $routes->post('materials/(:num)/delete', 'DosenController::deleteMaterial/$1');

    $routes->get('courses/(:num)/assignments/create', 'DosenController::createAssignmentForm/$1');
    $routes->post('courses/(:num)/assignments', 'DosenController::storeAssignment/$1');
    $routes->get('assignments/(:num)/edit', 'DosenController::editAssignmentForm/$1');
    $routes->post('assignments/(:num)/update', 'DosenController::updateAssignment/$1');
    $routes->post('assignments/(:num)/delete', 'DosenController::deleteAssignment/$1');

    $routes->get('assignments/(:num)/submissions', 'DosenController::submissions/$1');
    $routes->post('submissions/(:num)/grade', 'DosenController::gradeSubmission/$1');
    $routes->get('courses/(:num)/gradebook', 'DosenController::gradebook/$1');
    $routes->get('courses/(:num)/gradebook/csv', 'DosenController::exportGradebookCsv/$1');
});

// Mahasiswa (Student) routes
$routes->group('mahasiswa', ['filter' => ['auth', 'role:mahasiswa']], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'MahasiswaController::dashboard');
    $routes->get('courses', 'MahasiswaController::courses');
    $routes->post('courses/join-code', 'MahasiswaController::joinByCode');
    $routes->post('courses/(:num)/enroll', 'MahasiswaController::enroll/$1');
    $routes->get('courses/(:num)', 'MahasiswaController::courseDetail/$1');
    $routes->get('assignments/(:num)', 'MahasiswaController::assignmentDetail/$1');
    $routes->post('assignments/(:num)/submit', 'MahasiswaController::submitAssignment/$1');
    $routes->get('grades', 'MahasiswaController::grades');
});
