<?php
namespace Models;

use Core\Model;

class Category extends Model {
    protected $table = 'categories';

    // إنشاء قسم جديد
    public function create($data) {
        $query = "INSERT INTO $this->table (name) VALUES (:name)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $data['name']);
        return $stmt->execute();
    }
}
