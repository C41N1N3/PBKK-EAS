<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLearnHubSchema extends Migration
{
    public function up()
    {
        // 1. roles
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'label'       => ['type' => 'VARCHAR', 'constraint' => 60],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('name');
        $this->forge->createTable('roles', true, ['ENGINE' => 'InnoDB']);

        // 2. users
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'role_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'name'            => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'           => ['type' => 'VARCHAR', 'constraint' => 150],
            'identifier_code' => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => true],
            'password_hash'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'bio'             => ['type' => 'TEXT', 'null' => true],
            'is_active'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'last_login_at'   => ['type' => 'DATETIME', 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->addKey('role_id');
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('users', true, ['ENGINE' => 'InnoDB']);

        // 3. courses
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'code'           => ['type' => 'VARCHAR', 'constraint' => 24],
            'title'          => ['type' => 'VARCHAR', 'constraint' => 160],
            'description'    => ['type' => 'TEXT', 'null' => true],
            'semester'       => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'Gasal 2026/2027'],
            'credits'        => ['type' => 'TINYINT', 'constraint' => 2, 'unsigned' => true, 'default' => 3],
            'enrollment_key' => ['type' => 'VARCHAR', 'constraint' => 32],
            'instructor_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'status'         => ['type' => 'ENUM', 'constraint' => ['active', 'archived'], 'default' => 'active'],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addUniqueKey('enrollment_key');
        $this->forge->addKey('instructor_id');
        $this->forge->addForeignKey('instructor_id', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('courses', true, ['ENGINE' => 'InnoDB']);

        // 4. course_enrollments
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'course_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'student_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'status'      => ['type' => 'ENUM', 'constraint' => ['active', 'dropped'], 'default' => 'active'],
            'enrolled_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['course_id', 'student_id']);
        $this->forge->addKey('student_id');
        $this->forge->addForeignKey('course_id', 'courses', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('student_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('course_enrollments', true, ['ENGINE' => 'InnoDB']);

        // 5. materials
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'course_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'uploaded_by'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'title'         => ['type' => 'VARCHAR', 'constraint' => 180],
            'description'   => ['type' => 'TEXT', 'null' => true],
            'week_number'   => ['type' => 'TINYINT', 'constraint' => 2, 'unsigned' => true, 'default' => 1],
            'type'          => ['type' => 'ENUM', 'constraint' => ['file', 'link'], 'default' => 'file'],
            'file_path'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'original_name' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'mime_type'     => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'file_size'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'external_url'  => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('course_id');
        $this->forge->addKey('uploaded_by');
        $this->forge->addForeignKey('course_id', 'courses', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('uploaded_by', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('materials', true, ['ENGINE' => 'InnoDB']);

        // 6. assignments
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'course_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'created_by'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'title'        => ['type' => 'VARCHAR', 'constraint' => 180],
            'instructions' => ['type' => 'TEXT'],
            'due_date'     => ['type' => 'DATETIME'],
            'max_score'    => ['type' => 'INT', 'constraint' => 3, 'unsigned' => true, 'default' => 100],
            'allow_late'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('course_id');
        $this->forge->addKey('due_date');
        $this->forge->addForeignKey('course_id', 'courses', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('assignments', true, ['ENGINE' => 'InnoDB']);

        // 7. submissions
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'assignment_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'student_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'answer_text'   => ['type' => 'TEXT', 'null' => true],
            'file_path'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'original_name' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'mime_type'     => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'file_size'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'submitted_at'  => ['type' => 'DATETIME'],
            'is_late'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'status'        => ['type' => 'ENUM', 'constraint' => ['submitted', 'graded'], 'default' => 'submitted'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['assignment_id', 'student_id']);
        $this->forge->addKey('student_id');
        $this->forge->addForeignKey('assignment_id', 'assignments', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('student_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('submissions', true, ['ENGINE' => 'InnoDB']);

        // 8. grades
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'submission_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'graded_by'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'score'         => ['type' => 'DECIMAL', 'constraint' => '5,2'],
            'feedback'      => ['type' => 'TEXT', 'null' => true],
            'graded_at'     => ['type' => 'DATETIME'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('submission_id');
        $this->forge->addKey('graded_by');
        $this->forge->addForeignKey('submission_id', 'submissions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('graded_by', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('grades', true, ['ENGINE' => 'InnoDB']);

        // 9. announcements
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'course_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'author_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'title'      => ['type' => 'VARCHAR', 'constraint' => 180],
            'content'    => ['type' => 'TEXT'],
            'is_pinned'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('course_id');
        $this->forge->addKey('author_id');
        $this->forge->addForeignKey('course_id', 'courses', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('author_id', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('announcements', true, ['ENGINE' => 'InnoDB']);

        // 10. activity_logs
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'action'      => ['type' => 'VARCHAR', 'constraint' => 80],
            'entity_type' => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'entity_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255],
            'ip_address'  => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addKey('action');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('activity_logs', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('activity_logs', true);
        $this->forge->dropTable('announcements', true);
        $this->forge->dropTable('grades', true);
        $this->forge->dropTable('submissions', true);
        $this->forge->dropTable('assignments', true);
        $this->forge->dropTable('materials', true);
        $this->forge->dropTable('course_enrollments', true);
        $this->forge->dropTable('courses', true);
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('roles', true);
    }
}
