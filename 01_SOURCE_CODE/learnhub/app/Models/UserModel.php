<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'role_id',
        'name',
        'email',
        'identifier_code',
        'password_hash',
        'bio',
        'is_active',
        'last_login_at',
    ];

    public function findWithRoleByEmail(string $email): ?array
    {
        return $this->select('users.*, roles.name AS role_name, roles.label AS role_label')
            ->join('roles', 'roles.id = users.role_id')
            ->where('users.email', strtolower(trim($email)))
            ->first();
    }

    public function findWithRoleById(int $id): ?array
    {
        return $this->select('users.*, roles.name AS role_name, roles.label AS role_label')
            ->join('roles', 'roles.id = users.role_id')
            ->where('users.id', $id)
            ->first();
    }

    public function listWithRoles(?string $roleFilter = null, ?string $search = null): array
    {
        $builder = $this->select('users.*, roles.name AS role_name, roles.label AS role_label')
            ->join('roles', 'roles.id = users.role_id');

        if ($roleFilter && in_array($roleFilter, ['admin', 'dosen', 'mahasiswa'], true)) {
            $builder->where('roles.name', $roleFilter);
        }

        if ($search !== null && trim($search) !== '') {
            $q = trim($search);
            $builder->groupStart()
                ->like('users.name', $q)
                ->orLike('users.email', $q)
                ->orLike('users.identifier_code', $q)
                ->groupEnd();
        }

        return $builder->orderBy('users.id', 'ASC')->findAll();
    }

    public function getInstructors(): array
    {
        return $this->select('users.id, users.name, users.email, users.identifier_code')
            ->join('roles', 'roles.id = users.role_id')
            ->where('roles.name', 'dosen')
            ->where('users.is_active', 1)
            ->orderBy('users.name', 'ASC')
            ->findAll();
    }
}
