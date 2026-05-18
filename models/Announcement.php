<?php
require_once __DIR__ . '/../config/database.php';

class Announcement
{
    public function getAll()
    {
        global $conn;
        return $conn->query("SELECT * FROM announcements ORDER BY id DESC");
    }

    public function add($title, $message)
    {
        global $conn;
        $stmt = $conn->prepare("INSERT INTO announcements (title, message) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $message);
        $stmt->execute();
    }
}
?>