<?php

namespace App\Services;

use App\Actions\Auth\LoginUserAction;
use App\Actions\Auth\RegisterUserAction;
use App\Models\User;

class AuthService extends BaseService
{
    protected RegisterUserAction $registerUserAction;
    protected LoginUserAction $loginUserAction;

    public function __construct(RegisterUserAction $registerUserAction, LoginUserAction $loginUserAction)
    {
        $this->registerUserAction = $registerUserAction;
        $this->loginUserAction = $loginUserAction;
    }

    /**
     * Register a new admin user and create a tenant.
     */
    public function register(array $data): array
    {
        return call_user_func($this->registerUserAction, $data);
    }

    /**
     * Log in a user.
     */
    public function login(array $credentials): array
    {
        return call_user_func($this->loginUserAction, $credentials);
    }

    /**
     * Log out a user by revoking their current token.
     */
    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }
}
