<?php

namespace App\Controllers;

use App\Libraries\PermissionService;
use App\Libraries\TenantUserService;
use App\Models\WarehouseModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class UserController extends BaseController
{
    public function index(): string
    {
        helper('format');

        $search = (string) ($this->request->getGet('q') ?? '');
        $status = (string) ($this->request->getGet('status') ?? '');
        $result = (new TenantUserService())->listWarehouseAdmins($search, $status, 20);

        return view('users/index', [
            'title'            => lang('Users.title'),
            'users'            => $result['items'],
            'pager'            => $result['pager'],
            'warehousesByUser' => $result['warehouses_by_user'],
            'permsByUser'      => $result['perms_by_user'],
            'search'           => $search,
            'status'           => $status,
        ]);
    }

    public function new(): string
    {
        $warehouses = (new WarehouseModel())
            ->where('archived_at IS NULL', null, false)
            ->orderBy('name', 'ASC')
            ->findAll();

        return view('users/new', [
            'title'            => lang('Users.createTitle'),
            'warehouses'       => $warehouses,
            'permissionLabels' => PermissionService::labels(),
            'errors'           => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function create(): RedirectResponse
    {
        $actorId = (int) session()->get('auth_user_id');
        $input   = $this->request->getPost();
        $result  = (new TenantUserService())->createWarehouseAdmin($input, $actorId);

        if (! $result['ok']) {
            $safeOld = $input;
            unset($safeOld['password']);

            return redirect()->back()
                ->withInput($safeOld)
                ->with('errors', $result['errors'] ?? [])
                ->with('error', $result['errors']['general'] ?? 'Periksa kembali data admin gudang.');
        }

        return redirect()->to('/users/' . $result['id'])
            ->with('success', lang('Users.createdSuccess'));
    }

    public function show(int $id): string
    {
        helper('format');

        $detail = (new TenantUserService())->findWarehouseAdmin($id);
        if ($detail === null) {
            throw PageNotFoundException::forPageNotFound(lang('Users.notFound'));
        }

        $warehouses = [];
        if ($detail['warehouse_ids'] !== []) {
            $warehouses = (new WarehouseModel())
                ->whereIn('id', $detail['warehouse_ids'])
                ->orderBy('name', 'ASC')
                ->findAll();
        }

        return view('users/show', [
            'title'            => $detail['user']['name'],
            'user'             => $detail['user'],
            'warehouses'       => $warehouses,
            'permissions'      => $detail['permissions'],
            'permissionLabels' => PermissionService::labels(),
        ]);
    }

    public function edit(int $id): string
    {
        $detail = (new TenantUserService())->findWarehouseAdmin($id);
        if ($detail === null) {
            throw PageNotFoundException::forPageNotFound(lang('Users.notFound'));
        }

        $warehouses = (new WarehouseModel())
            ->where('archived_at IS NULL', null, false)
            ->orderBy('name', 'ASC')
            ->findAll();

        return view('users/edit', [
            'title'            => lang('Users.editTitle'),
            'user'             => $detail['user'],
            'assignedIds'      => $detail['warehouse_ids'],
            'assignedPerms'    => $detail['permissions'],
            'warehouses'       => $warehouses,
            'permissionLabels' => PermissionService::labels(),
            'errors'           => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $actorId = (int) session()->get('auth_user_id');
        $result  = (new TenantUserService())->updateWarehouseAdmin($id, $this->request->getPost(), $actorId);

        if (! $result['ok']) {
            if (($result['errors']['general'] ?? '') === lang('Users.notFound')) {
                throw PageNotFoundException::forPageNotFound(lang('Users.notFound'));
            }

            return redirect()->back()
                ->withInput()
                ->with('errors', $result['errors'] ?? [])
                ->with('error', $result['errors']['general'] ?? 'Periksa kembali data admin gudang.');
        }

        return redirect()->to('/users/' . $id)
            ->with('success', lang('Users.updatedSuccess'));
    }

    public function updateStatus(int $id): RedirectResponse
    {
        $actorId = (int) session()->get('auth_user_id');
        $active  = (string) $this->request->getPost('is_active') === '1';
        $result  = (new TenantUserService())->setActive($id, $active, $actorId);

        if (! $result['ok']) {
            throw PageNotFoundException::forPageNotFound(lang('Users.notFound'));
        }

        return redirect()->to('/users/' . $id)->with('success', lang('Users.statusUpdated'));
    }

    public function resetPassword(int $id): RedirectResponse
    {
        $actorId = (int) session()->get('auth_user_id');
        $result  = (new TenantUserService())->resetPassword($id, $actorId);

        if (! $result['ok']) {
            throw PageNotFoundException::forPageNotFound(lang('Users.notFound'));
        }

        return redirect()->to('/users/' . $id)
            ->with('temp_password', $result['temporary_password'])
            ->with('success', lang('Users.passwordReset'));
    }
}
