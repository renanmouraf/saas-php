<?php

namespace App\Models;

class User extends BaseModel
{
    protected string $table = 'users';

    public function __construct()
    {
        parent::__construct();
    }

    public function findByEmail(string $email): ?array
    {
        return $this->findBy(['email' => $email]);
    }

    public function findByGoogleId(string $googleId): ?array
    {
        return $this->findBy(['google_id' => $googleId]);
    }

    public function create(array $data): int
    {
        // Hash password if provided
        if (isset($data['password'])) {
            $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
            unset($data['password']);
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return $this->insert($data);
    }

    public function updateLastLogin(int $id): bool
    {
        return $this->update($id, [
            'last_login_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public function getUsersByRole(string $role, int $limit = 0, int $offset = 0): array
    {
        return $this->findAll(['role' => $role], 'created_at DESC', $limit, $offset);
    }

    public function getSubscribedUsers(): array
    {
        return $this->findAll(['subscription_status' => 'active'], 'created_at DESC');
    }

    public function updateSubscriptionStatus(int $userId, string $status): bool
    {
        return $this->update($userId, [
            'subscription_status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
}
