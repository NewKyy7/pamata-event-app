<?php

require_once __DIR__ . '/../config/Database.php';

class AdminService
{
    private $pdo;

    public function __construct()
    {
        $db = new Database();      // buat instance
        $this->pdo = $db->connect(); // ambil koneksi PDO
    }

    // ==========================
    // STATISTIK DASHBOARD
    // ==========================

    private function count($table, $where = null)
    {
        $sql = "SELECT COUNT(*) FROM $table";
        if ($where) $sql .= " WHERE $where";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return (int)$stmt->fetchColumn();
    }

    public function getTotalUsers()
    {
        return $this->count("users");
    }

    public function getTotalEvents()
    {
        return $this->count("events");
    }

    public function getTotalPendingEvents()
    {
        return $this->count("events", "status='pending'");
    }

    public function getTotalApprovedEvents()
    {
        return $this->count("events", "status='approved'");
    }

    public function getTotalRejectedEvents()
    {
        return $this->count("events", "status='rejected'");
    }

    public function getTotalRegistrations()
    {
        return $this->count("registrations");
    }

    public function getDeletionRequests()
    {
        $stmt = $this->pdo->prepare("SELECT * FROM event_deletion_requests WHERE status='pending'");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
