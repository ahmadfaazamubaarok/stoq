<?php

namespace App\Controllers;

use App\Libraries\WarehouseService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class WarehouseController extends BaseController
{
    public function index(): string
    {
        helper('format');

        $search  = (string) ($this->request->getGet('q') ?? '');
        $archive = (string) ($this->request->getGet('archive') ?? 'active');
        $result  = (new WarehouseService())->list($search, $archive, 20);

        return view('warehouses/index', [
            'title'      => lang('Catalog.warehousesTitle'),
            'warehouses' => $result['items'],
            'pager'      => $result['pager'],
            'search'     => $search,
            'archive'    => $archive,
        ]);
    }

    public function new(): string
    {
        return view('warehouses/new', [
            'title'  => lang('Catalog.warehouseCreateTitle'),
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function create(): RedirectResponse
    {
        $actorId = (int) session()->get('auth_user_id');
        $result  = (new WarehouseService())->create($this->request->getPost(), $actorId);

        if (! $result['ok']) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $result['errors'] ?? [])
                ->with('error', $result['errors']['general'] ?? 'Periksa kembali data gudang.');
        }

        return redirect()->to('/warehouses/' . $result['id'])
            ->with('success', lang('Catalog.warehouseCreated'));
    }

    public function show(int $id): string
    {
        helper('format');

        $detail = (new WarehouseService())->detail($id);
        if ($detail === null) {
            throw PageNotFoundException::forPageNotFound(lang('Catalog.warehouseNotFound'));
        }

        return view('warehouses/show', [
            'title'               => $detail['warehouse']['name'],
            'warehouse'           => $detail['warehouse'],
            'stocks'              => $detail['stocks'],
            'recentTransactions'  => $detail['recent_transactions'],
            'assignedAdmins'      => $detail['assigned_admins'],
        ]);
    }

    public function edit(int $id): string
    {
        $detail = (new WarehouseService())->detail($id);
        if ($detail === null) {
            throw PageNotFoundException::forPageNotFound(lang('Catalog.warehouseNotFound'));
        }

        return view('warehouses/edit', [
            'title'     => lang('Catalog.warehouseEditTitle'),
            'warehouse' => $detail['warehouse'],
            'errors'    => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $actorId = (int) session()->get('auth_user_id');
        $result  = (new WarehouseService())->update($id, $this->request->getPost(), $actorId);

        if (! $result['ok']) {
            if (($result['errors']['general'] ?? '') === lang('Catalog.warehouseNotFound')) {
                throw PageNotFoundException::forPageNotFound(lang('Catalog.warehouseNotFound'));
            }

            return redirect()->back()
                ->withInput()
                ->with('errors', $result['errors'] ?? [])
                ->with('error', $result['errors']['general'] ?? 'Periksa kembali data gudang.');
        }

        return redirect()->to('/warehouses/' . $id)
            ->with('success', lang('Catalog.warehouseUpdated'));
    }

    public function archive(int $id): RedirectResponse
    {
        $actorId = (int) session()->get('auth_user_id');
        $result  = (new WarehouseService())->archive($id, $actorId);

        if (! $result['ok']) {
            if (($result['error'] ?? '') === lang('Catalog.warehouseNotFound')) {
                throw PageNotFoundException::forPageNotFound(lang('Catalog.warehouseNotFound'));
            }

            return redirect()->back()->with('error', $result['error'] ?? 'Gagal mengarsipkan gudang.');
        }

        return redirect()->to('/warehouses/' . $id)->with('success', lang('Catalog.warehouseArchived'));
    }

    public function restore(int $id): RedirectResponse
    {
        $actorId = (int) session()->get('auth_user_id');
        $result  = (new WarehouseService())->restore($id, $actorId);

        if (! $result['ok']) {
            if (($result['error'] ?? '') === lang('Catalog.warehouseNotFound')) {
                throw PageNotFoundException::forPageNotFound(lang('Catalog.warehouseNotFound'));
            }

            return redirect()->back()->with('error', $result['error'] ?? 'Gagal mengaktifkan gudang.');
        }

        return redirect()->to('/warehouses/' . $id)->with('success', lang('Catalog.warehouseRestored'));
    }
}
