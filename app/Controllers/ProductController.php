<?php

namespace App\Controllers;

use App\Libraries\CategoryService;
use App\Libraries\ProductService;
use App\Libraries\UnitService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class ProductController extends BaseController
{
    public function index(): string
    {
        helper('format');

        $search     = (string) ($this->request->getGet('q') ?? '');
        $categoryId = (int) ($this->request->getGet('category_id') ?? 0);
        $archive    = (string) ($this->request->getGet('archive') ?? 'active');
        $sort       = (string) ($this->request->getGet('sort') ?? 'name_asc');

        $result = (new ProductService())->list($search, $categoryId > 0 ? $categoryId : null, $archive, $sort, 20);

        return view('products/index', [
            'title'      => lang('Catalog.productsTitle'),
            'products'   => $result['items'],
            'pager'      => $result['pager'],
            'categories' => (new CategoryService())->list('active'),
            'search'     => $search,
            'categoryId' => $categoryId,
            'archive'    => $archive,
            'sort'       => $sort,
        ]);
    }

    public function new(): string
    {
        return view('products/new', [
            'title'      => lang('Catalog.productCreateTitle'),
            'categories' => (new CategoryService())->list('active'),
            'units'      => (new UnitService())->list('active'),
            'errors'     => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function create(): RedirectResponse
    {
        $actorId = (int) session()->get('auth_user_id');
        $result  = (new ProductService())->create($this->request->getPost(), $actorId);

        if (! $result['ok']) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $result['errors'] ?? [])
                ->with('error', $result['errors']['general'] ?? 'Periksa kembali data produk.');
        }

        return redirect()->to('/products/' . $result['id'])
            ->with('success', lang('Catalog.productCreated'));
    }

    public function show(int $id): string
    {
        helper('format');

        $detail = (new ProductService())->detail($id);
        if ($detail === null) {
            throw PageNotFoundException::forPageNotFound(lang('Catalog.productNotFound'));
        }

        return view('products/show', [
            'title'      => $detail['product']['name'],
            'product'    => $detail['product'],
            'stocks'     => $detail['stocks'],
            'totalStock' => $detail['total_stock'],
            'movements'  => $detail['movements'],
            'unitLocked' => $detail['unit_locked'],
        ]);
    }

    public function edit(int $id): string
    {
        $detail = (new ProductService())->detail($id);
        if ($detail === null) {
            throw PageNotFoundException::forPageNotFound(lang('Catalog.productNotFound'));
        }

        return view('products/edit', [
            'title'      => lang('Catalog.productEditTitle'),
            'product'    => $detail['product'],
            'unitLocked' => $detail['unit_locked'],
            'categories' => (new CategoryService())->list('active'),
            'units'      => (new UnitService())->list('active'),
            'errors'     => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $actorId = (int) session()->get('auth_user_id');
        $result  = (new ProductService())->update($id, $this->request->getPost(), $actorId);

        if (! $result['ok']) {
            if (($result['errors']['general'] ?? '') === lang('Catalog.productNotFound')) {
                throw PageNotFoundException::forPageNotFound(lang('Catalog.productNotFound'));
            }

            return redirect()->back()
                ->withInput()
                ->with('errors', $result['errors'] ?? [])
                ->with('error', $result['errors']['general'] ?? 'Periksa kembali data produk.');
        }

        return redirect()->to('/products/' . $id)
            ->with('success', lang('Catalog.productUpdated'));
    }

    public function archive(int $id): RedirectResponse
    {
        $actorId = (int) session()->get('auth_user_id');
        $result  = (new ProductService())->archive($id, $actorId);

        if (! $result['ok']) {
            if (($result['error'] ?? '') === lang('Catalog.productNotFound')) {
                throw PageNotFoundException::forPageNotFound(lang('Catalog.productNotFound'));
            }

            return redirect()->back()->with('error', $result['error'] ?? 'Gagal mengarsipkan produk.');
        }

        return redirect()->to('/products/' . $id)->with('success', lang('Catalog.productArchived'));
    }

    public function restore(int $id): RedirectResponse
    {
        $actorId = (int) session()->get('auth_user_id');
        $result  = (new ProductService())->restore($id, $actorId);

        if (! $result['ok']) {
            if (($result['error'] ?? '') === lang('Catalog.productNotFound')) {
                throw PageNotFoundException::forPageNotFound(lang('Catalog.productNotFound'));
            }

            return redirect()->back()->with('error', $result['error'] ?? 'Gagal mengaktifkan produk.');
        }

        return redirect()->to('/products/' . $id)->with('success', lang('Catalog.productRestored'));
    }
}
