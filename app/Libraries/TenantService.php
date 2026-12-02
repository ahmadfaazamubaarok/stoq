<?php

namespace App\Libraries;

use App\Enums\TenantStatus;
use App\Enums\UserRole;
use App\Models\TenantEntityModel;
use Config\Database;

class TenantService
{
    private TenantEntityModel $tenants;
    private ActivityLogger $logger;

    public function __construct(?TenantEntityModel $tenants = null, ?ActivityLogger $logger = null)
    {
        $this->tenants = $tenants ?? new TenantEntityModel();
        $this->logger  = $logger ?? new ActivityLogger();
    }

    /**
     * @return array{items: list<array<string, mixed>>, pager: \CodeIgniter\Pager\Pager}
     */
    public function listTenants(string $search = '', string $status = '', int $perPage = 20): array
    {
        $model = new TenantEntityModel();
        $search = trim($search);

        if ($search !== '') {
            $model->groupStart()
                ->like('name', $search)
                ->orLike('subdomain', $search)
                ->groupEnd();
        }

        if ($status !== '' && in_array($status, TenantStatus::ALL, true)) {
            $model->where('status', $status);
        }

        $model->orderBy('id', 'DESC');
        $items = $model->paginate($perPage);

        return [
            'items' => $items,
            'pager' => $model->pager,
        ];
    }

    /**
     * @return array{tenant: array<string, mixed>, owner: array<string, mixed>|null, stats: array{users: int, warehouses: int, products: int}}|null
     */
    public function findWithStats(int $tenantId): ?array
    {
        $tenant = $this->tenants->find($tenantId);
        if (! is_array($tenant)) {
            return null;
        }

        $db    = Database::connect();
        $owner = $db->table('users')
            ->select('id, name, email, is_active, must_change_password, last_login_at, created_at')
            ->where('tenant_id', $tenantId)
            ->where('role', UserRole::OWNER)
            ->get()
            ->getRowArray();

        $usersCount = (int) $db->table('users')
            ->where('tenant_id', $tenantId)
            ->countAllResults();

        $warehousesCount = $db->tableExists('warehouses')
            ? (int) $db->table('warehouses')->where('tenant_id', $tenantId)->where('archived_at IS NULL', null, false)->countAllResults()
            : 0;

        $productsCount = $db->tableExists('products')
            ? (int) $db->table('products')->where('tenant_id', $tenantId)->where('archived_at IS NULL', null, false)->countAllResults()
            : 0;

        return [
            'tenant' => $tenant,
            'owner'  => is_array($owner) ? $owner : null,
            'stats'  => [
                'users'      => $usersCount,
                'warehouses' => $warehousesCount,
                'products'   => $productsCount,
            ],
        ];
    }

    /**
     * @param array<string, mixed> $input
     * @return array{ok: bool, errors?: array<string, string>}
     */
    public function updateTenant(int $tenantId, array $input, int $actorUserId): array
    {
        $tenant = $this->tenants->find($tenantId);
        if (! is_array($tenant)) {
            return ['ok' => false, 'errors' => ['general' => lang('Tenant.notFound')]];
        }

        $errors = [];
        $name   = trim((string) ($input['name'] ?? ''));
        $plan   = (string) ($input['plan'] ?? 'trial');

        if ($name === '' || mb_strlen($name) > 150) {
            $errors['name'] = 'Nama bisnis wajib diisi (maks. 150 karakter).';
        }

        if (! in_array($plan, ['trial', 'standard'], true)) {
            $errors['plan'] = 'Paket tidak valid.';
        }

        foreach (['max_warehouses', 'max_users', 'max_products'] as $limitField) {
            $raw = trim((string) ($input[$limitField] ?? ''));
            if ($raw !== '' && (! ctype_digit($raw) || (int) $raw < 1)) {
                $errors[$limitField] = 'Batas harus berupa angka bulat positif atau dikosongkan.';
            }
        }

        if ($errors !== []) {
            return ['ok' => false, 'errors' => $errors];
        }

        $trialRaw    = trim((string) ($input['trial_ends_at'] ?? ''));
        $trialEndsAt = $trialRaw === '' ? null : (preg_match('/^\d{4}-\d{2}-\d{2}$/', $trialRaw) ? $trialRaw . ' 16:59:59' : $trialRaw);

        $this->tenants->update($tenantId, [
            'name'           => $name,
            'plan'           => $plan,
            'trial_ends_at'  => $trialEndsAt,
            'max_warehouses' => trim((string) ($input['max_warehouses'] ?? '')) === '' ? null : (int) $input['max_warehouses'],
            'max_users'      => trim((string) ($input['max_users'] ?? '')) === '' ? null : (int) $input['max_users'],
            'max_products'   => trim((string) ($input['max_products'] ?? '')) === '' ? null : (int) $input['max_products'],
        ]);

        $this->logger->log(
            'tenant.updated',
            'tenant',
            $tenantId,
            ['plan' => $plan],
            $tenantId,
            $actorUserId
        );

        return ['ok' => true];
    }

    /**
     * @return array{ok: bool, error?: string}
     */
    public function updateStatus(int $tenantId, string $status, int $actorUserId): array
    {
        $tenant = $this->tenants->find($tenantId);
        if (! is_array($tenant)) {
            return ['ok' => false, 'error' => lang('Tenant.notFound')];
        }

        if (! in_array($status, TenantStatus::ALL, true)) {
            return ['ok' => false, 'error' => 'Status tidak valid.'];
        }

        $this->tenants->update($tenantId, ['status' => $status]);

        $this->logger->log(
            'tenant.status_changed',
            'tenant',
            $tenantId,
            ['from' => $tenant['status'], 'to' => $status],
            $tenantId,
            $actorUserId
        );

        return ['ok' => true];
    }

    /**
     * @return array{ok: bool, temporary_password?: string, error?: string}
     */
    public function resetOwnerPassword(int $tenantId, int $actorUserId): array
    {
        $db    = Database::connect();
        $owner = $db->table('users')
            ->where('tenant_id', $tenantId)
            ->where('role', UserRole::OWNER)
            ->get()
            ->getRowArray();

        if (! is_array($owner)) {
            return ['ok' => false, 'error' => 'Akun Owner tidak ditemukan.'];
        }

        $tempPassword = $this->generateTemporaryPassword();
        $db->table('users')
            ->where('id', (int) $owner['id'])
            ->where('tenant_id', $tenantId)
            ->update([
                'password_hash'        => password_hash($tempPassword, PASSWORD_DEFAULT),
                'must_change_password' => 1,
                'updated_at'           => gmdate('Y-m-d H:i:s'),
            ]);

        $this->logger->log(
            'tenant.owner_password_reset',
            'user',
            (int) $owner['id'],
            ['tenant_id' => $tenantId],
            $tenantId,
            $actorUserId
        );

        return [
            'ok'                 => true,
            'temporary_password' => $tempPassword,
        ];
    }

    private function generateTemporaryPassword(): string
    {
        $chars  = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
        $result = '';
        $max    = strlen($chars) - 1;
        for ($i = 0; $i < 12; $i++) {
            $result .= $chars[random_int(0, $max)];
        }

        return $result;
    }
}
