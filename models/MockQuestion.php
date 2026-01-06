<?php

class MockQuestion extends Model {
    protected $table = 'mock_questions';

    public function findByCategory($categoryId) {
        return $this->findAll(['category_id' => $categoryId], 'created_at DESC');
    }

    public function getAllWithCategory() {
        $sql = "SELECT mq.*, c.name as category_name, c.type as category_type 
                FROM {$this->table} mq 
                JOIN categories c ON mq.category_id = c.id 
                ORDER BY mq.created_at DESC";
        return $this->db->fetchAll($sql);
    }
}
