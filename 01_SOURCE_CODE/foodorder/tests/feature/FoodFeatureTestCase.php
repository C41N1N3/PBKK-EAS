<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
abstract class FoodFeatureTestCase extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';
    protected $seed        = 'App\Database\Seeds\FoodOrderSeeder';

    protected function findUserByEmail(string $email): array
    {
        $row = $this->db->table('users u')
            ->select('u.*, r.name AS role_name')
            ->join('roles r', 'r.id = u.role_id')
            ->where('u.email', $email)
            ->get()
            ->getRowArray();

        $this->assertIsArray($row, "Seeded user {$email} must exist.");

        return $row;
    }

    /**
     * @return array<string, mixed>
     */
    protected function sessionFor(string $email): array
    {
        $user  = $this->findUserByEmail($email);
        $token = csrf_hash();

        return [
            'logged_in'  => true,
            'user_id'    => (int) $user['id'],
            'name'       => $user['name'],
            'role'       => $user['role_name'],
            csrf_token() => $token,
        ];
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    protected function withCsrf(array $data = []): array
    {
        return array_merge([csrf_token() => csrf_hash()], $data);
    }
}
