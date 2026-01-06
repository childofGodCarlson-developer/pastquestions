<?php

class User extends Model {
    protected $table = 'users';

    public function findByEmail($email) {
        return $this->findOne(['email' => $email]);
    }

    public function findByUsername($username) {
        return $this->findOne(['username' => $username]);
    }

    public function createUser($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->create($data);
    }

    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    public function updateSubscription($userId, $expiryDate) {
        $this->update($userId, [
            'subscription_status' => 'active',
            'subscription_expiry' => $expiryDate
        ]);
    }

    public function checkSubscription($userId) {
        $user = $this->findOne(['id' => $userId]);
        if ($user && $user['subscription_expiry']) {
            return strtotime($user['subscription_expiry']) > time();
        }
        return false;
    }
}
