<?php

class PendingUser {
    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    public function findByEmail($email){
        $stmt = $this->db->prepare("SELECT * FROM pending_users WHERE email=?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name, $email, $password, $phone, $otp){
        $sql = "INSERT INTO pending_users 
                (full_name, email, password, phone, otp_code, otp_expired)
                VALUES (?,?,?,?,?, DATE_ADD(NOW(), INTERVAL 5 MINUTE))";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$name, $email, $password, $phone, $otp]);
    }

    public function updateOtp($email, $otp){
        $sql = "UPDATE pending_users 
                SET otp_code=?, 
                    otp_expired = DATE_ADD(NOW(), INTERVAL 5 MINUTE),
                    resend_count = resend_count + 1,
                    last_resend = NOW()
                WHERE email=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$otp, $email]);
    }

    public function verifyOtp($email, $otp){
        $sql = "SELECT * FROM pending_users 
                WHERE email=? 
                  AND otp_code=? 
                  AND otp_expired > NOW()";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email, $otp]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function delete($email){
        $stmt = $this->db->prepare("DELETE FROM pending_users WHERE email=?");
        return $stmt->execute([$email]);
    }
}
