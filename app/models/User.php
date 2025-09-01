<?php
namespace Models;

use Core\Model;

class User extends Model {
    protected $table = 'users';

    public function create($data) {
        $query = "INSERT INTO $this->table (first_name, last_name, email, password, birth_date, role, phone)
                  VALUES (:first_name, :last_name, :email, :password, :birth_date, :role, :phone)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':first_name', $data['first_name']);
        $stmt->bindParam(':last_name', $data['last_name']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':password', password_hash($data['password'], PASSWORD_BCRYPT));
        $stmt->bindParam(':birth_date', $data['birth_date']);
        $stmt->bindParam(':role', $data['role']);
        $stmt->bindParam(':phone', $data['phone']);
        return $stmt->execute();
    }
}
