<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('/login', 'AuthController::loginForm');
$routes->post('/login', 'AuthController::login');
$routes->post('/logout', 'AuthController::logout');

$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('/account/password', 'AccountController::passwordForm');
    $routes->post('/account/password', 'AccountController::updatePassword');

    $routes->group('admin', ['filter' => 'role:super_admin'], static function (RouteCollection $routes): void {
        $routes->get('dashboard', 'Admin\DashboardController::index');
        $routes->get('tenants', 'Admin\TenantController::index');
        $routes->get('tenants/new', 'Admin\TenantController::new');
        $routes->post('tenants', 'Admin\TenantController::create');
        $routes->get('tenants/(:num)', 'Admin\TenantController::show/$1');
        $routes->get('tenants/(:num)/edit', 'Admin\TenantController::edit/$1');
        $routes->post('tenants/(:num)', 'Admin\TenantController::update/$1');
        $routes->post('tenants/(:num)/status', 'Admin\TenantController::updateStatus/$1');
        $routes->post('tenants/(:num)/reset-owner-password', 'Admin\TenantController::resetOwnerPassword/$1');
    });

    $routes->get('/dashboard', 'DashboardController::index', ['filter' => 'role:owner,warehouse_admin']);

    // Owner Master Data Routes
    $routes->group('', ['filter' => 'role:owner'], static function (RouteCollection $routes): void {
        $routes->get('warehouses', 'WarehouseController::index');
        $routes->get('warehouses/new', 'WarehouseController::new');
        $routes->post('warehouses', 'WarehouseController::create');
        $routes->get('warehouses/(:num)', 'WarehouseController::show/$1');
        $routes->get('warehouses/(:num)/edit', 'WarehouseController::edit/$1');
        $routes->post('warehouses/(:num)', 'WarehouseController::update/$1');
        $routes->post('warehouses/(:num)/archive', 'WarehouseController::archive/$1');
        $routes->post('warehouses/(:num)/restore', 'WarehouseController::restore/$1');

        $routes->get('categories', 'CategoryController::index');
        $routes->post('categories', 'CategoryController::create');
        $routes->get('categories/(:num)/edit', 'CategoryController::edit/$1');
        $routes->post('categories/(:num)', 'CategoryController::update/$1');
        $routes->post('categories/(:num)/archive', 'CategoryController::archive/$1');
        $routes->post('categories/(:num)/restore', 'CategoryController::restore/$1');

        $routes->get('units', 'UnitController::index');
        $routes->post('units', 'UnitController::create');
        $routes->get('units/(:num)/edit', 'UnitController::edit/$1');
        $routes->post('units/(:num)', 'UnitController::update/$1');
        $routes->post('units/(:num)/archive', 'UnitController::archive/$1');
        $routes->post('units/(:num)/restore', 'UnitController::restore/$1');

        $routes->get('products', 'ProductController::index');
        $routes->get('products/new', 'ProductController::new');
        $routes->post('products', 'ProductController::create');
        $routes->get('products/(:num)', 'ProductController::show/$1');
        $routes->get('products/(:num)/edit', 'ProductController::edit/$1');
        $routes->post('products/(:num)', 'ProductController::update/$1');
        $routes->post('products/(:num)/archive', 'ProductController::archive/$1');
        $routes->post('products/(:num)/restore', 'ProductController::restore/$1');

        $routes->get('users', 'UserController::index');
        $routes->get('users/new', 'UserController::new');
        $routes->post('users', 'UserController::create');
        $routes->get('users/(:num)', 'UserController::show/$1');
        $routes->get('users/(:num)/edit', 'UserController::edit/$1');
        $routes->post('users/(:num)', 'UserController::update/$1');
        $routes->post('users/(:num)/status', 'UserController::updateStatus/$1');
        $routes->post('users/(:num)/reset-password', 'UserController::resetPassword/$1');

        $routes->post('inventory/min-stock', 'InventoryController::updateMinStock');
        $routes->get('activity-logs', 'ActivityLogController::index');
    });

    // Stock, Inventory, Reports & Transaction Routes (Owner + permitted Warehouse Admin)
    $routes->group('', ['filter' => 'role:owner,warehouse_admin'], static function (RouteCollection $routes): void {
        $routes->get('inventory', 'InventoryController::index', ['filter' => 'permission:stock.view']);
        $routes->get('inventory/warehouse/(:num)', 'InventoryController::warehouse/$1', ['filter' => 'permission:stock.view']);

        $routes->get('reports/stock', 'ReportController::stock', ['filter' => 'permission:report.view']);
        $routes->get('reports/stock-card', 'ReportController::stockCard', ['filter' => 'permission:report.view']);
        $routes->get('reports/movements', 'ReportController::movements', ['filter' => 'permission:report.view']);
        $routes->get('reports/low-stock', 'ReportController::lowStock', ['filter' => 'permission:report.view']);

        $routes->get('transactions', 'TransactionController::index', ['filter' => 'permission:transaction.view']);
        $routes->get('transactions/(:num)', 'TransactionController::show/$1', ['filter' => 'permission:transaction.view']);

        $routes->get('transactions/in/new', 'TransactionController::newIn', ['filter' => 'permission:stock.in']);
        $routes->post('transactions/in/new', 'TransactionController::postIn', ['filter' => 'permission:stock.in']);

        $routes->get('transactions/out/new', 'TransactionController::newOut', ['filter' => 'permission:stock.out']);
        $routes->post('transactions/out/new', 'TransactionController::postOut', ['filter' => 'permission:stock.out']);

        $routes->get('transactions/adjustment/new', 'TransactionController::newAdjustment', ['filter' => 'permission:stock.adjust']);
        $routes->post('transactions/adjustment/new', 'TransactionController::postAdjustment', ['filter' => 'permission:stock.adjust']);

        $routes->post('transactions/(:num)/reverse', 'TransactionController::reverse', ['filter' => 'role:owner']);

        $routes->get('api/warehouse-products', 'TransactionController::warehouseProducts', ['filter' => 'permission:stock.in,stock.out,stock.adjust,stock.view']);
    });
});
