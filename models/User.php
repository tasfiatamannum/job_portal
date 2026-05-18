<?php
require_once __DIR__ . '/../config/database.php';

class User
{
    function login($email, $password)
    {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND password_hash=? AND role='admin'");
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        return $stmt->get_result();
    }

    function countUsers()
    {
        global $conn;
        $r = $conn->query("SELECT COUNT(*) total FROM users");
        return $r->fetch_assoc()['total'];
    }

    function pendingVerifications()
    {
        global $conn;
        $r = $conn->query("SELECT COUNT(*) total FROM users WHERE role IN ('employer','recruiter') AND is_verified=0");
        return $r->fetch_assoc()['total'];
    }

    function getByRole($role)
    {
        global $conn;
        $stmt = $conn->prepare("SELECT id,name,email,is_verified,is_active FROM users WHERE role=? ORDER BY id DESC");
        $stmt->bind_param("s", $role);
        $stmt->execute();
        return $stmt->get_result();
    }

    function approve($id)
    {
        global $conn;
        $stmt = $conn->prepare("UPDATE users SET is_verified=1 WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    function toggle($id)
    {
        global $conn;
        $stmt = $conn->prepare("UPDATE users SET is_active = NOT is_active WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}
?>