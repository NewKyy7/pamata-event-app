<?php

require_once __DIR__ . '/../config/Database.php';

class VerificationService
{
    private $pdo;

    public function __construct()
    {
        $db = new Database();
        $this->pdo = $db->connect();
    }

    // Ambil semua event untuk halaman verifikasi
    public function getAllEvents()
    {
        $sql = "SELECT e.*, o.name AS organizer_name
                FROM events e
                JOIN organizers o ON o.id = e.organizer_id
                ORDER BY e.id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ambil detail event
    public function getEventDetail($id)
    {
        $sql = "SELECT e.*, o.name AS organizer_name
                FROM events e
                JOIN organizers o ON o.id = e.organizer_id
                WHERE e.id = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function approveEvent($id)
    {
        $stmt = $this->pdo->prepare("UPDATE events SET status='approved' WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function rejectEvent($id, $reason)
    {
        $stmt = $this->pdo->prepare("UPDATE events SET status='rejected', rejection_reason=? WHERE id=?");
        return $stmt->execute([$reason, $id]);
    }
}
