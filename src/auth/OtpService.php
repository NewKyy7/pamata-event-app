<?php

class OtpService {

    public function generate() {
        return rand(100000, 999999);
    }

    public function store($db, $user_id, $otp){
        $expiry = date("Y-m-d H:i:s", time() + 300);

        $stmt = $db->prepare("INSERT INTO otp_codes (user_id, otp, expired_at) VALUES (?,?,?)");
        return $stmt->execute([$user_id, $otp, $expiry]);
    }

    public function verify($db, $user_id, $otp){
        $stmt = $db->prepare("
            SELECT * FROM otp_codes 
            WHERE user_id=? AND otp=? AND is_used=0 AND expired_at > NOW()
        ");
        $stmt->execute([$user_id, $otp]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$data) return false;

        // Mark OTP used
        $db->prepare("UPDATE otp_codes SET is_used=1 WHERE id=?")->execute([$data['id']]);

        return true;
    }
}
