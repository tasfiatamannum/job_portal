<?php
require_once __DIR__ . '/../config/database.php';

class Complaint
{
    function getAll()
    {
        global $conn;
        return $conn->query("SELECT * FROM complaints ORDER BY id DESC");
    }

    function resolve($id)
    {
        global $conn;
        $stmt = $conn->prepare("UPDATE complaints SET status='resolved' WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    function countComplaints()
    {
        global $conn;
        $r = $conn->query("SELECT COUNT(*) total FROM complaints WHERE status='open'");
        return $r->fetch_assoc()['total'];
    }
}
?>