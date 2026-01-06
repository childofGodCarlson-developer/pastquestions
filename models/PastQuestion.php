<?php

class PastQuestion extends Model {
    protected $table = 'past_questions';

    public function findByCategory($categoryId) {
        return $this->findAll(['category_id' => $categoryId], 'year DESC, created_at DESC');
    }

    public function getAllWithCategory() {
        $sql = "SELECT pq.*, c.name as category_name, c.type as category_type 
                FROM {$this->table} pq 
                JOIN categories c ON pq.category_id = c.id 
                ORDER BY pq.created_at DESC";
        return $this->db->fetchAll($sql);
    }
}
