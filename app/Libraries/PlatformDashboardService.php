<?php

namespace App\Libraries;

use App\Enums\TenantStatus;
use App\Enums\UserRole;
use Config\Database;

class PlatformDashboardService
{
    /**
     * @return array{
     *     total_tenants: int,
     *     active_tenants: int,
     *     suspended_tenants: int,
     *     inactive_tenants: int,
     *     total_users: int,
     *     total_warehouses: int,
     *     total_products: int
     * }
     */
    public function getStats(): array
    {
        $db = Database::connect();

        $totalTenants     = (int) $db->table('tenants')->countAllResults();
        $activeTenants    = (int) $db->table('tenants')->where('status', TenantStatus::ACTIVE)->countAllResults();
        $suspendedTenants = (int) $db->table('tenants')->where('status', TenantStatus::SUSPENDED)->countAllResults();
        $inactiveTenants  = (int) $db->table('tenants')->where('status', TenantStatus::INACTIVE)->countAllResults();

        $totalUsers = (int) $db->table('users')
            ->where('role !=', UserRole::SUPER_ADMIN)
            ->countAllResults();

        $totalWarehouses = $db->tableExists('warehouses')
            ? (int) $db->table('warehouses')->where('archived_at IS NULL', null, false)->countAllResults()
            : 0;

        $totalProducts = $db->tableExists('products')
            ? (int) $db->table('products')->where('archived_at IS NULL', null, false)->countAllResults()
            : 0;

        return [
            'total_tenants'     => $totalTenants,
            'active_tenants'    => $activeTenants,
            'suspended_tenants' => $suspendedTenants,
            'inactive_tenants'  => $inactiveTenants,
            'total_users'       => $totalUsers,
            'total_warehouses'  => $totalWarehouses,
            'total_products'    => $totalProducts,
        ];
    }
}
