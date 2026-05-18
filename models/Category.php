<?php
require_once __DIR__ . '/../config/database.php';

class Category
{
    function getAll()
    {
        global $conn;
        return $conn->query("SELECT * FROM categories ORDER BY id DESC");
    }

    function add($name, $description = '')
    {
        global $conn;
        $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $description);
        $stmt->execute();
    }

    function delete($id)
    {
        global $conn;
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    function countCategories()
    {
        global $conn;
        $r = $conn->query("SELECT COUNT(*) AS total FROM categories");
        return $r->fetch_assoc()['total'];
    }
}
?>