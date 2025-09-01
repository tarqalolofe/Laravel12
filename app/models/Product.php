<?php
namespace Models;

use Core\Model;

class Product extends Model {
    protected $table = 'products';

    // إنشاء منتج جديد
    public function create($data) {
        $query = "INSERT INTO $this->table (name, description, price, category_id, image)
                  VALUES (:name, :description, :price, :category_id, :image)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':price', $data['price']);
        $stmt->bindParam(':category_id', $data['category_id']);
        $stmt->bindParam(':image', $data['image']);
        return $stmt->execute();
    }
}
