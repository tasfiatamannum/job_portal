<?php
require_once __DIR__ . '/../config/database.php';

class Job
{
    function countActiveJobs()
    {
        global $conn;
        $r = $conn->query("SELECT COUNT(*) total FROM jobs WHERE status='active'");
        return $r->fetch_assoc()['total'];
    }

    function getAll()
    {
        global $conn;
        return $conn->query("SELECT id,title,status,is_featured FROM jobs ORDER BY id DESC");
    }

    function toggleFeatured($id)
    {
        global $conn;
        $stmt = $conn->prepare("UPDATE jobs SET is_featured = NOT is_featured WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    function delete($id)
    {
        global $conn;
        $stmt = $conn->prepare("DELETE FROM jobs WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}
?>