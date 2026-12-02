<?php

namespace App\Models;

use CodeIgniter\Model;

class TenantEntityModel extends Model
{
    protected $table            = 'tenants';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $dateFormat       = 'datetime';

    protected $allowedFields = [
        'name',
        'subdomain',
        'status',
        'plan',
        'trial_ends_at',
        'max_warehouses',
        'max_users',
        'max_products',
    ];

    public function findBySubdomain(string $subdomain): ?array
    {
        $row = $this->where('subdomain', strtolower($subdomain))->first();

        return is_array($row) ? $row : null;
    }
}
