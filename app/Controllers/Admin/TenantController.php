<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\TenantProvisioningService;
use App\Libraries\TenantService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Tenant as TenantConfig;

class TenantController extends BaseController
{
    public function index(): string
    {
        helper('format');

        $search = (string) ($this->request->getGet('q') ?? '');
        $status = (string) ($this->request->getGet('status') ?? '');

        $result = (new TenantService())->listTenants($search, $status, 20);

        return view('admin/tenants/index', [
            'title'      => lang('Tenant.title'),
            'tenants'    => $result['items'],
            'pager'      => $result['pager'],
            'search'     => $search,
            'status'     => $status,
            'baseDomain' => config(TenantConfig::class)->baseDomain,
        ]);
    }

    public function new(): string
    {
        return view('admin/tenants/new', [
            'title'      => lang('Tenant.createTitle'),
            'baseDomain' => config(TenantConfig::class)->baseDomain,
            'errors'     => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function create(): RedirectResponse
    {
        $actorId = (int) session()->get('auth_user_id');
        $input   = $this->request->getPost();

        $result = (new TenantProvisioningService())->createTenant($input, $actorId);
        if (! $result['ok']) {
            $safeOld = $input;
            unset($safeOld['owner_password']);

            return redirect()->back()
                ->withInput($safeOld)
                ->with('errors', $result['errors'] ?? [])
                ->with('error', $result['errors']['general'] ?? 'Periksa kembali data yang dimasukkan.');
        }

        return redirect()->to('/admin/tenants/' . $result['tenant_id'])
            ->with('success', lang('Tenant.createdSuccess'));
    }

    public function show(int $id): string
    {
        helper('format');

        $data = (new TenantService())->findWithStats($id);
        if ($data === null) {
            throw PageNotFoundException::forPageNotFound(lang('Tenant.notFound'));
        }

        return view('admin/tenants/show', [
            'title'      => lang('Tenant.detailTitle') . ' — ' . $data['tenant']['name'],
            'tenant'     => $data['tenant'],
            'owner'      => $data['owner'],
            'stats'      => $data['stats'],
            'baseDomain' => config(TenantConfig::class)->baseDomain,
        ]);
    }

    public function edit(int $id): string
    {
        $data = (new TenantService())->findWithStats($id);
        if ($data === null) {
            throw PageNotFoundException::forPageNotFound(lang('Tenant.notFound'));
        }

        return view('admin/tenants/edit', [
            'title'      => lang('Tenant.editTitle') . ' — ' . $data['tenant']['name'],
            'tenant'     => $data['tenant'],
            'baseDomain' => config(TenantConfig::class)->baseDomain,
            'errors'     => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $actorId = (int) session()->get('auth_user_id');
        $result  = (new TenantService())->updateTenant($id, $this->request->getPost(), $actorId);

        if (! $result['ok']) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $result['errors'] ?? [])
                ->with('error', $result['errors']['general'] ?? 'Periksa kembali data yang dimasukkan.');
        }

        return redirect()->to('/admin/tenants/' . $id)
            ->with('success', lang('Tenant.updatedSuccess'));
    }

    public function updateStatus(int $id): RedirectResponse
    {
        $actorId = (int) session()->get('auth_user_id');
        $status  = (string) $this->request->getPost('status');

        $result = (new TenantService())->updateStatus($id, $status, $actorId);
        if (! $result['ok']) {
            return redirect()->back()->with('error', $result['error'] ?? 'Gagal mengubah status.');
        }

        return redirect()->to('/admin/tenants/' . $id)
            ->with('success', lang('Tenant.statusUpdated'));
    }

    public function resetOwnerPassword(int $id): RedirectResponse
    {
        $actorId = (int) session()->get('auth_user_id');
        $result  = (new TenantService())->resetOwnerPassword($id, $actorId);

        if (! $result['ok']) {
            return redirect()->back()->with('error', $result['error'] ?? 'Gagal mereset password Owner.');
        }

        return redirect()->to('/admin/tenants/' . $id)
            ->with('temp_password', $result['temporary_password'])
            ->with('success', lang('Tenant.ownerPasswordReset'));
    }
}
