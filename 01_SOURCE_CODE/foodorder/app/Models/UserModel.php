<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['role_id', 'name', 'email', 'password_hash', 'phone', 'address', 'avatar', 'status'];
    protected $useTimestamps = true;

    public function findByEmailWithRole(string $email): ?array
    {
        $row = $this->db->table('users u')
            ->select('u.*, r.name AS role_name')
            ->join('roles r', 'r.id = u.role_id')
            ->where('u.email', strtolower(trim($email)))
            ->get()
            ->getRowArray();

        return is_array($row) ? $row : null;
    }

    public function findWithRole(int $id): ?array
    {
        $row = $this->db->table('users u')
            ->select('u.*, r.name AS role_name')
            ->join('roles r', 'r.id = u.role_id')
            ->where('u.id', $id)
            ->get()
            ->getRowArray();

        return is_array($row) ? $row : null;
    }
}
