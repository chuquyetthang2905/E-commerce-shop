<?php

namespace App\Repositories\Contracts;

interface UserRepositoryInterface
{
    public function create(array $data);
    public function findById(int $userId, array $relations = []);
    public function findByEmail(string $email);
    public function findByCode(string $code);
    public function update(int $userId, array $data);
    public function updateLastLogin(int $userId);
}