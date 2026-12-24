<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Users API resource (@generated). DO NOT EDIT. */
final class UsersResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get account two-factor requirement (GET /accounts/two-factor-policy)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getAccountTwoFactorPolicy(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/accounts/two-factor-policy', ['options' => $options]);
    }

    /**
     * Set account two-factor requirement (PUT /accounts/two-factor-policy)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function updateAccountTwoFactorPolicy(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/accounts/two-factor-policy', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get entity two-factor requirement (GET /entities/{id}/two-factor-policy)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getEntityTwoFactorPolicy(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/entities/{id}/two-factor-policy', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Set entity two-factor requirement (PUT /entities/{id}/two-factor-policy)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function updateEntityTwoFactorPolicy(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/entities/{id}/two-factor-policy', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Set up required two-factor authentication (POST /users/two-factor/setup)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function setupRequiredTwoFactor(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/users/two-factor/setup', ['json' => $body, 'options' => $options]);
    }

    /**
     * Confirm required two-factor enrollment (POST /users/two-factor/enable)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function enableRequiredTwoFactor(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/users/two-factor/enable', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get two-factor authentication status (GET /users/me/two-factor)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getTwoFactorConfiguration(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/users/me/two-factor', ['options' => $options]);
    }

    /**
     * Set up an authenticator app (POST /users/me/two-factor/setup)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function setupTwoFactor(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/users/me/two-factor/setup', ['json' => $body, 'options' => $options]);
    }

    /**
     * Enable two-factor authentication (POST /users/me/two-factor/enable)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function enableTwoFactor(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/users/me/two-factor/enable', ['json' => $body, 'options' => $options]);
    }

    /**
     * Disable two-factor authentication (POST /users/me/two-factor/disable)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function disableTwoFactor(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/users/me/two-factor/disable', ['json' => $body, 'options' => $options]);
    }

    /**
     * Complete two-factor login (POST /users/two-factor/verify)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function verifyTwoFactor(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/users/two-factor/verify', ['json' => $body, 'options' => $options]);
    }

    /**
     * Login user (POST /users/login)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function login(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/users/login', ['json' => $body, 'options' => $options]);
    }

    /**
     * Create user (POST /users/signup)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function signup(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/users/signup', ['json' => $body, 'options' => $options]);
    }

    /**
     * Request password reset (POST /users/password-reset)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function requestPasswordReset(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/users/password-reset', ['json' => $body, 'options' => $options]);
    }

    /**
     * Confirm password reset (POST /users/password-reset/confirm)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function confirmPasswordReset(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/users/password-reset/confirm', ['json' => $body, 'options' => $options]);
    }

    /**
     * List current user accounts (GET /users/me/accounts)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listMyAccounts(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/users/me/accounts', ['options' => $options]);
    }

    /**
     * Get current user (GET /users/me)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getMe(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/users/me', ['options' => $options]);
    }

    /**
     * Update current user (PATCH /users/me)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/users/me', ['json' => $body, 'options' => $options]);
    }

    /**
     * Request account deletion (POST /users/me/account-deletion)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function requestAccountDeletion(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/users/me/account-deletion', ['options' => $options]);
    }

    /**
     * Update user FURS operator settings (PUT /users/me/settings/furs)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function updateFursSettings(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/users/me/settings/furs', ['json' => $body, 'options' => $options]);
    }

    /**
     * Update user FINA operator settings (PUT /users/me/settings/fina)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function updateFinaSettings(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/users/me/settings/fina', ['json' => $body, 'options' => $options]);
    }

}
