<?php

class CourseNote extends Model {
    protected $table = 'course_notes';

    public function findByCategory($categoryId) {
        return $this->findAll(['category_id' => $categoryId], 'created_at DESC');
    }

    public function getAllWithCategory() {
        $sql = "SELECT cn.*, c.name as category_name, c.type as category_type 
                FROM {$this->table} cn 
                JOIN categories c ON cn.category_id = c.id 
                ORDER BY cn.created_at DESC";
        return $this->db->fetchAll($sql);
    }
}
