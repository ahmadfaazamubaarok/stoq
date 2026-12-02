<?php

namespace Tests\Feature;

use App\Enums\PermissionKey;
use App\Enums\TransactionType;
use App\Enums\UserRole;
use App\Libraries\ActivityLogService;
use App\Libraries\InventoryService;
use App\Libraries\ProductService;
use App\Libraries\ReportService;
use App\Libraries\StockService;
use App\Libraries\TenantContext;
use App\Libraries\TenantDashboardService;
use App\Libraries\TenantProvisioningService;
use App\Libraries\TenantUserService;
use App\Libraries\UnitService;
use App\Libraries\WarehouseService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Config\Services;

final class InventoryReportDashboardTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';

    private int $tenantId;
    private int $ownerId;
    private int $wh1Id;
    private int $wh2Id;
    private int $prod1Id;
    private int $prod2Id;
    private int $adminId;

    protected function setUp(): void
    {
        parent::setUp();
        TenantContext::reset();
        session()->destroy();
        Services::cache()->clean();

        $now = gmdate('Y-m-d H:i:s');
        $this->db->table('users')->insert([
            'tenant_id'            => null,
            'role'                 => UserRole::SUPER_ADMIN,
            'name'                 => 'Super Admin',
            'email'                => 'super@stoq.test',
            'password_hash'        => password_hash('Secret123!', PASSWORD_DEFAULT),
            'must_change_password' => 0,
            'is_active'            => 1,
            'created_at'           => $now,
            'updated_at'           => $now,
        ]);
        $superId = (int) $this->db->insertID();

        $prov = (new TenantProvisioningService())->createTenant([
            'name'           => 'Toko Laporan',
            'subdomain'      => 'tokolaporan',
            'plan'           => 'standard',
            'owner_name'     => 'Owner',
            'owner_email'    => 'owner@laporan.test',
            'owner_password' => 'Password123!',
        ], $superId);

        $this->tenantId = (int) $prov['tenant_id'];
        $this->ownerId  = (int) $prov['owner_id'];
        TenantContext::setTenant(['id' => $this->tenantId, 'name' => 'Toko Laporan', 'subdomain' => 'tokolaporan'], 'tokolaporan.localhost');

        $whSvc       = new WarehouseService();
        $this->wh1Id = (int) $whSvc->create(['code' => 'W1', 'name' => 'Gudang 1'], $this->ownerId)['id'];
        $this->wh2Id = (int) $whSvc->create(['code' => 'W2', 'name' => 'Gudang 2'], $this->ownerId)['id'];

        $units  = (new UnitService())->list('active');
        $pcsRow = array_values(array_filter($units, static fn (array $u): bool => $u['name'] === 'pcs'))[0];

        $prodSvc       = new ProductService();
        $this->prod1Id = (int) $prodSvc->create([
            'sku'               => 'P-01',
            'name'              => 'Produk Satu',
            'unit_id'           => (string) $pcsRow['id'],
            'default_min_stock' => '5',
        ], $this->ownerId)['id'];

        $this->prod2Id = (int) $prodSvc->create([
            'sku'               => 'P-02',
            'name'              => 'Produk Dua',
            'unit_id'           => (string) $pcsRow['id'],
            'default_min_stock' => '5',
        ], $this->ownerId)['id'];

        $this->adminId = (int) (new TenantUserService())->createWarehouseAdmin([
            'name'        => 'Admin W1',
            'email'       => 'adminw1@laporan.test',
            'password'    => 'Password123!',
            'warehouses'  => [(string) $this->wh1Id],
            'permissions' => [PermissionKey::STOCK_VIEW, PermissionKey::REPORT_VIEW],
        ], $this->ownerId)['id'];
    }

    protected function tearDown(): void
    {
        TenantContext::reset();
        parent::tearDown();
    }

    public function testDashboardAndReportsMatchLedgerAndRespectScoping(): void
    {
        $stock = new StockService();

        // W1: P1 IN 10 (day 1), OUT 7 (day 2) => 3 pcs (low, min=5)
        // W1: P2 IN 4 (day 2), OUT 4 (day 2) => 0 pcs (out)
        // W2: P1 IN 20 (day 2) => 20 pcs (available)
        $stock->post($this->ownerId, TransactionType::IN, $this->wh1Id, [
            ['product_id' => $this->prod1Id, 'quantity' => '10'],
        ], ['transaction_date' => '2026-12-01']);

        $stock->post($this->ownerId, TransactionType::OUT, $this->wh1Id, [
            ['product_id' => $this->prod1Id, 'quantity' => '7'],
        ], ['transaction_date' => '2026-12-02']);

        $stock->post($this->ownerId, TransactionType::IN, $this->wh1Id, [
            ['product_id' => $this->prod2Id, 'quantity' => '4'],
        ], ['transaction_date' => '2026-12-02']);

        $stock->post($this->ownerId, TransactionType::OUT, $this->wh1Id, [
            ['product_id' => $this->prod2Id, 'quantity' => '4'],
        ], ['transaction_date' => '2026-12-02']);

        $stock->post($this->ownerId, TransactionType::IN, $this->wh2Id, [
            ['product_id' => $this->prod1Id, 'quantity' => '20'],
        ], ['transaction_date' => '2026-12-02']);

        // Owner dashboard sees both warehouses: total = 23, low = 1, out = 1
        $dashSvc   = new TenantDashboardService();
        $ownerDash = $dashSvc->getDashboard($this->ownerId);
        $this->assertSame(2, $ownerDash['warehouse_count']);
        $this->assertSame('23.000', $ownerDash['total_quantity']);
        $this->assertSame(1, $ownerDash['low_stock_count']);
        $this->assertSame(1, $ownerDash['out_of_stock_count']);

        // Admin W1 dashboard sees only W1: total = 3
        $adminDash = $dashSvc->getDashboard($this->adminId);
        $this->assertSame(1, $adminDash['warehouse_count']);
        $this->assertSame('3.000', $adminDash['total_quantity']);

        // Stock Card for P1 in W1 on 2026-12-02..2026-12-02: opening 10, in 0, out 7, closing 3
        $reportSvc = new ReportService();
        $card      = $reportSvc->stockCard($this->adminId, $this->wh1Id, $this->prod1Id, '2026-12-02', '2026-12-02');
        $this->assertSame('10.000', $card['opening_balance']);
        $this->assertSame('0.000', $card['total_in']);
        $this->assertSame('7.000', $card['total_out']);
        $this->assertSame('3.000', $card['closing_balance']);

        // Admin cannot view W2 stock card
        $deniedCard = $reportSvc->stockCard($this->adminId, $this->wh2Id, $this->prod1Id);
        $this->assertNull($deniedCard['product']);

        // Movement summary for Owner on 2026-12-01..2026-12-02
        $movements = $reportSvc->movementSummary($this->ownerId, null, '2026-12-01', '2026-12-02');
        $this->assertCount(2, $movements);

        // Low stock report
        $lowRows = $reportSvc->lowStock($this->ownerId);
        $this->assertCount(2, $lowRows);

        // CSV formula escaping
        $csv = $reportSvc->toCsv(['Col'], [['=SUM(A1:A2)'], ['-10']]);
        $this->assertStringContainsString("'=SUM(A1:A2)", $csv);
        $this->assertStringContainsString('-10', $csv);

        // Min stock update by Owner
        $invSvc = new InventoryService();
        $this->assertTrue($invSvc->updateMinStock($this->ownerId, $this->wh1Id, $this->prod1Id, '2')['ok']);
        $w1View = $invSvc->getWarehouseStock($this->ownerId, $this->wh1Id, '', 'available');
        $this->assertCount(1, $w1View['items']);

        // Activity log viewer
        $logs = (new ActivityLogService())->list(['action' => 'stock.posted'], 1, 20);
        $this->assertSame(5, $logs['total']);

        // Onboarding quest: all 5 steps complete (warehouse, product, stock_in, stock_out, team)
        $quest = $dashSvc->getOnboardingQuest($this->tenantId);
        $this->assertSame(5, $quest['completed_count']);
        $this->assertSame(100, $quest['percent']);
        $this->assertTrue($quest['all_done']);
    }
}
