<?php

class User {
    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    public function create($name, $email, $password, $phone){
        $sql = "INSERT INTO users (full_name, email, password, phone, is_verified)
                VALUES (?,?,?,?,1)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$name, $email, $password, $phone]);
    }

    public function findByEmail($email){
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email=?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
