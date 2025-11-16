<?php

namespace App\Services;

use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function register(array $data)
    {
        // Check if email already exists
        if ($this->userRepository->findByEmail($data['user_email'])) {
            throw ValidationException::withMessages([
                'user_email' => ['Email đã được sử dụng']
            ]);
        }

        // Create user
        $user = $this->userRepository->create([
            'user_name' => $data['user_name'],
            'user_email' => $data['user_email'],
            'user_password' => $data['user_password'],
            'user_is_activated' => false,
            'user_is_banned' => false,
        ]);

        // Generate token
        $token = Auth::login($user);

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    public function login(array $credentials)
    {
        $user = $this->userRepository->findByEmail($credentials['user_email']);

        if (!$user) {
            throw ValidationException::withMessages([
                'user_email' => ['Email không tồn tại']
            ]);
        }

        if ($user->user_is_banned) {
            throw ValidationException::withMessages([
                'user_email' => ['Tài khoản đã bị khóa']
            ]);
        }

        if (!Hash::check($credentials['user_password'], $user->user_password)) {
            throw ValidationException::withMessages([
                'user_password' => ['Mật khẩu không chính xác']
            ]);
        }

        // Update last login
        $this->userRepository->updateLastLogin($user->user_id);

        // Generate token
        $token = Auth::login($user);

        // Load relationships
        $user = $this->userRepository->findById($user->user_id, ['profile', 'roles', 'permissions']);

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    public function logout()
    {
        Auth::logout();
        return true;
    }

    public function refresh()
    {
        return Auth::refresh();
    }

    public function me()
    {
        $userId = Auth::id();
        return $this->userRepository->findById($userId, ['profile', 'roles', 'permissions']);
    }
}