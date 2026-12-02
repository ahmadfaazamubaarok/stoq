<?php

namespace App\Libraries;

use App\Models\UserModel;
use Config\Services;

class AuthService
{
    public const MAX_LOGIN_ATTEMPTS = 5;
    public const THROTTLE_SECONDS   = 60;

    private UserModel $users;
    private ActivityLogger $logger;

    public function __construct(?UserModel $users = null, ?ActivityLogger $logger = null)
    {
        $this->users  = $users ?? new UserModel();
        $this->logger = $logger ?? new ActivityLogger();
    }

    /**
     * @return array{ok: bool, error?: string, user?: array<string, mixed>, must_change_password?: bool}
     */
    public function attemptLogin(string $email, string $password, string $ipAddress): array
    {
        $normalizedEmail = strtolower(trim($email));
        $throttler       = Services::throttler();
        $throttleKey     = 'login_' . md5($ipAddress . '|' . $normalizedEmail . '|' . (string) (TenantContext::id() ?? 'platform'));

        if (! $throttler->check($throttleKey, self::MAX_LOGIN_ATTEMPTS, self::THROTTLE_SECONDS)) {
            $this->logger->log('auth.login_throttled', 'user', null, [
                'email' => $normalizedEmail,
            ]);

            return [
                'ok'    => false,
                'error' => lang('Auth.tooManyAttempts'),
            ];
        }

        $user = $this->findUserForCurrentContext($normalizedEmail);

        if ($user === null || (int) $user['is_active'] !== 1 || ! password_verify($password, (string) $user['password_hash'])) {
            $this->logger->log('auth.login_failed', 'user', $user['id'] ?? null, [
                'email' => $normalizedEmail,
            ]);

            return [
                'ok'    => false,
                'error' => lang('Auth.invalidCredentials'),
            ];
        }

        $session = session();
        if (ENVIRONMENT !== 'testing') {
            $session->regenerate(true);
        }

        $mustChange = (int) $user['must_change_password'] === 1;

        $session->set([
            'auth_user_id'              => (int) $user['id'],
            'auth_tenant_id'            => $user['tenant_id'] !== null ? (int) $user['tenant_id'] : null,
            'auth_role'                 => (string) $user['role'],
            'auth_user_name'            => (string) $user['name'],
            'auth_must_change_password' => $mustChange,
        ]);

        $this->users->update((int) $user['id'], [
            'last_login_at' => gmdate('Y-m-d H:i:s'),
        ]);

        $this->logger->log(
            'auth.login_success',
            'user',
            (int) $user['id'],
            ['role' => $user['role']],
            $user['tenant_id'] !== null ? (int) $user['tenant_id'] : null,
            (int) $user['id']
        );

        return [
            'ok'                   => true,
            'user'                 => $user,
            'must_change_password' => $mustChange,
        ];
    }

    /**
     * @return array{ok: bool, error?: string}
     */
    public function changePassword(int $userId, string $currentPassword, string $newPassword): array
    {
        $user = $this->users->findActiveForContext($userId);
        if ($user === null) {
            return [
                'ok'    => false,
                'error' => lang('Auth.unauthorized'),
            ];
        }

        if (! password_verify($currentPassword, (string) $user['password_hash'])) {
            return [
                'ok'    => false,
                'error' => lang('Auth.currentPasswordInvalid'),
            ];
        }

        if (mb_strlen($newPassword) < 8) {
            return [
                'ok'    => false,
                'error' => lang('Auth.passwordTooShort'),
            ];
        }

        $this->users->update($userId, [
            'password_hash'        => password_hash($newPassword, PASSWORD_DEFAULT),
            'must_change_password' => 0,
        ]);

        session()->set('auth_must_change_password', false);

        $this->logger->log(
            'auth.password_changed',
            'user',
            $userId,
            [],
            $user['tenant_id'] !== null ? (int) $user['tenant_id'] : null,
            $userId
        );

        return ['ok' => true];
    }

    public function logout(): void
    {
        $session = session();
        $userId  = $session->get('auth_user_id');

        if ($userId !== null) {
            $tenantId = $session->get('auth_tenant_id');
            $this->logger->log(
                'auth.logout',
                'user',
                (int) $userId,
                [],
                $tenantId !== null ? (int) $tenantId : null,
                (int) $userId
            );
        }

        $session->remove([
            'auth_user_id',
            'auth_tenant_id',
            'auth_role',
            'auth_user_name',
            'auth_must_change_password',
        ]);

        if (ENVIRONMENT !== 'testing') {
            $session->destroy();
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    private function findUserForCurrentContext(string $email): ?array
    {
        if (TenantContext::isPlatform()) {
            return $this->users->findSuperAdminByEmail($email);
        }

        if (TenantContext::isTenant()) {
            $tenantId = TenantContext::id();
            return $tenantId !== null ? $this->users->findTenantUserByEmail($tenantId, $email) : null;
        }

        return null;
    }
}
