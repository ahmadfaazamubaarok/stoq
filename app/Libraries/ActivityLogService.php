<?php

namespace App\Libraries;

use Config\Database;

class ActivityLogService
{
    /**
     * @param array<string, mixed> $filters
     * @return array{items: list<array<string, mixed>>, total: int, page: int, per_page: int}
     */
    public function list(array $filters = [], int $page = 1, int $perPage = 20, ?int $tenantId = null): array
    {
        $tid     = $tenantId ?? (int) TenantContext::id();
        $db      = Database::connect();
        $builder = $db->table('activity_logs al')
            ->select('al.*, u.name AS user_name, u.email AS user_email')
            ->join('users u', 'u.tenant_id = al.tenant_id AND u.id = al.user_id', 'left')
            ->where('al.tenant_id', $tid);

        if (! empty($filters['date_from'])) {
            $builder->where('DATE(al.created_at) >=', (string) $filters['date_from']);
        }
        if (! empty($filters['date_to'])) {
            $builder->where('DATE(al.created_at) <=', (string) $filters['date_to']);
        }
        if (! empty($filters['user_id'])) {
            $builder->where('al.user_id', (int) $filters['user_id']);
        }
        if (! empty($filters['action'])) {
            $builder->like('al.action', trim((string) $filters['action']));
        }

        $total  = (int) $builder->countAllResults(false);
        $offset = max(0, ($page - 1) * $perPage);
        $items  = $builder->orderBy('al.id', 'DESC')->limit($perPage, $offset)->get()->getResultArray();

        return [
            'items'    => $items,
            'total'    => $total,
            'page'     => $page,
            'per_page' => $perPage,
        ];
    }
}
