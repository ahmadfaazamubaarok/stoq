<?php

namespace App\Controllers;

use App\Libraries\ActivityLogService;
use App\Libraries\TenantContext;
use Config\Database;

class ActivityLogController extends BaseController
{
    public function index(): string
    {
        helper('format');

        $page    = max(1, (int) ($this->request->getGet('page') ?? 1));
        $filters = [
            'date_from' => (string) ($this->request->getGet('date_from') ?? ''),
            'date_to'   => (string) ($this->request->getGet('date_to') ?? ''),
            'user_id'   => (string) ($this->request->getGet('user_id') ?? ''),
            'action'    => (string) ($this->request->getGet('action') ?? ''),
        ];

        $result = (new ActivityLogService())->list($filters, $page, 20);
        $users  = Database::connect()->table('users')
            ->select('id, name')
            ->where('tenant_id', (int) TenantContext::id())
            ->orderBy('name', 'ASC')
            ->get()
            ->getResultArray();

        return view('activity_logs/index', [
            'title'   => 'Activity Log',
            'logs'    => $result['items'],
            'total'   => $result['total'],
            'page'    => $result['page'],
            'perPage' => $result['per_page'],
            'filters' => $filters,
            'users'   => $users,
        ]);
    }
}
