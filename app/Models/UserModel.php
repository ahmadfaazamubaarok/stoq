<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Libraries\TenantContext;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $dateFormat       = 'datetime';

    protected $allowedFields = [
        'role',
        'name',
        'email',
        'password_hash',
        'must_change_password',
        'is_active',
        'last_login_at',
        'created_by',
    ];

    public function findSuperAdminByEmail(string $email): ?array
    {
        $row = $this->where('tenant_id IS NULL', null, false)
            ->where('role', UserRole::SUPER_ADMIN)
            ->where('email', strtolower(trim($email)))
            ->first();

        return is_array($row) ? $row : null;
    }

    public function findTenantUserByEmail(int $tenantId, string $email): ?array
    {
        $row = $this->where('tenant_id', $tenantId)
            ->where('role !=', UserRole::SUPER_ADMIN)
            ->where('email', strtolower(trim($email)))
            ->first();

        return is_array($row) ? $row : null;
    }

    public function findActiveForContext(int $userId): ?array
    {
        $builder = $this->where('id', $userId)->where('is_active', 1);

        if (TenantContext::isPlatform()) {
            $builder->where('tenant_id IS NULL', null, false)
                ->where('role', UserRole::SUPER_ADMIN);
        } elseif (TenantContext::isTenant()) {
            $builder->where('tenant_id', TenantContext::id())
                ->where('role !=', UserRole::SUPER_ADMIN);
        } else {
            return null;
        }

        $row = $builder->first();

        return is_array($row) ? $row : null;
    }
}
