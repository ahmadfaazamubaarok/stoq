<?php

namespace App\Controllers;

use App\Enums\UserRole;
use App\Libraries\AuthService;
use App\Libraries\TenantContext;
use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseController
{
    public function loginForm(): string|RedirectResponse
    {
        if (TenantContext::isLanding()) {
            $tenantCfg = config(\Config\Tenant::class);
            $uri       = $this->request->getUri();
            $port      = $uri->getPort();
            $scheme    = $uri->getScheme() ?: 'http';
            $portPart  = ($port !== null && $port !== 80 && $port !== 443) ? ':' . $port : '';

            return redirect()->to($scheme . '://' . $tenantCfg->appHost . $portPart . '/login');
        }

        if (session()->get('auth_user_id') !== null) {
            return $this->redirectAfterLogin();
        }

        return view('auth/login', [
            'title'      => lang('Auth.loginTitle'),
            'isPlatform' => TenantContext::isPlatform(),
            'contextName'=> TenantContext::name(),
        ]);
    }

    public function login(): RedirectResponse
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput(['email' => $this->request->getPost('email')])
                ->with('error', lang('Auth.invalidCredentials'));
        }

        $email    = (string) $this->request->getPost('email');
        $password = (string) $this->request->getPost('password');

        $result = (new AuthService())->attemptLogin(
            $email,
            $password,
            (string) $this->request->getIPAddress()
        );

        if (! $result['ok']) {
            return redirect()->back()
                ->withInput(['email' => $email])
                ->with('error', $result['error'] ?? lang('Auth.invalidCredentials'));
        }

        if (! empty($result['must_change_password'])) {
            return redirect()->to('/account/password')->with('warning', lang('Auth.mustChangePassword'));
        }

        return $this->redirectAfterLogin();
    }

    public function logout(): RedirectResponse
    {
        (new AuthService())->logout();

        return redirect()->to('/login')->with('success', lang('Auth.loggedOut'));
    }

    private function redirectAfterLogin(): RedirectResponse
    {
        $role = (string) session()->get('auth_role');
        if (TenantContext::isPlatform() && $role === UserRole::SUPER_ADMIN) {
            return redirect()->to('/admin/dashboard');
        }

        return redirect()->to('/dashboard');
    }
}
