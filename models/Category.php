<?php

class Category extends Model {
    protected $table = 'categories';

    public function findByType($type) {
        return $this->findAll(['type' => $type], 'name ASC');
    }
}
