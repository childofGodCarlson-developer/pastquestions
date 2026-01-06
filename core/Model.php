<?php

class Model {
    protected $db;
    protected $table;

    public function __construct() {
        $this->db = new Database();
    }
    
    public function getDb() {
        return $this->db;
    }

    public function findAll($conditions = [], $orderBy = 'id DESC') {
        $sql = "SELECT * FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $key => $value) {
                $where[] = "$key = :$key";
                $params[":$key"] = $value;
            }
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        $sql .= " ORDER BY $orderBy";
        return $this->db->fetchAll($sql, $params);
    }

    public function findOne($conditions) {
        $sql = "SELECT * FROM {$this->table} WHERE ";
        $params = [];
        $where = [];

        foreach ($conditions as $key => $value) {
            $where[] = "$key = :$key";
            $params[":$key"] = $value;
        }
        $sql .= implode(" AND ", $where) . " LIMIT 1";

        return $this->db->fetchOne($sql, $params);
    }

    public function create($data) {
        $fields = array_keys($data);
        $placeholders = array_map(function($field) {
            return ":$field";
        }, $fields);

        $sql = "INSERT INTO {$this->table} (" . implode(", ", $fields) . ") 
                VALUES (" . implode(", ", $placeholders) . ")";

        $params = [];
        foreach ($data as $key => $value) {
            $params[":$key"] = $value;
        }

        $this->db->query($sql, $params);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $fields = [];
        $params = [':id' => $id];

        foreach ($data as $key => $value) {
            $fields[] = "$key = :$key";
            $params[":$key"] = $value;
        }

        $sql = "UPDATE {$this->table} SET " . implode(", ", $fields) . " WHERE id = :id";
        $this->db->query($sql, $params);
        return true;
    }

    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $this->db->query($sql, [':id' => $id]);
        return true;
    }
}
