<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class UserRepository implements UserRepositoryInterface
{
    protected $model;

    public function __construct(User $model)
    {
        $this->model = $model;
    }

    public function create(array $data)
    {
        $data['user_password'] = Hash::make($data['user_password']);
        $data['user_code'] = $this->generateUserCode();
        
        return $this->model->create($data);
    }

    public function findById(int $userId, array $relations = [])
    {
        $query = $this->model->query();
        
        if (!empty($relations)) {
            $query->with($relations);
        }
        
        return $query->find($userId);
    }

    public function findByEmail(string $email)
    {
        return $this->model->where('user_email', $email)->first();
    }

    public function findByCode(string $code)
    {
        return $this->model->where('user_code', $code)->first();
    }

    public function update(int $userId, array $data)
    {
        $user = $this->model->find($userId);
        
        if (isset($data['user_password'])) {
            $data['user_password'] = Hash::make($data['user_password']);
        }
        
        $user->update($data);
        return $user;
    }

    public function updateLastLogin(int $userId)
    {
        return $this->model->where('user_id', $userId)->update([
            'user_last_login' => now()
        ]);
    }

    private function generateUserCode()
    {
        do {
            $code = 'USER' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
        } while ($this->model->where('user_code', $code)->exists());

        return $code;
    }
}