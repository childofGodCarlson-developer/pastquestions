<?php

class Payment extends Model {
    protected $table = 'payments';

    public function findByUser($userId) {
        return $this->findAll(['user_id' => $userId], 'payment_date DESC');
    }

    public function createPayment($userId, $amount, $transactionId = null) {
        return $this->create([
            'user_id' => $userId,
            'amount' => $amount,
            'status' => 'completed',
            'transaction_id' => $transactionId,
            'payment_method' => 'manual'
        ]);
    }
    
    public function getPendingPayments() {
        return $this->findAll(['status' => 'pending'], 'payment_date DESC');
    }
    
    public function getCompletedPayments($limit = 50) {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'completed' ORDER BY payment_date DESC LIMIT :limit";
        return $this->db->fetchAll($sql, [':limit' => $limit]);
    }
}
